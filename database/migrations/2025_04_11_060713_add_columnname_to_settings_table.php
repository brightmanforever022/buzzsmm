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
        if (Schema::connection('mysql')->hasTable('settings')) {
            if (!Schema::connection('mysql')->hasColumn('settings', 'new_order_comman_search')) {
                Schema::connection('mysql')->table('settings', function (Blueprint $table) {
                    $table->string('new_order_comman_search')->nullable();
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('settings')) {
            if (Schema::connection('mysql')->hasColumn('settings', 'new_order_comman_search')) {
                Schema::connection('mysql')->table('settings', function (Blueprint $table) {
                    $table->dropColumn('new_order_comman_search');
                });
            }
        }
    }
};
