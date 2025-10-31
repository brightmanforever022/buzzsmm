<?php

namespace App\Services\PaymentGateways\Coingate;

use App\Models\{PaymentMethod, PanelOrder, Payment};

class CoingateService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        
    }
}
