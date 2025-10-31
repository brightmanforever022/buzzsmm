<?php

namespace App\Services\PaymentGateways\PhonePe;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use PhonePe\API;
use Illuminate\Support\Facades\DB;
use CryptoPay\PhonePepay\PhonePePay;
use App\Http\Helpers;
use App\Models\{PaymentMethod};

class PhonePeService
{
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();

            $data = array (
                'merchantId' => 'MERCHANTUAT',
                'merchantTransactionId' => uniqid(),
                'merchantUserId' => 'MUID123',
                'amount' => 10000,
                'redirectUrl' => route('addfunds'),
                'redirectMode' => 'POST',
                'callbackUrl' => route('response'),
                'mobileNumber' => '9999999999',
                'paymentInstrument' => 
                array (
                'type' => 'PAY_PAGE',
                ),
            );

            $encode = base64_encode(json_encode($data));

            $saltKey = '099eb0cd-02cf-4e2a-8aca-3e6c6aff0399';
            $saltIndex = 1;

            $string = $encode.'/pg/v1/pay'.$saltKey;
            $sha256 = hash('sha256',$string);

            $finalXHeader = $sha256.'###'.$saltIndex;

            $url = "https://api-preprod.phonepe.com/apis/pg-sandbox/pg/v1/pay";

            $response = Curl::to($url)
                    ->withHeader('Content-Type:application/json')
                    ->withHeader('X-VERIFY:'.$finalXHeader)
                    ->withData(json_encode(['request' => $encode]))
                    ->post();

            $rData = json_decode($response);
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}
