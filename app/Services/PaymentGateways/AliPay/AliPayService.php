<?php

namespace App\Services\PaymentGateways\AliPay;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use Alipay\AlipayRequestFactory;
use Alipay\AlipayTradePagePayRequest;

class AliPayService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $config = [
            'app_id' => $extra['application_id'],
            'public_key' => $extra['public_key'],
            'private_key' => $extra['private_key'],
            'notify_url' =>$extra['notify_url'],
        ];
        
        $request = new AlipayTradePagePayRequest();
        $request->setBizContent(json_encode([
            'out_trade_no' => unique(),
            'total_amount' => $amount,
            'subject' => 'test',
            'product_code' => 'FAST_INSTANT_TRADE_PAY',
        ]));

        $aop = new \Alipay\AopClient();
        $aop->gatewayUrl = "https://openapi.alipay.com/gateway.do";
        $aop->appId = $config['app_id'];
        $aop->rsaPrivateKey = $config['private_key'];
        $aop->alipayPublicKey = $config['public_key'];
        $aop->format = 'json';
        $aop->charset = 'UTF-8';
        $aop->signType = 'RSA2';

        $response = $aop->pageExecute($request);

        return $response;
    }
}
