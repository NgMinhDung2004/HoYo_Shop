<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Pricing snapshot
            $table->decimal('subtotal', 12, 2)->default(0);
            $table->string('discount_code')->nullable();
            $table->decimal('discount_amount', 12, 2)->default(0);

            $table->string('shipping_code')->nullable();
            $table->decimal('shipping_fee', 12, 2)->default(0);

            $table->decimal('total', 12, 2)->default(0);

            // Shipping address snapshot
            $table->string('province');
            $table->string('district');
            $table->string('ward');
            $table->string('street_address');
            $table->string('full_address')->nullable();

            // Order status
            $table->string('status')->default('pending');

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

