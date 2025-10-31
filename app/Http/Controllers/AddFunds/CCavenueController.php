<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use App\Http\Helpers;

class CCavenueController extends Controller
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

       
    }
}
