<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('user.partials.page-header', ['title' => 'Compound Investment', 'subtitle' => $investment->reference], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.danger-alert','data' => []]); ?>
<?php $component->withName('danger-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.success-alert','data' => []]); ?>
<?php $component->withName('success-alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    <div class="grid grid-cols-1 xl:grid-cols-[1.2fr_0.8fr] gap-5">
        <section class="rounded-xl border border-surface-border bg-surface-raised p-4 sm:p-6">
            <div class="flex flex-wrap items-start justify-between gap-3">
                <div>
                    <p class="text-xs uppercase tracking-wide text-content-tertiary">Investment reference</p>
                    <p class="mt-1 font-mono text-sm font-semibold text-content-primary"><?php echo e($investment->reference); ?></p>
                </div>
                <span class="rounded-full px-3 py-1 text-xs font-semibold
                    <?php echo e($investment->statusBadgeType() === 'success' ? 'bg-gain/10 text-gain' : ($investment->statusBadgeType() === 'danger' ? 'bg-loss/10 text-loss' : ($investment->statusBadgeType() === 'info' ? 'bg-info/10 text-info' : 'bg-warning/10 text-warning'))); ?>">
                    <?php echo e($investment->statusLabel()); ?>

                </span>
            </div>

            <?php
                $lastCompletionActivity = $investment->activities->firstWhere('action', 'completed');
                $lastCompletionTransfer = data_get($lastCompletionActivity, 'meta.amount_transferred_this_completion', 0);
            ?>
            <div class="mt-5 grid grid-cols-1 sm:grid-cols-2 gap-x-6">
                <?php $__currentLoopData = [
                    ['Starting Amount', '$' . number_format($investment->starting_amount, 2)],
                    ['Payment', trim(($investment->payment_currency ?: $investment->payment_method) . ($investment->payment_network ? ' / ' . $investment->payment_network : ''))],
                    ['Duration', $investment->durationLabel()],
                    ['Compounding Frequency', ['monthly' => 'Monthly', 'weekly' => 'Weekly', 'daily' => 'Daily'][$investment->recurring_frequency]],
                    [['monthly' => 'Monthly', 'weekly' => 'Weekly', 'daily' => 'Daily'][$investment->duration_unit] . ' Return', number_format($investment->period_return_rate, 2) . '%'],
                    ['Recurring Top-up', '$' . number_format($investment->recurring_topup, 2) . ' / ' . ['monthly' => 'month', 'weekly' => 'week', 'daily' => 'day'][$investment->recurring_frequency]],
                    ['Actual Total Contributions', '$' . number_format($investment->total_contributions, 2)],
                    ['Projected Final Amount', '$' . number_format($investment->projected_final_amount, 2)],
                    ['Projected Interest', '$' . number_format($investment->projected_interest, 2)],
                    ['Total Interest Accumulated', '$' . number_format($investment->total_interest_credited, 2)],
                    ['Total Transferred to Total Profit', '$' . number_format($investment->total_interest_transferred, 2)],
                    ['Amount Transferred at Last Completion', $lastCompletionActivity ? '$' . number_format($lastCompletionTransfer, 2) : '—'],
                    ['Submitted', $investment->created_at->format('M d, Y H:i')],
                    ['Approved', optional($investment->approved_at)->format('M d, Y H:i') ?: '—'],
                    ['Started', optional($investment->activated_at)->format('M d, Y H:i') ?: '—'],
                    ['Completion Date', optional($investment->completed_at)->format('M d, Y H:i') ?: optional($lastCompletionActivity ? $lastCompletionActivity->created_at : null)->format('M d, Y H:i') ?: '—'],
                    ['Completed By', $investment->completed_by_name ?: '—'],
                    ['Total Profit After Completion', $investment->total_profit_after_completion !== null ? '$' . number_format($investment->total_profit_after_completion, 2) : '—'],
                ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="border-b border-surface-border py-3">
                        <p class="text-xs text-content-tertiary"><?php echo e($detail[0]); ?></p>
                        <p class="mt-1 text-sm font-medium text-content-primary"><?php echo e($detail[1]); ?></p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($investment->rejection_reason): ?>
                <div class="mt-4 rounded-lg border border-loss/20 bg-loss/10 p-4">
                    <p class="text-xs font-semibold text-loss">Review note</p>
                    <p class="mt-1 text-sm text-content-secondary"><?php echo e($investment->rejection_reason); ?></p>
                </div>
            <?php endif; ?>
        </section>

        <section class="rounded-xl border border-surface-border bg-surface-raised p-4 sm:p-6">
            <h2 class="text-base font-semibold text-content-primary">Status tracking</h2>
            <div class="mt-4 space-y-4">
                <?php $__currentLoopData = $investment->activities; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $activity): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="relative border-l border-surface-border pl-4 pb-1">
                        <span class="absolute -left-[5px] top-1 h-2.5 w-2.5 rounded-full bg-primary ring-4 ring-surface-raised"></span>
                        <p class="text-sm font-medium text-content-primary"><?php echo e(ucfirst(str_replace('_', ' ', $activity->action))); ?></p>
                        <p class="mt-1 text-xs leading-relaxed text-content-secondary"><?php echo e($activity->description); ?></p>
                        <p class="mt-1 text-[11px] text-content-tertiary">
                            <?php echo e($activity->created_at->format('M d, Y H:i')); ?>

                            <?php if($activity->actor_name): ?> · <?php echo e($activity->actor_name); ?> <?php endif; ?>
                        </p>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php if($investment->activities->isEmpty()): ?>
                    <p class="text-sm text-content-tertiary">No status updates yet.</p>
                <?php endif; ?>
            </div>
        </section>
    </div>

    <?php
        $scheduleDate = optional($investment->next_topup_due_at)->toDateString();
        $scheduledTopup = $scheduleDate
            ? $investment->topups->first(function ($topup) use ($scheduleDate) {
                return $topup->scheduled_for && $topup->scheduled_for->toDateString() === $scheduleDate;
            })
            : null;
        $scheduleStatus = $scheduledTopup && $scheduledTopup->status === 'pending'
            ? 'Awaiting approval'
            : (($scheduledTopup && $scheduledTopup->status === 'rejected')
                ? 'Rejected — resubmission available'
                : (($investment->next_topup_due_at && $investment->next_topup_due_at->isFuture()) ? 'Scheduled' : 'Awaiting top-up'));
    ?>
    <section class="rounded-xl border border-surface-border bg-surface-raised p-4 sm:p-6">
        <div class="flex flex-wrap items-start justify-between gap-3">
            <div>
                <h2 class="text-base font-semibold text-content-primary">Recurring Top-Up Schedule</h2>
                <p class="mt-1 text-xs text-content-tertiary">Approved contributions are added to actual contributions only; illustrative projected interest is not credited automatically.</p>
            </div>
            <span class="rounded-full bg-warning/10 px-3 py-1 text-xs font-semibold text-warning"><?php echo e($scheduleStatus); ?></span>
        </div>
        <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-3">
            <div class="rounded-lg border border-surface-border bg-surface-overlay p-3">
                <p class="text-xs text-content-tertiary">Frequency</p>
                <p class="mt-1 text-sm font-semibold text-content-primary"><?php echo e(\App\Services\CompoundTopUpSchedule::frequencyLabel($investment->recurring_frequency)); ?></p>
            </div>
            <div class="rounded-lg border border-surface-border bg-surface-overlay p-3">
                <p class="text-xs text-content-tertiary">Agreed amount</p>
                <p class="mt-1 text-sm font-semibold text-content-primary">$<?php echo e(number_format($investment->recurring_topup, 2)); ?></p>
            </div>
            <div class="rounded-lg border border-surface-border bg-surface-overlay p-3">
                <p class="text-xs text-content-tertiary">Next payment date</p>
                <p class="mt-1 text-sm font-semibold text-content-primary"><?php echo e(optional($investment->next_topup_due_at)->format('j F Y') ?: '—'); ?></p>
            </div>
        </div>
        <?php if($scheduledTopup && $scheduledTopup->status === 'rejected' && $scheduledTopup->rejection_reason): ?>
            <p class="mt-3 rounded-lg bg-loss/10 p-3 text-sm text-loss">Rejection reason: <?php echo e($scheduledTopup->rejection_reason); ?></p>
        <?php endif; ?>

        <?php if($investment->canReceiveInterest() && $investment->recurring_topup > 0): ?>
            <?php if($scheduledTopup && $scheduledTopup->status === 'pending'): ?>
                <p class="mt-4 rounded-lg bg-warning/10 p-3 text-sm text-content-secondary">Your top-up for this scheduled period is awaiting administrator approval. You cannot submit another until it is reviewed.</p>
            <?php else: ?>
                <form action="<?php echo e(route('compound-investments.topups.store', $investment->id)); ?>" method="POST" enctype="multipart/form-data" class="mt-5 rounded-lg border border-surface-border p-4" id="compound-topup-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="submission_key" value="<?php echo e(\Illuminate\Support\Str::uuid()); ?>">
                    <h3 class="text-sm font-semibold text-content-primary">Make your recurring contribution</h3>
                    <p class="mt-1 text-xs text-content-tertiary">The amount is fixed to the amount agreed in your scenario: $<?php echo e(number_format($investment->recurring_topup, 2)); ?>.</p>
                    <div class="mt-4 grid grid-cols-1 gap-3 sm:grid-cols-2">
                        <label class="block text-xs font-medium text-content-tertiary">Payment method
                            <select name="payment_method" id="topup-payment-method" class="mt-1 w-full rounded-lg border border-surface-border bg-surface-overlay px-3 py-2.5 text-sm text-content-primary">
                                <option value="account_balance">Account Balance — $<?php echo e(number_format($accountBalance, 2)); ?></option>
                                <?php if($paymentMethods->isNotEmpty()): ?>
                                    <option value="manual_deposit">Direct Deposit / Crypto</option>
                                <?php endif; ?>
                            </select>
                        </label>
                        <div id="topup-wallet-balance-note" class="rounded-lg bg-surface-overlay p-3 text-xs text-content-secondary">
                            Account balance is reserved when you submit and automatically refunded if the request is rejected.
                        </div>
                    </div>
                    <?php if($paymentMethods->isNotEmpty()): ?>
                        <div id="topup-direct-fields" class="mt-4 hidden space-y-3">
                            <label class="block text-xs font-medium text-content-tertiary">Direct deposit method
                                <select name="payment_method_id" id="topup-method-id" class="mt-1 w-full rounded-lg border border-surface-border bg-surface-overlay px-3 py-2.5 text-sm text-content-primary">
                                    <?php $__currentLoopData = $paymentMethods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($method->id); ?>" data-wallet="<?php echo e($method->wallet_address); ?>" data-network="<?php echo e($method->network ?? ''); ?>" data-name="<?php echo e($method->name); ?>">
                                            <?php echo e($method->name); ?><?php echo e($method->network ? ' — ' . $method->network : ''); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </label>
                            <div class="rounded-lg bg-surface-overlay p-3">
                                <p class="text-xs text-content-tertiary">Send exactly $<?php echo e(number_format($investment->recurring_topup, 2)); ?> to this address</p>
                                <p id="topup-wallet-address" class="mt-2 break-all font-mono text-xs text-content-primary"></p>
                                <p id="topup-wallet-network" class="mt-1 text-xs text-content-tertiary"></p>
                                <img id="topup-wallet-qr" alt="Selected payment wallet QR code" class="mt-3 hidden h-36 w-36 rounded bg-white p-2">
                            </div>
                            <label class="block text-xs font-medium text-content-tertiary">Transaction reference (optional)
                                <input name="payment_reference" maxlength="191" class="mt-1 w-full rounded-lg border border-surface-border bg-surface-overlay px-3 py-2.5 text-sm text-content-primary">
                            </label>
                            <label class="block text-xs font-medium text-content-tertiary">Payment proof (required for direct deposit)
                                <input type="file" name="proof" id="topup-proof" accept=".jpg,.jpeg,.png,.pdf" class="mt-1 block w-full text-sm text-content-secondary file:mr-3 file:rounded-md file:border-0 file:bg-primary/10 file:px-3 file:py-2 file:text-primary">
                            </label>
                        </div>
                    <?php endif; ?>
                    <button type="submit" class="mt-4 w-full rounded-lg bg-primary px-4 py-3 text-sm font-semibold text-content-inverse hover:bg-primary-dark">Top Up Now — $<?php echo e(number_format($investment->recurring_topup, 2)); ?></button>
                </form>
            <?php endif; ?>
        <?php endif; ?>

        <?php if($investment->topups->isNotEmpty()): ?>
            <div class="mt-5 overflow-x-auto">
                <h3 class="mb-2 text-sm font-semibold text-content-primary">Recurring top-up submissions</h3>
                <table class="w-full min-w-[680px] text-left text-sm">
                    <thead class="bg-surface-overlay text-xs uppercase tracking-wide text-content-tertiary">
                        <tr><th class="px-3 py-2">Submitted</th><th class="px-3 py-2">Scheduled date</th><th class="px-3 py-2">Amount</th><th class="px-3 py-2">Payment</th><th class="px-3 py-2">Status</th><th class="px-3 py-2">Review note</th></tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        <?php $__currentLoopData = $investment->topups; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $topup): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-3 py-3 text-content-secondary"><?php echo e(optional($topup->submitted_at)->format('M d, Y H:i')); ?></td>
                                <td class="px-3 py-3 text-content-secondary"><?php echo e($topup->scheduled_for->format('M d, Y')); ?></td>
                                <td class="px-3 py-3 font-semibold text-content-primary">$<?php echo e(number_format($topup->amount, 2)); ?></td>
                                <td class="px-3 py-3 text-content-secondary"><?php echo e($topup->payment_method); ?><?php if($topup->payment_reference): ?><br><span class="text-xs"><?php echo e($topup->payment_reference); ?></span><?php endif; ?>
                                    <?php if($topup->proof): ?><br><a target="_blank" rel="noopener" class="text-xs text-primary underline" href="<?php echo e(\Illuminate\Support\Facades\Storage::disk('public')->url($topup->proof)); ?>">View proof</a><?php endif; ?>
                                </td>
                                <td class="px-3 py-3"><?php echo e(ucfirst($topup->status)); ?></td>
                                <td class="px-3 py-3 text-xs text-content-secondary"><?php echo e($topup->rejection_reason ?: '—'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php endif; ?>
    </section>

    <section class="overflow-hidden rounded-xl border border-surface-border bg-surface-raised">
        <div class="border-b border-surface-border px-4 py-4 sm:px-6">
            <h2 class="font-semibold text-content-primary">Interest history</h2>
            <p class="mt-1 text-xs text-content-tertiary">Each admin top-up accumulates in this investment record. Total Profit is credited only when the investment is completed.</p>
        </div>
        <?php if($investment->credits->isNotEmpty()): ?>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="bg-surface-overlay text-xs uppercase tracking-wide text-content-tertiary">
                        <tr><th class="px-4 py-3 font-medium">Date</th><th class="px-4 py-3 font-medium">Reference</th><th class="px-4 py-3 font-medium">Description</th><th class="px-4 py-3 text-right font-medium">Amount</th><th class="px-4 py-3 text-right font-medium">Accumulated Interest</th><th class="px-4 py-3 font-medium">Credited By</th></tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        <?php $__currentLoopData = $investment->credits; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $credit): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-4 py-3 text-content-secondary"><?php echo e(optional($credit->credited_at)->format('M d, Y H:i')); ?></td>
                                <td class="px-4 py-3 font-mono text-xs text-content-primary"><?php echo e($investment->reference); ?></td>
                                <td class="px-4 py-3 text-content-secondary"><?php echo e($credit->note ?: 'Compound interest credit'); ?></td>
                                <td class="px-4 py-3 text-right font-semibold text-gain">+$<?php echo e(number_format($credit->amount, 2)); ?></td>
                                <td class="px-4 py-3 text-right text-content-primary">$<?php echo e(number_format($credit->new_investment_interest, 2)); ?></td>
                                <td class="px-4 py-3 text-content-secondary"><?php echo e($credit->credited_by_name ?: 'Administrator'); ?></td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
        <?php else: ?>
            <p class="px-5 py-8 text-center text-sm text-content-tertiary">No top-ups have been added to this investment.</p>
        <?php endif; ?>
    </section>

    <a href="<?php echo e(route('compound-investments.index')); ?>" class="inline-flex text-sm font-medium text-primary hover:underline">← Back to Compound Investments</a>
    <script>
        (function () {
            const payment = document.getElementById('topup-payment-method');
            const fields = document.getElementById('topup-direct-fields');
            const method = document.getElementById('topup-method-id');
            const proof = document.getElementById('topup-proof');
            const address = document.getElementById('topup-wallet-address');
            const network = document.getElementById('topup-wallet-network');
            const qr = document.getElementById('topup-wallet-qr');
            if (!payment || !fields) return;
            function updateMethod() {
                const direct = payment.value === 'manual_deposit';
                fields.classList.toggle('hidden', !direct);
                if (proof) proof.required = direct;
                if (method) {
                    const option = method.selectedOptions[0];
                    const wallet = option ? (option.dataset.wallet || '') : '';
                    address.textContent = wallet;
                    network.textContent = option && option.dataset.network ? 'Network: ' + option.dataset.network : '';
                    if (qr) {
                        qr.classList.toggle('hidden', !wallet);
                        qr.src = wallet ? 'https://api.qrserver.com/v1/create-qr-code/?size=220x220&data=' + encodeURIComponent(wallet) : '';
                    }
                }
            }
            payment.addEventListener('change', updateMethod);
            if (method) method.addEventListener('change', updateMethod);
            updateMethod();
        })();
    </script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufix\resources\views/user/compound-investments/show.blade.php ENDPATH**/ ?>