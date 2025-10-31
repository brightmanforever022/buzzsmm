<?php

namespace App\Services\PaymentGateways\PerfectMoney;

use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, Payment, Setting};

class PerfectMoneyService
{
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();
            // $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
            // $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
            // $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
            // $currency = $helpers['currency'];
            // $settings = $helpers['settings'];

            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $extra = json_decode($method->method_extras, true);

            // $checkSum = "";
            $paramList = array();

            $amount = (float)$amount;

            $icid = md5(rand(1, 999999));
            // $TXN_AMOUNT = $amount;
            // $order_id = time();

            $paramList["PAYEE_ACCOUNT"] = $extra['client_secret'];
            $paramList["PAYEE_NAME"] = $extra['name'];
            $paramList["PAYMENT_UNITS"] = "USD";
            $paramList["STATUS_URL"] = route('addfunds.perfect-money');
            $paramList["PAYMENT_URL"] = route('addfunds.perfect-money');
            $paramList["NOPAYMENT_URL"] = route('addfunds.perfect-money');
            $paramList["BAGGAGE_FIELDS"] = "IDENT";
            $paramList["PAYMENT_ID"] = $icid;
            $paramList["ORDER_NUM"] = time();
            $paramList["CUST_NUM"] = auth()->user()->primary_client_id;
            $paramList["memo"] = "Balance recharge - " .  auth()->user()->email;

            $tnx_id = $paramList['PAYMENT_ID'];

            $now_payment_id = 1;
            $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

            if (!empty($last_payment)) {
                $now_payment_id = $last_payment->payment_id + 1;
            }

            $insertArr = [
                "payment_id" => $now_payment_id,
                "client_id" => $user->client_id,
                "payment_amount" => $amount,
                "payment_method" => $methodId,
                "payment_mode" => "Otomatik",
                "payment_create_date" => date("Y-m-d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $tnx_id,
                "website_id" => WEBSITE_ID
            ];

            Payment::create($insertArr);

            $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

            $sendmail = $sendsms = 0;
            // $successText = 'Your payment notification has been received.';
            if ($siteSettings->alert_newbankpayment == 2) {
                if ($siteSettings->alert_type == 3) {
                    $sendmail = 1;
                    $sendsms = 1;
                } elseif ($siteSettings->alert_type == 2) {
                    $sendmail = 1;
                    $sendsms = 0;
                } elseif ($siteSettings->alert_type == 1) {
                    $sendmail = 0;
                    $sendsms = 1;
                }
                if ($sendsms) {
                    // SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
                }
                if ($sendmail) {
                    // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
                }
            }
            // print_r($amount);exit;
            $arrData = [];
            $arrData['paramList'] = $paramList;
            $arrData['user'] = $user;
            $arrData['amount'] = $amount;

            return $arrData;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}