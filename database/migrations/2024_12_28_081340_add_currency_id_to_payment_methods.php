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
        if (Schema::connection('mysql')->hasTable('payment_methods')) {
            if (!Schema::connection('mysql')->hasColumn('payment_methods', 'currency_id')) {
                Schema::connection('mysql')->table('payment_methods', function (Blueprint $table){
                    $table->longText('currency_id')->nullable()->after('id');
                });
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('payment_methods')) {
            Schema::connection('mysql')->table('payment_methods', function (Blueprint $table) {
                $table->dropColumn('currency_id');
            });
        }
    }
};
