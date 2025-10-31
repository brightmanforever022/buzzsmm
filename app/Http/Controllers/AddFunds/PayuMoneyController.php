<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PayuMoneyController extends Controller
{
    public function callback(Request $request) {
        dump("callback");
        dd($request->all());
    }
    public function payUMoneyView(Request $request) {
        dump("payUMoneyView");
        dd($request->all());
    }
    public function payUResponse(Request $request) {
        dump("payUResponse");
        dd($request->all());
    }
    public function payUCancel(Request $request) {
        dump("payUCancel");
        dd($request->all());
    }
}
