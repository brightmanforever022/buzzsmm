<?php

namespace App\Services\PaymentGateways\Payoneer;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class PayoneerService
{
    protected $client;
    public function __construct()
    {
        $this->client = new Client();
    }
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $data = [
            'amount' => $amount,
            'currency' => 'USD',
            'email' => $user->email,
            'description' => 'test',
        ];
        try {
            // $response = $this->client->post("{$extra['api_url']}/payment-request", [
            //     'headers' => [
            //         'Authorization' => 'Bearer ' . $extra['access_token'], 
            //         'Content-Type' => 'application/json',
            //     ],
            //     'json' => $data,
            // ]);
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $extra['access_token'],
                'Content-Type' => 'application/json',
            ])
            ->post("{$extra['api_url']}/payment-request", $data);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            Log::error("Payoneer API Error: " . $e->getMessage());
            return null;
        }
    }
}
