<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PagesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Define the data to be inserted
        $data = [
            ['page_name' => 'Dripfeeds', 'page_get' => 'dripfeeds'],
            ['page_name' => 'Subscriptions', 'page_get' => 'subscriptions'],
            ['page_name' => 'API', 'page_get' => 'api'],
            ['page_name' => 'Refills', 'page_get' => 'refills'],
            ['page_name' => 'Signup', 'page_get' => 'signup'],
        ];

        // Insert data into the pages table
        DB::connection('mysql')->table('pages')->insert($data);
    }
}
