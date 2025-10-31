<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};

class IpaymuController extends Controller
{
    public function success() {
        return "success";
    }
    public function cancel() {
        return "cancel";
    }
    public function notify() {
        return "notify";
    }
}