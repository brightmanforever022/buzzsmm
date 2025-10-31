<?php

namespace App\Services\PaymentGateways\Airtm;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use GuzzleHttp\Client;

class AirtmService
{
    public function createPayment($method_id, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);

        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . $extra['api_key'],
        ];

        $body = json_encode([
            'email' => $user->email,
            'description' => 'Payout test',
            'amount' => $amount,
            'confirmation_uri' => route('airtm.success'),
            'failure_uri' => route('airtm.failure')
        ]);

        $response = $client->post($extra['api_url'] . '/payouts', [
            'headers' => $headers,
            'body' => $body,
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        return redirect()->to($data['payment_url']);
    }
}
