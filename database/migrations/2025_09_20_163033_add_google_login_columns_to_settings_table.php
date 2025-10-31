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
            Schema::connection('mysql')->table('settings', function (Blueprint $table) {
                if (!Schema::connection('mysql')->hasColumn('settings', 'google_login_enabled')) {
                    $table->boolean('google_login_enabled')->default(0)->after('new_order_comman_search');
                }
                if (!Schema::connection('mysql')->hasColumn('settings', 'google_client_id')) {
                    $table->string('google_client_id')->nullable()->after('google_login_enabled');
                }
                if (!Schema::connection('mysql')->hasColumn('settings', 'google_client_secret')) {
                    $table->string('google_client_secret')->nullable()->after('google_client_id');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('settings')) {
            Schema::connection('mysql')->table('settings', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('settings', 'google_login_enabled')) {
                    $table->dropColumn('google_login_enabled');
                }
                if (Schema::connection('mysql')->hasColumn('settings', 'google_client_id')) {
                    $table->dropColumn('google_client_id');
                }
                if (Schema::connection('mysql')->hasColumn('settings', 'google_client_secret')) {
                    $table->dropColumn('google_client_secret');
                }
            });
        }
    }
};
