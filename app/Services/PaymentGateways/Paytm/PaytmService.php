<?php

namespace App\Services\PaymentGateways\Paytm;

use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, Payment, Setting};
use App\Paytm\EncdecPaytm;
use App\Http\Helpers;
use paytm\paytmchecksum\PaytmChecksum;

class PaytmService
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
        // $extra['merchant_mid']; $extra['merchant_key'];
        $checkSum = "";
        // $paramList = array();

        if ($settings->currency_get == "USD") {
            $amount = $amount * $settings->currency_value;
        }

        $icid = md5(rand(12354, 999999));
        $paytmParams = [
            "MID" => $extra['merchant_mid'],
            "ORDERID" => $icid,
            "TXN_AMOUNT" => $amount,
            "CURRENCY" => "INR",
            "CHANNEL_ID" => "WEB",
            "WEBSITE" => "WEBSTAGING",
            "INDUSTRY_TYPE_ID" => "Retail",
            "CALLBACK_URL" => route('addfunds.callback'),
        ];

        // Generate checksum hash
        $checksum = PaytmChecksum::generateSignature($paytmParams, $extra['merchant_key']);
        // dd($checksum);
        // $encdecptmObj = new EncdecPaytm();
        // $checkSum = $encdecptmObj->getChecksumFromArray($paytmParams, $extra['merchant_key']);
        // dump("first", $checkSum);
        
        // $checksum1 = Helpers::generateChecksum($paytmParams, $extra['merchant_key']);
        // dump("second", $checksum1);
        // dd("......");
        $paytmParams['CHECKSUMHASH'] = $checksum;

        return $paytmParams;
        // return view('addfunds/paytm', compact('paytmParams'));

        // $TXN_AMOUNT = $amount;
        // // $merchant_mid=$extra['merchant_mid'];;
        // $paramList["MID"] = $extra['merchant_mid'];
        // $paramList["ORDER_ID"] = $icid;
        // $paramList["CUST_ID"] = $user->client_id;
        // $paramList["EMAIL"] = $user->email;
        // $paramList["INDUSTRY_TYPE_ID"] = "Retail";
        // $paramList["CHANNEL_ID"] = "WEB";
        // $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
        // $paramList["WEBSITE"] = "WEBSTAGING";
        // $paramList["CALLBACK_URL"] = route('addfunds.paytm');

        // $merchant_key = $extra['merchant_key'];


        // $now_payment_id = 1;
        // $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

        // if (!empty($last_payment)) {
        //     $now_payment_id = $last_payment->payment_id + 1;
        // }

        // $insertArr = [
        //     "payment_id" => $now_payment_id,
        //     "client_id" => $user->client_id,
        //     "payment_amount" => $amount,
        //     "payment_method" => $methodId,
        //     "payment_mode" => "Otomatik",
        //     "payment_create_date" => date("Y-m-d H:i:s"),
        //     "payment_ip" => GetIP(),
        //     "payment_extra" => $icid,
        //     "website_id" => WEBSITE_ID
        // ];

        // Payment::create($insertArr);

        // $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();


        // $sendmail = $sendsms = 0;
        // // $successText = 'Your payment notification has been received.';
        // if ($siteSettings->alert_newbankpayment == 2) {
        //     if ($siteSettings->alert_type == 3) {
        //         $sendmail = 1;
        //         $sendsms = 1;
        //     } elseif ($siteSettings->alert_type == 2) {
        //         $sendmail = 1;
        //         $sendsms = 0;
        //     } elseif ($siteSettings->alert_type == 1) {
        //         $sendmail = 0;
        //         $sendsms = 1;
        //     }
        //     if ($sendsms) {
        //         //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
        //     }
        //     if ($sendmail) {
        //         // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
        //     }
        // }
        // // print_r($amount);exit;
        // $arrData = [];
        // $arrData['paramList'] = $paramList;
        // $arrData['user'] = $user;
        // $arrData['icid'] = $icid;
        // $arrData['amount'] = $amount;
        // $arrData['checkSum'] = $checkSum;
        // return $arrData;
    }
}
