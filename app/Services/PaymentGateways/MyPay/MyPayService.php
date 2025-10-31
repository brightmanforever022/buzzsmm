<?php

namespace App\Services\PaymentGateways\MyPay;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class MyPayService
{
    public function createPayment($methodId, $user, $amount)
    {
        // $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
        // $currency = $helpers['currency'];
        // $settings = $helpers['settings'];

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $paymentData = [
            'merchant_id' => $extra['merchant_id'],
            'amount' => $amount,
            'currency' => 'USD',
            'description' => 'test',
            'return_url' => route('mypay.success'),
            'cancel_url' => route('mypay.cancel'),
        ];

        $client = new Client();
        $response = $client->post('https://api.mypay.com/payment', [
            'json' => $paymentData,
        ]);

        $responseData = json_decode($response->getBody(), true);

       dd($responseData);
    }
}
