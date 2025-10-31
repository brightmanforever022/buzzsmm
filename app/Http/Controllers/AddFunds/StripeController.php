<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\PaymentMethod;
use Stripe\Stripe;
use Stripe\PaymentIntent;


class StripeController extends Controller
{
    public function Callback(Request $request) {
       $data = $request->all();

       $payment_intent_id = $data['payment_intent'];
       $payment_intent_client_secret = $data['payment_intent_client_secret'];
       $source_type = $data['source_type'];
    }

    public function view() {
        return view('bootstrap.addfunds.stripe');
    }

    public function process(Request $request) {
        dd($request->all());
    }

    public function stripePaymentGateway(Request $request) {
        $stripeToken = $request->stripeToken;
        $user = Auth::user();

        $currency = DB::connection('primary')->table('currency')->where('currency_id', $user->currency)->first();
        $currency = $currency->currency_get;
        $payment_method = PaymentMethod::where('method_name', $request->payment_type)->first();
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $payment_method->id)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        Stripe::setApiKey($extra['secret_key']);
        $amountInput = $amount;

        $amount = match ($currency) {
            'INR', 'USD', 'EUR' => intval($amountInput * 100),
            default => throw new \Exception("Unsupported currency"),
        };

        $intent = PaymentIntent::create([
            'amount' => $amount,
            'currency' => 'inr',
            'payment_method_types' => ['card'],
            'description' => 'Multi-currency payment',    
        ]);

        return response()->json(['clientSecret' => $intent->client_secret]);
    }

     public function showForm()
    {
        return view('bootstrap.addfunds.stripe');
    }

    public function processPayment(Request $request)
    {
        Stripe::setApiKey('sk_test_51KSbToSEd8tWSN3fJt7CymhKkrBgC5JkI4ZdKhlSUEL9RM4l8Y2VTBXNZ1IavyEKR1YjbqHyByoysTWiwIQdKGC300s82ZKBgp');

        $paymentIntent = PaymentIntent::create([
            'amount' => $request->amount * 100,
            'currency' => strtolower($request->currency),
            'payment_method' => $request->payment_method,
            'confirmation_method' => 'manual',
            'payment_method_types' => ['card'], 
            'confirm' => true,
            'automatic_payment_methods' => [
                'enabled' => true,
            ],
            'return_url' => route('stripe.return'),
        ]);

        return response()->json($paymentIntent);
    }
}
