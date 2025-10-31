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
        if (Schema::connection('mysql')->hasTable('service_updates')) {
            Schema::connection('mysql')->table('service_updates', function (Blueprint $table){
            // Schema::table('service_updates', function (Blueprint $table) {
                $table->text('update_msg')
                    ->charset('utf8mb4')
                    ->collation('utf8mb4_unicode_ci')
                    ->nullable(false)
                    ->change();

                $table->text('update_extra')
                    ->charset('utf8mb4')
                    ->collation('utf8mb4_unicode_ci')
                    ->nullable()
                    ->default(null)
                    ->change();
            });
        }

        // Schema::connection('mysql')->table('service_updates', function (Blueprint $table) {
        //     $table->text('update_msg')
        //         ->charset('utf8mb4')
        //         ->collation('utf8mb4_unicode_ci')
        //         ->nullable(false)
        //         ->change();

        //     $table->text('update_extra')
        //         ->charset('utf8mb4')
        //         ->collation('utf8mb4_unicode_ci')
        //         ->nullable()
        //         ->default(null)
        //         ->change();
        // });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
