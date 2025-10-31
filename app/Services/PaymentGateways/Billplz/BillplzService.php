<?php

namespace App\Services\PaymentGateways\Billplz;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use GuzzleHttp\Client;

class BillplzService
{
    protected $client;
    protected $token;
    protected $baseUrl = 'https://www.billplz.com/api/v4/';

    public function __construct()
    {
        $this->client = new Client();
    }

    public function createPayment($method_id, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);

        $response = $this->client->post($this->baseUrl . 'bills', [
            'json' => [
                'email' => $user->email,
                'amount' => $amount * 100,
                'callback_url' => route('billplz.callback'),
                'description' => 'test',
            ],
            'headers' => [
                'Authorization' => 'Basic ' . $extra['token'],
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }

    public function getBillStatus($billId)
    {
        $response = $this->client->get($this->baseUrl . 'bills/' . $billId, [
            'headers' => [
                'Authorization' => 'Basic ' . $this->token,
            ]
        ]);

        return json_decode($response->getBody()->getContents(), true);
    }
}
