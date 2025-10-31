<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalController extends Controller
{
    public function createTransaction()
    {
        return view('transaction');
    }
    /**
     * process transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function processTransaction(Request $request)
    {
        $requested = $request->all();
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $paypalToken = $provider->getAccessToken();
        $response = $provider->createOrder([
            "intent" => "CAPTURE",
            "application_context" => [
                "return_url" => route('successTransaction'),
                "cancel_url" => route('cancelTransaction'),
            ],
            "purchase_units" => [
                0 => [
                    "amount" => [
                        "currency_code" => "USD",
                        "value" => $requested['payment_amount']
                    ]
                ]
            ]
        ]);
        if (isset($response['id']) && $response['id'] != null) {
            // redirect to approve href
            foreach ($response['links'] as $links) {
                if ($links['rel'] == 'approve') {
                    return redirect()->away($links['href']);
                }
            }
            return redirect()
                ->route('addfunds')
                ->with('error', 'Something went wrong.');
        } else {
            return redirect()
                ->route('addfunds')
                ->with('error', $response['message'] ?? 'Something went wrong.');
        }
    }
    /**
     * success transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function successTransaction(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));
        $provider->getAccessToken();

        // Get the payment ID and payer ID from PayPal
        $paymentId = $request->get('paymentId');
        $payerId = $request->get('PayerID');

        // Make a request to PayPal to capture the payment
        $response = $provider->capturePaymentOrder($paymentId, $payerId);
        $currency_detail = DB::connection("primary")->table('currency')->where('currency_id', 2)->first();
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 1)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
        $extras = json_decode($method->method_extras, true);
        if (isset($response['status']) && $response['status'] == 'COMPLETED') {
            $helper = Helpers::CalculateSettings(1, $request->all(), $currency_detail, $extras);
            if($helper == true){
                return redirect()->route('addfunds')->with('success', "Payment was successful");
            }else{
                return redirect()->route('addfunds')->with('error', "Payment was not successful");
            }
        } else {
            // Payment failed or was not completed
            return redirect()->route('addfunds')->with('error', 'Payment failed or was canceled.');
        }
    }
    /**
     * cancel transaction.
     *
     * @return \Illuminate\Http\Response
     */
    public function cancelTransaction(Request $request)
    {
        return redirect()->route('addfunds')->with('error', 'You have canceled the transaction.');
    }

    public function handleWebhook(Request $request)
    {
        $provider = new PayPalClient;
        $provider->setApiCredentials(config('paypal'));

        // PayPal sends the Webhook event details to the request
        $webhookEvent = $request->all();

        // Validate the event (you should verify the authenticity of the event)
        $isValid = $provider->verifyWebhookEvent($webhookEvent);

        if ($isValid) {
            // Handle the payment completed event
            if ($webhookEvent['event_type'] == 'PAYMENT.SALE.COMPLETED') {
                // Do something when the payment is completed
                $paymentId = $webhookEvent['resource']['id'];
                // Update the order or process as needed
            }
        }

        // Respond to PayPal with success to acknowledge the receipt of the event
        return response()->json(['status' => 'success']);
    }
}
