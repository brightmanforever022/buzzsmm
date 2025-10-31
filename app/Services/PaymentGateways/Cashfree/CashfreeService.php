<?php

namespace App\Services\PaymentGateways\Cashfree;

use App\Models\Payment;
use App\Models\{PaymentMethod, PanelOrder};
use App\Models\Setting;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Helpers;
// use Cashfree\Cashfree;
// use Cashfree\Model\CreateOrderRequest;
// use Cashfree\Model\CustomerDetails;

use Cashfree\PG\Model\CreateOrderRequest;
use Cashfree\PG\Model\CustomerDetails;
use Cashfree\PG\Cashfree;

class CashfreeService
{
    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);

        $response = Http::withHeaders([
            'Content-Type'    => 'application/json',
            'x-api-version'   => '2023-08-01',
            'x-client-id'     => $extra['api_Key'],
            'x-client-secret' => $extra['secret_Key'],
        ])->post('https://sandbox.cashfree.com/pg/orders/sessions', [
            'orderAmount'   => 1,
            'orderCurrency' => 'INR',
            'customerDetails' => [
                'customerId'   => $user->client_id,
                'customerPhone'=> $user->telephone,
                'customerEmail'=> $user->email,
            ]
        ]);

        dd($response->json());


        $response = Http::withHeaders([
            'Content-Type'    => 'application/json',
            'x-api-version'   => '2023-08-01',
            'x-client-id'     => $extra['api_Key'],
            'x-client-secret' => $extra['secret_Key'],
        ])->post('https://sandbox.cashfree.com/pg/orders', [
            'orderAmount'   => 1,
            'orderCurrency' => 'INR',
            'customerDetails' => [
                'customerId'   => $user->client_id,
                'customerPhone'=> $user->telephone,
                'customerEmail'=> $user->email,
            ]
        ]);

        dd($response->json());

        Cashfree::$XClientId = $extra['api_Key'];
        Cashfree::$XClientSecret = $extra['secret_Key'];
        Cashfree::$XEnvironment = Cashfree::$SANDBOX;

        $cashfree = new Cashfree();
        $icid = md5(rand(1, 999999));

        $x_api_version = "2023-08-01";
        $create_orders_request = new CreateOrderRequest();
        $create_orders_request->setOrderAmount(1.0);
        $create_orders_request->setOrderCurrency("INR");

        $customer_details = new CustomerDetails();
        $customer_details->setCustomerId($user->client_id);
        $customer_details->setCustomerPhone($user->telephone);
        $create_orders_request->setCustomerDetails($customer_details);

        try {
            $result = $cashfree->PGCreateOrder($x_api_version, $create_orders_request);
            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception when calling PGCreateOrder: ' . $e->getMessage()], 500);
        }
    }
}
