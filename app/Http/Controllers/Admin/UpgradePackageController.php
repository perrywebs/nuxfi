<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UpgradePackage;
use Illuminate\Http\Request;

class UpgradePackageController extends Controller
{
    /**
     * List every package with usage counters.
     */
    public function index()
    {
        $packages = UpgradePackage::withCount([
            'requests',
            'requests as pending_requests_count' => function ($query) {
                $query->where('status', 'pending');
            },
            'requests as approved_requests_count' => function ($query) {
                $query->where('status', 'approved');
            },
            'users',
        ])->ordered()->get();

        return view('admin.upgrades.packages', [
            'title'    => 'Upgrade Packages',
            'packages' => $packages,
        ]);
    }

    public function create()
    {
        return view('admin.upgrades.package-form', [
            'title'   => 'New Upgrade Package',
            'package' => new UpgradePackage([
                'currency'   => 'USD',
                'is_active'  => true,
                'sort_order' => 0,
            ]),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $this->validatePackage($request);

        UpgradePackage::create($validated);

        return redirect()->route('admin.upgrade-packages.index')
            ->with('success', 'Upgrade package created successfully.');
    }

    public function edit(UpgradePackage $package)
    {
        return view('admin.upgrades.package-form', [
            'title'   => 'Edit Upgrade Package',
            'package' => $package,
        ]);
    }

    public function update(Request $request, UpgradePackage $package)
    {
        $validated = $this->validatePackage($request, $package);

        $package->update($validated);

        return redirect()->route('admin.upgrade-packages.index')
            ->with('success', 'Upgrade package updated successfully.');
    }

    public function toggle(UpgradePackage $package)
    {
        $package->update(['is_active' => !$package->is_active]);

        return redirect()->back()->with('success', 'Package ' . ($package->is_active ? 'activated' : 'deactivated') . '.');
    }

    /**
     * Packages that have already been requested are archived instead of being
     * deleted so historical requests keep their relationship.
     */
    public function destroy(UpgradePackage $package)
    {
        if ($package->requests()->exists()) {
            return redirect()->back()->with('message', 'This package has upgrade requests and cannot be deleted. Deactivate it instead.');
        }

        $package->delete();

        return redirect()->route('admin.upgrade-packages.index')
            ->with('success', 'Upgrade package deleted.');
    }

    private function validatePackage(Request $request, ?UpgradePackage $package = null): array
    {
        $validated = $request->validate([
            'name'        => ['required', 'string', 'max:191', 'unique:upgrade_packages,name' . ($package ? ',' . $package->id : '')],
            'description' => ['nullable', 'string', 'max:5000'],
            'price'       => ['required', 'numeric', 'min:0', 'max:9999999999999'],
            'currency'    => ['required', 'string', 'max:12'],
            'sort_order'  => ['nullable', 'integer', 'min:0', 'max:65535'],
        ]);

        $validated['is_active']  = $request->boolean('is_active');
        $validated['sort_order'] = $validated['sort_order'] ?? 0;

        return $validated;
    }
}
