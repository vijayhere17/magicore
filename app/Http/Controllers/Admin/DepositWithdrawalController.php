<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Deposit;
use App\Models\WalletSetting;
use App\Models\Withdrawal;
use App\Services\Referral\MemberJoinService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DepositWithdrawalController extends Controller
{
    public function deposits(): View
    {
        return view('admin.deposits', [
            'deposits' => Deposit::with('user')->latest()->paginate(25),
            'settings' => WalletSetting::current(),
        ]);
    }

    public function confirmDeposit(Request $request, Deposit $deposit, MemberJoinService $joinService): RedirectResponse
    {
        if ($deposit->status !== Deposit::PENDING) {
            return back()->with('error', __('Deposit already processed.'));
        }

        DB::transaction(function () use ($request, $deposit, $joinService) {
            $deposit->update([
                'status' => Deposit::CONFIRMED,
                'confirmed_by' => $request->user()->id,
                'confirmed_at' => now(),
            ]);

            $member = $deposit->user;
            if (! $member->isActivated()) {
                $joinService->activate($member);
            }
        });

        return back()->with('status', __('Deposit confirmed and user activated in Circle 1.'));
    }

    public function rejectDeposit(Request $request, Deposit $deposit): RedirectResponse
    {
        if ($deposit->status !== Deposit::PENDING) {
            return back()->with('error', __('Deposit already processed.'));
        }

        $deposit->update([
            'status' => Deposit::REJECTED,
            'confirmed_by' => $request->user()->id,
            'confirmed_at' => now(),
        ]);

        return back()->with('status', __('Deposit rejected.'));
    }

    public function updateWallets(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'deposit_wallet_address' => ['required', 'string', 'max:120'],
            'payout_wallet_address' => ['required', 'string', 'max:120'],
            'usdt_network' => ['required', 'in:BEP20,TRC20'],
            'usdt_contract_address' => ['required', 'string', 'max:120'],
        ]);

        $settings = WalletSetting::current();
        $settings->update($validated + ['updated_by' => $request->user()->id]);

        return back()->with('status', __('Company Deposit & Payout wallet addresses updated.'));
    }

    public function withdrawals(): View
    {
        return view('admin.withdrawals', [
            'withdrawals' => Withdrawal::with('user')->latest()->paginate(25),
            'settings' => WalletSetting::current(),
        ]);
    }

    public function approveWithdrawal(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $validated = $request->validate([
            'payout_tx_hash' => ['nullable', 'string', 'max:120'],
        ]);

        $withdrawal->update([
            'status' => 'approved',
            'payout_tx_hash' => $validated['payout_tx_hash'] ?? null,
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', __('Withdrawal approved & marked released from Payout Wallet.'));
    }

    public function rejectWithdrawal(Request $request, Withdrawal $withdrawal): RedirectResponse
    {
        $withdrawal->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        return back()->with('status', __('Withdrawal rejected.'));
    }
}
