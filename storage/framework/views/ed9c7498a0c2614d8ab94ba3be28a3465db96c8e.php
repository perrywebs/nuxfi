<?php $__env->startSection('title', $package->exists ? 'Edit Upgrade Package' : 'New Upgrade Package'); ?>
<?php $__env->startSection('content'); ?>

    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.page-header','data' => ['title' => $package->exists ? 'Edit Upgrade Package' : 'New Upgrade Package','subtitle' => 'Package names, prices and descriptions are fully managed by you.']]); ?>
<?php $component->withName('admin.page-header'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['title' => \Illuminate\View\Compilers\BladeCompiler::sanitizeComponentAttribute($package->exists ? 'Edit Upgrade Package' : 'New Upgrade Package'),'subtitle' => 'Package names, prices and descriptions are fully managed by you.']); ?>
         <?php $__env->slot('actions', null, []); ?> 
            <a href="<?php echo e(route('admin.upgrade-packages.index')); ?>" class="inline-flex items-center gap-1.5 bg-surface-card border border-border text-content hover:bg-surface-alt rounded-lg px-4 py-2 text-sm font-medium transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5L3 12m0 0l7.5-7.5M3 12h18" /></svg>
                Back to packages
            </a>
         <?php $__env->endSlot(); ?>
     <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

    <?php if($errors->any()): ?>
        <div class="mt-4"><?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.alert','data' => ['type' => 'danger','dismissible' => true]]); ?>
<?php $component->withName('admin.alert'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['type' => 'danger','dismissible' => true]); ?>
            <ul class="list-disc list-inside space-y-1">
                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?><li><?php echo e($error); ?></li><?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </ul>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?></div>
    <?php endif; ?>

    <form method="POST"
          action="<?php echo e($package->exists ? route('admin.upgrade-packages.update', $package->id) : route('admin.upgrade-packages.store')); ?>"
          class="mt-6 max-w-3xl">
        <?php echo csrf_field(); ?>

        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.admin.card','data' => []]); ?>
<?php $component->withName('admin.card'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes([]); ?>
            <div class="space-y-5">
                <div>
                    <label for="name" class="block text-sm font-medium text-content mb-1.5">Package name</label>
                    <input type="text" name="name" id="name" required maxlength="191"
                           value="<?php echo e(old('name', $package->name)); ?>"
                           placeholder="e.g. Platinum"
                           class="w-full bg-surface-card border border-border rounded-lg px-3 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    <p class="text-xs text-content-muted mt-1.5">Shown to users on the upgrade page. You can use any name.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="price" class="block text-sm font-medium text-content mb-1.5">Price</label>
                        <input type="number" step="0.01" min="0" name="price" id="price" required
                               value="<?php echo e(old('price', $package->price)); ?>"
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </div>
                    <div>
                        <label for="currency" class="block text-sm font-medium text-content mb-1.5">Currency</label>
                        <input type="text" name="currency" id="currency" required maxlength="12"
                               value="<?php echo e(old('currency', $package->currency ?: 'USD')); ?>"
                               placeholder="USD"
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2.5 text-sm text-content uppercase focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                    </div>
                </div>

                <div>
                    <label for="description" class="block text-sm font-medium text-content mb-1.5">Description</label>
                    <textarea name="description" id="description" rows="4" maxlength="5000"
                              placeholder="What the user gets at this level"
                              class="w-full bg-surface-card border border-border rounded-lg px-3 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary"><?php echo e(old('description', $package->description)); ?></textarea>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="sort_order" class="block text-sm font-medium text-content mb-1.5">Sort order</label>
                        <input type="number" min="0" max="65535" name="sort_order" id="sort_order"
                               value="<?php echo e(old('sort_order', $package->sort_order ?? 0)); ?>"
                               class="w-full bg-surface-card border border-border rounded-lg px-3 py-2.5 text-sm text-content focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                        <p class="text-xs text-content-muted mt-1.5">Lower numbers appear first.</p>
                    </div>
                    <div class="flex items-end">
                        <label class="inline-flex items-center gap-2.5 cursor-pointer">
                            <input type="checkbox" name="is_active" value="1" <?php echo e(old('is_active', $package->is_active ?? true) ? 'checked' : ''); ?>

                                   class="w-4 h-4 rounded border-border text-primary focus:ring-primary/30">
                            <span class="text-sm text-content">Active (visible to users)</span>
                        </label>
                    </div>
                </div>
            </div>
         <?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>

        <div class="mt-5 flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 bg-primary text-primary-foreground hover:bg-primary-hover rounded-lg px-5 py-2.5 text-sm font-semibold transition-colors">
                <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                <?php echo e($package->exists ? 'Save changes' : 'Create package'); ?>

            </button>
            <a href="<?php echo e(route('admin.upgrade-packages.index')); ?>" class="inline-flex items-center px-4 py-2.5 rounded-lg border border-border text-sm font-medium text-content-secondary hover:bg-surface-alt transition-colors">
                Cancel
            </a>
        </div>
    </form>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.admin-dash', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufixV1.0\resources\views/admin/upgrades/package-form.blade.php ENDPATH**/ ?>