<?php

namespace App\Services\PaymentGateways\PaytmQR;

use App\Models\{Setting, PaymentMethod, Payment, PaymentBonuses, User};
// use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
// use paytm\paytmchecksum\PaytmChecksum;
use App\Paytm\EncdecPaytm;
// use App\Services\EncdecPaytm;
use paytm\paytmchecksum\PaytmChecksum;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class PaytmQRService
{
    protected $encdecPaytm;

    public function __construct(EncdecPaytm $encdecPaytm){
        $this->encdecPaytm = $encdecPaytm;
    }

    // public function createPayment($methodId, $user, $order_id){
    //     // $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
    //     // $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
    //     $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
    //     // $currency = $helpers['currency'];
    //     $settings = $helpers['settings'];

    //     $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
    //         ->where("payment_methods_details.method_id", $methodId)
    //         ->where("payment_methods_details.website_id", WEBSITE_ID)
    //         ->first();


    //     $extra = json_decode($method->method_extras, true);

    //     $checkSum = "";
    //     $paramList = array();

    //     // if ($settings->currency_get == "USD") {
    //     //     $amount = $amount * $settings->currency_value;
    //     // }

    //     // $icid = uniqid();
    //     // $TXN_AMOUNT = $amount;
    //     $merchant_mid = $extra['merchant_mid'];
    //     // $merchant_mid = 'HSYzvu66989775586548';
    //     $paramList["MID"] = $merchant_mid;
    //     $paramList["UPI_REF_ID"] = $order_id;
    //     $notice = $extra['notice'];
    //     $encdecptmObj = new EncdecPaytm();
    //     $statusCheckSum = $encdecptmObj->getTxnStatusNew($paramList);
    //     // $merchant_key = $extra['merchant_key'];
    //     // $encdecptmObj = new EncdecPaytm();
    //     // $statusCheckSum = $encdecptmObj->getChecksumFromArray($paramList, $merchant_key);
    //     //print_r($statusCheckSum);exit;
    //     $paramList['CHECKSUMHASH'] = $statusCheckSum;
    //     // $responseParamList = $encdecptmObj->getTxnStatusNew($paramList);

    //     //print_r($responseParamList);exit;
    //     // $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

    //     // $now_payment_id = 1;
    //     // $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

    //     // if (!empty($last_payment)) {
    //     //     $now_payment_id = $last_payment->payment_id + 1;
    //     // }

    //     // $insertArr = [
    //     //     "payment_id" => $now_payment_id,
    //     //     "client_id" => $user->client_id,
    //     //     "payment_amount" => $amount,
    //     //     "payment_method" => $methodId,
    //     //     "payment_mode" => "Otomatik",
    //     //     "payment_create_date" => date("Y-m-d H:i:s"),
    //     //     "payment_ip" => GetIP(),
    //     //     "payment_extra" => $icid,
    //     //     "website_id" => WEBSITE_ID
    //     // ];

    //     // Payment::create($insertArr);

    //     $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

    //     $sendmail = $sendsms = 0;
    //     // $successText = 'Your payment notification has been received.';
    //     if ($siteSettings->alert_newbankpayment == 2) {
    //         if ($siteSettings->alert_type == 3) {
    //             $sendmail = 1;
    //             $sendsms = 1;
    //         } elseif ($siteSettings->alert_type == 2) {
    //             $sendmail = 1;
    //             $sendsms = 0;
    //         } elseif ($siteSettings->alert_type == 1) {
    //             $sendmail = 0;
    //             $sendsms = 1;
    //         }
    //         if ($sendsms) {
    //             //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
    //         }
    //         if ($sendmail) {
    //             // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
    //         }
    //     }
    //     // print_r($amount);exit;
    //     $arrData = [];
    //     $arrData['paramList'] = $paramList;
    //     $arrData['user'] = $user;
    //     $arrData['icid'] = $order_id;
    //     // $arrData['amount'] = $amount;
    //     $arrData['checkSum'] = $checkSum;
    //     $arrData['notice'] = $notice;
    //     return $arrData;
    // }

    public function generateChecksum($paramList)
    {
        dd($paramList);
        return PaytmChecksum::generateSignature($paramList);
    }

    public function getTxnStatusNew($paramList)
    {
        $checksum = $this->generateChecksum($paramList);
        $paramList['CHECKSUMHASH'] = $checksum; // Add checksum to the parameters

        return $this->sendRequestToPaytm($paramList);
    }

    public function createPayment($methodId, $user, $order_id){
        $user =  Auth::guard('web')->user();
        $request = new \Illuminate\Http\Request();
        //$amount = $request->payment_amount;
        // $orderId = $request->order_id;
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        // $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 14)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $method_id = 14;
        $extra = json_decode($method->method_extras, true);
        $checkSum = "";
        $paramList = array();

        $icid = $order_id;
        // $TXN_AMOUNT = $amount;
        $merchant_mid = $extra['merchant_mid'];
        $paramList["MID"] = $merchant_mid;
        $paramList["ORDERID"] = $order_id;
        $encdecptmObj = new EncdecPaytm();
        $responseParamList = $encdecptmObj->getTxnStatusNew($paramList);
        // $request = {};
        // $request->ORDERID = $order_id;
        $request->merge(['ORDERID' => $order_id]);
        $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
        // dd($responseParamList);
        $checkPaymentData = Payment::where("payments.payment_extra", $icid)
            ->where("payments.website_id", WEBSITE_ID)
            ->where("payments.payment_status", 3)
            ->where("payments.payment_method", 14)
            ->first();

        if (!$checkPaymentData) {
            //print_r($responseParamList);exit;
            if ($responseParamList['STATUS'] == 'TXN_SUCCESS') {
                $amount = $responseParamList['TXNAMOUNT'];

                $helper = Helpers::CalculateSettings($method_id, $request, $currency_detail, $extra, $amount);
                if($helper == true){
                    return redirect()->route('addfunds')->with('success', "Payment was successful");
                }else{
                    return redirect()->route('addfunds')->with('error', "Payment was not successful");
                }
            } else {
                return redirect()->route('addfunds')->with('error', 'Invalid Order Id!');
            }
        } else {
            return redirect('addfunds')->with('error', ' Order Id Already Used!');
        }
    }

}