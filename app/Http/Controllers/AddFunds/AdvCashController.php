<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class AdvCashController extends Controller
{
    public function AdvcashSuccess(Request $request)
    {
        return view('advcash.success');
    }

    public function AdvcashFail()
    {
        return view('advcash.cancel');
    }

    public function AdvcashStatus()
    {
        return view('advcash.status');
    }
}