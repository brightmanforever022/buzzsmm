<?php

namespace App\Services\PaymentGateways\Skrill;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use App\Http\Helpers;
use Obydul\LaraSkrill\SkrillClient;
use Obydul\LaraSkrill\SkrillRequest;

class SkrillService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $skrilRequest = new SkrillRequest();
        $skrilRequest->merchant_id = '';
        $skrilRequest->pay_to_email = 'poojashingala1998@gmail.com';
        $skrilRequest->prepare_only = 1;
        $skrilRequest->amount = '10.50';
        $skrilRequest->currency = 'USD';
        $skrilRequest->language = 'EN';

        // Now, pass the SkrillRequest instance to the SkrillClient
        $client = new SkrillClient($skrilRequest);

        // Generate the SID
        $sid = $client->generateSID();

        // Output or handle the SID
        dump("=========");
        dd($sid);
        // handle error
        $jsonSID = json_decode($sid);
        if ($jsonSID != null && $jsonSID->code == "BAD_REQUEST")
            return $jsonSID->message;

        // do the payment
        $redirectUrl = $client->paymentRedirectUrl($sid); //return redirect url
        return Redirect::to($redirectUrl);
    }
}
