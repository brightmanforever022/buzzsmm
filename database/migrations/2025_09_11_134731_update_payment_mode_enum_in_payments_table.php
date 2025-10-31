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
        if (Schema::connection('mysql')->hasTable('payments')) {
            DB::connection('mysql')->statement(
                "ALTER TABLE `payments` MODIFY `payment_mode` ENUM('Manuel', 'Otomatik', 'Auto') NOT NULL DEFAULT 'Otomatik'"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('payments')) {
            DB::connection('mysql')->statement(
                "ALTER TABLE `payments` MODIFY `payment_mode` ENUM('Manuel', 'Otomatik') NOT NULL DEFAULT 'Otomatik'"
            );
        }
    }
};