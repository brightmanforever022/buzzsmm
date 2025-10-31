<?php

namespace App\Services\PaymentGateways\Cryptomus;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
// use Cryptomus\API\Client as CryptomusClient;
// use GuzzleHttp\Client;

class CryptomusService
{
    // protected $api;
    // public function __construct()
    // {
    //     // Initialize the Cryptomus API with your credentials
    //     $this->api = new CryptomusClient([
    //         'user_id' => env('CRYPTOMUS_USER_ID'),
    //         'api_key' => env('CRYPTOMUS_API_KEY'),
    //     ]);
    // }

    // public function getPaymentServices()
    // {
    //     try {
    //         // Call the method from the Cryptomus API to get payment services
    //         $response = $this->api->getPaymentServices();
    //         return $response;
    //     } catch (\Exception $e) {
    //         return [
    //             'error' => $e->getMessage(),
    //         ];
    //     }
    // }
    // public function createPayment(array $paymentData)
    // {
    //     try {
    //         // Call the API to create a payment
    //         $response = $this->api->createPayment($paymentData);
    //         return $response;
    //     } catch (\Exception $e) {
    //         return [
    //             'error' => $e->getMessage(),
    //         ];
    //     }
    // }
    // public function checkPaymentStatus($paymentId)
    // {
    //     try {
    //         // Call the API to check payment status
    //         $response = $this->api->checkPaymentStatus($paymentId);
    //         return $response;
    //     } catch (\Exception $e) {
    //         return [
    //             'error' => $e->getMessage(),
    //         ];
    //     }
    // }
    // public function createPayment($methodId, $user, $amount)
    // {
    //     // dump($methodId);
    //     // dump($user);
    //     // dump($amount);

    //     $response = $this->api->getPaymentServices();

    //     dd($response);
    //     return $response;

    //     $data = [];

    //     // 2. Generate the sign (MD5 of base64-encoded JSON body + API key)
    //     $body = json_encode($data);  // Convert data to JSON
    //     $encodedBody = base64_encode($body);  // Encode the body to Base64
    //     $apiKey = '95c3546a9c162100539c000b622908def88c1b5e';  // Get the API Key from .env
    //     $sign = md5($encodedBody . $apiKey);  // Generate MD5 hash

    //     // 3. Set the headers
    //     $headers = [
    //         'user_id' => 'ed5ebf37-9605-4659-aa93-39986c712bee',  // Get the user ID from .env
    //         'sign' => $sign,  // The generated sign
    //         'Content-Type' => 'application/json',
    //     ];

    //     // 4. Send the POST request to the Cryptomus API
    //     try {
    //         $response = Http::withHeaders($headers)
    //             ->post('https://api.cryptomus.com/v1/payment/services', $body);  // Send the POST request

    //         dd($response->json());
    //         // 5. Check if the request was successful
    //         if ($response->successful()) {
    //             return response()->json([
    //                 'success' => true,
    //                 'data' => $response->json(),  // Parse the JSON response
    //             ]);
    //         } else {
    //             // Handle the failure (non-2xx status codes)
    //             return response()->json([
    //                 'success' => false,
    //                 'error' => $response->body(),
    //                 'status_code' => $response->status(),
    //             ], $response->status());
    //         }
    //     } catch (\Exception $e) {
    //         // Handle exceptions (e.g., network errors)
    //         return response()->json([
    //             'success' => false,
    //             'error' => $e->getMessage(),
    //         ], 500);
    //     }

    //     // $merchant_uuid = config('cryptomus.merchant_uuid');
    //     // $payment_key = config('cryptomus.payment_key');
    //     // $payout_key = config('cryptomus.payout_key');

    //     // $headers = [
    //     //     'merchant_uuid' => $merchant_uuid,
    //     //     'payment_key' => $payment_key,
    //     //     'payout_key' => $payout_key,
    //     //     'Content-Type' => 'application/json',
    //     // ];

    //     // $data = json_encode([]);

    //     // $sign = md5(base64_encode('') . "2f04fa7fe46594e7cc23c4518fca8f457342f2e2");
    //     // // $headers = [
    //     // //     'user_id' => '95b1987a-79d9-4f8a-9955-96be44eac471',
    //     // //     'sign' => $sign, 
    //     // //     'Content-Type' => 'application/json'
    //     // // ];

    //     // $body = json_encode([]);

    //     // try {
    //     //     $response = Http::withHeaders($headers)
    //     //         ->post('https://api.cryptomus.com/v1/payment/services', $body);

    //     //     dd($response);
    //     //     if ($response->successful()) {
    //     //         dd($response->json());
    //     //         // return response()->json([
    //     //         //     'success' => true,
    //     //         //     'data' => $response->json()  // The parsed JSON response
    //     //         // ]);
    //     //     } else {
    //     //         dd("error");
    //     //         // Handle failed response (e.g., status code != 2xx)
    //     //         return response()->json([
    //     //             'success' => false,
    //     //             'error' => $response->body(),
    //     //             'status_code' => $response->status()
    //     //         ], $response->status());
    //     //     }
    //     // } catch (\Exception $e) {
    //     //     dd("catch error");
    //     //     // Handle exceptions like network errors or invalid responses
    //     //     return response()->json([
    //     //         'success' => false,
    //     //         'error' => $e->getMessage()
    //     //     ], 500);
    //     // }
    // }
}
