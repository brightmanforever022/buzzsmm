<?php

namespace App\Services\PaymentGateways\Binance;

use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Binance\API;
use Illuminate\Support\Facades\DB;
use CryptoPay\Binancepay\BinancePay;
use App\Http\Helpers;
use App\Models\{PaymentMethod};

class BinanceService
{
    public function createPayment($methodId, $user, $amount)
    {
        try {
            DB::beginTransaction();

            // $helpers = Helpers::CurrencySettings(PANEL_ORDER_TABLE, WEBSITE_ID);
            // $currency = $helpers['currency'];
            // $settings = $helpers['settings'];

            // $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            //     ->where("payment_methods_details.method_id", $methodId)
            //     ->where("payment_methods_details.website_id", WEBSITE_ID)
            //     ->first();

            // $extra = json_decode($method->method_extras, true);

            $data = [
                "env" => [
                    "terminalType" => "WEB"
                ],
                "merchantTradeNo" => mt_rand(982538,9825382937292),
                "orderAmount" => $amount,
                "currency" => "USDT",
                "goods" => [
                    "goodsType" => "01",
                    "goodsCategory" => "D000",
                    "referenceGoodsId" => "7876763A3B",
                    "goodsName" => "Ice Cream",
                    "goodsDetail" => "Greentea ice cream cone"
                ]
            ];

            $url = "https://bpay.binanceapi.com/binancepay/openapi/v2/order";
            $timestamp = round(microtime(true) * 1000);
            $nonce = bin2hex(random_bytes(16));
            $certificate = 'utaachhmlbyhbrrywagjceyfqf41yljqelj2h5iaydgzlebvr4ylhf86bttkmebp';

            $payload = json_encode($data);
            $binance_pay_secret = 'b2j44l9ikhwldneatrmwa2dadpiobylhuqho93gfdgxo6oxga3g5yxlecryl3uij';
            $signature = strtoupper(hash_hmac('SHA512', $timestamp . "\n" . $nonce . "\n" . $payload . "\n", $binance_pay_secret));

            $headers = [
                'Content-Type: application/json',
                'BinancePay-Timestamp: ' . $timestamp,
                'BinancePay-Nonce: ' . $nonce,
                'BinancePay-Signature: ' . $signature,
                'BinancePay-Certificate-SN: ' . $certificate
            ];

            $ch = curl_init();
            curl_setopt($ch, CURLOPT_URL, $url);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, $payload);
            curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);

            $result = curl_exec($ch);
            if (curl_errno($ch)) {
                return ['status' => false, 'errorMessage' => curl_error($ch)];
            }
            curl_close($ch);

            $result_data = json_decode($result, true);

            return $result_data;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}
