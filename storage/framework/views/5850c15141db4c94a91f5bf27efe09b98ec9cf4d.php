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
            <h2 class="text-xl font-bold text-content-primary">Upgrade to <?php echo e($package->name); ?></h2>
            <p class="text-sm text-content-secondary mt-1">Complete the payment, then upload your proof for admin verification</p>
        </div>
        <a href="<?php echo e(route('user.upgrade.index')); ?>"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-overlay border border-surface-border text-sm font-medium text-content-secondary hover:text-content-primary transition-colors">
            <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'arrow-left','class' => 'w-4 h-4']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'arrow-left','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
            Back to upgrades
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
                <div class="p-5 border-b border-surface-border">
                    <h3 class="text-sm font-semibold text-content-primary">Order Summary</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">Current level</span>
                        <span class="font-medium text-content-primary text-right"><?php echo e($user->displayAccountLevel()); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">New level</span>
                        <span class="font-medium text-content-primary text-right"><?php echo e($package->name); ?></span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-warning/10 text-warning">Awaiting payment</span>
                    </div>
                    <div class="border-t border-surface-border pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-content-tertiary">Amount due</span>
                            <span class="text-2xl font-bold text-primary"><?php echo e($package->currency); ?><?php echo e(number_format((float) $package->price, 2)); ?></span>
                        </div>
                    </div>
                </div>
            </div>

            <?php if($package->description): ?>
                <div class="rounded-xl bg-surface-raised border border-surface-border p-5">
                    <h3 class="text-sm font-semibold text-content-primary mb-2">What you get</h3>
                    <p class="text-sm text-content-secondary whitespace-pre-line leading-relaxed"><?php echo e($package->description); ?></p>
                </div>
            <?php endif; ?>

            <div class="rounded-xl bg-warning/10 border border-warning/30 p-4 flex items-start gap-3">
                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'information-circle','class' => 'w-5 h-5 text-warning mt-0.5 shrink-0']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'information-circle','class' => 'w-5 h-5 text-warning mt-0.5 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                <div>
                    <p class="text-sm font-semibold text-warning">Approval required</p>
                    <p class="text-xs text-content-secondary mt-1 leading-relaxed">
                        Your account level will only change after an administrator verifies your payment.
                        No funds are deducted from your account balance.
                    </p>
                </div>
            </div>
        </div>

        
        <div class="lg:col-span-2">
            <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden"
                 x-data="{ method: '<?php echo e(old('payment_method_id')); ?>' }">
                <div class="p-5 border-b border-surface-border">
                    <h3 class="text-sm font-semibold text-content-primary">Payment Method</h3>
                    <p class="text-xs text-content-tertiary mt-1">Choose how you paid, then submit your transaction reference and proof.</p>
                </div>

                <div class="p-5 space-y-5">
                    <?php if($errors->any()): ?>
                        <div class="rounded-lg bg-loss/10 border border-loss/30 p-3">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p class="text-xs text-loss"><?php echo e($error); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    <?php endif; ?>

                    <?php if($methods->isEmpty()): ?>
                        <div class="rounded-lg bg-warning/10 border border-warning/30 p-4 text-sm text-content-secondary">
                            No payment methods are configured right now. Please contact support.
                        </div>
                    <?php else: ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <label class="relative flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors"
                                       :class="method == '<?php echo e($method->id); ?>' ? 'border-primary bg-primary/5' : 'border-surface-border bg-surface-overlay/40 hover:border-primary/40'">
                                    <input type="radio" name="payment_method_picker" value="<?php echo e($method->id); ?>"
                                           x-model="method" class="sr-only">
                                    <span class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                        <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'wallet','class' => 'w-5 h-5']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'wallet','class' => 'w-5 h-5']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold text-content-primary truncate"><?php echo e($method->name); ?></span>
                                        <span class="block text-xs text-content-tertiary truncate">
                                            <?php echo e($method->network ?: $method->methodtype ?: 'Manual payment'); ?>

                                        </span>
                                    </span>
                                    <span class="ml-auto w-4 h-4 rounded-full border-2 shrink-0 flex items-center justify-center"
                                          :class="method == '<?php echo e($method->id); ?>' ? 'border-primary' : 'border-surface-border'">
                                        <span class="w-2 h-2 rounded-full bg-primary" x-show="method == '<?php echo e($method->id); ?>'"></span>
                                    </span>
                                </label>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>

                        
                        <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <div x-show="method == '<?php echo e($method->id); ?>'" x-cloak x-transition.opacity class="space-y-4">
                                <div class="rounded-xl border border-surface-border bg-surface-overlay/30 p-4 sm:p-5 space-y-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <h4 class="text-sm font-semibold text-content-primary"><?php echo e($method->name); ?> details</h4>
                                        <span class="text-xs text-content-tertiary">Pay <?php echo e($package->currency); ?><?php echo e(number_format((float) $package->price, 2)); ?></span>
                                    </div>

                                    <?php if($method->wallet_address): ?>
                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-content-tertiary mb-1">Wallet address</p>
                                            <div class="flex items-stretch gap-2">
                                                <input type="text" readonly value="<?php echo e($method->wallet_address); ?>"
                                                       id="upgrade-wallet-<?php echo e($method->id); ?>"
                                                       class="flex-1 min-w-0 bg-surface-overlay border border-surface-border rounded-lg px-3 py-2.5 text-xs sm:text-sm text-content-primary font-mono select-all focus:outline-none">
                                                <button type="button"
                                                        x-data="{ copied: false }"
                                                        @click="
                                                            const input = document.getElementById('upgrade-wallet-<?php echo e($method->id); ?>');
                                                            const done = () => { copied = true; setTimeout(() => copied = false, 2000); };
                                                            if (navigator.clipboard && window.isSecureContext) {
                                                                navigator.clipboard.writeText(input.value).then(done).catch(() => { input.select(); document.execCommand('copy'); done(); });
                                                            } else { input.select(); document.execCommand('copy'); done(); }
                                                        "
                                                        class="px-3 rounded-lg border border-primary/30 bg-primary/10 text-primary hover:bg-primary/20 transition flex items-center gap-1.5">
                                                    <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'copy','class' => 'w-4 h-4']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'copy','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                                    <span class="text-xs font-semibold hidden sm:inline" x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                                                </button>
                                            </div>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($method->network || $method->methodtype): ?>
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            <?php if($method->network): ?>
                                                <div>
                                                    <p class="text-content-tertiary">Network</p>
                                                    <p class="font-semibold text-content-primary"><?php echo e($method->network); ?></p>
                                                </div>
                                            <?php endif; ?>
                                            <?php if($method->methodtype): ?>
                                                <div>
                                                    <p class="text-content-tertiary">Type</p>
                                                    <p class="font-semibold text-content-primary capitalize"><?php echo e($method->methodtype); ?></p>
                                                </div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($method->bankname || $method->account_name || $method->account_number || $method->swift_code): ?>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs border-t border-surface-border pt-3">
                                            <?php if($method->bankname): ?>
                                                <div><p class="text-content-tertiary">Bank</p><p class="font-semibold text-content-primary"><?php echo e($method->bankname); ?></p></div>
                                            <?php endif; ?>
                                            <?php if($method->account_name): ?>
                                                <div><p class="text-content-tertiary">Account name</p><p class="font-semibold text-content-primary"><?php echo e($method->account_name); ?></p></div>
                                            <?php endif; ?>
                                            <?php if($method->account_number): ?>
                                                <div><p class="text-content-tertiary">Account number</p><p class="font-semibold text-content-primary"><?php echo e($method->account_number); ?></p></div>
                                            <?php endif; ?>
                                            <?php if($method->swift_code): ?>
                                                <div><p class="text-content-tertiary">SWIFT / BIC</p><p class="font-semibold text-content-primary"><?php echo e($method->swift_code); ?></p></div>
                                            <?php endif; ?>
                                        </div>
                                    <?php endif; ?>

                                    <?php if($method->barcode): ?>
                                        <div class="flex justify-center pt-1">
                                            <div class="p-3 bg-white rounded-xl inline-block">
                                                <img src="<?php echo e(asset('storage/app/public/' . $method->barcode)); ?>" alt="<?php echo e($method->name); ?> QR code" class="max-w-[200px]">
                                            </div>
                                        </div>
                                    <?php endif; ?>
                                </div>
                            </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                        <form action="<?php echo e(route('user.upgrade.store', $package->id)); ?>" method="POST" enctype="multipart/form-data"
                              class="border-t border-surface-border pt-5 space-y-4">
                            <?php echo csrf_field(); ?>

                            <div>
                                <label for="payment_method_id" class="block text-sm font-medium text-content-primary mb-1.5">Selected Payment Method</label>
                                <select name="payment_method_id" id="payment_method_id" x-model="method" required
                                        class="w-full bg-surface-overlay border border-surface-border rounded-lg px-3 py-2.5 text-sm text-content-primary focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                                    <option value="">Select payment method</option>
                                    <?php $__currentLoopData = $methods; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $method): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($method->id); ?>" <?php echo e((string) old('payment_method_id') === (string) $method->id ? 'selected' : ''); ?>>
                                            <?php echo e($method->name); ?><?php echo e($method->network ? ' — ' . $method->network : ''); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                            </div>

                            <div>
                                <label for="transaction_reference" class="block text-sm font-medium text-content-primary mb-1.5">Transaction Reference / TXID</label>
                                <input type="text" name="transaction_reference" id="transaction_reference" required minlength="4" maxlength="191"
                                       value="<?php echo e(old('transaction_reference')); ?>"
                                       placeholder="Paste the transaction hash or payment reference"
                                       class="w-full bg-surface-overlay border border-surface-border rounded-lg px-3 py-2.5 text-sm text-content-primary font-mono focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                                <p class="text-xs text-content-tertiary mt-1.5">You can find this in your wallet or bank statement after sending the payment.</p>
                            </div>

                            <div>
                                <label for="proof" class="block text-sm font-medium text-content-primary mb-1.5">Payment Proof</label>
                                <input type="file" name="proof" id="proof" required accept=".jpg,.jpeg,.png,.pdf"
                                       class="block w-full text-sm text-content-secondary file:mr-4 file:py-2.5 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-medium file:bg-primary/10 file:text-primary hover:file:bg-primary/20 transition cursor-pointer">
                                <p class="text-xs text-content-tertiary mt-1.5">JPG, PNG or PDF. Maximum 4&nbsp;MB. Screenshots are accepted.</p>
                            </div>

                            <div class="rounded-lg bg-primary/5 border border-primary/20 p-3 flex items-start gap-2">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'shield-check','class' => 'w-4 h-4 text-primary mt-0.5 shrink-0']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'shield-check','class' => 'w-4 h-4 text-primary mt-0.5 shrink-0']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                <p class="text-xs text-content-secondary">
                                    Submit only after you have sent the exact amount. Duplicate pending requests for the same package are blocked.
                                </p>
                            </div>

                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                                <?php if (isset($component)) { $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4 = $component; } ?>
<?php $component = $__env->getContainer()->make(Illuminate\View\AnonymousComponent::class, ['view' => 'components.icon','data' => ['name' => 'check-circle','class' => 'w-4 h-4']]); ?>
<?php $component->withName('icon'); ?>
<?php if ($component->shouldRender()): ?>
<?php $__env->startComponent($component->resolveView(), $component->data()); ?>
<?php $component->withAttributes(['name' => 'check-circle','class' => 'w-4 h-4']); ?>
<?php echo $__env->renderComponent(); ?>
<?php endif; ?>
<?php if (isset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4)): ?>
<?php $component = $__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4; ?>
<?php unset($__componentOriginalc254754b9d5db91d5165876f9d051922ca0066f4); ?>
<?php endif; ?>
                                Submit Upgrade Request
                            </button>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.dash1', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\xampp\htdocs\nufixV1.0\resources\views/user/upgrade/purchase.blade.php ENDPATH**/ ?>