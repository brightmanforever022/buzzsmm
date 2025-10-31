<?php

namespace App\Services\PaymentGateways\Ipaymu;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use Frankyso\Ipaymu\Facades\Ipaymu;

class IpaymuService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $data = [
            'merchant' => $extra['merchant_id'],
            'amount' => $amount, // Amount in IDR
            'order_id' => unique(),
            'item' => 'test',
            'return_url' => route('ipaymu.success'),
            'cancel_url' => route('ipaymu.cancel'),
            'notify_url' => route('ipaymu.notify'),
        ];
    
        $response = Ipaymu::createPayment($data);
    
        return redirect($response['redirect_url']);

    }
}
