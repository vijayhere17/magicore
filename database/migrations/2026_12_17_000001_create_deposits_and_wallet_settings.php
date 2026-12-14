<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('deposits', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->decimal('amount', 10, 2)->default(5.00);
            $table->string('tx_hash')->unique();
            $table->string('from_wallet')->nullable();
            $table->string('to_wallet');
            $table->string('network', 32)->default('BEP20');
            $table->string('status', 24)->default('pending');
            $table->foreignId('confirmed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('confirmed_at')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('wallet_settings', function (Blueprint $table) {
            $table->id();
            $table->string('deposit_wallet_address')->default('0x0000000000000000000000000000000000000000');
            $table->string('payout_wallet_address')->default('0x0000000000000000000000000000000000000000');
            $table->string('usdt_network', 32)->default('BEP20');
            $table->string('usdt_contract_address')->default('0x55d398326f99059fF775485246999027B3197955');
            $table->foreignId('updated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::table('withdrawals', function (Blueprint $table) {
            if (! Schema::hasColumn('withdrawals', 'status')) {
                $table->string('status', 24)->default('pending')->after('net_amount');
            }
            if (! Schema::hasColumn('withdrawals', 'payout_tx_hash')) {
                $table->string('payout_tx_hash')->nullable()->after('status');
            }
            if (! Schema::hasColumn('withdrawals', 'reviewed_by')) {
                $table->foreignId('reviewed_by')->nullable()->constrained('users')->nullOnDelete()->after('payout_tx_hash');
            }
            if (! Schema::hasColumn('withdrawals', 'reviewed_at')) {
                $table->timestamp('reviewed_at')->nullable()->after('reviewed_by');
            }
        });
    }

    public function down(): void
    {
        Schema::table('withdrawals', function (Blueprint $table) {
            $cols = array_filter(['status', 'payout_tx_hash', 'reviewed_by', 'reviewed_at'], fn ($c) => Schema::hasColumn('withdrawals', $c));
            if ($cols) {
                $table->dropColumn($cols);
            }
        });
        Schema::dropIfExists('wallet_settings');
        Schema::dropIfExists('deposits');
    }
};
