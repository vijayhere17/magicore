<?php

namespace App\Http\Controllers;

use App\Services\Referral\MemberJoinService;
use DomainException;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

/**
 * The 5 USDT demo activation: pays from the demo balance and enters Circle 1. The request carries no amount, sponsor or position:
 * the server decides all of them.
 */
class CircleJoinController extends Controller
{
    public function __invoke(Request $request, MemberJoinService $joins): RedirectResponse
    {
        if (! $request->user()->isActivated()) {
            return redirect()->route('deposit.index')
                ->with('status', __('Send 5.00 USDT to the Company Wallet and submit your TxHash to activate Circle 1.'));
        }

        return redirect()->route('circles.show', 1);
    }
}
