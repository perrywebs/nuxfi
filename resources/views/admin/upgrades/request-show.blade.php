@extends('layouts.admin-dash')
@section('title', 'Upgrade Request #' . $request->id)
@section('content')

    <x-admin.page-header title="Upgrade Request #{{ $request->id }}" subtitle="Verify the payment details and proof before making a decision.">
        <x-slot name="actions">
            <a href="{{ route('admin.upgrade-requests.index') }}" class="inline-flex items-center gap-1.5 bg-surface-alt text-content hover:bg-surface-alt/80 rounded-lg px-3 py-1.5 text-xs font-medium transition-colors border border-border">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back to requests
            </a>
        </x-slot>
    </x-admin.page-header>

    @if(session('success'))
        <div class="mt-4"><x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert></div>
    @endif
    @if(session('message'))
        <div class="mt-4"><x-admin.alert type="danger" :dismissible="true">{{ session('message') }}</x-admin.alert></div>
    @endif
    @if($errors->any())
        <div class="mt-4"><x-admin.alert type="danger" :dismissible="true">
            <ul class="list-disc list-inside space-y-1">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </x-admin.alert></div>
    @endif

    <div class="mt-6 grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
        <div class="lg:col-span-2 space-y-6">
            {{-- Details --}}
            <x-admin.card>
                <div class="flex items-start justify-between gap-3 mb-4">
                    <h3 class="text-base font-medium text-content">Payment details</h3>
                    <x-admin.badge :type="$request->isApproved() ? 'success' : ($request->isRejected() ? 'danger' : 'warning')">
                        {{ ucfirst($request->status) }}
                    </x-admin.badge>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div>
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Package</p>
                        <p class="mt-1 text-content font-medium">{{ $request->package_name }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Amount</p>
                        <p class="mt-1 text-content font-semibold">{{ $request->currency }}{{ number_format((float) $request->amount, 2) }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Payment method</p>
                        <p class="mt-1 text-content">{{ $request->payment_method_name ?: '—' }}</p>
                    </div>
                    <div>
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Network</p>
                        <p class="mt-1 text-content">{{ $request->payment_network ?: '—' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Destination wallet (snapshot)</p>
                        <p class="mt-1 font-mono text-xs text-content break-all">{{ $request->wallet_address ?: '—' }}</p>
                    </div>
                    <div class="sm:col-span-2">
                        <p class="text-xs font-medium text-content-muted uppercase tracking-wide">Transaction reference / TXID</p>
                        <p class="mt-1 font-mono text-sm text-content break-all">{{ $request->transaction_reference ?: '—' }}</p>
                        @if($request->submitted_at)
                            <p class="text-xs text-content-muted mt-1">Submitted {{ $request->submitted_at->toDayDateTimeString() }}</p>
                        @endif
                    </div>
                </div>
            </x-admin.card>

            {{-- Proof --}}
            <x-admin.card>
                <h3 class="text-base font-medium text-content mb-4">Payment proof</h3>
                @if($request->proof)
                    @if($request->proofIsImage())
                        <a href="{{ route('admin.upgrade-requests.proof', $request->id) }}" target="_blank" class="block">
                            <img src="{{ route('admin.upgrade-requests.proof', $request->id) }}" alt="Payment proof" class="w-full max-h-[520px] object-contain rounded-lg border border-border bg-surface-alt">
                        </a>
                    @else
                        <div class="rounded-lg border border-border bg-surface-alt p-6 text-center">
                            <p class="text-sm text-content-secondary mb-3">This proof is a document and cannot be previewed inline.</p>
                            <a href="{{ route('admin.upgrade-requests.proof', $request->id) }}" target="_blank"
                               class="inline-flex items-center gap-2 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                                Open proof document
                            </a>
                        </div>
                    @endif
                @else
                    <p class="text-sm text-content-muted">No proof was uploaded for this request.</p>
                @endif
            </x-admin.card>

            {{-- Actions --}}
            <x-admin.card>
                <h3 class="text-base font-medium text-content mb-4">Verification actions</h3>

                @if($request->isPending())
                    <div class="rounded-lg bg-warning-light border border-warning/30 p-4 mb-5">
                        <p class="text-sm text-warning font-medium">This request is pending verification.</p>
                        <p class="text-xs text-content-secondary mt-1">
                            Confirm the transaction reference and proof before approving. Approval moves the user to
                            <strong>{{ $request->package_name }}</strong> immediately. This action cannot be undone.
                        </p>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <form action="{{ route('admin.upgrade-requests.approve', $request->id) }}" method="POST"
                                  onsubmit="return confirm('Approve this upgrade and change the user account level?')">
                                @csrf
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors">
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                    Approve &amp; Upgrade User
                                </button>
                            </form>
                        </div>

                        <div x-data="{ open: false }">
                            <button type="button" @click="open = !open"
                                    class="w-full inline-flex items-center justify-center gap-2 border border-danger/40 text-danger hover:bg-danger-light rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors">
                                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" /></svg>
                                Reject Request
                            </button>

                            <form x-show="open" x-cloak x-transition action="{{ route('admin.upgrade-requests.reject', $request->id) }}" method="POST"
                                  class="mt-3 space-y-3" onsubmit="return confirm('Reject this upgrade request? The user level will not change.')">
                                @csrf
                                <textarea name="rejection_reason" rows="3" maxlength="1000"
                                          placeholder="Optional rejection reason (visible to the user)"
                                          class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-danger/30 focus:border-danger">{{ old('rejection_reason') }}</textarea>
                                <button type="submit"
                                        class="w-full inline-flex items-center justify-center gap-2 bg-danger text-content-inverse hover:bg-danger/80 rounded-lg px-4 py-2.5 text-sm font-semibold transition-colors">
                                    Confirm Rejection
                                </button>
                            </form>
                        </div>
                    </div>
                @else
                    <div class="rounded-lg {{ $request->isApproved() ? 'bg-success-light border-success/30' : 'bg-danger-light border-danger/30' }} border p-4">
                        <p class="text-sm font-medium {{ $request->isApproved() ? 'text-success' : 'text-danger' }}">
                            This request was {{ $request->status }}@if($request->approved_at || $request->rejected_at)
                                on {{ optional($request->approved_at ?? $request->rejected_at)->toDayDateTimeString() }}
                            @endif.
                        </p>
                        @if($request->isRejected() && $request->rejection_reason)
                            <p class="text-xs text-content-secondary mt-2"><strong>Reason:</strong> {{ $request->rejection_reason }}</p>
                        @endif
                        @if($request->isApproved())
                            <p class="text-xs text-content-secondary mt-2">
                                The user account level was set to <strong>{{ $request->package_name }}</strong>.
                            </p>
                        @endif
                        <p class="text-xs text-content-muted mt-2">
                            Handled by:
                            {{ $request->approved_by_name ?: $request->rejected_by_name ?: 'Administrator' }}
                        </p>
                    </div>
                @endif
            </x-admin.card>
        </div>

        {{-- User + timeline --}}
        <div class="space-y-6">
            <x-admin.card>
                <h3 class="text-base font-medium text-content mb-4">User</h3>
                @if($request->user)
                    <div class="space-y-3 text-sm">
                        <div>
                            <p class="text-xs text-content-muted">Name</p>
                            <p class="font-medium text-content">{{ $request->user->name }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-content-muted">Email</p>
                            <p class="text-content break-all">{{ $request->user->email }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-content-muted">User ID</p>
                            <p class="text-content">{{ $request->user->id }}</p>
                        </div>
                        <div>
                            <p class="text-xs text-content-muted">Current level</p>
                            <p class="text-content">{{ $request->user->displayAccountLevel() }}</p>
                        </div>
                        <a href="{{ route('viewuser', $request->user->id) }}" class="inline-flex items-center gap-1 text-xs font-medium text-primary hover:underline">
                            View user details
                        </a>
                    </div>
                @else
                    <p class="text-sm text-content-muted">This user no longer exists.</p>
                @endif
            </x-admin.card>

            <x-admin.card>
                <h3 class="text-base font-medium text-content mb-4">Timeline</h3>
                <div class="space-y-4 text-sm">
                    <div class="flex gap-3">
                        <span class="mt-1 w-2 h-2 rounded-full bg-primary shrink-0"></span>
                        <div>
                            <p class="text-content font-medium">Request created</p>
                            <p class="text-xs text-content-muted">{{ $request->created_at ? $request->created_at->toDayDateTimeString() : '—' }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <span class="mt-1 w-2 h-2 rounded-full {{ $request->submitted_at ? 'bg-info' : 'bg-content-muted' }} shrink-0"></span>
                        <div>
                            <p class="text-content font-medium">Payment submitted</p>
                            <p class="text-xs text-content-muted">{{ $request->submitted_at ? $request->submitted_at->toDayDateTimeString() : 'Not yet' }}</p>
                        </div>
                    </div>
                    <div class="flex gap-3">
                        <span class="mt-1 w-2 h-2 rounded-full {{ $request->approved_at ? 'bg-success' : ($request->rejected_at ? 'bg-danger' : 'bg-content-muted') }} shrink-0"></span>
                        <div>
                            <p class="text-content font-medium">Admin decision</p>
                            <p class="text-xs text-content-muted">
                                @if($request->approved_at)
                                    Approved {{ $request->approved_at->toDayDateTimeString() }}
                                @elseif($request->rejected_at)
                                    Rejected {{ $request->rejected_at->toDayDateTimeString() }}
                                @else
                                    Awaiting review
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            </x-admin.card>
        </div>
    </div>

@endsection
