<?php

namespace App\Services\PaymentGateways\Razorpay;

use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;

class RazorpayService
{
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();
            // $user_currency = current_currency();
            $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
            $currency = $helpers['currency'];
            $settings = $helpers['settings'];

            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $extra = json_decode($method->method_extras, true);

            $paramList = array();

            // if ($settings->currency_get == "USD") {
            //     $amount *= $settings->currency_value;
            // }

            $icid = md5(rand(1, 999999));
            $ptm_amount = 1;
            $route = route('addfunds.razorpay', ['method_id' => $methodId, 'currency' => $currency]);

            $paramList["public_key"] = isset($extra['public_key']) ? $extra['public_key'] : '';
            $paramList["ORDER_ID"] = isset($icid) ? $icid : '';
            $paramList["CUST_ID"] = isset($user->client_id) ? $user->client_id : '';
            $paramList["EMAIL"] = isset($user->email) ? $user->email : '';
            $paramList["INDUSTRY_TYPE_ID"] = "Retail";
            $paramList["CHANNEL_ID"] = "WEB";
            $paramList["TXN_AMOUNT"] = isset($ptm_amount) ? $ptm_amount : '';
            $paramList["WEBSITE"] = 'Default';
            $paramList["CALLBACK_URL"] = $route;

            $now_payment_id = 1;
            $last_payment = Payment::where("website_id", WEBSITE_ID)->orderBy("payment_id", "DESC")->first();

            if (!empty($last_payment)) {
                $now_payment_id = $last_payment->payment_id + 1;
            }

            $insertArr = [
                "payment_id" => $now_payment_id,
                "website_id" => WEBSITE_ID,
                "client_id" => $user->client_id,
                "payment_amount" => $amount,
                "payment_method" => $methodId,
                "payment_mode" => "Otomatik",
                "payment_create_date" => date("Y-m-d H:i:s"),
                "payment_ip" => GetIP(),
                "payment_extra" => $icid,
            ];

            Payment::create($insertArr);
            $siteSettings = Setting::where("website_id", WEBSITE_ID)->first();

            $sendmail = $sendsms = 0;
            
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
                    //SMSUser($siteSettings->admin_telephone, "New payment request created on your site and ID is: #" . $payment->primary_payment_id);
                }
                if ($sendmail) {
                    // sendMail(["subject" => "New payment request", "body" => "New payment request created on your site and ID is: #" . $payment->primary_payment_id, "mail" => $siteSettings->admin_mail]);
                }
            }

            DB::commit();
            $arrData = [];
            $arrData['paramList'] = $paramList;
            $arrData['user'] = $user;
            $arrData['icid'] = $icid;
            $arrData['amount'] = $amount;

            return $arrData;
        } catch (\Exception $e) {
            DB::rollBack();
            // Log the exception if needed
            return false;
        }
    }

    public function verifyPayment($signature, $paymentId, $orderId)
    {
        // Logic to verify Razorpay payment
    }
}
