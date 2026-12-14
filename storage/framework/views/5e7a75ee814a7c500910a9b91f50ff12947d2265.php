<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>
    <?php echo $__env->make('user.partials.page-header', ['title' => 'Compound Investments', 'subtitle' => 'Track requests, active investments, and every credited interest amount'], \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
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

    <?php if($recurringInvestments->isNotEmpty()): ?>
        <section aria-labelledby="recurring-topups-heading" class="space-y-4">
            <div>
                <h2 id="recurring-topups-heading" class="text-lg font-semibold text-content-primary">Recurring Top-Ups</h2>
                <p class="mt-1 text-sm text-content-tertiary">Your agreed contribution amounts and next scheduled payment dates.</p>
            </div>

            <div class="grid grid-cols-1 gap-4 lg:grid-cols-2">
                <?php $__currentLoopData = $recurringInvestments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $investment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $scheduleDate = optional($investment->next_topup_due_at)->toDateString();
                        $scheduledTopup = $scheduleDate
                            ? $investment->topups->first(function ($topup) use ($scheduleDate) {
                                return $topup->scheduled_for
                                    && $topup->scheduled_for->toDateString() === $scheduleDate;
                            })
                            : null;
                        $latestApprovedTopup = $investment->topups->firstWhere('status', 'approved');
                        $topupIsPending = $scheduledTopup && $scheduledTopup->status === 'pending';
                        $topupWasRejected = $scheduledTopup && $scheduledTopup->status === 'rejected';
                        $investmentCanTopUp = $investment->canReceiveInterest();
                        $statusLabel = $topupIsPending
                            ? 'Pending Approval'
                            : ($topupWasRejected
                                ? 'Rejected — resubmission available'
                                : (!$investmentCanTopUp
                                    ? 'Investment ended'
                                    : (($investment->next_topup_due_at && $investment->next_topup_due_at->lte(today()))
                                        ? 'Due'
                                        : 'Upcoming')));
                        $statusClass = $topupIsPending
                            ? 'bg-warning/10 text-warning'
                            : ($topupWasRejected
                                ? 'bg-loss/10 text-loss'
                                : (!$investmentCanTopUp
                                    ? 'bg-surface-overlay text-content-tertiary'
                                    : (($investment->next_topup_due_at && $investment->next_topup_due_at->lte(today()))
                                        ? 'bg-primary/10 text-primary'
                                        : 'bg-info/10 text-info')));
                    ?>

                    <article class="relative overflow-hidden rounded-2xl border border-surface-border bg-surface-raised shadow-lg shadow-black/10">
                        <div class="absolute inset-x-0 top-0 h-1 bg-gradient-to-r from-primary via-primary-light to-info"></div>
                        <div class="space-y-5 p-4 pt-5 sm:p-5 sm:pt-6">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <p class="text-[11px] font-semibold uppercase tracking-[0.14em] text-content-tertiary">Compound investment</p>
                                    <a href="<?php echo e(route('compound-investments.show', $investment->id)); ?>"
                                        class="mt-1 block truncate font-mono text-sm font-semibold text-content-primary hover:text-primary">
                                        <?php echo e($investment->reference); ?>

                                    </a>
                                </div>
                                <span class="inline-flex shrink-0 items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-semibold <?php echo e($statusClass); ?>">
                                    <?php if($topupIsPending): ?>
                                        <span class="h-1.5 w-1.5 rounded-full bg-warning"></span>
                                    <?php elseif($topupWasRejected): ?>
                                        <span class="h-1.5 w-1.5 rounded-full bg-loss"></span>
                                    <?php elseif($statusLabel === 'Due'): ?>
                                        <span class="h-1.5 w-1.5 rounded-full bg-primary"></span>
                                    <?php endif; ?>
                                    <?php echo e($statusLabel); ?>

                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-3">
                                <div class="rounded-xl border border-surface-border bg-surface-overlay/70 p-3">
                                    <p class="text-[11px] text-content-tertiary">Initial investment</p>
                                    <p class="mt-1 text-sm font-semibold text-content-primary">$<?php echo e(number_format($investment->starting_amount, 2)); ?></p>
                                </div>
                                <div class="rounded-xl border border-primary/20 bg-primary/5 p-3">
                                    <p class="text-[11px] text-content-tertiary">Agreed top-up</p>
                                    <p class="mt-1 text-xl font-bold tracking-tight text-primary">$<?php echo e(number_format($investment->recurring_topup, 2)); ?></p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between gap-3 border-t border-surface-border pt-4">
                                <div>
                                    <p class="text-[11px] text-content-tertiary">Frequency</p>
                                    <p class="mt-0.5 text-sm font-semibold text-content-primary">
                                        <?php echo e(\App\Services\CompoundTopUpSchedule::frequencyLabel($investment->recurring_frequency)); ?>

                                    </p>
                                </div>
                                <div class="text-right">
                                    <p class="text-[11px] text-content-tertiary">Next contribution</p>
                                    <p class="mt-0.5 text-sm font-semibold text-content-primary">
                                        <?php echo e(optional($investment->next_topup_due_at)->format('j M Y') ?: 'Schedule pending'); ?>

                                    </p>
                                </div>
                            </div>

                            <?php if($topupWasRejected && $scheduledTopup->rejection_reason): ?>
                                <p class="-mt-3 text-xs text-loss">Review note: <?php echo e($scheduledTopup->rejection_reason); ?></p>
                            <?php elseif($latestApprovedTopup): ?>
                                <p class="-mt-3 text-[11px] text-content-tertiary">
                                    Last payment approved <?php echo e(optional($latestApprovedTopup->reviewed_at)->format('j M Y') ?: ''); ?>

                                </p>
                            <?php endif; ?>

                            <?php if($topupIsPending): ?>
                                <button type="button" disabled
                                    class="flex min-h-12 w-full cursor-not-allowed items-center justify-center gap-2 rounded-xl border border-warning/20 bg-warning/10 px-4 py-3 text-sm font-bold tracking-wide text-warning opacity-90">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'clock','class' => 'h-5 w-5']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'clock','class' => 'h-5 w-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?> PENDING APPROVAL
                                </button>
                            <?php elseif($investmentCanTopUp): ?>
                                <a href="<?php echo e(route('compound-investments.show', $investment->id)); ?>#compound-topup-form"
                                    class="group flex min-h-12 w-full items-center justify-center gap-2 rounded-xl bg-primary px-4 py-3 text-sm font-bold tracking-wide text-content-inverse shadow-md shadow-primary/20 transition-all duration-200 hover:-translate-y-0.5 hover:bg-primary-dark hover:shadow-lg active:translate-y-0">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'plus','class' => 'h-5 w-5 transition-transform duration-200 group-hover:rotate-90']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'plus','class' => 'h-5 w-5 transition-transform duration-200 group-hover:rotate-90']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    TOP UP NOW
                                </a>
                            <?php else: ?>
                                <button type="button" disabled
                                    class="flex min-h-12 w-full cursor-not-allowed items-center justify-center rounded-xl border border-surface-border bg-surface-overlay px-4 py-3 text-sm font-semibold text-content-tertiary">
                                    TOP-UPS UNAVAILABLE
                                </button>
                            <?php endif; ?>
                        </div>
                    </article>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </section>
    <?php endif; ?>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <h2 class="text-lg font-semibold text-content-primary">Investment History</h2>
            <p class="text-sm text-content-tertiary">Every request and status update is kept here.</p>
        </div>
        <a href="<?php echo e(route('compound-investments.create')); ?>" class="inline-flex justify-center rounded-lg bg-primary px-4 py-2.5 text-sm font-semibold text-content-inverse hover:bg-primary-dark">
            Start Compounding
        </a>
    </div>

    <div class="overflow-hidden rounded-xl border border-surface-border bg-surface-raised">
        <?php if($investments->count()): ?>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[760px] text-left text-sm">
                    <thead class="bg-surface-overlay text-xs uppercase tracking-wide text-content-tertiary">
                        <tr>
                            <th class="px-4 py-3 font-medium">Reference</th>
                            <th class="px-4 py-3 font-medium">Starting Amount</th>
                            <th class="px-4 py-3 font-medium">Duration</th>
                            <th class="px-4 py-3 font-medium">Interest Accumulated</th>
                            <th class="px-4 py-3 font-medium">Status</th>
                            <th class="px-4 py-3 font-medium">Submitted</th>
                            <th class="px-4 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-border">
                        <?php $__currentLoopData = $investments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $investment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td class="px-4 py-3 font-mono text-xs text-content-primary"><?php echo e($investment->reference); ?></td>
                                <td class="px-4 py-3 text-content-primary">$<?php echo e(number_format($investment->starting_amount, 2)); ?></td>
                                <td class="px-4 py-3 text-content-secondary"><?php echo e($investment->durationLabel()); ?></td>
                                <td class="px-4 py-3 text-content-secondary">$<?php echo e(number_format($investment->total_interest_credited, 2)); ?></td>
                                <td class="px-4 py-3">
                                    <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-medium
                                        <?php echo e($investment->statusBadgeType() === 'success' ? 'bg-gain/10 text-gain' : ($investment->statusBadgeType() === 'danger' ? 'bg-loss/10 text-loss' : ($investment->statusBadgeType() === 'info' ? 'bg-info/10 text-info' : 'bg-warning/10 text-warning'))); ?>">
                                        <?php echo e($investment->statusLabel()); ?>

                                    </span>
                                </td>
                                <td class="px-4 py-3 text-content-tertiary"><?php echo e($investment->created_at->format('M d, Y')); ?></td>
                                <td class="px-4 py-3 text-right">
                                    <a href="<?php echo e(route('compound-investments.show', $investment->id)); ?>" class="font-medium text-primary hover:underline">Details</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            <div class="border-t border-surface-border p-4"><?php echo e($investments->links()); ?></div>
        <?php else: ?>
            <div class="px-5 py-12 text-center">
                <p class="font-medium text-content-primary">No compound investment requests yet</p>
                <p class="mt-1 text-sm text-content-tertiary">Build a scenario and submit a payment request to get started.</p>
                <a href="<?php echo e(route('compound-investments.create')); ?>" class="mt-4 inline-flex rounded-lg bg-primary px-4 py-2 text-sm font-semibold text-content-inverse">Create Request</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="grid grid-cols-2 gap-3 xl:grid-cols-4">
        <?php $__currentLoopData = [
            ['label' => 'Invested', 'value' => '$' . number_format($summary['total_invested'], 2)],
            ['label' => 'Interest Accumulated', 'value' => '$' . number_format($summary['total_interest'], 2)],
            ['label' => 'Active', 'value' => $summary['active_count']],
            ['label' => 'Pending Review', 'value' => $summary['pending_count']],
        ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $stat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="rounded-xl border border-surface-border bg-surface-raised p-4">
                <p class="text-xs text-content-tertiary"><?php echo e($stat['label']); ?></p>
                <p class="mt-1 text-xl font-semibold text-content-primary"><?php echo e($stat['value']); ?></p>
            </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH /home/u767205072/domains/centuryexperts.online/public_html/resources/views/user/compound-investments/index.blade.php ENDPATH**/ ?>