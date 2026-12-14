<?php $__env->startSection('preheader'); ?>
    <?php if($type === 'admin_new'): ?>
        New upgrade request from <?php echo e($user->name); ?>

    <?php else: ?>
        Account upgrade request update
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('greeting'); ?>Hello <?php echo e($type === 'admin_new' ? 'Admin' : ($user->username ?: $user->name)); ?>,<?php $__env->stopSection(); ?>

<?php $__env->startSection('content'); ?>
    <?php
        $amount = $upgradeRequest->currency . number_format((float) $upgradeRequest->amount, 2);
    ?>

    <?php if($type === 'admin_new'): ?>
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">New Account Upgrade Request</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            <strong><?php echo e($user->name); ?></strong> submitted a payment request to upgrade to
            <strong><?php echo e($upgradeRequest->package_name); ?></strong>. Please verify the payment proof and reference before approving.
        </p>

        <?php echo $__env->make('emails.partials.transaction-details', ['details' => [
            ['label' => 'User', 'value' => $user->name . ' (#' . $user->id . ')'],
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Status', 'value' => ucfirst($upgradeRequest->status)],
        ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <p style="margin: 24px 0 0;">
            <a href="<?php echo e(route('admin.upgrade-requests.show', $upgradeRequest->id)); ?>"
               style="display: inline-block; background-color: #059669; color: #FFFFFF; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 15px; font-weight: 600;">
                Review Request
            </a>
        </p>
    <?php elseif($type === 'approved'): ?>
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Account Upgrade Approved</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Your account has been successfully upgraded to
            <span style="color: #059669; font-weight: 600;"><?php echo e($upgradeRequest->package_name); ?></span>.
        </p>

        <?php echo $__env->make('emails.partials.transaction-details', ['details' => [
            ['label' => 'New Level', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount Paid', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Approved On', 'value' => optional($upgradeRequest->approved_at)->toDayDateTimeString() ?: now()->toDayDateTimeString()],
        ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            Your new account level is active immediately. You can view it from your dashboard at any time.
        </p>

        <p style="margin: 24px 0 0;">
            <a href="<?php echo e(route('user.upgrade.index')); ?>"
               style="display: inline-block; background-color: #059669; color: #FFFFFF; text-decoration: none; padding: 12px 24px; border-radius: 6px; font-size: 15px; font-weight: 600;">
                View My Account Level
            </a>
        </p>
    <?php elseif($type === 'rejected'): ?>
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Upgrade Request Rejected</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Unfortunately, your upgrade request for <strong><?php echo e($upgradeRequest->package_name); ?></strong> was rejected.
            Your account level has not changed.
        </p>

        <?php echo $__env->make('emails.partials.transaction-details', ['details' => [
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Reason', 'value' => $upgradeRequest->rejection_reason ?: 'Not provided'],
        ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            If you believe this was a mistake, please contact support with your payment reference.
        </p>
    <?php else: ?>
        <h2 style="margin: 0 0 16px; font-size: 20px; font-weight: 700; color: #111827;">Upgrade Request Received</h2>

        <p style="margin: 0 0 16px; font-size: 15px; line-height: 1.6; color: #374151;">
            Thank you. Your payment request to upgrade to <strong><?php echo e($upgradeRequest->package_name); ?></strong> has been received
            and is now <span style="color: #D97706; font-weight: 600;">pending review</span>.
        </p>

        <?php echo $__env->make('emails.partials.transaction-details', ['details' => [
            ['label' => 'Package', 'value' => $upgradeRequest->package_name],
            ['label' => 'Amount', 'value' => $amount],
            ['label' => 'Payment Method', 'value' => $upgradeRequest->methodLabel()],
            ['label' => 'Reference', 'value' => $upgradeRequest->transaction_reference ?: '—'],
            ['label' => 'Status', 'value' => '<span style="color: #D97706; font-weight: 600;">Pending</span>'],
        ]], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

        <p style="margin: 16px 0 0; font-size: 15px; line-height: 1.6; color: #374151;">
            Your account level will only change after an administrator verifies your payment.
            We will notify you as soon as a decision is made.
        </p>
    <?php endif; ?>
<?php $__env->stopSection(); ?>

<?php $__env->startSection('signoff'); ?>Thank you for using <?php echo e($settings->site_name ?? config('app.name')); ?><?php $__env->stopSection(); ?>

<?php echo $__env->make('emails.layouts.master', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufixV1.0\resources\views/emails/upgrade-status.blade.php ENDPATH**/ ?>