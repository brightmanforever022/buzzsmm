<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ThemesTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::connection('mysql')->table('themes')->updateOrInsert(
            ['theme_name' => 'Simple'],
            [
                'theme_dirname' => 'simple',
                'theme_extras' => '{"default":"Simple"}'
            ]
        );

        DB::connection('mysql')->table('themes')->updateOrInsert(
            ['theme_name' => 'Classic'],
            [
                'theme_dirname' => 'bootstrap',
                'theme_extras' => '{"red":"Red","green":"Green","orange":"Orange","purple":"Purple","pink":"Pink","skyblue":"Skyblue"}'
            ]
        );
    }
}
