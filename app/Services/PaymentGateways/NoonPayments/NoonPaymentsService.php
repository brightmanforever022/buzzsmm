<?php

namespace App\Services\PaymentGateways\NoonPayments;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class NoonPaymentsService
{
    public function createPayment($methodId, $user, $amount)
    {
        // $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
        // $currency = $helpers['currency'];

        // $product = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        $returnUrl = route('noonpayment.success');
        $url = '';
        $data = [
            'api_key' => $extra['api_key'],
            'secret_key' => $extra['secret_key'],
            'amount' => $amount,
            'currency' => 'USD',
            'return_url' => $returnUrl
        ];
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $response = curl_exec($ch);
        
        if ($response === false) {
            $error = curl_error($ch);
            curl_close($ch);
            return ['error' => $error];
        }

        curl_close($ch);

        return json_decode($response, true);
    }
}
