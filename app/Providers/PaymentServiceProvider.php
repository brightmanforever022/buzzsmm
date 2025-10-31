<?php
namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use App\Services\Payment\PaymentManager;

class PaymentServiceProvider extends ServiceProvider
{
    /**
     * Register services.
     *
     * @return void
     */
    public function register()
    {
        $this->app->singleton(PaymentManager::class, function ($app) {
            return new PaymentManager();
        });
    }

    /**
     * Bootstrap services.
     *
     * @return void
     */
    public function boot()
    {
        //
    }
}