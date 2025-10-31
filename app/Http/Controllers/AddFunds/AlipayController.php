<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;


class AlipayController extends Controller
{
    public function paymentNotify()
    {
        return response('success');
    }
}
