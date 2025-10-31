<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\File;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Run BaseTablesSeeder first to create essential tables
        try {
            $this->call(BaseTablesSeeder::class);
            echo "BaseTablesSeeder: ✅ SUCCESS\n";
        } catch (\Exception $e) {
            echo "BaseTablesSeeder: ❌ FAILED - " . $e->getMessage() . "\n";
        }
        
        $seedersPath = database_path('seeders');

        // Get all PHP files in the seeders folder except this file (DatabaseSeeder.php) and BaseTablesSeeder.php
        $files = File::files($seedersPath);

        $seeders = [];
        foreach ($files as $file) {
            $fileName = $file->getFilename();

            if ($fileName === 'DatabaseSeeder.php' || $fileName === 'BaseTablesSeeder.php') {
                continue; // Skip
            }

            // Extract class name from filename
            $className = pathinfo($fileName, PATHINFO_FILENAME);

            // Add full namespace for the seeder class
            $seeders[] = "Database\\Seeders\\$className";
        }

        foreach ($seeders as $seeder) {
            try {
                $this->call($seeder);
                echo "$seeder: ✅ SUCCESS\n";
            } catch (\Exception $e) {
                echo "$seeder: ❌ FAILED - " . $e->getMessage() . "\n";
            }
        }
    }
}
