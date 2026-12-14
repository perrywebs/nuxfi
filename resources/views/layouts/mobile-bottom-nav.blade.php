<nav aria-label="Mobile navigation"
    class="fixed inset-x-0 bottom-0 z-30 block px-1 md:hidden"
    style="padding-bottom: max(0.5rem, env(safe-area-inset-bottom));">
    <div class="mx-auto max-w-lg overflow-hidden rounded-2xl border border-surface-border bg-surface-raised/95 shadow-[0_-10px_35px_rgba(0,0,0,0.38)] ring-1 ring-white/5 backdrop-blur-xl">
        <div class="grid grid-cols-4 gap-1 p-1">
            <a href="{{ route('deposits') }}"
                @class([
                    'group relative flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-0.5 pt-1.5 text-center transition-all duration-200 ease-out active:scale-95',
                    'bg-primary/10 text-primary' => request()->routeIs('deposits', 'newdeposit', 'savedeposit'),
                    'text-content-tertiary hover:bg-surface-overlay hover:text-content-primary' => !request()->routeIs('deposits', 'newdeposit', 'savedeposit'),
                ])
                @if (request()->routeIs('deposits', 'newdeposit', 'savedeposit')) aria-current="page" @endif>
                @if (request()->routeIs('deposits', 'newdeposit', 'savedeposit'))
                    <span class="absolute top-1 h-0.5 w-5 rounded-full bg-primary shadow-sm"></span>
                @endif
                <span @class([
                    'flex h-8 w-10 items-center justify-center rounded-xl transition-all duration-200',
                    'bg-primary/15 text-primary shadow-inner' => request()->routeIs('deposits', 'newdeposit', 'savedeposit'),
                    'text-content-tertiary group-hover:-translate-y-0.5 group-hover:text-content-primary' => !request()->routeIs('deposits', 'newdeposit', 'savedeposit'),
                ])>
                    <x-icon name="arrow-down-tray" class="h-[21px] w-[21px]" />
                </span>
                <span class="whitespace-nowrap text-[9px] font-semibold leading-none tracking-tight">Fund</span>
            </a>

            <a href="{{ route('withdrawfunds') }}"
                @class([
                    'group relative flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-0.5 pt-1.5 text-center transition-all duration-200 ease-out active:scale-95',
                    'bg-primary/10 text-primary' => request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal'),
                    'text-content-tertiary hover:bg-surface-overlay hover:text-content-primary' => !request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal'),
                ])
                @if (request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal')) aria-current="page" @endif>
                @if (request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal'))
                    <span class="absolute top-1 h-0.5 w-5 rounded-full bg-primary shadow-sm"></span>
                @endif
                <span @class([
                    'flex h-8 w-10 items-center justify-center rounded-xl transition-all duration-200',
                    'bg-primary/15 text-primary shadow-inner' => request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal'),
                    'text-content-tertiary group-hover:-translate-y-0.5 group-hover:text-content-primary' => !request()->routeIs('withdrawfunds', 'withdrawalsdeposits', 'withdrawamount', 'completewithdrawal'),
                ])>
                    <x-icon name="arrow-up-tray" class="h-[21px] w-[21px]" />
                </span>
                <span class="whitespace-nowrap text-[9px] font-semibold leading-none tracking-tight">Withdraw</span>
            </a>

            <a href="{{ route('compound-interest') }}"
                @class([
                    'group relative flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-0.5 pt-1.5 text-center transition-all duration-200 ease-out active:scale-95',
                    'bg-primary/10 text-primary' => request()->routeIs('compound-interest', 'compound-investments.*'),
                    'text-content-tertiary hover:bg-surface-overlay hover:text-content-primary' => !request()->routeIs('compound-interest', 'compound-investments.*'),
                ])
                @if (request()->routeIs('compound-interest', 'compound-investments.*')) aria-current="page" @endif>
                @if (request()->routeIs('compound-interest', 'compound-investments.*'))
                    <span class="absolute top-1 h-0.5 w-5 rounded-full bg-primary shadow-sm"></span>
                @endif
                <span @class([
                    'flex h-8 w-10 items-center justify-center rounded-xl transition-all duration-200',
                    'bg-primary/15 text-primary shadow-inner' => request()->routeIs('compound-interest', 'compound-investments.*'),
                    'text-content-tertiary group-hover:-translate-y-0.5 group-hover:text-content-primary' => !request()->routeIs('compound-interest', 'compound-investments.*'),
                ])>
                    <x-icon name="calculator" class="h-[21px] w-[21px]" />
                </span>
                <span class="whitespace-nowrap text-[8px] font-semibold leading-none tracking-[-0.04em]">Compound Interest</span>
            </a>

            <a href="{{ route('creditcard') }}"
                @class([
                    'group relative flex min-h-16 flex-col items-center justify-center gap-1 rounded-xl px-0.5 pt-1.5 text-center transition-all duration-200 ease-out active:scale-95',
                    'bg-primary/10 text-primary' => request()->routeIs('creditcard', 'card.apply'),
                    'text-content-tertiary hover:bg-surface-overlay hover:text-content-primary' => !request()->routeIs('creditcard', 'card.apply'),
                ])
                @if (request()->routeIs('creditcard', 'card.apply')) aria-current="page" @endif>
                @if (request()->routeIs('creditcard', 'card.apply'))
                    <span class="absolute top-1 h-0.5 w-5 rounded-full bg-primary shadow-sm"></span>
                @endif
                <span @class([
                    'flex h-8 w-10 items-center justify-center rounded-xl transition-all duration-200',
                    'bg-primary/15 text-primary shadow-inner' => request()->routeIs('creditcard', 'card.apply'),
                    'text-content-tertiary group-hover:-translate-y-0.5 group-hover:text-content-primary' => !request()->routeIs('creditcard', 'card.apply'),
                ])>
                    <x-icon name="credit-card" class="h-[21px] w-[21px]" />
                </span>
                <span class="whitespace-nowrap text-[9px] font-semibold leading-none tracking-tight">Card</span>
            </a>
        </div>
    </div>
</nav>
