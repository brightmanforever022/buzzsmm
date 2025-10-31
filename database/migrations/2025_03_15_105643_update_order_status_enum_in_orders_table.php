<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::connection('mysql')->hasTable('orders')) {
            DB::statement("ALTER TABLE orders CHANGE order_status order_status ENUM('pending', 'inprogress', 'completed', 'partial', 'processing', 'canceled', 'awaiting', 'refill pending', 'refill in-progress') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('orders')) {
            DB::statement("ALTER TABLE orders CHANGE order_status order_status ENUM('pending', 'inprogress', 'completed', 'partial', 'processing', 'canceled', 'awaiting') NOT NULL");
        }
    }
};
