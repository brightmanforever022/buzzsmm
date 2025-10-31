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
        if (Schema::connection('mysql')->hasTable('service_api')) {
            DB::connection('mysql')->statement(
                "ALTER TABLE `service_api` MODIFY `currency` VARCHAR(10) NULL"
            );
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('service_api')) {
            DB::connection('mysql')->statement(
                "ALTER TABLE `service_api` MODIFY `currency` ENUM('INR', 'USD', 'EUR') CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci NULL"
            );
        }
    }
};
