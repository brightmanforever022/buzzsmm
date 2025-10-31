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
                if (!Schema::connection('mysql')->hasColumn('clients', 'email_verification_code')) {
                    $table->string('email_verification_code')->nullable()->after('google2fa_secret');
                }

                if (!Schema::connection('mysql')->hasColumn('clients', 'email_code_expires_at')) {
                    $table->timestamp('email_code_expires_at')->nullable()->after('email_verification_code');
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
                if (Schema::connection('mysql')->hasColumn('clients', 'email_verification_code')) {
                    $table->dropColumn('email_verification_code');
                }

                if (Schema::connection('mysql')->hasColumn('clients', 'email_code_expires_at')) {
                    $table->dropColumn('email_code_expires_at');
                }
            });
        }
    }
};
