<?php

namespace App\Services\PaymentGateways\Enot;

use App\Models\{PaymentMethod, PanelOrder};
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class EnotService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        $url = "https://api.enot.io/payment"; 

        $payload = [
            'amount' => $amount,
            'order_id' => unique(),
            'description' => 'test',
            'payment_method' => 'USD',
            'extra_data' => 'test extra'
        ];

        $response = Http::post($url, $payload);

        if ($response->successful()) {
            return $response->json()['payment_url']; 
        }

        return null;

    }
}
