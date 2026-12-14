
<x-app-layout>
    <x-slot name="title">{{ __('Deposit 5 USDT') }}</x-slot>

    <div class="mx-auto max-w-lg space-y-4 px-3 py-4">

        {{-- Main Payment Card --}}
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-night-800/90 shadow-xl">

            {{-- QR CODE FIRST --}}
            <div class="px-4 pt-5 pb-3 text-center">

                <div class="mb-3">
                    <span class="rounded-full border border-emerald-400/20 bg-emerald-400/10 px-3 py-1 text-xs font-bold text-emerald-300">
                        ● Secure Payment
                    </span>
                </div>

                <h2 class="text-lg font-bold text-white">
                    Scan QR Code to Pay
                </h2>

                <p class="mt-1 text-xs text-mist-300">
                    Scan using your supported crypto wallet
                </p>

                <div class="mx-auto mt-4 inline-block rounded-2xl bg-white p-2 shadow-xl">
                    <img
                        src="https://api.qrserver.com/v1/create-qr-code/?size=280x280&data={{ urlencode($qrPayload) }}"
                        alt="USDT Deposit QR Code"
                        width="280"
                        height="280"
                        class="h-56 w-56 object-contain"
                    >
                </div>

            </div>

            {{-- PRICE BELOW QR --}}
            <div class="mx-4 mb-4 rounded-2xl border border-amber-400/30 bg-gradient-to-r from-purple-900 to-pink-900 px-4 py-4 text-center">

                <p class="text-xs font-bold uppercase tracking-widest text-white/70">
                    Total Payment Amount
                </p>

                <div class="mt-2 flex items-center justify-center gap-2">
                    <span class="text-4xl font-black text-white">
                        5.00
                    </span>

                    <span class="rounded-lg bg-white/15 px-3 py-2 text-sm font-bold text-amber-300">
                        USDT
                    </span>
                </div>

                <p class="mt-2 text-xs text-white/70">
                    Circle 1 Activation
                </p>

            </div>

            {{-- NETWORK --}}
            <div class="mx-4 rounded-xl border border-white/10 bg-night-900 px-3 py-3">

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <p class="text-xs text-mist-400">Payment Network</p>
                        <p class="mt-1 text-sm font-bold text-white">
                            {{ $settings->usdt_network }}
                        </p>
                    </div>

                    <span class="rounded-lg bg-emerald-500/10 px-3 py-2 text-xs font-bold text-emerald-300">
                        Network Active
                    </span>
                </div>

            </div>

            {{-- WALLET ADDRESS --}}
            <div class="space-y-2 px-4 py-4">

                <div class="flex items-center justify-between">
                    <label class="text-sm font-bold text-white">
                        Company Wallet Address
                    </label>

                    <span class="text-xs text-mist-400">
                        Official Wallet
                    </span>
                </div>

                <div class="flex items-center gap-2">

                    <input
                        type="text"
                        readonly
                        id="company-deposit-wallet"
                        value="{{ $settings->deposit_wallet_address }}"
                        class="min-w-0 flex-1 rounded-lg border border-white/10 bg-night-900 px-3 py-3 font-mono text-xs text-white outline-none"
                    >

                    <button
                        type="button"
                        onclick="navigator.clipboard.writeText(document.getElementById('company-deposit-wallet').value).then(() => { this.innerText = 'Copied!'; setTimeout(() => this.innerText = 'Copy', 1500); }).catch(() => alert('Copy failed. Please copy manually.'))"
                        style="background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%); color: #1E1230; border: 1px solid #FCD34D;"
                        class="shrink-0 rounded-lg px-4 py-3 text-xs font-extrabold shadow-md transition hover:brightness-110"
                    >
                        Copy
                    </button>

                </div>

                <p class="text-xs text-mist-400">
                    Verify the wallet address and network before sending.
                </p>

            </div>

            {{-- TRANSACTION FORM --}}
            <div class="border-t border-white/10 p-4">

                @if (session('status'))
                    <div class="mb-3 rounded-xl border border-emerald-400/30 bg-emerald-500/10 p-3 text-sm text-emerald-300">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-3 rounded-xl border border-rose-400/30 bg-rose-500/10 p-3 text-sm text-rose-300">
                        <ul class="list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <h3 class="mb-1 text-base font-bold text-white">
                    Confirm Your Payment
                </h3>

                <p class="mb-4 text-xs text-mist-400">
                    Submit your transaction details after payment.
                </p>

                <form method="POST" action="{{ route('deposit.store') }}" class="space-y-3">
                    @csrf

                    {{-- Transaction Hash --}}
                    <div>
                        <label for="tx_hash" class="mb-1.5 block text-xs font-semibold text-mist-300">
                            Transaction Hash (TxID) *
                        </label>

                        <input
                            type="text"
                            name="tx_hash"
                            id="tx_hash"
                            required
                            placeholder="Enter transaction hash"
                            value="{{ old('tx_hash') }}"
                            class="w-full rounded-lg border border-white/10 bg-night-900 px-3 py-3 text-sm text-white placeholder-mist-400 outline-none transition focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        >
                    </div>

                    {{-- Sending Wallet --}}
                    <div>
                        <label for="from_wallet" class="mb-1.5 block text-xs font-semibold text-mist-300">
                            Your Sending Wallet
                            <span class="font-normal text-mist-400">(Optional)</span>
                        </label>

                        <input
                            type="text"
                            name="from_wallet"
                            id="from_wallet"
                            placeholder="Enter your wallet address"
                            value="{{ old('from_wallet') }}"
                            class="w-full rounded-lg border border-white/10 bg-night-900 px-3 py-3 text-sm text-white placeholder-mist-400 outline-none transition focus:border-amber-400 focus:ring-1 focus:ring-amber-400"
                        >
                    </div>

                   
