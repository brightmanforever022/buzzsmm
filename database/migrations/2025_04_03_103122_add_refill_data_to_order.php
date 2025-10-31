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
        if (Schema::connection('mysql')->hasTable('orders')) {
            Schema::connection('mysql')->table('orders', function (Blueprint $table){
                if (!Schema::connection('mysql')->hasColumn('orders', 'refill_order_id')) {
                    $table->integer('refill_order_id')->nullable()->after('order_where'); // main order id
                }

                if (!Schema::connection('mysql')->hasColumn('orders', 'refill_data')) {
                    $table->longText('refill_data')->nullable(); // refill_id, refill_type
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('orders')) {
            Schema::connection('mysql')->table('orders', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('orders', 'refill_order_id')) {
                    $table->dropColumn('refill_order_id');
                }
                if (Schema::connection('mysql')->hasColumn('orders', 'refill_data')) {
                    $table->dropColumn('refill_data');
                }
            });
        }
    }
};
