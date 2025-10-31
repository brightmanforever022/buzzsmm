<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::connection('mysql')->hasTable('clients')) {
            Schema::connection('mysql')->table('clients', function (Blueprint $table) {
                if (!Schema::connection('mysql')->hasColumn('clients', 'avatar')) {
                    $table->string('avatar')->nullable()->after('email_code_expires_at');
                }
                if (!Schema::connection('mysql')->hasColumn('clients', 'remember_token')) {
                    $table->rememberToken()->nullable()->after('password'); 
                }
            });
        }
    }

    public function down(): void
    {
        if (Schema::connection('mysql')->hasTable('clients')) {
            Schema::connection('mysql')->table('clients', function (Blueprint $table) {
                if (Schema::connection('mysql')->hasColumn('clients', 'avatar')) {
                    $table->dropColumn('avatar');
                }
                if (Schema::connection('mysql')->hasColumn('clients', 'remember_token')) {
                    $table->dropColumn('remember_token');
                }
            });
        }
    }
};