<button
    type="submit"
    style="background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%); color: #1E1230; border: 1px solid #FCD34D;"
    class="flex w-full items-center justify-center gap-2 rounded-xl px-4 py-4 text-sm font-extrabold shadow-lg shadow-amber-500/20 transition duration-200 hover:brightness-110 active:scale-[0.98]"
>
    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
        <path stroke-linecap="round" stroke-linejoin="round"
            stroke-width="2" d="M5 12h14m-7-7l7 7-7 7"/>
    </svg>

    Submit 5 USDT Deposit
</button>


                </form>

            </div>

            {{-- FOOTER --}}
            <div class="border-t border-white/10 bg-night-900/50 px-4 py-3 text-center">
                <p class="text-xs text-mist-400">
                    Payment verification is subject to blockchain confirmation.
                </p>
            </div>

        </div>

        {{-- DEPOSIT HISTORY --}}
        <div class="overflow-hidden rounded-2xl border border-white/10 bg-night-800/90 p-4">

            <div class="mb-3 flex items-center justify-between">
                <div>
                    <h2 class="text-base font-bold text-white">
                        Deposit History
                    </h2>

                    <p class="mt-1 text-xs text-mist-400">
                        Your previous transactions
                    </p>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[440px] text-left text-xs text-mist-200">

                    <thead>
                        <tr class="border-b border-white/10 text-mist-400">
                            <th class="py-2 pr-3">Date</th>
                            <th class="py-2 pr-3">Amount</th>
                            <th class="py-2 pr-3">TxHash</th>
                            <th class="py-2">Status</th>
                        </tr>
                    </thead>

                    <tbody class="divide-y divide-white/5">

                        @forelse ($deposits as $deposit)

                            <tr>
                                <td class="py-3 pr-3">
                                    {{ $deposit->created_at->format('d M Y, H:i') }}
                                </td>

                                <td class="py-3 pr-3 font-bold text-white">
                                    {{ number_format((float) $deposit->amount, 2) }} USDT
                                </td>

                                <td class="py-3 pr-3 font-mono">
                                    {{ \Illuminate\Support\Str::limit($deposit->tx_hash, 15) }}
                                </td>

                                <td class="py-3">
                                    <span class="inline-flex rounded-full px-2 py-1 text-[10px] font-bold
                                        {{ $deposit->status === 'confirmed'
                                            ? 'bg-emerald-500/10 text-emerald-300'
                                            : ($deposit->status === 'rejected'
                                                ? 'bg-rose-500/10 text-rose-300'
                                                : 'bg-amber-500/10 text-amber-300') }}">
                                        {{ ucfirst($deposit->status) }}
                                    </span>
                                </td>
                            </tr>

                        @empty

                            <tr>
                                <td colspan="4" class="py-5 text-center text-mist-400">
                                    No deposits submitted yet.
                                </td>
                            </tr>

                        @endforelse

                    </tbody>
                </table>
            </div>

        </div>

    </div>
</x-app-layout>
