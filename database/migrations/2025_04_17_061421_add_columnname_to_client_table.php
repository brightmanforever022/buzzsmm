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
        if (Schema::connection('mysql')->hasTable('clients')) {
            Schema::connection('mysql')->table('clients', function (Blueprint $table) {
                if (!Schema::connection('mysql')->hasColumn('clients', 'google2fa_secret')) {
                    $table->longText('google2fa_secret')->nullable();
                }

                if (!Schema::connection('mysql')->hasColumn('clients', 'qrCode')) {
                    $table->longText('qrCode')->nullable();
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('clients')) {
            Schema::connection('mysql')->table('clients', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('clients', 'google2fa_secret')) {
                    $table->dropColumn('google2fa_secret');
                }

                if (Schema::connection('mysql')->hasColumn('clients', 'qrCode')) {
                    $table->dropColumn('qrCode');
                }
            });
        }
    }
};
