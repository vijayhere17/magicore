<x-app-layout>
    <x-slot name="title">{{ __('Referrals') }}</x-slot>

    <x-slot name="header">
        <div>
            <h1 class="break-words text-xl font-semibold text-white">{{ $tops ? __('Referral tree of :name', ['name' => $member->name]) : __('My Referrals') }}</h1>
            <p class="mt-1 text-sm text-mist-300">{{ __('Who invited whom. This is separate from circle positions.') }}</p>
        </div>
    </x-slot>

    <div class="mb-5 grid grid-cols-2 gap-3">
        <div class="magic-panel p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-mist-300">{{ __('Direct Referrals') }}</p>
            <p class="mt-1 text-2xl font-extrabold text-white">{{ $direct->total() }}</p>
        </div>
        <div class="magic-panel p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-mist-300">{{ __('Total Team') }}</p>
            <p class="mt-1 text-2xl font-extrabold text-gold-300">{{ $total }}</p>
        </div>
        <div class="magic-panel p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-mist-300">{{ __('Sponsor') }}</p>
            <p class="mt-1 truncate text-base font-bold text-white">{{ $sponsor?->name ?? __('No sponsor') }}</p>
        </div>
        <div class="magic-panel p-4">
            <p class="text-xs font-semibold uppercase tracking-wider text-mist-300">{{ __('Your Referral Link') }}</p>
            <div class="mt-1.5 flex items-center gap-2">
                <input type="text" readonly value="{{ route('register', ['ref' => $member->referral_code]) }}" id="team-ref-link" class="w-full rounded-lg border border-white/10 bg-night-900 px-2.5 py-1.5 text-xs text-mist-100">
                <button type="button" onclick="navigator.clipboard.writeText(document.getElementById('team-ref-link').value); window.dispatchEvent(new CustomEvent('toast', { detail: 'Referral link copied!' }));" class="shrink-0 rounded-lg bg-gold-400 px-2.5 py-1.5 text-xs font-bold text-night-900 hover:bg-gold-300">Copy</button>
            </div>
        </div>
    </div>

    <div class="divide-y divide-white/10 magic-panel">
        <x-spin-border />
        @if ($tops && $tops->count() > 1)
            <nav class="flex flex-wrap items-center gap-2 p-5 text-sm sm:px-6" aria-label="{{ __('Top members') }}">
                <span class="text-mist-300">{{ __('Members without a sponsor:') }}</span>
                @foreach ($tops as $top)
                    <a href="{{ route('admin.referrals.index', $top) }}" class="rounded-lg border px-3 py-1.5 font-medium {{ $top->is($member) ? 'border-brand-600 bg-white/15 text-gold-300' : 'border-white/20 text-mist-100 hover:bg-white/5' }}">{{ $top->name }}</a>
                @endforeach
            </nav>
        @endif

        <div x-data="{ tab: 'direct' }">
            <div class="flex border-b border-white/10 px-5 pt-3 sm:px-6 gap-2">
                <button
                    type="button"
                    @click="tab = 'direct'"
                    :class="tab === 'direct' ? 'border-b-2 border-gold-400 text-gold-300' : 'text-mist-300 hover:text-white'"
                    class="px-3 py-2.5 text-sm font-semibold transition"
                >
                    {{ __('Direct Referrals') }}
                </button>
                <button
                    type="button"
                    @click="tab = 'tree'"
                    :class="tab === 'tree' ? 'border-b-2 border-gold-400 text-gold-300' : 'text-mist-300 hover:text-white'"
                    class="px-3 py-2.5 text-sm font-semibold transition"
                >
                    {{ __('Referral Tree') }}
                </button>
            </div>

            <section x-show="tab === 'direct'" class="p-5 sm:p-6">
                @include('referrals.direct', ['referrals' => $direct])
            </section>

            <section x-show="tab === 'tree'" x-cloak class="p-5 sm:p-6">
                <h2 class="font-semibold text-white">{{ __('Referral tree') }}</h2>
                @if ($tree['children'])
                    @if ($perLevel->keys()->max() > $depth)
                        <p class="mt-1 text-sm text-mist-300">{{ __('Showing the first :n levels.', ['n' => $depth]) }}</p>
                    @endif
                    <ul class="mt-4 space-y-2">
                        @foreach ($tree['children'] as $node)
                            @include('referrals.node', ['node' => $node, 'open' => true])
                        @endforeach
                    </ul>
                @else
                    <p class="mt-3 text-sm text-mist-300">{{ __('Nobody has joined with this referral code yet.') }}</p>
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
