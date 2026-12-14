<?php

namespace App\Services;

use App\Mail\UpgradeStatus;
use App\Models\Admin;
use App\Models\Settings;
use App\Models\UpgradePackage;
use App\Models\UpgradeRequest;
use App\Models\User;
use App\Models\Wdmethod;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\ValidationException;

/**
 * Handles the manual account-upgrade payment flow.
 *
 * The user never picks the price: it is always read from the upgrade package
 * server-side. A request stays pending until an administrator approves it, and
 * only an approval changes the user's account level.
 */
class UpgradeService
{
    /**
     * Create a pending upgrade request for the given user + package.
     */
    public function createRequest(
        User $user,
        UpgradePackage $package,
        Wdmethod $method,
        string $reference,
        ?string $proofPath
    ): UpgradeRequest {
        $reference = trim($reference);

        $request = DB::transaction(function () use ($user, $package, $method, $reference, $proofPath) {
            /** @var UpgradePackage $freshPackage */
            $freshPackage = UpgradePackage::whereKey($package->id)->lockForUpdate()->firstOrFail();

            if (!$freshPackage->is_active) {
                throw ValidationException::withMessages([
                    'package' => 'This upgrade package is no longer available.',
                ]);
            }

            $pending = UpgradeRequest::where('user_id', $user->id)
                ->where('upgrade_package_id', $freshPackage->id)
                ->where('status', UpgradeRequest::STATUS_PENDING)
                ->lockForUpdate()
                ->exists();

            if ($pending) {
                throw ValidationException::withMessages([
                    'package' => 'You already have a pending request for this package. Please wait for it to be reviewed.',
                ]);
            }

            $duplicateReference = UpgradeRequest::where('transaction_reference', $reference)->exists();
            if ($duplicateReference) {
                throw ValidationException::withMessages([
                    'transaction_reference' => 'This transaction reference has already been submitted.',
                ]);
            }

            $settings = Settings::find(1);

            return UpgradeRequest::create([
                'user_id'                  => $user->id,
                'upgrade_package_id'       => $freshPackage->id,
                'package_name'             => $freshPackage->name,
                'amount'                   => $freshPackage->price,
                'currency'                 => $freshPackage->currency ?: ($settings->currency ?? 'USD'),
                'payment_method_id'        => $method->id,
                'payment_method_name'      => $method->name,
                'payment_network'          => $method->network ?? null,
                'wallet_address'           => $method->wallet_address ?? null,
                'transaction_reference'    => $reference,
                'proof'                    => $proofPath,
                'status'                   => UpgradeRequest::STATUS_PENDING,
                'submitted_at'             => Carbon::now(),
            ]);
        });

        try {
            NotificationService::notifyUser(
                $user,
                'upgrade',
                'Upgrade Request Submitted',
                'Your request to upgrade to ' . $request->package_name . ' is pending review. We will notify you once it has been processed.',
                route('user.upgrade.history')
            );

            NotificationService::notifyAdmin(
                'upgrade',
                'New Account Upgrade Request',
                $user->name . ' submitted an upgrade request for ' . $request->package_name . ' (' . $request->currency . number_format((float) $request->amount, 2) . ').',
                route('admin.upgrade-requests.show', $request->id)
            );
        } catch (\Throwable $e) {
            report($e);
        }

        $this->sendMail($request, $user, 'submitted');
        $this->sendAdminMail($request, $user);

        return $request;
    }

