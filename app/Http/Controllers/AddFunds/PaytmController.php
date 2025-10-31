<?php 
namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use App\Paytm\EncdecPaytm;
use App\Http\Helpers;
use PaytmChecksum;

class PaytmController extends Controller
{ 
    public function index(Request $request)
    {
        $site_settings = DB::connection('primary')->table('settings')->where('website_id', WEBSITE_ID)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")->where("payment_methods_details.method_id", 12)->where("payment_methods_details.website_id", WEBSITE_ID)->first();

        $extra = json_decode($method->method_extras, true);
        // $extra['merchant_mid']; $extra['merchant_key'];
        $paytmChecksum = "";
        $paramList = array();
        $isValidChecksum = "FALSE";
        // $merchant_id = $extra['merchant_mid'];
        $merchant_key = $extra['merchant_key'];
        $paramList = $_POST;
        //TXNAMOUNT
        // $amount = $request->TXNAMOUNT;
        $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg
        $encdecptmObj = new EncdecPaytm();
        $isValidChecksum = $encdecptmObj->verifychecksum_e($paramList, $merchant_key, $paytmChecksum);
        $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 12)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extras = json_decode($method->method_extras, true);
        if ($isValidChecksum == "TRUE") {
            $helper = Helpers::CalculateSettings(12, $request->all(), $currency_detail, $extras);
            if($helper == true){
                return redirect()->route('addfunds')->with('success', "Payment was successful");
            }else{
                return redirect()->route('addfunds')->with('error', "Payment was not successful");
            }
        } else {
            echo 'Invalid checksume';
            print_r($_POST);
            exit;
        }
    }

    public function PaytmCallback(Request $request) {
        $response = $request->all();
        dd($response);
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 12)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        $encdecptmObj = new EncdecPaytm();
        $isChecksumValid = $encdecptmObj->verifyChecksum($response, $extra['merchant_key'], $response['CHECKSUMHASH']);
        dump("first check", $isChecksumValid);
        
        $isChecksumValid1 = Helpers::verifyChecksum($response, $extra['merchant_key'], $response['CHECKSUMHASH']);
        dump("second check", $isChecksumValid1);

        dump($isChecksumValid);
        dd("call back");
        if ($isChecksumValid) {
            if ($response['STATUS'] == 'TXN_SUCCESS') {
                // return redirect()->route('payment.success'); // Redirect to success page
            } else {
                // return redirect()->route('payment.failure'); // Redirect to failure page
            }
        } else {
            // return redirect()->route('payment.failure'); // Redirect to failure page
        }
    }

    public function success()
    {
        // return view('payment.success'); // Display success message
    }

    public function failure()
    {
        // return view('payment.failure'); // Display failure message
    }
}