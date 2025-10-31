<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class BinanceController extends Controller
{
    public function handleWebhook(Request $request)
    {
        dd("handleWebhook");
        $callbackResponse = $request->getContent();

        $callbackData = json_decode($callbackResponse, true);

        if ($callbackData['status'] === 'SUCCESS') {
            $paymentData = $callbackData['data'];

            // Payment::create([
            //     'currency' => $paymentData['currency'],
            //     'total_fee' => $paymentData['totalFee'],
            //     'prepay_id' => $paymentData['prepayId'],
            //     'terminal_type' => $paymentData['terminalType'],
            //     'expire_time' => \Carbon\Carbon::createFromTimestampMs($paymentData['expireTime']),
            //     'qr_code_link' => $paymentData['qrcodeLink'],
            //     'checkout_url' => $paymentData['checkoutUrl'],
            // ]);

            // Log the success (Optional)
            Log::info('Binance payment successful', ['paymentData' => $paymentData]);

            // Return a response to acknowledge receipt of the callback
            return response()->json(['status' => 'success']);
        } else {
            // Log failure (Optional)
            Log::error('Binance payment failed', ['callbackData' => $callbackData]);

            // Respond back to Binance if payment is not successful
            return response()->json(['status' => 'failure']);
        }
    }
}
