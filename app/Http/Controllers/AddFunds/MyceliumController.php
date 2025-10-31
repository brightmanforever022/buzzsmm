<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class MyceliumController extends Controller
{
    public function success()
    {
        return 'Payment was successful!';
    }

    public function notify(Request $request)
    {
        // Handle the webhook notification from Mollie
    }
}