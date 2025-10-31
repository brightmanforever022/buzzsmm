<?php

namespace App\Services\PaymentGateways\CCavenue;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class CCavenueService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $input['amount'] = $amount;
        $input['order_id'] = 'ORD-' . uniqid();
        $input['currency'] = "INR";
        $input['redirect_url'] = route('ccavenue.redirect_url');
        $input['cancel_url'] = route('ccavenue.cancel_url');
        $input['language'] = "EN";
        $input['merchant_id'] = $extra['merchant_id'];

        $merchant_data = "";
        $working_key = $extra['working_key']; 
        $access_code = $extra['access_code']; 

        foreach ($input as $key => $value) {
            $merchant_data .= $key . '=' . $value . '&';
        }

        $encrypted_data = $this->encryptCC($merchant_data, $working_key);
        $url = config('cc-avenue.url') . '/transaction/transaction.do?command=initiateTransaction&encRequest=' . $encrypted_data . '&access_code=' . $access_code;
        dd($url);
    }
}
