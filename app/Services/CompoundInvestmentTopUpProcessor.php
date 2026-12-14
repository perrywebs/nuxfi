<?php

namespace App\Services;

use App\Models\CompoundInvestment;
use App\Models\CompoundInvestmentTopUp;
use App\Models\Tp_Transaction;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use RuntimeException;

class CompoundInvestmentTopUpProcessor
{
    /**
     * Record a user-funded recurring contribution. Account-balance payments
     * are reserved here and refunded if the administrator rejects the request.
     */
    public function submit(
        CompoundInvestment $investment,
        int $userId,
        array $payment,
        string $submissionKey
    ): CompoundInvestmentTopUp {
        return DB::transaction(function () use ($investment, $userId, $payment, $submissionKey) {
            $lockedInvestment = CompoundInvestment::whereKey($investment->id)->lockForUpdate()->firstOrFail();

            if ((int) $lockedInvestment->user !== $userId) {
                throw new RuntimeException('This investment does not belong to your account.');
            }
            if (!$lockedInvestment->canReceiveInterest()) {
                throw new RuntimeException('Recurring top-ups are available only while the investment is active.');
            }

            $amount = round((float) $lockedInvestment->recurring_topup, 2);
            if ($amount <= 0) {
                throw new RuntimeException('This investment does not have a recurring top-up amount.');
            }

            $dueDate = $lockedInvestment->next_topup_due_at;
            if (!$dueDate) {
                $start = $lockedInvestment->start_date
                    ? Carbon::parse($lockedInvestment->start_date)
                    : ($lockedInvestment->activated_at ?: now());
                $dueDate = CompoundTopUpSchedule::firstDueDate(
                    $start,
                    $lockedInvestment->recurring_frequency
                );
                $lockedInvestment->next_topup_due_at = $dueDate->toDateString();
                $lockedInvestment->save();
            }
            $period = Carbon::parse($dueDate)->toDateString();

            $periodAlreadyHandled = CompoundInvestmentTopUp::where('investment_id', $lockedInvestment->id)
                ->whereDate('scheduled_for', $period)
                ->whereIn('status', [
                    CompoundInvestmentTopUp::STATUS_PENDING,
                    CompoundInvestmentTopUp::STATUS_APPROVED,
                ])
                ->exists();
            if ($periodAlreadyHandled) {
                throw new RuntimeException('A top-up for this scheduled period is already awaiting review or has been approved.');
            }

            $user = User::whereKey($userId)->lockForUpdate()->firstOrFail();
            $balanceDeducted = false;

            if (($payment['type'] ?? null) === 'account_balance') {
                $balance = round((float) $user->account_bal, 2);
                if ($balance < $amount) {
                    throw new RuntimeException('Your account balance is not enough to pay this recurring top-up.');
                }

                $user->account_bal = round($balance - $amount, 2);
                $user->save();
                $balanceDeducted = true;

                Tp_Transaction::create([
                    'user' => $user->id,
                    'plan' => 'Compound top-up reservation ' . $lockedInvestment->reference . ' (' . $period . ')',
                    'amount' => -$amount,
                    'type' => 'Compound Top-up Reservation',
                ]);
            }

            $attempt = (int) CompoundInvestmentTopUp::where('investment_id', $lockedInvestment->id)
                ->whereDate('scheduled_for', $period)
                ->max('attempt_number') + 1;

            $topup = CompoundInvestmentTopUp::create([
                'investment_id' => $lockedInvestment->id,
                'user_id' => $user->id,
                'amount' => $amount,
                'frequency' => $lockedInvestment->recurring_frequency,
                'scheduled_for' => $period,
                'attempt_number' => $attempt,
                'status' => CompoundInvestmentTopUp::STATUS_PENDING,
                'submission_key' => $submissionKey,
                'payment_method' => $payment['method'],
                'payment_currency' => $payment['currency'] ?? null,
                'payment_network' => $payment['network'] ?? null,
                'payment_reference' => $payment['reference'] ?? null,
                'wallet_address' => $payment['wallet_address'] ?? null,
                'proof' => $payment['proof'] ?? null,
                'balance_deducted' => $balanceDeducted,
                'submitted_at' => now(),
            ]);

            $lockedInvestment->logActivity(
                'user_topup_submitted',
                'User submitted a recurring contribution of $' . number_format($amount, 2) . ' for ' . $period . '.',
                [
                    'topup_id' => $topup->id,
                    'amount' => $amount,
                    'frequency' => $topup->frequency,
                    'scheduled_for' => $period,
                    'payment_method' => $topup->payment_method,
                    'attempt_number' => $attempt,
                ],
                'user',
                $user->id,
                $user->name
            );

            return $topup;
        });
    }

