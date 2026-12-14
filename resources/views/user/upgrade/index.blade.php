@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    @include('user.partials.page-header', [
        'title' => 'Upgrade Account',
        'subtitle' => 'Move to a higher account level and unlock more of the platform',
    ])

    {{-- Current level --}}
    <div class="rounded-xl bg-surface-raised border border-surface-border p-6 mb-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-5">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 rounded-xl bg-primary/10 text-primary flex items-center justify-center shrink-0">
                    <x-icon name="gem" class="w-7 h-7" />
                </div>
                <div>
                    <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Current account level</p>
                    <h3 class="text-xl font-bold text-content-primary mt-1">{{ $user->displayAccountLevel() }}</h3>
                    @if ($user->accountLevel && $user->accountLevel->description)
                        <p class="text-sm text-content-secondary mt-1 max-w-xl">{{ $user->accountLevel->description }}</p>
                    @else
                        <p class="text-sm text-content-secondary mt-1">You can upgrade to a higher level below.</p>
                    @endif
                </div>
            </div>
            <a href="{{ route('user.upgrade.history') }}"
               class="inline-flex items-center justify-center gap-2 px-4 py-2 rounded-lg bg-surface-overlay border border-surface-border text-sm font-medium text-content-secondary hover:text-content-primary transition-colors shrink-0">
                <x-icon name="clock" class="w-4 h-4" />
                Request History
            </a>
        </div>
    </div>

    {{-- Packages --}}
    <div class="flex items-center justify-between mb-3">
        <h3 class="text-base font-semibold text-content-primary">Available Upgrades</h3>
        <span class="text-xs text-content-tertiary">{{ $packages->count() }} {{ \Illuminate\Support\Str::plural('package', $packages->count()) }}</span>
    </div>

    @if ($packages->isEmpty())
        <div class="rounded-xl bg-surface-raised border border-surface-border p-10 text-center">
            <x-icon name="gem" class="w-12 h-12 text-content-tertiary mx-auto mb-3" />
            <p class="text-content-secondary">No upgrade packages are available right now.</p>
            <p class="text-xs text-content-tertiary mt-1">Please check back later or contact support.</p>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
            @foreach ($packages as $package)
                @php $pending = in_array((int) $package->id, $pendingPackageIds, true); @endphp
                <div class="rounded-xl bg-surface-raised border border-surface-border p-5 flex flex-col">
                    <div class="flex items-start justify-between gap-3">
                        <div class="w-10 h-10 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                            <x-icon name="trophy" class="w-5 h-5" />
                        </div>
                        @if ($pending)
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-warning/10 text-warning">Pending review</span>
                        @else
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-gain/10 text-gain">Available</span>
                        @endif
                    </div>

                    <h4 class="text-lg font-semibold text-content-primary mt-4">{{ $package->name }}</h4>
                    <p class="text-2xl font-bold text-primary mt-1">
                        {{ $package->currency }}{{ number_format((float) $package->price, 2) }}
                    </p>
                    <p class="text-sm text-content-secondary mt-3 flex-1 whitespace-pre-line">{{ $package->description ?: 'Upgrade your account to this level.' }}</p>

                    <div class="mt-5">
                        @if ($pending)
                            <button type="button" disabled
                                    class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-surface-overlay border border-surface-border text-sm font-semibold text-content-tertiary cursor-not-allowed">
                                <x-icon name="clock" class="w-4 h-4" />
                                Awaiting approval
                            </button>
                        @else
                            <a href="{{ route('user.upgrade.purchase', $package->id) }}"
                               class="w-full inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                                <x-icon name="arrow-trending-up" class="w-4 h-4" />
                                Upgrade to {{ $package->name }}
                            </a>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>
    @endif

    {{-- Recent requests --}}
    <div class="mt-8">
        <div class="flex items-center justify-between mb-3">
            <h3 class="text-base font-semibold text-content-primary">Recent Requests</h3>
            <a href="{{ route('user.upgrade.history') }}" class="text-sm font-medium text-primary hover:underline">View all</a>
        </div>

        <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
            @if ($recentRequests->isEmpty())
                <div class="p-8 text-center text-sm text-content-tertiary">You have not requested an upgrade yet.</div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-sm">
                        <thead>
                            <tr class="border-b border-surface-border">
                                <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Package</th>
                                <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Amount</th>
                                <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Status</th>
                                <th class="px-5 py-3 text-left text-xs font-medium text-content-tertiary uppercase tracking-wider">Submitted</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-border">
                            @foreach ($recentRequests as $item)
                                <tr class="hover:bg-surface-overlay/50 transition-colors">
                                    <td class="px-5 py-4 font-medium text-content-primary">{{ $item->package_name }}</td>
                                    <td class="px-5 py-4 text-content-primary whitespace-nowrap">{{ $item->currency }}{{ number_format((float) $item->amount, 2) }}</td>
                                    <td class="px-5 py-4">
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize {{ $item->statusBadgeClass() }}">{{ $item->status }}</span>
                                        @if ($item->isRejected() && $item->rejection_reason)
                                            <p class="text-xs text-loss mt-1 max-w-[220px]">{{ \Illuminate\Support\Str::limit($item->rejection_reason, 80) }}</p>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-content-tertiary text-xs whitespace-nowrap">{{ $item->submitted_at ? $item->submitted_at->toDayDateTimeString() : ($item->created_at ? $item->created_at->toDayDateTimeString() : '—') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>

@endsection
