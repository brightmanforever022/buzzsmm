<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class OmiseController extends Controller
{
    public function index() {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        ->where("payment_methods_details.method_id", 123)
        ->where("payment_methods_details.website_id", WEBSITE_ID)
        ->first();

        $extra = json_decode($method->method_extras, true);
        $public_key = $extra['public_key'];
        $secret_key = $extra['secret_key'];
        return view('simple.addfunds.omise', compact('public_key','secret_key'));
    }

    public function create(Request $request) {
        $token = $request->input('token');
        $amount = $request->input('amount');

        $charge = \OmiseCharge::create([
            'amount' => $amount,
            'currency' => 'thb',
            'card' => $token,
        ]);

        if ($charge['status'] === 'successful') {
            // Payment was successful
        } else {
            // Handle payment failure
        }
    }
}