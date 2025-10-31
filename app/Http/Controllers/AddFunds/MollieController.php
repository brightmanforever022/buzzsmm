<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class MollieController extends Controller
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