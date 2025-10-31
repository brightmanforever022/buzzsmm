<?php
namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use App\Perfectmoney\PerfectMoneyApi;

class PerfectMoneyController extends Controller
{
    public function index(Request $request)
    {
        // $site_settings = DB::connection('primary')->table('settings')->where('website_id', WEBSITE_ID)->first();
        // $amount = $request->PAYMENT_AMOUNT;

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 15)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
            
        $extras = json_decode($method->method_extras, true);
        $tnx_id = $request->PAYMENT_ID;
        $extras12['passphrase'] = $extras['client_id'];
        $v2_hash = false;
        $perfectMoneyApiObj = new PerfectMoneyApi();
        $v2_hash = $perfectMoneyApiObj->check_v2_hash($extras12['passphrase']);

        if ($v2_hash) {
            $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", 15)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();
            $payment = Payment::where("payments.payment_extra", $tnx_id)
                ->where("payments.website_id", WEBSITE_ID)
                ->first();

            $clientData = DB::table('clients')->where('website_id', WEBSITE_ID)->where('client_id', $payment->client_id)->first();

            $payment_bonus = PaymentBonuses::where('bonus_method', 15)->where('website_id', WEBSITE_ID)->orderBy('bonus_from', 'DESC')->first();
            if (!empty($payment_bonus)) {
                $paymentAmount = $payment->payment_amount + (($payment->payment_amount * $payment_bonus->bonus_amount) / 100);
            } else {
                $paymentAmount = $payment->payment_amount;
            }

            if ($extras['fee'] > 0) {
                $paymentAmount = $paymentAmount - (($payment->payment_amount * $extras['fee']) / 100);
            }
            $paymentAmountInDollarUSD = $paymentAmount;
            $updateArr = [
                "payment_amount" => $paymentAmountInDollarUSD,
                "client_balance" => $clientData->balance + $paymentAmountInDollarUSD,
                "payment_status" => 3,
                "payment_delivery" => 2
            ];

            Payment::where("payment_id", $payment->payment_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            $updateArr = [
                "balance" => $clientData->balance + $paymentAmountInDollarUSD
            ];

            User::where("client_id", $payment->client_id)
                ->where("website_id", WEBSITE_ID)
                ->update($updateArr);

            return redirect()->route('addfunds')->with('success', "Payment was successful");
        }
    }
}