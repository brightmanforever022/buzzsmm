<?php

namespace App\Services\PaymentGateways\Anypay;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use Alipay\AopClient;
use Alipay\AlipayTradePagePayRequest;

class AnypayService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $config = [
            'api_key' => $extra['api_key'],
            'api_secret' => $extra['api_secret'],
            'end_point' => $extra['end_point'],
        ];

        $request = new AlipayTradePagePayRequest();
        $request->setBizContent(json_encode([
            'out_trade_no' => uniqid(),
            'total_amount' => $amount,
            'subject' => 'Test Payment',
            'product_code' => 'FAST_INSTANT_TRADE_PAY',
        ]));

        $aop = new AopClient();
        $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
        $aop->appId = $config['app_id'];
        $aop->rsaPrivateKey = $config['private_key'];
        $aop->alipayPublicKey = $config['public_key'];
        $aop->format = 'json';
        $aop->charset = 'UTF-8';
        $aop->signType = 'RSA2';

        
    }
}
