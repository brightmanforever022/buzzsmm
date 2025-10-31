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
        if (Schema::connection('mysql')->hasTable('refill')) {
            DB::statement("ALTER TABLE refill MODIFY COLUMN refill_mode ENUM('manual', 'auto', 'paid_order')");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('refill')) {
            DB::statement("ALTER TABLE refill MODIFY COLUMN refill_mode ENUM('manual', 'auto')");
        }
    }
};
