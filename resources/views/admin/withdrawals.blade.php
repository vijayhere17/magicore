<x-app-layout>
    <x-slot name="title">{{ __('Admin — Withdrawals') }}</x-slot>
    <div class="mx-auto max-w-6xl space-y-6 px-4 py-6">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <h1 class="text-2xl font-bold text-white">Admin — Withdrawal Releases</h1>
            <div class="rounded-xl border border-white/10 bg-night-800 px-4 py-2 text-xs text-mist-200">
                Payout Wallet: <span class="font-mono text-gold-400">{{ $settings->payout_wallet_address }}</span>
            </div>
        </div>

        @if (session('status'))
            <div class="rounded-xl border border-emerald-400/40 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">{{ session('status') }}</div>
        @endif

        <div class="rounded-2xl border border-white/10 bg-night-800/80 p-6">
            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm text-mist-200">
                    <thead class="border-b border-white/10 text-xs uppercase text-mist-400">
                        <tr>
                            <th class="py-2 pr-4">User</th>
                            <th class="py-2 pr-4">Gross</th>
                            <th class="py-2 pr-4">Net (85%)</th>
                            <th class="py-2 pr-4">Status</th>
                            <th class="py-2">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/5">
                        @forelse ($withdrawals as $w)
                            <tr>
                                <td class="py-2.5 pr-4">{{ $w->user->name }}</td>
                                <td class="py-2.5 pr-4">{{ number_format((float) $w->amount, 2) }} USDT</td>
                                <td class="py-2.5 pr-4 font-semibold text-gold-400">{{ number_format((float) $w->net_amount, 2) }} USDT</td>
                                <td class="py-2.5 pr-4">{{ ucfirst($w->status ?? 'pending') }}</td>
                                <td class="py-2.5">
                                    @if (($w->status ?? 'pending') === 'pending')
                                        <form method="POST" action="{{ route('admin.withdrawals.approve', $w) }}" class="flex items-center gap-2">
                                            @csrf
                                            <input type="text" name="payout_tx_hash" placeholder="Payout TxHash (optional)" class="rounded-lg border border-white/10 bg-night-900 px-2 py-1 text-xs text-white">
                                            <button type="submit" class="rounded-lg bg-emerald-500 px-3 py-1 text-xs font-bold text-white">Approve &amp; Release</button>
                                        </form>
                                    @else
                                        <span class="text-xs text-mist-400">{{ $w->payout_tx_hash ? \Illuminate\Support\Str::limit($w->payout_tx_hash, 18) : 'Done' }}</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="py-4 text-center text-mist-400">No withdrawals yet.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="mt-4">{{ $withdrawals->links() }}</div>
        </div>
    </div>
</x-app-layout>
