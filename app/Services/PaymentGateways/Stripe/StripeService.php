<?php

namespace App\Services\PaymentGateways\Stripe;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use Stripe\Stripe;
use Stripe\PaymentIntent;
use Stripe\Charge;

class StripeService
{
    public function createPayment($methodId, $user, $amount, $stripeToken)
    {
        $currency = DB::connection('primary')->table('currency')->where('currency_id', $user->currency)->first();
        $currency = $currency->currency_get;
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        // $stripe = new \Stripe\StripeClient($extra['secret_key']);
        
        // $paymentIntent = $stripe->paymentIntents->create([
        //     'amount' => $amount,
        //     'currency' => 'USD',
        //     'payment_method' => 'pm_card_visa',
        //     'payment_method_types' => ['card'],
        // ]);
        // dd($paymentIntent);

        Stripe::setApiKey($extra['secret_key']);
        $amountInput = $amount;

        $amount = match ($currency) {
            'INR', 'USD', 'EUR' => intval($amountInput * 100),
            default => throw new \Exception("Unsupported currency"),
        };

        $intent = PaymentIntent::create([
            // 'amount' => $amount,
            // 'currency' => 'inr',
            // 'payment_method_types' => ['card'],
            // 'description' => 'Multi-currency payment',    
            // 'return_url' => route('stripe.callback'),    
            "amount" => $amount,
            "currency" => $currency,
            "description" => "Multi-currency payment",
            'payment_method_types' => ['card'],
            // "return_url" => route('stripe.callback')
        ]);


        $intent_id = $intent->id;
        $client_secret = $intent->client_secret;
        // dd($intent->client_secret);
        $stripe = new \Stripe\StripeClient($extra['publishable_key']);
        $paymentIntent = $stripe->paymentIntents->confirm(
            $intent_id,
            [
                'payment_method' => 'pm_card_visa',
                'return_url' => route('stripe.callback'),
                'client_secret' => $client_secret,
            ]
        );
        if(isset($paymentIntent->next_action) && $paymentIntent->next_action){
            // dump($paymentIntent->next_action);
            if(isset($paymentIntent->next_action->redirect_to_url) && $paymentIntent->next_action->redirect_to_url){
                $redirectUrl = $paymentIntent->next_action->redirect_to_url;

                if(isset($redirectUrl) && $redirectUrl){
                    // dd($redirectUrl->url);
                    $redirectUrl = $redirectUrl->url;
                    return response()->json($redirectUrl);
                    // return response()->json([
                    //     'redirect_url' => $redirectUrl
                    // ]);
                    // return redirect()->away($redirectUrl->url);
                    //  return Redirect::to($redirectUrl);
                }else{
                    return redirect()->back()->withErrors("Transaction not complete")->withInput();
                }
                // dump($redirectUrl->url);
            }else{
                return redirect()->back()->withErrors("Transaction not complete")->withInput();
            }
        }else{
            return redirect()->back()->withErrors("Transaction not complete")->withInput();
        }

        return response()->json(['result' => $paymentIntent]);

        $charge = Charge::create([
            'amount' => $amount, // Amount in cents ($10.00)
            'currency' => 'inr',
            'payment_method_types' => ['card'],
            'source' => $stripeToken,
            'description' => 'Test payment from Laravel app',
        ]);
        // dd($charge);

        $skrilRequest = new SkrillRequest();
        $skrilRequest->merchant_id = '';
        $skrilRequest->pay_to_email = 'poojashingala1998@gmail.com';
        $skrilRequest->prepare_only = 1;
        $skrilRequest->amount = '10.50';
        $skrilRequest->currency = 'USD';
        $skrilRequest->language = 'EN';

        // Now, pass the SkrillRequest instance to the SkrillClient
        $client = new SkrillClient($skrilRequest);

        // Generate the SID
        $sid = $client->generateSID();

        // Output or handle the SID
        // dump("=========");
        // dd($sid);
        // handle error
        $jsonSID = json_decode($sid);
        if ($jsonSID != null && $jsonSID->code == "BAD_REQUEST")
            return $jsonSID->message;

        // do the payment
        $redirectUrl = $client->paymentRedirectUrl($sid); //return redirect url
        return Redirect::to($redirectUrl);
    }
}
