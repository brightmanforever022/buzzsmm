<?php

namespace App\Providers;

use App\Models\Setting;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;
use App\Services\EncdecPaytm;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
        $this->app->singleton(EncdecPaytm::class, function ($app) {
            return new EncdecPaytm();
        });
        require_once app_path('Helpers/helpers.php');
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        $generalSettings = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
            }
        } catch (\Exception $e) {
            $generalSettings = null;
        }
        View::share('generalSettings', $generalSettings);
        Schema::defaultStringLength(191);
        
        try {
            if (Schema::hasTable('settings')) {
                Artisan::call('migrate --path=/database/migrations/2024_08_01_095211_update_settings_table.php');
            }
            if (Schema::hasTable('orders')) {
                Artisan::call('migrate --path=/database/migrations/2024_09_07_115423_order_id_alter.php');
            }
        } catch (\Exception $e) {
        }
        if (Schema::hasTable('themes')) {
            // if (!config('app.migrations_seeded')) {
                Artisan::call('db:seed --class=ThemesTableSeeder'); 
                config(['app.migrations_seeded' => true]);
            // }
        }
    }
}