    public function approve(CompoundInvestmentTopUp $topup, $admin): CompoundInvestmentTopUp
    {
        return DB::transaction(function () use ($topup, $admin) {
            $investment = CompoundInvestment::whereKey($topup->investment_id)->lockForUpdate()->firstOrFail();
            $lockedTopup = CompoundInvestmentTopUp::whereKey($topup->id)->lockForUpdate()->firstOrFail();

            if ($lockedTopup->status !== CompoundInvestmentTopUp::STATUS_PENDING) {
                throw new RuntimeException('Only pending user top-ups can be approved.');
            }
            if (!$investment->canReceiveInterest()) {
                throw new RuntimeException('This investment is no longer active. Reject the top-up to refund any reserved balance.');
            }

            $newContributions = round(
                max((float) $investment->starting_amount, (float) $investment->total_contributions)
                    + (float) $lockedTopup->amount,
                2
            );
            if ($newContributions > 9999999999999999.99) {
                throw new RuntimeException('This contribution exceeds the supported investment balance range.');
            }
            $investment->total_contributions = $newContributions;
            $investment->next_topup_due_at = CompoundTopUpSchedule::nextDueDate(
                Carbon::parse($lockedTopup->scheduled_for),
                $lockedTopup->frequency
            )->toDateString();
            $investment->save();

            $adminName = trim(($admin->firstName ?? '') . ' ' . ($admin->lastName ?? ''));
            $lockedTopup->status = CompoundInvestmentTopUp::STATUS_APPROVED;
            $lockedTopup->reviewed_by = $admin->id;
            $lockedTopup->reviewed_by_name = $adminName ?: ($admin->name ?? 'Administrator');
            $lockedTopup->reviewed_at = now();
            $lockedTopup->rejection_reason = null;
            $lockedTopup->save();

            $investment->logActivity(
                'user_topup_approved',
                'User recurring contribution of $' . number_format($lockedTopup->amount, 2) . ' approved by ' . $lockedTopup->reviewed_by_name . '.',
                [
                    'topup_id' => $lockedTopup->id,
                    'amount' => $lockedTopup->amount,
                    'scheduled_for' => $lockedTopup->scheduled_for->toDateString(),
                    'total_contributions' => $investment->total_contributions,
                    'next_topup_due_at' => $investment->next_topup_due_at->toDateString(),
                ],
                'admin',
                $admin->id,
                $lockedTopup->reviewed_by_name
            );

            return $lockedTopup;
        });
    }

    public function reject(CompoundInvestmentTopUp $topup, $admin, string $reason): CompoundInvestmentTopUp
    {
        return DB::transaction(function () use ($topup, $admin, $reason) {
            $investment = CompoundInvestment::whereKey($topup->investment_id)->lockForUpdate()->firstOrFail();
            $lockedTopup = CompoundInvestmentTopUp::whereKey($topup->id)->lockForUpdate()->firstOrFail();

            if ($lockedTopup->status !== CompoundInvestmentTopUp::STATUS_PENDING) {
                throw new RuntimeException('Only pending user top-ups can be rejected.');
            }

            if ($lockedTopup->balance_deducted && !$lockedTopup->balance_refunded_at) {
                $user = User::whereKey($lockedTopup->user_id)->lockForUpdate()->firstOrFail();
                $user->account_bal = round((float) $user->account_bal + (float) $lockedTopup->amount, 2);
                $user->save();

                Tp_Transaction::create([
                    'user' => $user->id,
                    'plan' => 'Compound top-up refund ' . $investment->reference . ' (' . $lockedTopup->scheduled_for->toDateString() . ')',
                    'amount' => $lockedTopup->amount,
                    'type' => 'Compound Top-up Refund',
                ]);

                $lockedTopup->balance_refunded_at = now();
            }

            $adminName = trim(($admin->firstName ?? '') . ' ' . ($admin->lastName ?? ''));
            $lockedTopup->status = CompoundInvestmentTopUp::STATUS_REJECTED;
            $lockedTopup->reviewed_by = $admin->id;
            $lockedTopup->reviewed_by_name = $adminName ?: ($admin->name ?? 'Administrator');
            $lockedTopup->reviewed_at = now();
            $lockedTopup->rejection_reason = $reason;
            $lockedTopup->save();

            $investment->logActivity(
                'user_topup_rejected',
                'User recurring contribution of $' . number_format($lockedTopup->amount, 2) . ' rejected by ' . $lockedTopup->reviewed_by_name . '. Reason: ' . $reason,
                [
                    'topup_id' => $lockedTopup->id,
                    'amount' => $lockedTopup->amount,
                    'scheduled_for' => $lockedTopup->scheduled_for->toDateString(),
                    'balance_refunded' => $lockedTopup->balance_refunded_at !== null,
                    'reason' => $reason,
                ],
                'admin',
                $admin->id,
                $lockedTopup->reviewed_by_name
            );

            return $lockedTopup;
        });
    }
}
