<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use App\Http\Helpers;

class RazorpayController extends Controller
{
    public function index(Request $request, $method_id, $currency)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency->currency)->first();
        $amount = $request->amount;
        $token  = $request->razorpay_payment_id;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $method_id)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extras = json_decode($method->method_extras, true);

        $razorpayClientID = $extras['public_key'];
        $razorpaySecret = $extras['key_secret'];

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, 'https://api.razorpay.com/v1/payments/' . $token . '/capture');
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, "amount=" . ($amount * 100) . "&currency=" . $settings->currency_get);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_USERPWD, $razorpayClientID . ":" . $razorpaySecret);

        $headers = array();
        $headers[] = 'Content-Type: application/x-www-form-urlencoded';
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        $result = curl_exec($ch);
        curl_close($ch);

        $currency_detail = DB::connection('primary')->table('currency')->where('currency_id', 2)->first();

        $capture_payment =  JSON_DECODE($result);

        if ($capture_payment->status == 'captured') {
            $helper = Helpers::CalculateSettings($method_id, $request->all(), $currency_detail, $extras);
            if($helper == true){
                return redirect()->route('addfunds')->with('success', "Payment was successful");
            }else{
                return redirect()->route('addfunds')->with('error', "Payment was not successful");
            }
        } else {
            return redirect()->route('addfunds')->with('error', "Payment was not successful");
        }
    }
}
