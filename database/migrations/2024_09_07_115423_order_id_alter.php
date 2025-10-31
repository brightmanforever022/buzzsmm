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
            $indexExists = DB::select("SHOW INDEX FROM orders WHERE Key_name = 'orders_order_id_unique'");
            if (empty($indexExists)) {
                Schema::connection('mysql')->table('orders', function (Blueprint $table) {
                    $table->unique('order_id'); 
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('orders')) {
            Schema::connection('mysql')->table('orders', function (Blueprint $table) {
                $table->dropUnique('orders_order_id_unique');
            });
        }
    }
};