    /**
     * Approve a pending request and move the user to the purchased level.
     *
     * Runs inside a transaction with a row lock so the same request cannot be
     * approved twice even if two admins click approve at the same moment.
     */
    public function approve(UpgradeRequest $request, Admin $admin): UpgradeRequest
    {
        $approved = DB::transaction(function () use ($request, $admin) {
            /** @var UpgradeRequest $fresh */
            $fresh = UpgradeRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (!$fresh->isPending()) {
                throw ValidationException::withMessages([
                    'upgrade' => 'This request has already been ' . $fresh->status . ' and cannot be approved again.',
                ]);
            }

            // A user who is signed into the web guard must never approve their
            // own upgrade request, even if they somehow hold an admin session.
            $webUserId = Auth::guard('web')->id();
            if ($webUserId !== null && (int) $webUserId === (int) $fresh->user_id) {
                throw ValidationException::withMessages([
                    'upgrade' => 'You cannot approve your own upgrade request.',
                ]);
            }

            $approvedAt = Carbon::now();

            $fresh->update([
                'status'           => UpgradeRequest::STATUS_APPROVED,
                'approved_by'      => $admin->id,
                'approved_by_name' => trim(($admin->firstName ?? '') . ' ' . ($admin->lastName ?? '')) ?: null,
                'approved_at'      => $approvedAt,
                'rejected_by'      => null,
                'rejected_by_name' => null,
                'rejected_at'      => null,
                'rejection_reason' => null,
            ]);

            $user = User::whereKey($fresh->user_id)->lockForUpdate()->first();
            if ($user) {
                $user->account_level_id = $fresh->upgrade_package_id;
                $user->account_level    = $fresh->package_name;
                $user->save();
            }

            return $fresh;
        });

        try {
            $user = $approved->user;
            if ($user) {
                NotificationService::notifyUser(
                    $user,
                    'upgrade',
                    'Account Upgrade Approved',
                    'Your account has been upgraded to ' . $approved->package_name . '.',
                    route('user.upgrade.index')
                );
                $this->sendMail($approved, $user, 'approved');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $approved;
    }

    /**
     * Reject a pending request without changing the user's level.
     */
    public function reject(UpgradeRequest $request, Admin $admin, ?string $reason = null): UpgradeRequest
    {
        $reason = $reason !== null ? trim($reason) : null;

        $rejected = DB::transaction(function () use ($request, $admin, $reason) {
            /** @var UpgradeRequest $fresh */
            $fresh = UpgradeRequest::whereKey($request->id)->lockForUpdate()->firstOrFail();

            if (!$fresh->isPending()) {
                throw ValidationException::withMessages([
                    'upgrade' => 'This request has already been ' . $fresh->status . ' and cannot be rejected.',
                ]);
            }

            $fresh->update([
                'status'           => UpgradeRequest::STATUS_REJECTED,
                'rejection_reason' => $reason ?: null,
                'rejected_by'      => $admin->id,
                'rejected_by_name' => trim(($admin->firstName ?? '') . ' ' . ($admin->lastName ?? '')) ?: null,
                'rejected_at'      => Carbon::now(),
            ]);

            return $fresh;
        });

        try {
            $user = $rejected->user;
            if ($user) {
                NotificationService::notifyUser(
                    $user,
                    'upgrade',
                    'Account Upgrade Rejected',
                    'Your upgrade request for ' . $rejected->package_name . ' was rejected.'
                        . ($rejected->rejection_reason ? ' Reason: ' . $rejected->rejection_reason : ''),
                    route('user.upgrade.history')
                );
                $this->sendMail($rejected, $user, 'rejected');
            }
        } catch (\Throwable $e) {
            report($e);
        }

        return $rejected;
    }

    private function sendMail(UpgradeRequest $request, User $user, string $type): void
    {
        try {
            Mail::to($user->email)->send(new UpgradeStatus($request, $user, $type));
        } catch (\Throwable $e) {
            Log::error('Upgrade ' . $type . ' email failed: ' . $e->getMessage());
        }
    }

    private function sendAdminMail(UpgradeRequest $request, User $user): void
    {
        try {
            $settings = Settings::find(1);
            if (!empty($settings->contact_email)) {
                Mail::to($settings->contact_email)->send(new UpgradeStatus($request, $user, 'admin_new'));
            }
        } catch (\Throwable $e) {
            Log::error('Admin upgrade notification email failed: ' . $e->getMessage());
        }
    }
}
