<?php

namespace App\Services\PaymentGateways\PayUmoney;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class PayUmoneyService
{
    public function createPayment($methodId, $user, $amount)
    {
        $product = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $MERCHANT_KEY = $extra['merchant_id'];
        $SALT = $extra['salt_key'];
        
        // $PAYU_BASE_URL = "https://test.payu.in";
        $PAYU_BASE_URL = "https://test.payu.in/_payment";

        $name = $user->name;
        $successURL = route('payumoney.response');
        $failURL = route('payumoney.cancel');
        $email = $user->email;
        $amount = $amount;

        $action = '';
        $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        $posted = array();
        $posted = array(
            'key' => $MERCHANT_KEY,
            'txnid' => $txnid,
            'amount' => $amount,
            'firstname' => $name,
            'email' => $email,
            'productinfo' => 'Webappfix',
            'surl' => $successURL,
            'furl' => $failURL,
            'service_provider' => 'payu_paisa',
        );

        if(empty($posted['txnid'])) {
            $txnid = substr(hash('sha256', mt_rand() . microtime()), 0, 20);
        }else{
            $txnid = $posted['txnid'];
        }

        $hash = '';
        $hashSequence = "key|txnid|amount|productinfo|firstname|email|udf1|udf2|udf3|udf4|udf5|udf6|udf7|udf8|udf9|udf10";

        if(empty($posted['hash']) && sizeof($posted) > 0) {
            $hashVarsSeq = explode('|', $hashSequence);
            $hash_string = '';  
            foreach($hashVarsSeq as $hash_var) {
                $hash_string .= isset($posted[$hash_var]) ? $posted[$hash_var] : '';
                $hash_string .= '|';
            }
            $hash_string .= $SALT;

            $hash = strtolower(hash('sha512', $hash_string));
            $action = $PAYU_BASE_URL . '/_payment';
        } 
        elseif(!empty($posted['hash'])) 
        {
            $hash = $posted['hash'];
            $action = $PAYU_BASE_URL . '/_payment';
        }

        $returnData = [
            'hash' => $hash,
            'action' => $action,
            'merchant_key' => $MERCHANT_KEY,
            'txnid' => $txnid,
            'successurl' => $successURL,
            'failurl' => $failURL,
            'name' => $name,
            'email' => $email,
            'amount' => $amount
        ];

        return $returnData;

    }
}
