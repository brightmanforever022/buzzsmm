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
        if (Schema::connection('mysql')->hasTable('services')) {
            DB::statement("ALTER TABLE services MODIFY COLUMN service_package ENUM('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17','18','19','20','21','22','23','24','25') NOT NULL");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('services')) {
            DB::statement("ALTER TABLE services MODIFY COLUMN service_package ENUM('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17') NOT NULL");
        }
    }
};
