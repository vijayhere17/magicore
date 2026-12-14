<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WalletSetting extends Model
{
    protected $fillable = [
        'deposit_wallet_address',
        'payout_wallet_address',
        'usdt_network',
        'usdt_contract_address',
        'updated_by',
    ];

    public static function current(): self
    {
        return self::firstOrCreate([], [
            'deposit_wallet_address' => config('magicor.deposit_wallet_address', '0x0000000000000000000000000000000000000000'),
            'payout_wallet_address' => config('magicor.payout_wallet_address', '0x0000000000000000000000000000000000000000'),
            'usdt_network' => 'BEP20',
            'usdt_contract_address' => '0x55d398326f99059fF775485246999027B3197955',
        ]);
    }
}
