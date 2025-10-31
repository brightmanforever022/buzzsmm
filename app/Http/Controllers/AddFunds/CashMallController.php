<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class CashMallController extends Controller
{
    public function coinbaseCreate() {
        
    }

    public function paymentSuccess(Request $request)
    {
        $paymentId = $request->input('payment_id');
        $paymentDetails = $this->cashmallService->verifyPayment($paymentId);

        if (isset($paymentDetails['error'])) {
            return view('payment.failure');
        }

        return view('payment.success', ['payment' => $paymentDetails]);
    }

    public function paymentFailure()
    {
        return view('payment.failure');
    }
    
}
