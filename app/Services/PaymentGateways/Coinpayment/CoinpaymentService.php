<?php

namespace App\Services\PaymentGateways\Coinpayment;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
// use Kevupton\LaravelCoinpayments\Exceptions\IpnIncompleteException;
// use Kevupton\LaravelCoinpayments\Models\Ipn;
// use Kevupton\LaravelCoinpayments\Models\Transaction;
// use Kevupton\LaravelCoinpayments\Coinpayments;

class CoinpaymentService
{
    // protected $coinpayments;

    // public function __construct(Coinpayments $coinpayments){
    //     $this->coinpayments = $coinpayments;
    // }

    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $public_key   = $extra['public_key'];
        $private_key  = $extra['private_key'];

        $req['version'] = 1;
        $req['cmd'] = 'create_transaction';
        $req['key'] = $public_key;
        $req['format'] = 'json';
        $req['amount'] = $amount;
        $req['currency1'] = 'USD';
        $req['currency2'] = 'BTC';
        $req['buyer_email'] = $user->email;

        // $data = [
        //     'amount' => (FLOAT) $request->amountTotal,
        //     'currency1' => config('coinpayment.default_currency'),
        //     'currency2' => $request->coinIso,
        //     'buyer_email' => $request->buyer_email
        // ];

        $post_data = http_build_query($req, '', '&');
        $hmac = hash_hmac('sha512', $post_data, $private_key);

        static $ch = null;
        if ($ch === null) {
            $ch = curl_init('https://www.coinpayments.net/api.php');
            curl_setopt($ch, CURLOPT_FAILONERROR, true);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        }
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['HMAC: ' . $hmac]);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $post_data);

        $data = curl_exec($ch);
        if ($data !== false) {
            // Handle JSON response
            $dec = json_decode($data, true);
            if ($dec !== null && count($dec)) {
                return $dec;
            } else {
                return ['error' => 'Unable to parse JSON result (' . json_last_error() . ')'];
            }
        } else {
            return ['error' => 'cURL error: ' . curl_error($ch)];
        }

        // $paymentData = [
        //     'amount' => $amount,
        //     'currency1' => 'USD', // Your currency
        //     'currency2' => 'BTC', // Cryptocurrency you want to receive
        //     'buyer_email' => $user->email,
        //     'item_name' => 'test',
        //     'ipn_url' => route('coinpayment.ipn'), // Your IPN URL
        // ];

        // $ipn_url = route('coinpayment.ipn');

        // // $result = $this->coinpayments->createTransaction($paymentData);
        // // $transaction = Coinpayments::createTransactionSimple($amount, 'USD', 'BTC', $ipn_url);
        // $transaction = $this->coinpayments->createTransactionSimple($amount, 'USD', 'BTC'); 
        // dump($transaction);

        // $input['amount'] = $amount;
        // $input['order_id'] = 'ORD-' . uniqid();
        // $input['currency'] = "INR";
        // $input['redirect_url'] = route('ccavenue.redirect_url');
        // $input['cancel_url'] = route('ccavenue.cancel_url');
        // $input['language'] = "EN";
        // $input['merchant_id'] = $extra['merchant_id'];

        // $merchant_data = "";
        // $working_key = $extra['working_key']; 
        // $access_code = $extra['access_code']; 

        // dd($extra);
    }
}
