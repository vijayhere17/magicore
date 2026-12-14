{{-- Neon dashboard theme. Circle Eligibility has its own page (circle-eligibility.blade.php). --}}
@php
$started = $circles->whereNotNull('current');
$top = $started->last();
$openTables = $tables->filter(fn ($item) => $item['table']?->isActive())->count();
$doneTables = $tables->filter(fn ($item) => $item['table'] && ! $item['table']->isActive())->count();
$currentTable = $tables->first(fn ($item) => $item['table']?->isActive()) ?? $tables->last(fn ($item) => $item['table'] !== null);
$nextTable = $currentTable ? $tables->first(fn ($item) => $item['circle']->level === $currentTable['circle']->level + 1) : null;
$filled = $currentTable ? $currentTable['table']->positions->pluck('position_no')->all() : [];
$usdt = __('USDT');
$memberId = $user->referral_code ?? $user->id;
$incomes = [
    [__('Circle Income'), $wallet['circle'], 'cyan', 'circle'],
    [__('Magic Table Income'), $wallet['table'], 'violet', 'table'],
    [__('Referral Income'), $wallet['referral'], 'green', 'user-plus'],
    [__('Value Back Bonus'), $wallet['value_back'], 'violet', 'gift'],
    [__('Royalty Income'), $wallet['royalty'], 'green', 'crown'],
    [__('Salary'), $wallet['salary'], 'cyan', 'chart'],
    // [__('Held for upgrade'), $wallet['held'], 'cyan', 'lock'],
];
@endphp

