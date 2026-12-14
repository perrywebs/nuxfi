@extends('layouts.admin-dash')
@section('title', $title)
@section('content')
    <x-admin.page-header title="User Recurring Top-Ups" subtitle="Review recurring contributions submitted by compound investment users">
        <x-slot name="actions">
            <a href="{{ route('admin.compound-investments.index') }}" class="rounded-lg border border-border px-3 py-2 text-sm text-content-secondary">Back to investments</a>
            <span class="rounded-full bg-warning/10 px-3 py-1.5 text-xs font-medium text-warning">{{ $pendingCount }} pending</span>
        </x-slot>
    </x-admin.page-header>

    @if (session('success'))<x-admin.alert type="success" :dismissible="true">{{ session('success') }}</x-admin.alert>@endif
    @if (session('error'))<x-admin.alert type="danger" :dismissible="true">{{ session('error') }}</x-admin.alert>@endif
    @if ($errors->any())
        <x-admin.alert type="danger" :dismissible="true"><ul class="list-disc pl-5">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></x-admin.alert>
    @endif

    <x-admin.card class="mt-5">
        <form method="GET" action="{{ route('admin.compound-investments.topups') }}" class="mb-4 flex flex-wrap items-end gap-3">
            <label class="text-xs font-medium text-content-secondary">Approval status
                <select name="status" class="mt-1 rounded-lg border border-border bg-surface-card px-3 py-2 text-sm text-content">
                    <option value="">All statuses</option>
                    @foreach (['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected'] as $key => $label)
                        <option value="{{ $key }}" {{ request('status') === $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="rounded-lg bg-primary px-4 py-2 text-sm font-medium text-primary-foreground">Filter</button>
            <a href="{{ route('admin.compound-investments.topups') }}" class="rounded-lg border border-border px-4 py-2 text-sm text-content-secondary">Clear</a>
        </form>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[1120px] text-left">
                <thead><tr class="border-b border-border text-xs uppercase tracking-wide text-content-muted">
                    <th class="px-3 py-3">User</th><th class="px-3 py-3">Investment reference</th><th class="px-3 py-3">Amount / frequency</th><th class="px-3 py-3">Payment / proof</th><th class="px-3 py-3">Submitted</th><th class="px-3 py-3">Status</th><th class="px-3 py-3">Review</th>
                </tr></thead>
                <tbody class="divide-y divide-border">
                    @forelse ($topups as $topup)
                        <tr class="align-top">
                            <td class="px-3 py-3 text-sm text-content">{{ optional($topup->customer)->name ?? 'Deleted user' }}<p class="text-xs text-content-muted">{{ optional($topup->customer)->email }}</p></td>
                            <td class="px-3 py-3">
                                @if ($topup->investment)
                                    <a class="font-mono text-xs text-primary hover:underline" href="{{ route('admin.compound-investments.show', $topup->investment_id) }}">{{ $topup->investment->reference }}</a>
                                    <p class="mt-1 text-xs text-content-muted">Scheduled {{ $topup->scheduled_for->format('M d, Y') }} · Attempt {{ $topup->attempt_number }}</p>
                                @else
                                    <span class="text-xs text-content-muted">Investment unavailable</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 text-sm font-semibold text-content">${{ number_format($topup->amount, 2) }}<p class="text-xs font-normal text-content-muted">{{ \App\Services\CompoundTopUpSchedule::frequencyLabel($topup->frequency) }}</p></td>
                            <td class="px-3 py-3 text-xs text-content-secondary">
                                {{ $topup->payment_method }}
                                @if ($topup->payment_network)<p>{{ $topup->payment_network }}</p>@endif
                                @if ($topup->payment_reference)<p class="break-all">Ref: {{ $topup->payment_reference }}</p>@endif
                                @if ($topup->proof)<a class="mt-1 inline-block text-primary underline" href="{{ \Illuminate\Support\Facades\Storage::disk('public')->url($topup->proof) }}" target="_blank" rel="noopener">View payment proof</a>@endif
                            </td>
                            <td class="px-3 py-3 text-xs text-content-secondary">{{ optional($topup->submitted_at)->format('M d, Y H:i') }}</td>
                            <td class="px-3 py-3 text-sm">
                                <x-admin.badge type="{{ $topup->status === 'approved' ? 'success' : ($topup->status === 'rejected' ? 'danger' : 'warning') }}">{{ ucfirst($topup->status) }}</x-admin.badge>
                                @if ($topup->rejection_reason)<p class="mt-1 max-w-[180px] text-xs text-content-muted">{{ $topup->rejection_reason }}</p>@endif
                            </td>
                            <td class="px-3 py-3">
                                @if ($topup->status === 'pending')
                                    <form method="POST" action="{{ route('admin.compound-investments.topups.approve', $topup->id) }}" class="mb-2">@csrf
                                        <button class="w-full rounded-lg bg-success px-3 py-2 text-xs font-semibold text-white">Approve</button>
                                    </form>
                                    <form method="POST" action="{{ route('admin.compound-investments.topups.reject', $topup->id) }}" class="space-y-2">@csrf
                                        <textarea name="reason" required maxlength="1000" rows="2" placeholder="Rejection reason" class="w-full rounded-lg border border-border bg-surface-card p-2 text-xs text-content">{{ old('reason') }}</textarea>
                                        <button class="w-full rounded-lg border border-danger/40 px-3 py-2 text-xs font-semibold text-danger">Reject</button>
                                    </form>
                                @else
                                    <span class="text-xs text-content-muted">{{ $topup->reviewed_by_name ?: 'Reviewed' }}<br>{{ optional($topup->reviewed_at)->format('M d, Y H:i') }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="px-3 py-12 text-center text-sm text-content-muted">No recurring top-up submissions found.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $topups->withQueryString()->links() }}</div>
    </x-admin.card>
@endsection
