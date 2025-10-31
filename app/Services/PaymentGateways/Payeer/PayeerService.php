<?php

namespace App\Services\PaymentGateways\Payeer;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class PayeerService
{
    public function createPayment($methodId, $user, $amount)
    {
        $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
        // $currency = $helpers['currency'];
        // $settings = $helpers['settings'];

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $m_shop = $extra['account'];
        $m_orderid = uniqid();
        $m_amount = number_format($amount, 2, '.', '');
        $m_curr = 'USD';
        $m_desc = base64_encode('Test payment #' . $m_orderid);
        $m_key = $extra['secret_key'];

        $arHash = [
            $m_shop,
            $m_orderid,
            $m_amount,
            $m_curr,
            $m_desc
        ];

        $arHash[] = $m_key;

        $sign = strtoupper(hash('sha256', implode(':', $arHash)));

        $arGetParams = [
            'm_shop' => $m_shop,
            'm_orderid' => $m_orderid,
            'm_amount' => $m_amount,
            'm_curr' => $m_curr,
            'm_desc' => $m_desc,
            'm_sign' => $sign,
        ];
        return $arGetParams;
    }
}
