<?php

namespace App\Services\PaymentGateways\Zarinpal;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use Illuminate\Support\Facades\Http;

class ZarinpalService
{
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();
            // $user_currency = current_currency();
            $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
            $currency = $helpers['currency'];
            $settings = $helpers['settings'];

            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $extra = json_decode($method->method_extras, true);

            $response = Http::withHeaders([
                'Content-Type' => 'application/json',
                'Accept'       => 'application/json',
            ])->post('https://payment.zarinpal.com/pg/v4/payment/request.json', [
                'merchant_id'  => $extra['merchantId'],
                'amount'       => $amount,
                'callback_url' => route('zarinpal.callback'),
                'description'  => 'Transaction description.',
                'metadata'     => [
                    'mobile' => $user->telephone,
                    'email'  => $user->email,
                ],
            ]);

            if($response['data']['message'] == "Success"){
                return $response;
            }else{
                return false;
            }
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the exception if needed
            return false;
        }
    }

    public function verifyPayment($signature, $paymentId, $orderId)
    {
        // Logic to verify Zarinpal payment
    }
}
