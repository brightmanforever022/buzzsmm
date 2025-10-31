<?php

namespace App\Services\PaymentGateways\CashMall;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use GuzzleHttp\Client;

class CashMallService
{
    protected $client;
    protected $apiKey;
    protected $apiUrl;

    public function __construct(Client $client)
    {
        $this->client = $client;
        // $this->apiKey = env('CASHMALL_API_KEY');
        // $this->apiUrl = env('CASHMALL_API_URL');
    }

    public function createPayment($method_id, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);

        try {
            $response = $this->client->post($extra['api_url'] . '/create-payment', [
                'json' => [
                    'amount' => $amount,
                    'currency' => 'USD',
                    'description' => 'test',
                    'email' => $user->email,
                    'return_url' => route('cashmall.return'),
                    'cancel_url' => route('cashmall.cancel'),
                    'api_key' => $extra['api_key'],
                ],
            ]);
            return json_decode($response->getBody()->getContents(), true);
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }
    }

    public function verifyPayment($paymentId)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);

        $response = $this->client->get('https://api.bucksmil.com/verify-payment', [
            'query' => [
                'payment_id' => $paymentId,
                'api_key' => $extra['api_key'],
            ]
        ]);
        return json_decode($response->getBody()->getContents(), true);
    }
}
