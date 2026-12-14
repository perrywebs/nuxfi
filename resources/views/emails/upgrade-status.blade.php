@extends('emails.layouts.master')

@section('preheader')
    @if ($type === 'admin_new')
        New upgrade request from {{ $user->name }}
    @else
        Account upgrade request update
    @endif
@endsection

@section('greeting')Hello {{ $type === 'admin_new' ? 'Admin' : ($user->username ?: $user->name) }},@endsection

@section('content')
    @php
        $amount = $upgradeRequest->currency . number_format((float) $upgradeRequest->amount, 2);
    @endphp

    @if ($type === 'admin_new')
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">New Account Upgrade Request</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            <strong>{{ $user->name }}</strong> submitted a payment request to upgrade to
            <strong>{{ $upgradeRequest->package_name }}</strong>. Please verify the payment proof and reference before approving.
        </p>

        @include('emails.partials.transaction-details', ['details' => [
            ['label' => 'User', 'value' => $user->name . ' (#' . $user->id . ')'],
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Status', 'value' => ucfirst($upgradeRequest->status)],
        ]])

        <p style="margin: 24px 0 0;">
            <a href="{{ route('admin.upgrade-requests.show', $upgradeRequest->id) }}"
               style="display: inline-block; background-color: #059669; color: #FFFFFF; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 15px; font-weight: 600;">
                Review Request
            </a>
        </p>
    @elseif ($type === 'approved')
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Account Upgrade Approved</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Your account has been successfully upgraded to
            <span style="color: #059669; font-weight: 600;">{{ $upgradeRequest->package_name }}</span>.
        </p>

        @include('emails.partials.transaction-details', ['details' => [
            ['label' => 'New Level', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount Paid', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Approved On', 'value' => optional($upgradeRequest->approved_at)->toDayDateTimeString() ?: now()->toDayDateTimeString()],
        ]])

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            Your new account level is active immediately. You can view it from your dashboard at any time.
        </p>

        <p style="margin: 24px 0 0;">
            <a href="{{ route('user.upgrade.index') }}"
               style="display: inline-block; background-color: #059669; color: #FFFFFF; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 15px; font-weight: 600;">
                View My Account Level
            </a>
        </p>
    @elseif ($type === 'rejected')
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Upgrade Request Rejected</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Unfortunately, your upgrade request for <strong>{{ $upgradeRequest->package_name }}</strong> was rejected.
            Your account level has not changed.
        </p>

        @include('emails.partials.transaction-details', ['details' => [
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Reason', 'value' => $upgradeRequest->rejection_reason ?: 'Not provided'],
        ]])

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            If you believe this was a mistake, please contact support with your payment reference.
        </p>
    @else
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Upgrade Request Received</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Thank you. Your payment request to upgrade to <strong>{{ $upgradeRequest->package_name }}</strong> has been received
            and is now <span style="color: #D97706; font-weight: 600;">pending review</span>.
        </p>

        @include('emails.partials.transaction-details', ['details' => [
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Status', 'value' => '<span style="color: #D97706; font-weight: 600;">Pending</span>'],
        ]])

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            Your account level will only change after an administrator verifies your payment.
            We will notify you as soon as a decision is made.
        </p>
    @endif
@endsection

@section('signoff')Thank you for using {{ $settings->site_name ?? config('app.name') }}@endsection
