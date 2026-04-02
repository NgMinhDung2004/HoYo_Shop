<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->string('payment_method', 20)->nullable()->after('status'); // cod|momo
            $table->string('payment_status', 30)->default('unpaid')->after('payment_method'); // unpaid|paid|failed

            $table->string('momo_request_id', 64)->nullable()->after('payment_status');
            $table->string('momo_order_id', 64)->nullable()->after('momo_request_id');
            $table->string('momo_trans_id', 64)->nullable()->after('momo_order_id');
            $table->string('momo_result_code', 16)->nullable()->after('momo_trans_id');
            $table->string('momo_message')->nullable()->after('momo_result_code');

            $table->timestamp('paid_at')->nullable()->after('momo_message');
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'payment_method',
                'payment_status',
                'momo_request_id',
                'momo_order_id',
                'momo_trans_id',
                'momo_result_code',
                'momo_message',
                'paid_at',
            ]);
        });
    }
};

