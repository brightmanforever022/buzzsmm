<?php

namespace App\Services\PaymentGateways\Squarepay;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class SquarepayService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $response = Http::withHeaders([
            'Authorization' => 'Bearer ' . $extra['api_key']
        ])
        ->post($extra['api_url'] . '/payments', [
            'amount' => $amount,
            'currency' => 'USD',
            'payment_details' => 'test',
        ]);

        return $response->json();

        dd($extra);
    }
}