<x-app-layout>
    <x-slot name="title">{{ __('Dashboard') }}</x-slot>

    <style>
        @property --a { syntax: '<angle>'; initial-value: 0deg; inherits: false; }
        .tg { display: grid; grid-template-columns: minmax(0,1fr); gap: 12px; color: #fff; }
        .lb { --c1: #ffc933; --c2: #c8102e; position: relative; min-width: 0; border: 1.5px solid transparent; border-radius: 18px; padding: 14px;
              background: linear-gradient(160deg, #4a0a22, #1f062e) padding-box,
                          conic-gradient(from var(--a), var(--c1), var(--c2), var(--c1)) border-box;
              box-shadow: 0 0 16px rgba(255,185,40,.2); animation: tg-spin 7s linear infinite; }
        .lb.green { --c1: #ffc933; --c2: #fff0a8; }
        .lb.violet { --c1: #8b2fd6; --c2: #ffc933; }
        .lb.cyan { --c1: #e11d36; --c2: #8b2fd6; }
        @keyframes tg-spin { to { --a: 360deg; } }
        .tg-h { display: flex; justify-content: space-between; align-items: center; gap: 8px; margin-bottom: 10px; font-size: 14px; font-weight: 700; }
        .tg-h a, .tg-h span { font-size: 12.5px; font-weight: 500; color: #f3d9e4; }
        .tg-muted { font-size: 12px; color: #f3d9e4; }
        .tg-num { font-size: 18px; font-weight: 800; font-variant-numeric: tabular-nums; overflow-wrap: anywhere; }
        .tg-box { border-radius: 12px; background: rgba(20,2,16,.55); padding: 10px; }
        .tg-btn { display: flex; align-items: center; justify-content: center; gap: 8px; min-height: 44px; border-radius: 13px; font-weight: 700; color: #fff; }
        .tg-g { background: linear-gradient(180deg, #ffe27a, #e9a60c); color: #3b0614; box-shadow: 0 0 16px rgba(255,193,40,.45); }
        .tg-v { background: linear-gradient(180deg, #9d3be8, #5b149c); box-shadow: 0 0 16px rgba(139,47,214,.45); }
        .tg-c { background: linear-gradient(180deg, #ef2b45, #9b0a24); box-shadow: 0 0 12px rgba(225,29,54,.4); }
        .tg-sq { flex: none; width: 42px; height: 42px; min-height: 0; border-radius: 11px; }
        .tg-3 { display: grid; grid-template-columns: repeat(3, minmax(0,1fr)); gap: 9px; }
        .tg-2 { display: grid; grid-template-columns: repeat(2, minmax(0,1fr)); gap: 9px; }
        @media (min-width: 640px) { .tg-4 { grid-template-columns: repeat(4, minmax(0,1fr)); } }
        @media (min-width: 1280px) { .tg-cols { grid-template-columns: repeat(2, minmax(0,1fr)); align-items: start; } }
        @media (prefers-reduced-motion: reduce) { .lb { animation: none; } }
        /* own sizes, so they work without a Tailwind rebuild */
        .tg-ava { flex: none; width: 64px; height: 64px; padding: 2px; border-radius: 50%; background: linear-gradient(135deg, #ffd45a, #c8102e); }
        .tg-ava img { width: 100%; height: 100%; border-radius: 50%; object-fit: cover; }
        .tg-dot { width: 8px; height: 8px; border-radius: 50%; }
        .tg-usdt { display: grid; place-items: center; flex: none; width: 38px; height: 38px; border-radius: 50%; background: #26A17B; }
        .tg-chain { margin-left: auto; padding: 3px 10px; border-radius: 99px; border: 1px solid rgba(255,201,51,.6); background: rgba(255,201,51,.12); color: #ffe27a; font-size: 12px; font-weight: 700; }
        .tg svg.tg-i { width: 20px; height: 20px; flex: none; }
        .tg .tg-ic { width: 30px; height: 30px; margin-bottom: 6px; }
        /* short wallet card */
        .tg .tg-wallet { padding: 11px 12px; }
        .tg-wallet video { object-position: 100% 18%; }
        .tg-shade { position: absolute; inset: 0; background: linear-gradient(90deg, rgba(60,5,24,.95) 0%, rgba(55,6,40,.75) 40%, rgba(40,5,60,.1) 66%, transparent 100%); }
        .tg-wallet .tg-usdt { width: 40px; height: 40px; }
        .tg-wallet .tg-usdt svg { transform: scale(1.25); }
        .tg-wallet h2 { font-size: 14px; line-height: 1.2; }
        .tg-amt { margin-top: 6px; font-size: 26px; font-weight: 800; line-height: 1.1; }
        .tg-wallet .tg-btn { min-height: 36px; font-size: 13px; border-radius: 11px; }
        .tg-wallet svg.tg-i { width: 16px; height: 16px; }
        /* clean, still gold border on the wallet; video clipped to the same curve */
        .tg .tg-wallet { animation: none; overflow: hidden; border: 1.5px solid #e9b93a; border-radius: 18px; background: #2a0620; box-shadow: 0 0 14px rgba(255,193,40,.25); }
        .tg-wallet > [aria-hidden="true"] { border-radius: inherit !important; }
    </style>

    <div class="tg">
        {{-- Welcome --}}
        <div class="flex items-center gap-3.5 px-1">
            <div class="tg-ava">
                <img src="{{ asset('images/magicor-logo-small.png') }}" alt="" width="60" height="60">
            </div>
            <div class="min-w-0 flex-1">
                <h1 class="truncate text-sm">{{ __('Welcome,') }} <b class="text-xl font-extrabold">{{ $user->name }}</b></h1>
                <div class="flex items-center gap-2 text-sm">
                    <span>{{ __('Member ID:') }} <b>{{ $memberId }}</b></span>
                    <button type="button" class="rounded-lg bg-white/10 px-2" data-copy="{{ $memberId }}" aria-label="{{ __('Copy Member ID') }}"><svg class="tg-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 012-2h9"/></svg></button>
                </div>
                <span class="mt-1 inline-flex items-center gap-1.5 rounded-full border border-yellow-400 bg-red-700/40 px-3 py-0.5 text-xs font-semibold">
                    <i class="tg-dot" style="background: {{ $user->isActivated() ? '#4ade80' : '#fbbf24' }}"></i>
                    {{ $user->isActivated() ? __('Active') : __('Pending') }}
                </span>
            </div>
        </div>

        {{-- Wallet (the two old wallet cards in one) --}}
        <section class="lb tg-wallet" aria-label="{{ __('My Wallet') }}">
            <div class="pointer-events-none absolute inset-0 overflow-hidden rounded-2xl" aria-hidden="true">
                <video class="h-full w-full object-cover object-[75%_28%]" autoplay loop muted playsinline preload="metadata">
                    <source src="{{ asset('videos/magicore-dashboard-promo.mp4') }}" type="video/mp4">
                </video>
                <div class="tg-shade"></div>
            </div>
            <div class="relative">
                <div class="flex items-center gap-2.5">
                    <span class="tg-usdt"><svg style="width: 26px; height: 26px;" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true"><path d="M17.922 17.383v-.002c-.11.008-.677.042-1.942.042-1.01 0-1.721-.03-1.971-.042v.003c-3.888-.171-6.79-.848-6.79-1.658 0-.809 2.902-1.486 6.79-1.66v2.644c.254.018.982.061 1.988.061 1.207 0 1.812-.05 1.925-.06v-2.643c3.88.173 6.775.85 6.775 1.658 0 .81-2.895 1.485-6.775 1.657m0-3.59v-2.366h5.414V7.819H8.595v3.608h5.414v2.365c-4.4.202-7.709 1.074-7.709 2.118 0 1.044 3.309 1.915 7.709 2.118v7.582h3.913v-7.584c4.393-.202 7.694-1.073 7.694-2.116 0-1.043-3.301-1.914-7.694-2.117"/></svg></span>
                    <div><h2 class="font-bold">{{ __('My Wallet') }}</h2><p class="tg-muted">Tether USD</p></div>
                    <span class="tg-chain">● BEP20</span>
                </div>
                <p class="tg-amt">{{ number_format((float) $wallet['available'], 2) }} <small class="text-sm">{{ $usdt }}</small></p>
                <p class="tg-muted">{{ __('Withdrawable') }} | {{ __('USDT balance') }}: {{ number_format((float) $wallet['balance'], 2) }} · <a href="{{ $links['wallet'] }}" class="">{{ __('View All') }}</a></p>
                @unless ($readOnly)
                    <div class="tg-2" style="margin-top: 8px">
                        <a href="{{ route('deposit.index') }}" class="tg-btn tg-g"><svg class="tg-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 4v11M7 10l5 5 5-5M5 20h14"/></svg> {{ __('Deposit') }}</a>
                        <a href="{{ route('withdrawals.index') }}" class="tg-btn tg-v"><svg class="tg-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 16V5M7 10l5-5 5 5M5 20h14"/></svg> {{ __('Withdraw') }}</a>
                    </div>
                @endunless
            </div>
        </section>

        @if ($readOnly)
            <x-admin-member-bar :member="$user" />
        @else
            <x-join-circle />
        @endif

        {{-- Referral link --}}
        @if ($referralLink)
            <section class="lb green">
                <div class="tg-h">{{ __('Referral Link') }} <span>{{ __('Directs:') }} {{ $directCount }} · {{ __('Sponsor:') }} {{ $user->sponsor?->name ?? '—' }}</span></div>
                <div class="flex gap-2">
                    <input readonly value="{{ $referralLink }}" aria-label="{{ __('Referral Link') }}" class="min-w-0 flex-1 rounded-xl border border-white/15 bg-black/40 px-3 text-sm text-yellow-100">
                    <button type="button" class="tg-btn tg-v tg-sq" data-copy="{{ $referralLink }}" aria-label="{{ __('Copy referral link') }}"><svg class="tg-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="9" y="9" width="11" height="11" rx="2"/><path d="M5 15V6a2 2 0 012-2h9"/></svg></button>
                    <button type="button" class="tg-btn tg-c tg-sq" data-share="{{ $referralLink }}" aria-label="{{ __('Share referral link') }}"><svg class="tg-i" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="18" cy="5" r="3"/><circle cx="6" cy="12" r="3"/><circle cx="18" cy="19" r="3"/><path d="M8.6 13.5l6.8 4M15.4 6.5l-6.8 4"/></svg></button>
                </div>
            </section>
        @endif

        {{-- Three stat cards --}}
        <div class="tg-3">
            <a href="{{ $links['wallet'] }}" class="lb cyan"><x-glow-icon name="coins" tone="green" class="tg-ic" /><p class="tg-muted">{{ __('Total Income') }}</p><p class="tg-num">{{ number_format((float) $wallet['received'], 2) }}</p><p class="tg-muted">{{ $usdt }}</p></a>
            <a href="{{ $links['circles'] }}" class="lb violet"><x-glow-icon name="circle" tone="green" class="tg-ic" /><p class="tg-muted">{{ __('Circles started') }}</p><p class="tg-num">{{ $started->count() }} / 15</p></a>
            <div class="lb green"><x-glow-icon name="user-plus" tone="green" class="tg-ic" /><p class="tg-muted">{{ __('Direct referrals') }}</p><p class="tg-num">{{ $directCount }}</p></div>
        </div>

        {{-- Income overview --}}
        <div class="tg-h !mb-0 mt-2">{{ __('Income Overview') }} <a href="{{ $links['wallet'] }}">{{ __('View Details') }} ›</a></div>
        <div class="tg-2 tg-4">
            @foreach ($incomes as [$label, $amount, $tone, $icon])
                <div class="lb {{ $tone }}"><x-glow-icon :name="$icon" tone="green" class="tg-ic" /><p class="tg-muted">{{ $label }}</p><p class="tg-num">{{ number_format((float) $amount, 2) }}</p><p class="tg-muted">{{ $usdt }}</p></div>
            @endforeach
        </div>
        <p class="text-xs font-bold text-yellow-200">{{ __('DEMO CREDITS – NOT REAL USDT. Upper limits of the plan, not guaranteed income.') }}</p>

        <x-wallet-address-card :address="$user->wallet_address" />

        {{-- <x-income-sources :sources="$sources" /> --}}

        <div class="tg tg-cols">
            {{-- Circle overview --}}
            <section class="lb">
                <div class="tg-h">{{ __('Circle overview') }} @if ($top) <a href="{{ $links['circles'] }}">{{ __('All circles') }}</a> @endif</div>
                <div class="flex flex-col items-center text-center">
                    @if ($top)
                        <x-circle-orb size="16rem" :level="$top['circle']->level" :name="$top['circle']->name" :amount="number_format((float) $top['circle']->amount)"
                                      :ribbon="$top['current']->boardLabel()" :started="true" :seats="$top['current']->seatStates()" />
                        <p class="tg-muted">{{ $top['circle']->name }} · {{ $top['current']->boardLabel() }} · {{ __(':n of 3 positions filled', ['n' => $top['current']->positions->whereNotNull('filled_at')->count()]) }}</p>
                    @else
                        <x-circle-orb size="16rem" :level="1" :name="__('Circle 1')" amount="5" :ribbon="__('Not started')" />
                        <p class="tg-muted">{{ __('Circle 1 starts when you activate your ID.') }}</p>
                    @endif
                </div>
                <p class="tg-muted mt-4">{{ __('Circles started') }}: {{ __(':n of 15', ['n' => $started->count()]) }}</p>
                <x-progress-dots class="mt-2" :states="$circles->map(fn ($item) => $item['current'] ? 'done' : 'none')" />
                <p class="tg-muted mt-3">{{ __('Magic Tables') }}: {{ __(':open open, :done done', ['open' => $openTables, 'done' => $doneTables]) }}</p>
                <x-progress-dots class="mt-2" :states="$tables->map(fn ($item) => match (true) { ! $item['table'] => 'none', $item['table']->isActive() => 'open', default => 'done' })" />
            </section>

            {{-- Magic Table progress --}}
            <section class="lb violet">
                <div class="tg-h">{{ __('Magic Table Progress') }} @if ($currentTable) <span>{{ __('Current Table: :n', ['n' => $currentTable['circle']->level]) }}</span> @endif</div>
                @if ($currentTable)
                    <p class="tg-muted text-center">{{ number_format((float) $currentTable['circle']->amount) }} {{ $usdt }} · {{ __(':n of 3 filled', ['n' => count($filled)]) }}</p>
                    <div class="my-3 flex justify-center gap-3">
                        @foreach (range(1, \App\Models\MagicTable::POSITIONS) as $no)
                            <span class="grid h-11 w-11 place-items-center rounded-full font-bold {{ in_array($no, $filled, true) ? 'tg-g' : 'border-2 border-dashed border-white/35' }}">{{ in_array($no, $filled, true) ? '✓' : $no }}</span>
                        @endforeach
                    </div>
                    <div class="tg-box text-center text-sm">
                        @if ($nextTable)
                            <b>{{ __('Next Table') }}: {{ __('Table :n', ['n' => $nextTable['circle']->level]) }}</b>
                            <p class="tg-muted">{{ number_format((float) $nextTable['circle']->amount) }} {{ $usdt }} · {{ $nextTable['table'] ? __('Opened') : __('Not opened yet') }}</p>
                        @else
                            {{ __('Last table') }}
                        @endif
                    </div>
                @else
                    <p class="tg-muted">{{ __('Your first Magic Table opens when position 1 of your first Circle 1 board fills.') }}</p>
                @endif
            </section>
        </div>

        {{-- Activation Fund --}}
        <section class="lb green">
            <div class="tg-h">{{ __('Activation Fund') }} @unless ($readOnly) <a href="{{ route('activation-fund.index') }}">{{ __('Activate an ID') }} ›</a> @endunless</div>
            <div class="tg-3">
                @foreach ([[__('Available'), $activationFund['balance']], [__('Received'), $activationFund['received']], [__('Used'), $activationFund['used']]] as [$label, $value])
                    <div class="tg-box"><p class="tg-muted">{{ $label }}</p><p class="tg-num">{{ number_format((float) $value, 2) }}</p></div>
                @endforeach
            </div>
            <p class="tg-muted mt-3">{{ __('10% of every withdrawal, and for Circle 15 half of positions 1 and 2. It activates your own new ID or another member\'s ID.') }}</p>
            @if ($wallet['circle_held'] > 0)
                <p class="mt-3 rounded-xl border border-yellow-500/40 bg-yellow-500/10 px-3 py-2 text-sm text-yellow-100">{{ __('Circle income on hold: :amount demo USDT. Each circle is released when you have as many activated direct referrals as its number.', ['amount' => number_format($wallet['circle_held'], 2)]) }}</p>
            @endif
        </section>

        <x-trophy-banner :href="route('guide')" />
    </div>

    <script>
        document.querySelectorAll('[data-copy], [data-share]').forEach((button) => {
            button.addEventListener('click', async () => {
                const text = button.dataset.copy ?? button.dataset.share;
                try {
                    if (button.dataset.share && navigator.share) {
                        await navigator.share({ url: text });
                        return;
                    }
                    await navigator.clipboard.writeText(text);
                    window.dispatchEvent(new CustomEvent('toast', { detail: @js(__('Copied!')) }));
                } catch (e) {}
            });
        });
    </script>
</x-app-layout>