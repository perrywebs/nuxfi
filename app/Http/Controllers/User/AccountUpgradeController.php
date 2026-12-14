<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\UpgradePackage;
use App\Models\UpgradeRequest;
use App\Models\Wdmethod;
use App\Services\UpgradeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class AccountUpgradeController extends Controller
{
    public function __construct(private UpgradeService $upgrades)
    {
    }

    /**
     * Upgrade landing page: current level, active packages and recent requests.
     */
    public function index()
    {
        $user = Auth::user();
        $user->loadMissing('accountLevel');

        $packages = UpgradePackage::active()->ordered()->get();

        $pendingPackageIds = UpgradeRequest::where('user_id', $user->id)
            ->where('status', UpgradeRequest::STATUS_PENDING)
            ->whereNotNull('upgrade_package_id')
            ->pluck('upgrade_package_id')
            ->map(fn ($id) => (int) $id)
            ->all();

        $recentRequests = UpgradeRequest::where('user_id', $user->id)
            ->latest('id')
            ->limit(5)
            ->get();

        return view('user.upgrade.index', [
            'title'             => 'Upgrade Account',
            'user'              => $user,
            'packages'          => $packages,
            'pendingPackageIds' => $pendingPackageIds,
            'recentRequests'    => $recentRequests,
        ]);
    }

    /**
     * Payment page for a single package.
     */
    public function purchase(UpgradePackage $package)
    {
        $user = Auth::user();

        if (!$package->is_active) {
            return redirect()->route('user.upgrade.index')
                ->with('message', 'That upgrade package is no longer available.');
        }

        $hasPending = UpgradeRequest::where('user_id', $user->id)
            ->where('upgrade_package_id', $package->id)
            ->where('status', UpgradeRequest::STATUS_PENDING)
            ->exists();

        if ($hasPending) {
            return redirect()->route('user.upgrade.index')
                ->with('message', 'You already have a pending request for this package. Please wait for it to be reviewed.');
        }

        $methods = Wdmethod::where('status', 'enabled')
            ->where(function ($query) {
                $query->where('type', 'deposit')->orWhere('type', 'both');
            })
            ->orderBy('name')
            ->get();

        return view('user.upgrade.purchase', [
            'title'   => 'Upgrade to ' . $package->name,
            'package' => $package,
            'user'    => $user->loadMissing('accountLevel'),
            'methods' => $methods,
        ]);
    }

    /**
     * Persist a pending upgrade request. The price is always taken from the
     * package row, never from the request payload.
     */
    public function store(Request $request, UpgradePackage $package)
    {
        $user = Auth::user();

        if (!$package->is_active) {
            throw ValidationException::withMessages([
                'package' => 'This upgrade package is no longer available.',
            ]);
        }

        $validated = $request->validate([
            'payment_method_id'     => ['required', 'integer', 'exists:wdmethods,id'],
            'transaction_reference' => ['required', 'string', 'min:4', 'max:191'],
            'proof'                 => ['required', 'file', 'mimes:jpeg,jpg,png,pdf', 'max:4096'],
        ]);

        $method = Wdmethod::where('id', $validated['payment_method_id'])
            ->where('status', 'enabled')
            ->where(function ($query) {
                $query->where('type', 'deposit')->orWhere('type', 'both');
            })
            ->first();

        if (!$method) {
            throw ValidationException::withMessages([
                'payment_method_id' => 'The selected payment method is not available.',
            ]);
        }

        $file = $request->file('proof');

        // Validate both the detected MIME type and the extension, mirroring the
        // existing deposit proof checks.
        $allowedMime = ['image/jpeg', 'image/png', 'application/pdf'];
        if (!in_array($file->getMimeType(), $allowedMime, true)) {
            throw ValidationException::withMessages([
                'proof' => 'Invalid proof file type. Please upload a JPG, PNG or PDF file.',
            ]);
        }

        if (!in_array(strtolower($file->extension()), ['jpg', 'jpeg', 'png', 'pdf'], true)) {
            throw ValidationException::withMessages([
                'proof' => 'Invalid proof file extension.',
            ]);
        }

        $path = $file->store('uploads/upgrade-proofs', 'public');

        try {
            $this->upgrades->createRequest(
                $user,
                $package,
                $method,
                $validated['transaction_reference'],
                $path
            );
        } catch (\Throwable $e) {
            Storage::disk('public')->delete($path);
            throw $e;
        }

        return redirect()->route('user.upgrade.history')
            ->with('success', 'Upgrade request submitted. Your account level will change once an administrator approves your payment.');
    }

    /**
     * Full request history for the signed-in user.
     */
    public function history()
    {
        $user = Auth::user();
        $user->loadMissing('accountLevel');

        $requests = UpgradeRequest::where('user_id', $user->id)
            ->latest('id')
            ->paginate(10);

        $counts = [
            'pending'  => UpgradeRequest::where('user_id', $user->id)->where('status', UpgradeRequest::STATUS_PENDING)->count(),
            'approved' => UpgradeRequest::where('user_id', $user->id)->where('status', UpgradeRequest::STATUS_APPROVED)->count(),
            'rejected' => UpgradeRequest::where('user_id', $user->id)->where('status', UpgradeRequest::STATUS_REJECTED)->count(),
        ];

        return view('user.upgrade.history', [
            'title'    => 'Upgrade History',
            'user'     => $user,
            'requests' => $requests,
            'counts'   => $counts,
        ]);
    }

    /**
     * Stream a proof file to its owner only.
     */
    public function proof(UpgradeRequest $upgradeRequest)
    {
        if ((int) $upgradeRequest->user_id !== (int) Auth::id()) {
            abort(403);
        }

        if (empty($upgradeRequest->proof) || !Storage::disk('public')->exists($upgradeRequest->proof)) {
            abort(404);
        }

        return Storage::disk('public')->response($upgradeRequest->proof);
    }
}
