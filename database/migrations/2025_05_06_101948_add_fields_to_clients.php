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
            if (!Schema::connection('mysql')->hasColumn('clients', 'whatsapp')) {
                $table->string('whatsapp')->nullable();
            }
            if (!Schema::connection('mysql')->hasColumn('clients', 'skype')) {
                $table->string('skype')->nullable();
            }
            if (!Schema::connection('mysql')->hasColumn('clients', 'website')) {
                $table->string('website')->nullable();
            }
            if (!Schema::connection('mysql')->hasColumn('clients', 'first_last_name')) {
                $table->string('first_last_name')->nullable();
            }
            if (!Schema::connection('mysql')->hasColumn('clients', 'phone')) {
                $table->string('phone')->nullable();
            }
            if (!Schema::connection('mysql')->hasColumn('clients', 'telegram')) {
                $table->string('telegram')->nullable();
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
            if (Schema::connection('mysql')->hasColumn('clients', 'whatsapp')) {
                $table->dropColumn('whatsapp');
            }
            if (Schema::connection('mysql')->hasColumn('clients', 'skype')) {
                $table->dropColumn('skype');
            }
            if (Schema::connection('mysql')->hasColumn('clients', 'website')) {
                $table->dropColumn('website');
            }
            if (Schema::connection('mysql')->hasColumn('clients', 'first_last_name')) {
                $table->dropColumn('first_last_name');
            }
            if (Schema::connection('mysql')->hasColumn('clients', 'phone')) {
                $table->dropColumn('phone');
            }
            if (Schema::connection('mysql')->hasColumn('clients', 'telegram')) {
                $table->dropColumn('telegram');
            }
            });
        }
    }
};
