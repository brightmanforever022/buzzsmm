<?php

namespace App\Services\PaymentGateways\Helaket;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Helpers;
use Illuminate\Support\Facades\Auth;
use App\Models\{Currency, Payment, PaymentMethod};

class HelaketService {
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();

            // $auth = Auth::user();
            // $currency_id = $auth->currency;
            // $currency_data = Currency::where(['currency_id' => $currency_id, 'currency_status' => '1'])->first();
            // $currency = $currency_data->currency_get;
            // dd($currency);

            $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $method_extras = "";
            if($payment_details){
                $method_extras = json_decode($payment_details->method_extras);
            }

            $merchant = $method_extras->merchant_uuid;
            $apiKey   = $method_extras->payment_key; 
            $orderId = md5(rand(1, 999999));

            $data = [
                'amount' => $amount,
                'currency' => 'USD',
                'order_id' => $orderId,
                'is_payment_multiple' => false,
                'url_callback' => route('heleket.callback'),
                'url_return' => route('heleket.return'),
                'url_success' => route('heleket.success'),
            ];
            $jsonBody = json_encode($data);
            $sign = md5(base64_encode($jsonBody) . $apiKey);

            $response = Http::withHeaders([
                'merchant' => $merchant,
                'sign' => $sign,
                'Content-Type' => 'application/json',
            ])->post('https://api.heleket.com/v1/payment', $data);

            // dd($response);

            if ($response->successful()) {
                $result = $response->json();
                $response_json = json_encode($result['result']);

                $now_payment_id = 1;
                $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

                if (!empty($last_payment)) {
                    $now_payment_id = $last_payment->payment_id + 1;
                }

                $insertArr = [
                    "payment_id" => $now_payment_id,
                    "website_id" => WEBSITE_ID,
                    "client_id" => $user->client_id,
                    "payment_amount" => $amount,
                    "payment_method" => $methodId,
                    "payment_mode" => "Otomatik",
                    "payment_create_date" => date("Y-m-d H:i:s"),
                    "payment_ip" => GetIP(),
                    "payment_extra" => $result['result']['order_id'],
                    "payment_note" => "check",
                    "memo" =>  $response_json,
                ];

                Payment::create($insertArr);

                return $result;
            } else {
                return response()->json([
                    'error' => $response->body()
                ], $response->status());
            }
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}
