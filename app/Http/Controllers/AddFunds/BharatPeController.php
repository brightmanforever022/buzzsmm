<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class BharatPeController extends Controller
{
    $response = Http::post(url('/addfunds/callback/recharge_callback'), [
        'order_id' => '12345',
        'status'   => 'success',
        'amount'   => 100,
        'txn_id'   => 'TXN123456',
    ]); 

    $data = $response->json();
}
