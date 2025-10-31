<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class InstamojoController extends Controller
{

    public function instamojo(Request $request)
    {

        // if(env('INSTAMOJO_ENVIRONMENT') == 'sandbox') {
        //     $url = 'https://test.instamojo.com/api/1.1/payment-requests/';
        // } else {
        //     $url = 'https://www.instamojo.com/api/1.1/payment-requests/';
        // }
        $url = 'https://test.instamojo.com/api/1.1/payment-requests/';

        $api_key = env('INSTAMOJO_API_KEY');
        $auth_token = env('INSTAMOJO_AUTH_TOKEN');

        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HEADER, FALSE);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("X-Api-Key:$api_key", "X-Auth-Token:$auth_token"));

        $payload = Array(
            'purpose' => env('APP_NAME'),
            'amount' => $request->price,
            'phone' => '9999999999',
            'buyer_name' => 'John Doe',
            'redirect_url' => route('callback'),
            'send_email' => true,
            'webhook' => 'http://www.example.com/webhook/',
            'send_sms' => true,
            'email' => 'test@yourwebsite.com',
            'allow_repeated_payments' => false
        );
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($payload));
        $response = curl_exec($ch);
        curl_close($ch); 
        $response = json_decode($response);
        //dd($response);

        if($response->success == true) {
            session()->put('product_name', $request->product_name);
            session()->put('quantity', $request->quantity);
            return redirect($response->payment_request->longurl);
        } else {
            return redirect()->route('cancel');
        }

    }
    public function callback(Request $request)
    {
        dd($request->all());
        if(env('INSTAMOJO_ENVIRONMENT') == 'sandbox') {
            $url = 'https://test.instamojo.com/api/1.1/payments/'.$request->payment_id;
        } else {
            $url = 'https://www.instamojo.com/api/1.1/payments/'.$request->payment_id;
        }

        $api_key = env('INSTAMOJO_API_KEY');
        $auth_token = env('INSTAMOJO_AUTH_TOKEN');

        if(isset($request->payment_id) && $request->payment_id != null) {
            
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_HEADER, FALSE);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, TRUE);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, TRUE);
            curl_setopt($ch, CURLOPT_HTTPHEADER,
                        array("X-Api-Key:$api_key",
                            "X-Auth-Token:$auth_token"));
            $response = curl_exec($ch);
            curl_close($ch);
            $response = json_decode($response);
            //dd($response);

            if($response->success == true) {

                $payment = new Payment();
                $payment->payment_id = $response->payment->payment_id;
                $payment->product_name = session()->get('product_name');
                $payment->quantity = session()->get('quantity');
                $payment->amount = $response->payment->amount;
                $payment->currency = $response->payment->currency;
                $payment->customer_name = $response->payment->buyer_name;
                $payment->customer_email = $response->payment->buyer_email;
                $payment->payment_status = "Completed";
                $payment->payment_method = "Instamojo";
                $payment->save();

                session()->forget('product_name');
                session()->forget('quantity');

                return redirect()->route('success');
            }

        } else {
            return redirect()->route('cancel');
        } 

    }

    public function webhook(Request $request) {
        dump("webhook");
        dd($request->all());
    }
    public function success()
    {
        return "Payment is successful";
    }
    public function cancel()
    {
        return "Payment is failed";
    }
}
