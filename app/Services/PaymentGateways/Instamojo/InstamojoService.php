<?php

namespace App\Services\PaymentGateways\Instamojo;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use GuzzleHttp\Client;

class InstamojoService
{
    public function createPayment($methodId, $user, $amount)
    {
        $product = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        // $data = [
        //     'amount' => $amount,
        //     'currency' => 'USD',
        //     'name' => $user->name,
        //     'email' => $user->email,
        //     'redirect_url' => route('instamojo.success'), // URL to redirect on success
        //     'cancel_url' => route('instamojo.cancel'), // URL to redirect on failure
        //     'purpose' => 'Payment for Order', // Purpose of the payment
        // ];

        // $client = new Client();

        // $response = $client->post('https://test.instamojo.com/v2/payments/', [
        //     'headers' => [
        //         'X-Api-Key' => $extra['api_key'],
        //         'X-Auth-Token' => $extra['auth_token'],
        //         'Content-Type' => 'application/json',
        //     ],
        //     'json' => $data,
        // ]);

        // $responseData = json_decode($response->getBody(), true);

        // if (isset($responseData['payment']['payment_url'])) {
        //     return redirect($responseData['payment']['payment_url']);
        // }

        // return redirect()->route('payment.fail')->with('error', 'Payment link not generated.');


        // old working
        // $url = 'https://test.instamojo.com/api/1.1/payment-requests/';
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.instamojo.com/oauth2/token/');     
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);

        $payload = Array(
            'grant_type' => 'client_credentials',
            'client_id' => $extra['client_ID'],
            'client_secret' => $extra['client_secret']
        );

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        $response = curl_exec($ch);
        curl_close($ch); 

        $response = json_decode($response);

        $auth_token = $response->access_token;

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.instamojo.com/v2/payment_requests/');
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array('Authorization: Bearer ' . $auth_token, 'Content-Type: application/json')); // Added Content-Type
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
     
        $payload = array(
            'purpose' => $product->domain,
            'amount' => $amount,
            'phone' => $user->mobile,
            'buyer_name' => $user->name,
            'redirect_url' => route('instamojo.callback'),
            'send_email' => true,
            'webhook' => route('instamojo.callback'),
            'send_sms' => true,
            'email' => $user->email,
            'allow_repeated_payments' => false
        );

        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));

        $response = curl_exec($ch);

        dd($response);

        if (curl_errno($ch)) {
            echo 'Curl error: ' . curl_error($ch);
        } else {
            $response = json_decode($response);
            return $response;
        }
        
        curl_close($ch);

    }
}
