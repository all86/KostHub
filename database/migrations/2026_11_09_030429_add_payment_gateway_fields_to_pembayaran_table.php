<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->string('snap_token')->nullable()->after('bukti_transfer');
            $table->string('channel_pembayaran')->nullable()->after('snap_token');
            $table->string('gateway_order_id')->nullable()->after('channel_pembayaran');
            $table->text('gateway_payload')->nullable()->after('gateway_order_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('pembayaran', function (Blueprint $table) {
            $table->dropColumn(['snap_token', 'channel_pembayaran', 'gateway_order_id', 'gateway_payload']);
        });
    }
};
