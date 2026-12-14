<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UpgradePackage;
use App\Models\UpgradeRequest;
use App\Services\UpgradeService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class UpgradeRequestController extends Controller
{
    public function __construct(private UpgradeService $upgrades)
    {
    }

    /**
     * Review queue with search and status/package filters.
     */
    public function index(Request $request)
    {
        $query = UpgradeRequest::with(['user', 'upgradePackage'])->latest('id');

        if ($request->filled('q')) {
            $q = trim($request->input('q'));
            $query->where(function ($sub) use ($q) {
                $sub->where('package_name', 'like', "%{$q}%")
                    ->orWhere('transaction_reference', 'like', "%{$q}%")
                    ->orWhereHas('user', function ($userQuery) use ($q) {
                        $userQuery->where('name', 'like', "%{$q}%")
                            ->orWhere('email', 'like', "%{$q}%")
                            ->orWhere('username', 'like', "%{$q}%");
                    });
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        if ($request->filled('package_id')) {
            $query->where('upgrade_package_id', $request->input('package_id'));
        }

        $requests = $query->paginate(20)->withQueryString();

        $packages = UpgradePackage::ordered()->get();

        $counts = [
            'pending'  => UpgradeRequest::where('status', UpgradeRequest::STATUS_PENDING)->count(),
            'approved' => UpgradeRequest::where('status', UpgradeRequest::STATUS_APPROVED)->count(),
            'rejected' => UpgradeRequest::where('status', UpgradeRequest::STATUS_REJECTED)->count(),
        ];

        return view('admin.upgrades.requests', [
            'title'    => 'Upgrade Requests',
            'requests' => $requests,
            'packages' => $packages,
            'counts'   => $counts,
        ]);
    }

    public function show(UpgradeRequest $upgradeRequest)
    {
        $upgradeRequest->loadMissing(['user', 'upgradePackage', 'approver', 'rejecter']);

        return view('admin.upgrades.request-show', [
            'title'   => 'Upgrade Request #' . $upgradeRequest->id,
            'request' => $upgradeRequest,
        ]);
    }

    public function approve(UpgradeRequest $upgradeRequest)
    {
        try {
            $this->upgrades->approve($upgradeRequest, Auth::guard('admin')->user());
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->with('message', $e->getMessage());
        }

        return redirect()->route('admin.upgrade-requests.show', $upgradeRequest->id)
            ->with('success', 'Upgrade approved. The user has been moved to ' . $upgradeRequest->package_name . '.');
    }

    public function reject(Request $request, UpgradeRequest $upgradeRequest)
    {
        $validated = $request->validate([
            'rejection_reason' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $this->upgrades->reject($upgradeRequest, Auth::guard('admin')->user(), $validated['rejection_reason'] ?? null);
        } catch (ValidationException $e) {
            return redirect()->back()->withErrors($e->errors())->with('message', $e->getMessage());
        }

        return redirect()->route('admin.upgrade-requests.show', $upgradeRequest->id)
            ->with('success', 'Upgrade request rejected. The user account level was not changed.');
    }

    /**
     * Stream the submitted proof to an authenticated administrator.
     */
    public function proof(UpgradeRequest $upgradeRequest)
    {
        if (empty($upgradeRequest->proof) || !Storage::disk('public')->exists($upgradeRequest->proof)) {
            abort(404);
        }

        return Storage::disk('public')->response($upgradeRequest->proof);
    }
}
