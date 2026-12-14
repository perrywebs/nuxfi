@extends('layouts.dash1')
@section('title', $title)
@section('content')

    <x-danger-alert />
    <x-success-alert />
    <x-alert />

    @include('user.partials.ticker-tape')
    @include('user.partials.quick-nav')

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
        <div>
            <h2 class="text-xl font-bold text-content-primary">Upgrade to {{ $package->name }}</h2>
            <p class="text-sm text-content-secondary mt-1">Complete the payment, then upload your proof for admin verification</p>
        </div>
        <a href="{{ route('user.upgrade.index') }}"
           class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-surface-overlay border border-surface-border text-sm font-medium text-content-secondary hover:text-content-primary transition-colors">
            <x-icon name="arrow-left" class="w-4 h-4" />
            Back to upgrades
        </a>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">

        {{-- Order summary --}}
        <div class="lg:col-span-1 space-y-6">
            <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden">
                <div class="p-5 border-b border-surface-border">
                    <h3 class="text-sm font-semibold text-content-primary">Order Summary</h3>
                </div>
                <div class="p-5 space-y-4">
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">Current level</span>
                        <span class="font-medium text-content-primary text-right">{{ $user->displayAccountLevel() }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">New level</span>
                        <span class="font-medium text-content-primary text-right">{{ $package->name }}</span>
                    </div>
                    <div class="flex items-center justify-between text-sm">
                        <span class="text-content-tertiary">Status</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-warning/10 text-warning">Awaiting payment</span>
                    </div>
                    <div class="border-t border-surface-border pt-4">
                        <div class="flex items-center justify-between">
                            <span class="text-sm text-content-tertiary">Amount due</span>
                            <span class="text-2xl font-bold text-primary">{{ $package->currency }}{{ number_format((float) $package->price, 2) }}</span>
                        </div>
                    </div>
                </div>
            </div>

            @if ($package->description)
                <div class="rounded-xl bg-surface-raised border border-surface-border p-5">
                    <h3 class="text-sm font-semibold text-content-primary mb-2">What you get</h3>
                    <p class="text-sm text-content-secondary whitespace-pre-line leading-relaxed">{{ $package->description }}</p>
                </div>
            @endif

            <div class="rounded-xl bg-warning/10 border border-warning/30 p-4 flex items-start gap-3">
                <x-icon name="information-circle" class="w-5 h-5 text-warning mt-0.5 shrink-0" />
                <div>
                    <p class="text-sm font-semibold text-warning">Approval required</p>
                    <p class="text-xs text-content-secondary mt-1 leading-relaxed">
                        Your account level will only change after an administrator verifies your payment.
                        No funds are deducted from your account balance.
                    </p>
                </div>
            </div>
        </div>

        {{-- Payment --}}
        <div class="lg:col-span-2">
            <div class="rounded-xl bg-surface-raised border border-surface-border overflow-hidden"
                 x-data="{ method: '{{ old('payment_method_id') }}' }">
                <div class="p-5 border-b border-surface-border">
                    <h3 class="text-sm font-semibold text-content-primary">Payment Method</h3>
                    <p class="text-xs text-content-tertiary mt-1">Choose how you paid, then submit your transaction reference and proof.</p>
                </div>

                <div class="p-5 space-y-5">
                    @if ($errors->any())
                        <div class="rounded-lg bg-loss/10 border border-loss/30 p-3">
                            @foreach ($errors->all() as $error)
                                <p class="text-xs text-loss">{{ $error }}</p>
                            @endforeach
                        </div>
                    @endif

                    @if ($methods->isEmpty())
                        <div class="rounded-lg bg-warning/10 border border-warning/30 p-4 text-sm text-content-secondary">
                            No payment methods are configured right now. Please contact support.
                        </div>
                    @else
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            @foreach ($methods as $method)
                                <label class="relative flex items-center gap-3 p-4 rounded-xl border cursor-pointer transition-colors"
                                       :class="method == '{{ $method->id }}' ? 'border-primary bg-primary/5' : 'border-surface-border bg-surface-overlay/40 hover:border-primary/40'">
                                    <input type="radio" name="payment_method_picker" value="{{ $method->id }}"
                                           x-model="method" class="sr-only">
                                    <span class="w-9 h-9 rounded-lg bg-primary/10 text-primary flex items-center justify-center shrink-0">
                                        <x-icon name="wallet" class="w-5 h-5" />
                                    </span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-semibold text-content-primary truncate">{{ $method->name }}</span>
                                        <span class="block text-xs text-content-tertiary truncate">
                                            {{ $method->network ?: $method->methodtype ?: 'Manual payment' }}
                                        </span>
                                    </span>
                                    <span class="ml-auto w-4 h-4 rounded-full border-2 shrink-0 flex items-center justify-center"
                                          :class="method == '{{ $method->id }}' ? 'border-primary' : 'border-surface-border'">
                                        <span class="w-2 h-2 rounded-full bg-primary" x-show="method == '{{ $method->id }}'"></span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        {{-- Selected method details --}}
                        @foreach ($methods as $method)
                            <div x-show="method == '{{ $method->id }}'" x-cloak x-transition.opacity class="space-y-4">
                                <div class="rounded-xl border border-surface-border bg-surface-overlay/30 p-4 sm:p-5 space-y-4">
                                    <div class="flex items-center justify-between gap-3">
                                        <h4 class="text-sm font-semibold text-content-primary">{{ $method->name }} details</h4>
                                        <span class="text-xs text-content-tertiary">Pay {{ $package->currency }}{{ number_format((float) $package->price, 2) }}</span>
                                    </div>

                                    @if ($method->wallet_address)
                                        <div>
                                            <p class="text-xs uppercase tracking-wide text-content-tertiary mb-1">Wallet address</p>
                                            <div class="flex items-stretch gap-2">
                                                <input type="text" readonly value="{{ $method->wallet_address }}"
                                                       id="upgrade-wallet-{{ $method->id }}"
                                                       class="flex-1 min-w-0 bg-surface-overlay border border-surface-border rounded-lg px-3 py-2.5 text-xs sm:text-sm text-content-primary font-mono select-all focus:outline-none">
                                                <button type="button"
                                                        x-data="{ copied: false }"
                                                        @click="
                                                            const input = document.getElementById('upgrade-wallet-{{ $method->id }}');
                                                            const done = () => { copied = true; setTimeout(() => copied = false, 2000); };
                                                            if (navigator.clipboard && window.isSecureContext) {
                                                                navigator.clipboard.writeText(input.value).then(done).catch(() => { input.select(); document.execCommand('copy'); done(); });
                                                            } else { input.select(); document.execCommand('copy'); done(); }
                                                        "
                                                        class="px-3 rounded-lg border border-primary/30 bg-primary/10 text-primary hover:bg-primary/20 transition flex items-center gap-1.5">
                                                    <x-icon name="copy" class="w-4 h-4" />
                                                    <span class="text-xs font-semibold hidden sm:inline" x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                                                </button>
                                            </div>
                                        </div>
                                    @endif

                                    @if ($method->network || $method->methodtype)
                                        <div class="grid grid-cols-2 gap-3 text-xs">
                                            @if ($method->network)
                                                <div>
                                                    <p class="text-content-tertiary">Network</p>
                                                    <p class="font-semibold text-content-primary">{{ $method->network }}</p>
                                                </div>
                                            @endif
                                            @if ($method->methodtype)
                                                <div>
                                                    <p class="text-content-tertiary">Type</p>
                                                    <p class="font-semibold text-content-primary capitalize">{{ $method->methodtype }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($method->bankname || $method->account_name || $method->account_number || $method->swift_code)
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-xs border-t border-surface-border pt-3">
                                            @if ($method->bankname)
                                                <div><p class="text-content-tertiary">Bank</p><p class="font-semibold text-content-primary">{{ $method->bankname }}</p></div>
                                            @endif
                                            @if ($method->account_name)
                                                <div><p class="text-content-tertiary">Account name</p><p class="font-semibold text-content-primary">{{ $method->account_name }}</p></div>
                                            @endif
                                            @if ($method->account_number)
                                                <div><p class="text-content-tertiary">Account number</p><p class="font-semibold text-content-primary">{{ $method->account_number }}</p></div>
                                            @endif
                                            @if ($method->swift_code)
                                                <div><p class="text-content-tertiary">SWIFT / BIC</p><p class="font-semibold text-content-primary">{{ $method->swift_code }}</p></div>
                                            @endif
                                        </div>
                                    @endif

                                    @if ($method->barcode)
                                        <div class="flex justify-center pt-1">
                                            <div class="p-3 bg-white rounded-xl inline-block">
                                                <img src="{{ asset('storage/app/public/' . $method->barcode) }}" alt="{{ $method->name }} QR code" class="max-w-[200px]">
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endforeach

                        <form action="{{ route('user.upgrade.store', $package->id) }}" method="POST" enctype="multipart/form-data"
                              class="border-t border-surface-border pt-5 space-y-4">
                            @csrf

                            <div>
                                <label for="payment_method_id" class="block text-sm font-medium text-content-primary mb-1.5">Selected Payment Method</label>
                                <select name="payment_method_id" id="payment_method_id" x-model="method" required
                                        class="w-full bg-surface-overlay border border-surface-border rounded-lg px-3 py-2.5 text-sm text-content-primary focus:outline-none focus:ring-2 focus:ring-primary/30 focus:border-primary">
                                    <option value="">Select payment method</option>
                                    @foreach ($methods as $method)
                                        <option value="{{ $method->id }}" {{ (string) old('payment_method_id') === (string) $method->id ? 'selected' : '' }}>
                                            {{ $method->name }}{{ $method->network ? ' — ' . $method->network : '' }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label for="transaction_reference" class="block text-sm font-medium text-content-primary mb-1.5">Transaction Reference / TXID</label>
                                <input type="text" name="transaction_reference" id="transaction_reference" required minlength="4" maxlength="191"
                                       value="{{ old('transaction_reference') }}"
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
                                <x-icon name="shield-check" class="w-4 h-4 text-primary mt-0.5 shrink-0" />
                                <p class="text-xs text-content-secondary">
                                    Submit only after you have sent the exact amount. Duplicate pending requests for the same package are blocked.
                                </p>
                            </div>

                            <button type="submit"
                                    class="inline-flex items-center gap-2 px-6 py-3 rounded-lg bg-primary hover:bg-primary-dark text-content-inverse text-sm font-semibold transition-colors">
                                <x-icon name="check-circle" class="w-4 h-4" />
                                Submit Upgrade Request
                            </button>
                        </form>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
