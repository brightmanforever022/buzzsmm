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
        if (Schema::connection('mysql')->hasTable('payment_methods_details')) {
            Schema::connection('mysql')->table('payment_methods_details', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('payment_methods_details', 'method_extras')) {
                    $table->longText('method_extras')->nullable()->default(null)->change();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('payment_methods_details')) {
            Schema::connection('mysql')->table('payment_methods_details', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('payment_methods_details', 'method_extras')) {
                    $table->longText('method_extras')->nullable()->default(null)->change();
                }
            });
        }
    }
};
