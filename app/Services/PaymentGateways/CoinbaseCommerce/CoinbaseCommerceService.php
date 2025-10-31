<?php

namespace App\Services\PaymentGateways\CoinbaseCommerce;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class CoinbaseCommerceService
{
    
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        // $chargeData = [
        //     'name' => $user->name,
        //     'description' => 'test',
        //     'local_price' => [
        //         'amount' => $amount,
        //         'currency' => 'USD',
        //     ],
        //     'pricing_type' => 'fixed_price',
        // ];

        $amount = $amount;
        $currency = 'USD';
        $name = "test";
        $description = "test description";

        // $charge = $this->coinbaseService->createCharge($amount, $currency, $name, $description);

        // if ($charge) {
        //     return $charge;
        // }else {
        //     return false;
        //     // return redirect()->route('payment.failed')->with('error', 'Failed to create payment');
        // }
    }
}
