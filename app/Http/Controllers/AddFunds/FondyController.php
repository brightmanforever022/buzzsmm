<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class FondyController extends Controller
{
    public function handleCallback(Request $request)
    {
        $order_id = $request->input('order_id');
        $status = $request->input('status');
        $payment = Payment::where('order_id', $order_id)->first();

        if ($payment && $status == 'approved') {
            $payment->update([
                'status' => 'paid',
            ]);
            return redirect()->route('payment.success');
        }

        return redirect()->route('payment.failed');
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
