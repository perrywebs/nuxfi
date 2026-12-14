<?php $__env->startSection('title', 'Upgrade Requests'); ?>
<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.page-header','data' => ['title' => 'Account Upgrade Requests','subtitle' => 'Verify user payments and approve or reject account level upgrades.']]); ?>
<?php $component->withName('admin.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => 'Account Upgrade Requests','subtitle' => 'Verify user payments and approve or reject account level upgrades.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.upgrade-packages.index')); ?>" class="inline-flex items-center gap-1.5 bg-surface-card border border-border text-content hover:bg-surface-alt rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M21 7.5l-9-5.25L3 7.5m18 0l-9 5.25m9-5.25v9l-9 5.25M3 7.5l9 5.25M3 7.5v9l9 5.25m0-9v9" /></svg>
                Manage Packages
            </a>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    <?php if(session('success')): ?>
        <div class="mt-4"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.alert','data' => ['type' => 'success','dismissible' => true]]); ?>
<?php $component->withName('admin.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => 'success','dismissible' => true]); ?><?php echo e(session('success')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></div>
    <?php endif; ?>
    <?php if(session('message')): ?>
        <div class="mt-4"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.alert','data' => ['type' => 'danger','dismissible' => true]]); ?>
<?php $component->withName('admin.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => 'danger','dismissible' => true]); ?><?php echo e(session('message')); ?> <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></div>
    <?php endif; ?>

    
    <div class="mt-6 grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Pending</p>
            <p class="text-2xl font-bold text-warning mt-1"><?php echo e($counts['pending']); ?></p>
        </div>
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Approved</p>
            <p class="text-2xl font-bold text-success mt-1"><?php echo e($counts['approved']); ?></p>
        </div>
        <div class="rounded-xl bg-surface-card border border-border p-4">
            <p class="text-xs font-medium uppercase tracking-wide text-content-muted">Rejected</p>
            <p class="text-2xl font-bold text-danger mt-1"><?php echo e($counts['rejected']); ?></p>
        </div>
    </div>

    
    <div class="mt-6 rounded-xl bg-surface-card border border-border p-4">
        <form method="GET" action="<?php echo e(route('admin.upgrade-requests.index')); ?>" class="grid grid-cols-1 lg:grid-cols-12 gap-3 items-end">
            <div class="lg:col-span-5">
                <label class="block text-xs font-medium text-content-muted mb-1">Search</label>
                <input type="text" name="q" value="<?php echo e(request('q')); ?>" placeholder="User, email, package or reference"
                       class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-content-muted mb-1">Status</label>
                <select name="status" class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    <option value="">All statuses</option>
                    <?php $__currentLoopData = ['pending' => 'Pending', 'approved' => 'Approved', 'rejected' => 'Rejected']; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $value => $label): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($value); ?>" <?php echo e(request('status') === $value ? 'selected' : ''); ?>><?php echo e($label); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="lg:col-span-3">
                <label class="block text-xs font-medium text-content-muted mb-1">Package</label>
                <select name="package_id" class="w-full bg-surface-card border border-border rounded-lg px-3 py-2 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    <option value="">All packages</option>
                    <?php $__currentLoopData = $packages; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $package): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <option value="<?php echo e($package->id); ?>" <?php echo e((string) request('package_id') === (string) $package->id ? 'selected' : ''); ?>><?php echo e($package->name); ?></option>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </select>
            </div>
            <div class="lg:col-span-1 flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                    Filter
                </button>
            </div>
        </form>
        <?php if(request()->hasAny(['q', 'status', 'package_id'])): ?>
            <div class="mt-3">
                <a href="<?php echo e(route('admin.upgrade-requests.index')); ?>" class="text-xs font-medium text-content-secondary hover:text-content transition-colors">Clear filters</a>
            </div>
        <?php endif; ?>
    </div>

    <div class="mt-6">
        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.table-card','data' => ['title' => 'Requests']]); ?>
<?php $component->withName('admin.table-card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => 'Requests']); ?>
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
                        <?php $__empty_1 = true; $__currentLoopData = $requests; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $requestItem): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                            <tr class="hover:bg-surface-alt/50 transition-colors align-top">
                                <td class="px-5 py-3 text-content">#<?php echo e($requestItem->id); ?></td>
                                <td class="px-5 py-3">
                                    <?php if($requestItem->user): ?>
                                        <p class="text-content font-medium"><?php echo e($requestItem->user->name); ?></p>
                                        <p class="text-xs text-content-muted"><?php echo e($requestItem->user->email); ?></p>
                                        <p class="text-xs text-content-muted">ID: <?php echo e($requestItem->user->id); ?></p>
                                    <?php else: ?>
                                        <span class="text-content-muted">Deleted user</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 text-content"><?php echo e($requestItem->package_name); ?></td>
                                <td class="px-5 py-3 text-content font-medium whitespace-nowrap"><?php echo e($requestItem->currency); ?><?php echo e(number_format((float) $requestItem->amount, 2)); ?></td>
                                <td class="px-5 py-3">
                                    <p class="text-content"><?php echo e($requestItem->payment_method_name ?: '—'); ?></p>
                                    <?php if($requestItem->payment_network): ?>
                                        <p class="text-xs text-content-muted"><?php echo e($requestItem->payment_network); ?></p>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3 max-w-[200px]">
                                    <?php if($requestItem->transaction_reference): ?>
                                        <p class="font-mono text-xs text-content-secondary break-all" title="<?php echo e($requestItem->transaction_reference); ?>"><?php echo e(\Illuminate\Support\Str::limit($requestItem->transaction_reference, 22)); ?></p>
                                    <?php else: ?>
                                        <span class="text-xs text-content-muted">—</span>
                                    <?php endif; ?>
                                </td>
                                <td class="px-5 py-3">
                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.badge','data' => ['type' => $requestItem->isApproved() ? 'success' : ($requestItem->isRejected() ? 'danger' : 'warning')]]); ?>
<?php $component->withName('admin.badge'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($requestItem->isApproved() ? 'success' : ($requestItem->isRejected() ? 'danger' : 'warning'))]); ?>
                                        <?php echo e(ucfirst($requestItem->status)); ?>

                                     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                </td>
                                <td class="px-5 py-3 text-content-secondary text-xs whitespace-nowrap"><?php echo e($requestItem->submitted_at ? $requestItem->submitted_at->toDayDateTimeString() : ($requestItem->created_at ? $requestItem->created_at->toDayDateTimeString() : '—')); ?></td>
                                <td class="px-5 py-3">
                                    <a href="<?php echo e(route('admin.upgrade-requests.show', $requestItem->id)); ?>" class="inline-flex items-center gap-1 text-sm font-medium text-primary hover:text-primary-hover transition-colors">View</a>
                                </td>
                            </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                            <tr>
                                <td colspan="9" class="px-5 py-10 text-center text-content-muted">No upgrade requests found.</td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>

            <?php if($requests->hasPages()): ?>
                <div class="px-5 py-4 border-t border-border">
                    <?php echo e($requests->links()); ?>

                </div>
            <?php endif; ?>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufixV1.0\resources\views/admin/upgrades/requests.blade.php ENDPATH**/ ?>