<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ZarinpalController extends Controller
{
    public function Callback(Request $request) {
        dd($request->all());
    }
}
