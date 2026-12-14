<x-app-layout>
    <x-slot name="title">{{ __('Admin — Deposits') }}</x-slot>
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6">
        <h1 class="text-2xl font-bold text-white">Admin — 5 USDT Deposits &amp; Wallet Settings</h1>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('status') }}</div>
        @endif
        @if (session('error'))
            <div class="rounded-xl border border-rose-400/40 bg-rose-500/10 px-4 py-3 text-sm text-rose-200">{{ session('error') }}</div>
        @endif

        {{-- Wallet Settings --}}
        <form method="POST" action="{{ route('admin.wallets.update') }}" class="rounded-2xl border border-white/10 bg-night-800/80 p-6 space-y-4">
            @csrf
            <h2 class="text-lg font-bold text-white">Company Deposit &amp; Payout Wallets</h2>
            <div class="grid gap-4 md:grid-cols-2">
                <div>
                    <label class="block text-xs font-semibold text-mist-300">Company Main Deposit Wallet (Receives 5 USDT)</label>
                    <input type="text" name="deposit_wallet_address" value="{{ $settings->deposit_wallet_address }}" required class="mt-1 w-full rounded-lg border border-white/10 bg-night-900 px-3 py-2 text-sm font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mist-300">Separate Payout Wallet (Releases Withdrawals)</label>
                    <input type="text" name="payout_wallet_address" value="{{ $settings->payout_wallet_address }}" required class="mt-1 w-full rounded-lg border border-white/10 bg-night-900 px-3 py-2 text-sm font-mono text-white">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mist-300">USDT Network</label>
                    <select name="usdt_network" class="mt-1 w-full rounded-lg border border-white/10 bg-night-900 px-3 py-2 text-sm text-white">
                        <option value="BEP20" @selected($settings->usdt_network === 'BEP20')>BEP20 (BSC)</option>
                        <option value="TRC20" @selected($settings->usdt_network === 'TRC20')>TRC20 (TRON)</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-semibold text-mist-300">USDT Contract Address</label>
                    <input type="text" name="usdt_contract_address" value="{{ $settings->usdt_contract_address }}" required class="mt-1 w-full rounded-lg border border-white/10 bg-night-900 px-3 py-2 text-sm font-mono text-white">
                </div>
            </div>
            <button type="submit" class="rounded-xl bg-gold-400 px-4 py-2 text-sm font-bold text-night-900 hover:bg-gold-300">Save Wallet Settings</button>
        </form>

        {{-- Deposits Table --}}
        <div class="rounded-2xl border border-white/10 bg-night-800/80 p-6">
            <h2 class="text-lg font-bold text-white">User 5 USDT Deposits</h2>
            <div class="mt-4 overflow-x-auto">
                <table class="w-full text-left text-sm text-mist-200">
                    <thead class="border-b border-white/10 text-xs uppercase text-mist-400">
                        <tr>
                            <th class="py-2 pr-4">User</th>
                            <th class="py-2 pr-4">Amount</th>
                            <th class="py-2 pr-4">TxHash</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($deposits as $deposit)
                            <tr>
                                <td class="py-2.5 pr-4">{{ $deposit->user->name }} ({{ $deposit->user->email }})</td>
                                <td class="py-2.5 pr-4 font-semibold text-white">{{ number_format((float) $deposit->amount, 2) }} USDT</td>
                                <td class="py-2.5 pr-4 font-mono text-xs">{{ $deposit->tx_hash }}</td>
                                <td class="py-2.5 pr-4">{{ ucfirst($deposit->status) }}</td>
                                <td class="py-2.5 flex gap-2">
                                    @if ($deposit->status === 'pending')
                                        <form method="POST" action="{{ route('admin.deposits.confirm', $deposit) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-500 px-3 py-1 text-xs font-bold text-white">Confirm &amp; Activate</button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.deposits.reject', $deposit) }}">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-rose-500 px-3 py-1 text-xs font-bold text-white">Reject</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-mist-400">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-mist-400">No deposits yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $deposits->links() }}</div>
        </div>
    </div>
</x-app-layout>
