<?php

namespace App\Services\PaymentGateways\Webmoney;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WebmoneyService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $params = [
            'LMI_MERCHANT_ID' => $extra['merchant_key'],
            'LMI_PAYMENT_AMOUNT' => $amount,
            'LMI_CURRENCY' => 'USD',
            'LMI_PAYMENT_NO' => 1111111,
            'LMI_PAYMENT_DESC' => 'test',
            'LMI_PAYEE_PURSE' => $extra['webmoney_purse'],
        ];

        // Generate signature
        $params['LMI_HASH'] = $this->generateSignature($params);

        $url = 'https://merchant.webmoney.ru/lmi/payment/';
        return $url . '?' . http_build_query($params);
        
    }
}
