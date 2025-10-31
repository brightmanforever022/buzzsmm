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
            Schema::connection('mysql')->table('payments', function (Blueprint $table) {
                if (!Schema::connection('mysql')->hasColumn('payments', 'memo')) {
                    $table->longText('memo')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('payments')) {
            Schema::connection('mysql')->table('payments', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('payments', 'memo')) {
                    $table->dropColumn('memo');
                }
            });
        }
    }
};
