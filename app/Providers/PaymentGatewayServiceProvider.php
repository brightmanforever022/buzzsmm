<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
// use App\Services\PaymentGateways\PayPalService;
use App\Services\PaymentGateways\Razorpay\RazorpayService;

class PaymentGatewayServiceProvider extends ServiceProvider
{
    public function register()
    {
        // $this->app->singleton('PaymentGateway', function ($app) {
        //     $selectedGateway = config('payment_gateways.default_gateway', 'razorpay');

        //     switch ($selectedGateway) {
        //         // case 'paypal':
        //         //     return new PayPalService();
        //         case 'razorpay':
        //         default:
        //             return new RazorpayService();
        //     }
        // });
        $this->app->singleton(RazorpayService::class, function ($app) {
            return new RazorpayService();
        });
    }

    /**
     * Bootstrap services.
     */
    public function boot(): void
    {
        //
    }
}
