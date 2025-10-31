<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class AirTmController extends Controller
{
    
    public function commitPayment($paymentId)
    {
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . env('AIRPAY_API_KEY'),
        ];

        $response = $client->post(env('AIRPAY_API_URL') . '/payouts/' . $paymentId . '/commit', [
            'headers' => $headers,
        ]);

        $data = json_decode($response->getBody()->getContents(), true);
        return response()->json($data);
    }

    public function getPaymentStatus($paymentId)
    {
        $client = new Client();
        $headers = [
            'Content-Type' => 'application/json',
            'Authorization' => 'Basic ' . env('AIRPAY_API_KEY'),
        ];

        $response = $client->get(env('AIRPAY_API_URL') . '/payouts/events/' . $paymentId, [
            'headers' => $headers,
        ]);

        $data = json_decode($response->getBody()->getContents(), true);
        return response()->json($data);
    }

    public function AirtmSuccess() {
        return "Payment Successful!"; 
    }
    
    public function AirtmFailer() {
        return "Payment Failed!";
    }
    
}
