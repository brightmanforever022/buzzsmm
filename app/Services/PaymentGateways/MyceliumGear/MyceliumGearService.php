<?php

namespace App\Services\PaymentGateways\MyceliumGear;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use GuzzleHttp\Client;

class MyceliumGearService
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
        $response = $this->client->post('https://api.mycelium.com/v1/payments', [
            'json' => [
                'merchant_id' => $extra['merchant_id'],
                'amount' => $amount,
                'currency' => 'USD',
                'description' => 'Payment for Order #123',
                'redirect_url' => route('mycelium.success'),
            ],
            'headers' => [
                'Authorization' => 'Bearer ' . $extra['api_key'],
            ],
        ]);

        $paymentData = json_decode($response->getBody(), true);

        return redirect($paymentData['checkout_url']);

    }
}
