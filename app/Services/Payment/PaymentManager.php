<?php

namespace App\Services\Payment;

use App\Models\PaymentMethodDetail;
use Illuminate\Support\Str;

class PaymentManager
{
    public function gateway($methodId): PaymentGatewayInterface
    {
        $method = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $extras = (array) $method->method_extras;
        $gatewayName = strtolower($extras['name'] ?? '');

        $class = $this->resolveGatewayClass($gatewayName);

        return new $class($methodId);
    }
 
    protected function resolveGatewayClass(string $gatewayName): string
    {
        $map = [
            'razorpay' => \App\Services\Payment\Gateways\RazorpayGateway::class,
            'heleket'  => \App\Services\Payment\Gateways\HeleketGateway::class,
            'binancepay'  => \App\Services\Payment\Gateways\BinancePayGateway::class,
            'cashfree' => \App\Services\Payment\Gateways\CashfreeGateway::class,
            'bharatpe' => \App\Services\Payment\Gateways\BharatPeGateway::class,
            'payu' => \App\Services\Payment\Gateways\PayUGateway::class,
            'paytmqr' => \App\Services\Payment\Gateways\PaytmQrGateway::class,
            'epoint' => \App\Services\Payment\Gateways\EpointGateway::class,
    
            // Add more gateway mappings here
        ];

        if (!isset($map[$gatewayName])) {
            throw new \Exception("Payment gateway [$gatewayName] not supported.");
        }

        return $map[$gatewayName];
    }

    public function getRequiredCredentials($methodId): array
    {
        $method = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $gatewayName = strtolower($method->method_extras['name'] ?? '');

        $required = [
            'razorpay' => ['key_id', 'key_secret'],
            'heleket'  => ['merchant_uuid', 'payment_key'],
            'binancepay'  => ['api_key', 'secret_key'],
            'cashfree'  => ['app_id', 'secret_key'],
            'bharatpe'  => ['token'],
            'payu'  => ['merchant_key', 'salt'],
            'paytmqr'  => ['merchant_mid'],
            'epoint'  => ['public_key', 'private_key'],
            
            // Define required keys per gateway
        ];

        return $required[$gatewayName] ?? [];
    }
}
