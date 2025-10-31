<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use Cashfree\Cashfree;

class CashfreePaymentController extends Controller
{
    public function failer()
    {
        // return view('payment.failure');
    }
    
    public function success()
    {
        // return view('payment.failure');
    }
    
    
    public function callback(Request $request)
    {
        dd($request->all());
        // return view('payment.failure');
    }
    
    public function fetch()
    {
        $x_api_version = "2023-08-01";

        try {
            $cashfree = new Cashfree();
            $response = $cashfree->PGFetchOrder($x_api_version, "<order_id>");
            print_r($response);
        } catch (Exception $e) {
            echo 'Exception when calling PGFetchOrder: ', $e->getMessage(), PHP_EOL;
        }
    }
    
}
