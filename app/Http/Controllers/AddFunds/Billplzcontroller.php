<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;


class Billplzcontroller extends Controller
{
    public function handleCallback(Request $request)
    {
        $billId = $request->input('billplz_id');
        $response = $this->billplzService->getBillStatus($billId);

        if ($response['paid']) {
            // Handle successful payment
            return redirect()->route('success');
        } else {
            // Handle failed payment
            return redirect()->route('failed');
        }
    }
}
