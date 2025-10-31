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
        if (Schema::connection('mysql')->hasTable('services')) {
            if (!Schema::connection('mysql')->hasColumn('services', 'subscription_type')) {
                Schema::connection('mysql')->table('services', function (Blueprint $table){
                    $table->integer('subscription_type')->nullable()->after('service_package');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('services')) {
            if (Schema::connection('mysql')->hasColumn('services', 'subscription_type')) {
                Schema::connection('mysql')->table('services', function (Blueprint $table) {
                    $table->dropColumn('subscription_type');
                });
            }
        }
    }
};
