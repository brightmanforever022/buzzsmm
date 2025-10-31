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
                if (!Schema::hasColumn('settings', 'homepage_title')) {
                    $table->string('homepage_title', 100);
                }
        
                if (!Schema::hasColumn('settings', 'homepage_desc')) {
                    $table->text('homepage_desc');
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
