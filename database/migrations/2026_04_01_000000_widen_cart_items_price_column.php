<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Khớp độ rộng cột với products.price (DECIMAL 12,2) để giá lớn không bị tràn.
     */
    public function up(): void
    {
        DB::statement('ALTER TABLE cart_items MODIFY price DECIMAL(12,2) NOT NULL');
    }

    public function down(): void
    {
        DB::statement('ALTER TABLE cart_items MODIFY price DECIMAL(10,2) NOT NULL');
    }
};
