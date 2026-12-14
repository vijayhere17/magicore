<x-app-layout>
    <x-slot name="title">{{ __('My Wallet') }}</x-slot>

    <x-slot name="header">
        <h1 class="text-xl font-semibold text-white">{{ __('My Wallet') }}</h1>
        <p class="mt-1 text-sm text-mist-300">{{ __('Manage your USDT balance, income breakdown, and transactions.') }}</p>
    </x-slot>

    {{-- Compact 2x2 Income Cards --}}
    <div class="mb-5 grid grid-cols-2 gap-3">
        @foreach ([
            ['received', __('Total Income')],
            ['held', __('Held for Upgrade')],
            ['circle', __('Circle Income')],
            ['table', __('Magic Table')],
            ['referral', __('Referral Income')],
            ['value_back', __('Value Back')],
            ['royalty', __('Royalty')],
            ['salary', __('Salary')],
        ] as [$key, $label])
            <div class="magic-panel px-4 py-3">
                <p class="text-xs font-medium text-mist-300">{{ $label }}</p>
                <p class="mt-1 text-lg font-extrabold text-white">{{ number_format((float) $summary[$key], 2) }} <span class="text-xs font-semibold text-gold-300">USDT</span></p>
            </div>
        @endforeach
    </div>

    <div class="magic-panel">
        <x-spin-border />
        <section>
            <h2 class="px-5 pt-5 font-semibold text-white sm:px-6">{{ __('Transactions') }}</h2>
            @include('wallet.partials.ledger', ['isOut' => fn ($entry) => $entry->toAccount->user_id !== auth()->id()])
        </section>
    </div>
</x-app-layout>
