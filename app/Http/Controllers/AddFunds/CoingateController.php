<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class CoingateController extends Controller
{
    public function coingateCreate() {
        
    }
    public function coingateSuccess() {
        return view('payment.success');
    }
    public function coingateFailed() {
        return view('payment.cancel');
    }

}
