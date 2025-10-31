<?php

namespace App\Services\PaymentGateways\Paypal;

use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, Payment};

class PaypalService
{
    public function createPayment($methodId, $user, $amount)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extra = json_decode($method->method_extras, true);
        //print_r($extra);exit;
        // $checkSum = "";
        $paramList = array();


        if ($settings->currency_get == "USD") {
            $amount = $amount * $settings->currency_value;
        }

        $icid = md5(rand(1, 999999));
        $ptm_amount = 1;

        $paramList["client_id"] = $extra['client_id'];
        $paramList["client_secret"] = $extra['client_secret'];
        $paramList["ORDER_ID"] = $icid;
        $paramList["CUST_ID"] = $user->client_id;
        $paramList["EMAIL"] = $user->email;
        $paramList["INDUSTRY_TYPE_ID"] = "Retail";
        $paramList["CHANNEL_ID"] = "WEB";
        $paramList["TXN_AMOUNT"] = $ptm_amount;
        //$paramList["WEBSITE"] = $extra['merchant_website'];
        $paramList["CALLBACK_URL"] = route('addfunds.paypal');

        // $now_payment_id = 1;
        $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        if (!empty($last_payment)) {
            // $now_payment_id = $last_payment->payment_id + 1;
        }
        // print_r($amount);exit;
        $arrData = [];
        $arrData['paramList'] = $paramList;
        $arrData['user'] = $user;
        $arrData['icid'] = $icid;
        $arrData['amount'] = $amount;
        return $arrData;
    }
}