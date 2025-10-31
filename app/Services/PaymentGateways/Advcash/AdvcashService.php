<?php

namespace App\Services\PaymentGateways\Advcash;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use GuzzleHttp\Client;

class AdvcashService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $client = new Client();
        
        $apiKey = $extra['api_key'];
        $merchantAccount = $extra['merchant_account'];

        $data = [
            'amount' => $amount,
            'currency' => 'USD',
            'merchant_account' => $merchantAccount,
            'return_url' => route('advcash.success'),
            'cancel_url' => route('advcash.fail'),
            'order_id' => uniqid()
        ];

        $response = $client->post($extra['end_point'].'/payment/init', [
            'json' => $data,
            'headers' => [
                'Authorization' => 'Bearer ' . $apiKey,
            ]
        ]);

        $responseBody = json_decode($response->getBody()->getContents());

        if ($responseBody->status == 'success') {
            return redirect($responseBody->payment_url);
        } else {
            return back()->with('error', 'Payment initiation failed.');
        }

    }
}
