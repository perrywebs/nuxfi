@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-content-primary">Upgrade History</h2>
            <p class="text-sm text-content-secondary mt-1">Every upgrade request you have submitted and its current status</p>
        </div>
        <a href="{{ route('user.upgrade.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-medium transition-colors">
            <x-icon name="arrow-trending-up" class="w-4 h-4" />
            Upgrade Account
        </a>
    </div>

    {{-- Summary --}}
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Current level</p>
            <p class="text-lg font-bold text-content-primary mt-1 truncate">{{ $user->displayAccountLevel() }}</p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Pending</p>
            <p class="text-lg font-bold text-warning mt-1">{{ $counts['pending'] }}</p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Approved</p>
            <p class="text-lg font-bold text-gain mt-1">{{ $counts['approved'] }}</p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Rejected</p>
            <p class="text-lg font-bold text-loss mt-1">{{ $counts['rejected'] }}</p>
        </div>
    </div>

    <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
        @if ($requests->isEmpty())
            <div class="p-10 text-center">
                <x-icon name="document-text" class="w-12 h-12 text-content-tertiary mx-auto mb-3" />
                <p class="text-content-secondary mb-1">You have no upgrade requests yet.</p>
                <p class="text-xs text-content-tertiary mb-4">Choose a package to start your first upgrade.</p>
                <a href="{{ route('user.upgrade.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-medium transition-colors">
                    Browse Upgrades
                </a>
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full text-sm">
                    <thead>
                        <tr class="border-b border-surface-border">
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Request</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Package</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Amount</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Method</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Reference</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Status</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Submitted</th>
                            <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Proof</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        @foreach ($requests as $item)
                            <tr class="hover:bg-surface-overlay/50 transition-colors align-top">
                                <td class="px-5 py-4 text-content-tertiary">#{{ str_pad($item->id, 6, '0', STR_PAD_LEFT) }}</td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-content-primary">{{ $item->package_name }}</p>
                                    @if ($item->isApproved() && $item->approved_at)
                                        <p class="text-xs text-content-tertiary">Approved {{ $item->approved_at->toFormattedDateString() }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 font-medium text-content-primary whitespace-nowrap">{{ $item->currency }}{{ number_format((float) $item->amount, 2) }}</td>
                                <td class="px-5 py-4">
                                    <p class="text-content-primary">{{ $item->payment_method_name ?: '—' }}</p>
                                    @if ($item->payment_network)
                                        <p class="text-xs text-content-tertiary">{{ $item->payment_network }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 max-w-[220px]">
                                    @if ($item->transaction_reference)
                                        <p class="font-mono text-xs text-content-secondary break-all" title="{{ $item->transaction_reference }}">{{ \Illuminate\Support\Str::limit($item->transaction_reference, 24) }}</p>
                                    @else
                                        <span class="text-xs text-content-tertiary">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $item->statusBadgeClass() }}">{{ $item->status }}</span>
                                    @if ($item->isRejected() && $item->rejection_reason)
                                        <p class="text-xs text-loss mt-1 max-w-[220px]">{{ $item->rejection_reason }}</p>
                                    @endif
                                </td>
                                <td class="px-5 py-4 text-content-tertiary text-xs whitespace-nowrap">{{ $item->submitted_at ? $item->submitted_at->toDayDateTimeString() : ($item->created_at ? $item->created_at->toDayDateTimeString() : '—') }}</td>
                                <td class="px-5 py-4">
                                    @if ($item->proof)
                                        <a href="{{ route('user.upgrade.proof', $item->id) }}" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-overlay border border-surface-border text-xs font-medium text-content-secondary hover:text-content-primary transition-colors">
                                            <x-icon name="photo" class="w-3.5 h-3.5" />
                                            View
                                        </a>
                                    @else
                                        <span class="text-xs text-content-tertiary">—</span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            @if ($requests->hasPages())
                <div class="px-5 py-4 border-t border-surface-border">
                    {{ $requests->links() }}
                </div>
            @endif
        @endif
    </div>

@endsection
