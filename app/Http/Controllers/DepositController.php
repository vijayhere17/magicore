<?php

namespace App\Http\Controllers;

use App\Models\Deposit;
use App\Models\WalletSetting;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DepositController extends Controller
{
    public function index(Request $request): View
    {
        $settings = WalletSetting::current();
        $amount = '5.00';

        // EIP-681 URI for BEP20 USDT (18 decimals: 5 * 10^18 = 5000000000000000000) or TRC20 URI
        $qrPayload = strtoupper($settings->usdt_network) === 'TRC20'
            ? "tron:{$settings->deposit_wallet_address}?amount=5"
            : "ethereum:{$settings->usdt_contract_address}@56/transfer?address={$settings->deposit_wallet_address}&uint256=5000000000000000000";

        $deposits = Deposit::where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return view('member.deposit', [
            'settings' => $settings,
            'amount' => $amount,
            'qrPayload' => $qrPayload,
            'deposits' => $deposits,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tx_hash' => ['required', 'string', 'min:10', 'max:120', 'unique:deposits,tx_hash'],
            'from_wallet' => ['nullable', 'string', 'max:120'],
        ]);

        $settings = WalletSetting::current();

        Deposit::create([
            'user_id' => $request->user()->id,
            'amount' => 5.00,
            'tx_hash' => trim($validated['tx_hash']),
            'from_wallet' => $validated['from_wallet'] ? trim($validated['from_wallet']) : null,
            'to_wallet' => $settings->deposit_wallet_address,
            'network' => $settings->usdt_network,
            'status' => Deposit::PENDING,
        ]);

        return back()->with('status', __('Deposit submitted (5.00 USDT). Waiting for admin confirmation.'));
    }
}
