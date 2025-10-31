<?php

namespace App\Services\PaymentGateways\Bucksmil;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use GuzzleHttp\Client;

class BucksmilService
{
    protected $client;

    public function __construct(Client $client)
    {
        $this->client = $client;
    }

    public function createPayment($method_id, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);

        $response = $this->client->post('https://api.bucksmil.com/create-payment', [
            'json' => [
                'amount' => $amount,
                'currency' => 'USD',
                'description' => 'test',
                'api_key' => $extra['api_key'],
                'api_secret' => $extra['secret_key'],
            ]
        ]);
        return json_decode($response->getBody()->getContents(), true);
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
