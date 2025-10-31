<?php

namespace App\Services\PaymentGateways\Kashier;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use Asciisd\Kashier\Facades\Kashier;

class KashierService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $data = [
            'amount' => $amount,
            'currency' => 'USD',
            'description' => 'test',
            'redirect_url' => route('kashier.success'),
            'cancel_url' => route('kashier.cancel'),
        ];
    
        $response = Kashier::createPayment($data);
    
        return redirect($response['redirect_url']);

    }
}
