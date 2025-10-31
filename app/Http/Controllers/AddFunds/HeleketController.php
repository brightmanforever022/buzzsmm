<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PaymentMethod, Payment};
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;

class HeleketController extends Controller
{
    public function Callback(Request $request) {
        dump("Callback");
        dump($request->all());

        $data = [
            'amount' => '0.99',
            'currency' => 'USDT',
            'network' => 'tron',
            'txid' => 'https://bscscan.com/tx/0xa73c9ee9169433f6c3a2b1843c84cab5d60a5d18b51fce7def970e9798d27453'
        ];

        $data = json_encode($data, true);
    }

    public function Return() {
       
        $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods.method_name", "Helaket")
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $payment = Payment::where('payment_note', 'check')->where('client_id', Auth::user()->client_id)->where('website_id', WEBSITE_ID)->orderBy('primary_payment_id', 'desc')->first();

        if($payment){
            $orderDetails = json_decode($payment->memo);
            $method_id = $payment_details->method_id;

            $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $method_id)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $method_extras = "";
            if($payment_details){
                $method_extras = json_decode($payment_details->method_extras);
            }

            $merchant = $method_extras->merchant_uuid;
            $apiKey   = $method_extras->payment_key; 

            $data = [
                'uuid' => $orderDetails->uuid,
                'order_id' => $orderDetails->order_id
            ];

            $jsonBody = json_encode($data);

            $sign = md5(base64_encode($jsonBody) . $apiKey);

            $response = Http::withHeaders([
                'merchant' => $merchant,
                'sign' => $sign,
                'Content-Type' => 'application/json',
            ])->post('https://api.heleket.com/v1/payment/info', $data);
            
            $result = $response->json();
            if($result['result']){
                $payment->payment_note = $result['result']['status'];
                $payment->save();

                $requestData = [
                    'ORDERID' => $orderDetails->order_id
                ];

                $currency_detail = DB::connection('primary')->table('currency')->where('currency_get', 'USD')->first();

                $extras = (array) $method_extras;
                $helper = Helpers::CalculateSettings($method_id, $requestData, $currency_detail, $extras);

                if($helper == true){
                    return redirect()->route('addfunds')->with('success', "Payment was successful");
                }else{
                    return redirect()->route('addfunds')->with('error', "Payment was not successful");
                }
            }else{
                return redirect()->route('addfunds')->with('error', "Payment was not successful");
            }
        }else{
            return redirect()->route('addfunds')->with('error', "Order not found");
        }

    }

    public function Success() {
   
        $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods.method_name", "Helaket")
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $payment = Payment::where('payment_note', 'check')->where('client_id', Auth::user()->client_id)->where('website_id', WEBSITE_ID)->orderBy('primary_payment_id', 'desc')->first();

        if($payment){
            $orderDetails = json_decode($payment->memo);
            $method_id = $payment_details->method_id;

            $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $method_id)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $method_extras = "";
            if($payment_details){
                $method_extras = json_decode($payment_details->method_extras);
            }

            $merchant = $method_extras->merchant_uuid;
            $apiKey   = $method_extras->payment_key; 

            $data = [
                'uuid' => $orderDetails->uuid,
                'order_id' => $orderDetails->order_id
            ];

            $jsonBody = json_encode($data);

            $sign = md5(base64_encode($jsonBody) . $apiKey);

            $response = Http::withHeaders([
                'merchant' => $merchant,
                'sign' => $sign,
                'Content-Type' => 'application/json',
            ])->post('https://api.heleket.com/v1/payment/info', $data);
            
            $result = $response->json();
            if($result['result']){
                $payment->payment_note = $result['result']['status'];
                $payment->save();

                $requestData = [
                    'ORDERID' => $orderDetails->order_id
                ];

                $currency_detail = DB::connection('primary')->table('currency')->where('currency_get', 'USD')->first();

                $extras = (array) $method_extras;
                $helper = Helpers::CalculateSettings($method_id, $requestData, $currency_detail, $extras);

                if($helper == true){
                    return redirect()->route('addfunds')->with('success', "Payment was successful");
                }else{
                    return redirect()->route('addfunds')->with('error', "Payment was not successful");
                }
            }else{
                return redirect()->route('addfunds')->with('error', "Payment was not successful");
            }
        }else{
            return redirect()->route('addfunds')->with('error', "Order not found");
        }
    }
}

