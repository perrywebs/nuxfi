@extends('layouts.admin-dash')
@section('title', 'Upgrade Requests')
@section('content')

    <x-admin.page-header title="Account Upgrade Requests" subtitle="Verify user payments and approve or reject account level upgrades.">
        <x-slot name="actions">
            <a href="{{ route('admin.upgrade-packages.index') }}" class="inline-flex items-center gap-1.5 bg-surface-card border border-border text-content hover:bg-surface-alt rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                Manage Packages
            </a>
        </x-slot>
    </x-admin.page-header>

    @if(session('success'))
        <div class="mt-4"><x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert></div>
    @endif
    @if(session('message'))
        <div class="mt-4"><x-admin.alert type="danger" :dismissible="true">{{ session('message') }}</x-admin.alert></div>
    @endif

    {{-- Counts --}}
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Pending</p>
            <p class="text-2xl font-bold text-warning mt-1">{{ $counts['pending'] }}</p>
        </div>
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Approved</p>
            <p class="text-2xl font-bold text-success mt-1">{{ $counts['approved'] }}</p>
        </div>
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Rejected</p>
            <p class="text-2xl font-bold text-danger mt-1">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    {{-- Filters --}}
    <div class="mt-6 rounded-xl bg-surface-card border border-border p-4">
        <form method="GET" action="{{ route('admin.upgrade-requests.index') }}" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-5">
                <label class="block text-xs font-medium text-content-muted mb-1">Search</label>
                <input type="text" name="q" value="{{ request('q') }}" placeholder="User, email, package or reference"
                       class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-content-muted mb-1">Status</label>
                <select name="status" class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    <option value="">All statuses</option>
                    @foreach(['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $value => $label)
                        <option value="{{ $value }}" {{ request('status') === $value ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-content-muted mb-1">Package</label>
                <select name="package_id" class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    <option value="">All packages</option>
                    @foreach($packages as $package)
                        <option value="{{ $package->id }}" {{ (string) request('package_id') === (string) $package->id ? 'selected' : '' }}>{{ $package->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="lg:col-span-1 flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                    Filter
                </button>
            </div>
        </form>
        @if(request()->hasAny(['q', 'status', 'package_id']))
            <div class="mt-3">
                <a href="{{ route('admin.upgrade-requests.index') }}" class="text-xs font-medium text-content-secondary hover:text-content transition-colors">Clear filters</a>
            </div>
        @endif
    </div>

    <div class="mt-6">
        <x-admin.table-card title="Requests">
            <div class="overflow-x-auto">
                <table class="w-full text-sm text-left">
                    <thead>
                        <tr class="bg-surface-alt text-content-muted text-xs uppercase tracking-wide">
                            <th class="px-5 py-3 font-medium">#</th>
                            <th class="px-5 py-3 font-medium">User</th>
                            <th class="px-5 py-3 font-medium">Package</th>
                            <th class="px-5 py-3 font-medium">Amount</th>
                            <th class="px-5 py-3 font-medium">Method / Network</th>
                            <th class="px-5 py-3 font-medium">Reference</th>
                            <th class="px-5 py-3 font-medium">Status</th>
                            <th class="px-5 py-3 font-medium">Submitted</th>
                            <th class="px-5 py-3 font-medium">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-border">
                        @forelse($requests as $requestItem)
                            <tr class="hover:bg-surface-alt/50 transition-colors align-top">
                                <td class="px-5 py-3 text-content">#{{ $requestItem->id }}</td>
                                <td class="px-5 py-3">
                                    @if($requestItem->user)
                                        <p class="text-content font-medium">{{ $requestItem->user->name }}</p>
                                        <p class="text-xs text-content-muted">{{ $requestItem->user->email }}</p>
                                        <p class="text-xs text-content-muted">ID: {{ $requestItem->user->id }}</p>
                                    @else
                                        <span class="text-content-muted">Deleted user</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-content">{{ $requestItem->package_name }}</td>
                                <td class="px-5 py-3 text-content font-medium whitespace-nowrap">{{ $requestItem->currency }}{{ number_format((float) $requestItem->amount, 2) }}</td>
                                <td class="px-5 py-3">
                                    <p class="text-content">{{ $requestItem->payment_method_name ?: '—' }}</p>
                                    @if($requestItem->payment_network)
                                        <p class="text-xs text-content-muted">{{ $requestItem->payment_network }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-3 max-w-[200px]">
                                    @if($requestItem->transaction_reference)
                                        <p class="font-mono text-xs text-content-secondary break-all" title="{{ $requestItem->transaction_reference }}">{{ \Illuminate\Support\Str::limit($requestItem->transaction_reference, 22) }}</p>
                                    @else
                                        <span class="text-xs text-content-muted">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3">
                                    <x-admin.badge :type="$requestItem->isApproved() ? 'success' : ($requestItem->isRejected() ? 'danger' : 'warning')">
                                        {{ ucfirst($requestItem->status) }}
                                    </x-admin.badge>
                                </td>
                                <td class="px-5 py-3 text-content-secondary text-xs whitespace-nowrap">{{ $requestItem->submitted_at ? $requestItem->submitted_at->toDayDateTimeString() : ($requestItem->created_at ? $requestItem->created_at->toDayDateTimeString() : '—') }}</td>
                                <td class="px-5 py-3">
                                    <a href="{{ route('admin.upgrade-requests.show', $requestItem->id) }}" class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-primary-hover transition-colors">View</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-content-muted">No upgrade requests found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($requests->hasPages())
                <div class="px-5 py-4 border-t border-border">
                    {{ $requests->links() }}
                </div>
            @endif
        </x-admin.table-card>
    </div>

@endsection
