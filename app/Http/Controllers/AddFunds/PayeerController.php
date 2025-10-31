<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class PayeerController extends Controller
{
    public function showPaymentForm()
    {
        return view('payeer.payment');
    }

    public function initiatePayment(Request $request)
    {
        $m_shop = env('PAYEER_MERCHANT_ID');  // Payeer Merchant ID
        $m_orderid = uniqid();  // Generate a unique order ID
        $m_amount = number_format(100, 2, '.', '');  // Example amount
        $m_curr = env('PAYEER_CURRENCY');  // Currency (USD)
        $m_desc = base64_encode('Test');  // Payment description, base64 encoded
        $m_key = env('PAYEER_SECRET_KEY');  // Payeer secret key

        $arHash = [
            $m_shop,
            $m_orderid,
            $m_amount,
            $m_curr,
            $m_desc,
        ];

        $sign_string = $m_shop . ':' . $m_orderid . ':' . $m_amount . ':' . $m_curr . ':' . $m_desc . ':' . $m_key;
        $sign = strtoupper(hash('sha256', $sign_string));

        return view('payeer.payment', [
            'm_shop' => $m_shop,
            'm_orderid' => $m_orderid,
            'm_amount' => $m_amount,
            'm_curr' => $m_curr,
            'm_desc' => $m_desc,
            'sign' => $sign
        ]);
    }

    public function payeerCallback(Request $request) {
        // dd("payeerCallback");
        $m_shop = $request->input('m_shop');
        $m_orderid = $request->input('m_orderid');
        $m_amount = $request->input('m_amount');
        $m_curr = $request->input('m_curr');
        $m_desc = $request->input('m_desc');
        $m_sign = $request->input('m_sign');
        $m_status = $request->input('m_status'); 

        $m_key = env('PAYEER_SECRET_KEY');
        $arHash = [
            $m_shop,
            $m_orderid,
            $m_amount,
            $m_curr,
            $m_desc
        ];
        $arHash[] = $m_key;
        $generated_sign = strtoupper(hash('sha256', implode(':', $arHash)));

        if ($m_sign === $generated_sign) {
            if ($m_status == 'success') {
                return response()->json(['status' => 'success', 'message' => 'Payment successful']);
            } else {
                return response()->json(['status' => 'failure', 'message' => 'Payment failed']);
            }
        } else {
            return response()->json(['status' => 'failure', 'message' => 'Invalid signature']);
        }
    }

    public function PayeerSuccess(Request $request)
    {
        // dump("PayeerSuccess");
        $data = $request->all();
        $m_orderid = $data['m_orderid'];
        $m_amount = $data['m_amount'];
       
        $method_id = 53;
        $request_data['ORDERID'] = $m_orderid;
        $currency_detail = DB::connection('primary')->table('currency')->where('currency_id', 1)->first();
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $method_id)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extras = json_decode($method->method_extras, true);
        $helper = Helpers::CalculateSettings($method_id, $request_data, $currency_detail, $extras, $m_amount);
        if($helper == true){
            return redirect()->route('addfunds')->with('success', "Payment was successful");
        }else{
            return redirect()->route('addfunds')->with('error', "Payment was not successful");
        }
    }

    public function PayeerFail()
    {
        // dd("PayeerFail");
        return redirect()->route('addfunds')->with('error', "Payment was not successful");
    }

    // Fail URL handler
    public function PayeerStatus(Request $request)
    {
        dd("status");
        // Handle the failed payment logic here
        return view('payment.fail'); // A view to show the payment failure
    }
}
