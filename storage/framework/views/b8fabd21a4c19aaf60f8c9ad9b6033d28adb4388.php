<?php $__env->startSection('title', $title); ?>
<?php $__env->startSection('content'); ?>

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
    <?php if (isset($component)) { $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975 = $component; } ?>
<?php $component = $__env->getContainer()->make(App\View\Components\Alert::class, []); ?>
<?php $component->withName('alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975)): ?>
<?php $component = $__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975; ?>
<?php unset($__componentOriginald4c8f106e1e33ab85c5d037c2504e2574c1b0975); ?>
<?php endif; ?>

    <?php echo $__env->make('user.partials.ticker-tape', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
    <?php echo $__env->make('user.partials.quick-nav', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-content-primary">Upgrade History</h2>
            <p class="text-sm text-content-secondary mt-1">Every upgrade request you have submitted and its current status</p>
        </div>
        <a href="<?php echo e(route('user.upgrade.index')); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-medium transition-colors">
            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'arrow-trending-up','class' => 'w-4 h-4']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'arrow-trending-up','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
            Upgrade Account
        </a>
    </div>

    
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Current level</p>
            <p class="text-lg font-bold text-content-primary mt-1 truncate"><?php echo e($user->displayAccountLevel()); ?></p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Pending</p>
            <p class="text-lg font-bold text-warning mt-1"><?php echo e($counts['pending']); ?></p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Approved</p>
            <p class="text-lg font-bold text-gain mt-1"><?php echo e($counts['approved']); ?></p>
        </div>
        <div class="rounded-xl bg-surface-raised border border-surface-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-tertiary">Rejected</p>
            <p class="text-lg font-bold text-loss mt-1"><?php echo e($counts['rejected']); ?></p>
        </div>
    </div>

    <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
        <?php if($requests->isEmpty()): ?>
            <div class="p-10 text-center">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'document-text','class' => 'w-12 h-12 text-content-tertiary mx-auto mb-3']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'document-text','class' => 'w-12 h-12 text-content-tertiary mx-auto mb-3']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <p class="text-content-secondary mb-1">You have no upgrade requests yet.</p>
                <p class="text-xs text-content-tertiary mb-4">Choose a package to start your first upgrade.</p>
                <a href="<?php echo e(route('user.upgrade.index')); ?>" class="inline-flex items-center gap-1.5 px-4 py-2 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-medium transition-colors">
                    Browse Upgrades
                </a>
            </div>
        <?php else: ?>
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
                        <?php $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr class="hover:bg-surface-overlay/50 transition-colors align-top">
                                <td class="px-5 py-4 text-content-tertiary">#<?php echo e(str_pad($item->id, 6, '0', STR_PAD_LEFT)); ?></td>
                                <td class="px-5 py-4">
                                    <p class="font-medium text-content-primary"><?php echo e($item->package_name); ?></p>
                                    <?php if($item->isApproved() && $item->approved_at): ?>
                                        <p class="text-xs text-content-tertiary">Approved <?php echo e($item->approved_at->toFormattedDateString()); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 font-medium text-content-primary whitespace-nowrap"><?php echo e($item->currency); ?><?php echo e(number_format((float) $item->amount, 2)); ?></td>
                                <td class="px-5 py-4">
                                    <p class="text-content-primary"><?php echo e($item->payment_method_name ?: '—'); ?></p>
                                    <?php if($item->payment_network): ?>
                                        <p class="text-xs text-content-tertiary"><?php echo e($item->payment_network); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 max-w-[220px]">
                                    <?php if($item->transaction_reference): ?>
                                        <p class="font-mono text-xs text-content-secondary break-all" title="<?php echo e($item->transaction_reference); ?>"><?php echo e(\Illuminate\Support\Str::limit($item->transaction_reference, 24)); ?></p>
                                    <?php else: ?>
                                        <span class="text-xs text-content-tertiary">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold capitalize <?php echo e($item->statusBadgeClass()); ?>"><?php echo e($item->status); ?></span>
                                    <?php if($item->isRejected() && $item->rejection_reason): ?>
                                        <p class="text-xs text-loss mt-1 max-w-[220px]"><?php echo e($item->rejection_reason); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-4 text-content-tertiary text-xs whitespace-nowrap"><?php echo e($item->submitted_at ? $item->submitted_at->toDayDateTimeString() : ($item->created_at ? $item->created_at->toDayDateTimeString() : '—')); ?></td>
                                <td class="px-5 py-4">
                                    <?php if($item->proof): ?>
                                        <a href="<?php echo e(route('user.upgrade.proof', $item->id)); ?>" target="_blank"
                                           class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-surface-overlay border border-surface-border text-xs font-medium text-content-secondary hover:text-content-primary transition-colors">
                                            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'photo','class' => 'w-3.5 h-3.5']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'photo','class' => 'w-3.5 h-3.5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                            View
                                        </a>
                                    <?php else: ?>
                                        <span class="text-xs text-content-tertiary">—</span>
                                    <?php endif; ?>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if($requests->hasPages()): ?>
                <div class="px-5 py-4 border-t border-surface-border">
                    <?php echo e($requests->links()); ?>

                </div>
            <?php endif; ?>
        <?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufixV1.0\resources\views/user/upgrade/history.blade.php ENDPATH**/ ?>