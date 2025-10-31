<?php

namespace App\Services\PaymentGateways\FedaPay;

use App\Models\{PaymentMethod, PanelOrder, Payment};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class FedaPayService
{

    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", $methodId)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();
        
        $extra = json_decode($method->method_extras, true);

        $order_id = uniqid('order_', true);
        $payment = Payment::create([
            'order_id' => $order_id,
            'amount' => $amount,
        ]);

        $response = Http::post('https://api.fondy.eu/api/checkout/url', [
            'order_id' => $order_id,
            'currency' => 'USD',
            'amount' => $amount * 100, // Convert to cents (Fondy accepts amount in cents)
            'order_desc' => 'Payment for Order #' . $order_id,
            'response_url' => route('fondy.callback'), // Callback URL for the response
        ]);

        if ($response->successful()) {
            $paymentUrl = $response->json('response.checkout_url');
            $payment->update([
                'checkout_url' => $paymentUrl,
            ]);
            return redirect($paymentUrl);
        }

        return response()->json(['error' => 'Payment request failed'], 400);
    }

    
}
