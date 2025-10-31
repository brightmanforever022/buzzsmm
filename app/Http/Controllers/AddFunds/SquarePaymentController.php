<?php

namespace App\Http\Controllers\AddFunds;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use App\Models\{PaymentMethod, PaymentBonuses, Payment, User};
use SquareConnect\Api\PaymentsApi;
use SquareConnect\Model\CreatePaymentRequest;
use SquareConnect\Model\Money;
use SquareConnect\ApiClient;
use SquareConnect\Configuration;

class SquarePaymentController extends Controller
{
    public function SquarePayment() {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 80)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extras = json_decode($method->method_extras, true);

        return view('simple.addfunds.square_payment', compact('extras'));
    }

    public function store(Request $request) {

        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", 80)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extras = json_decode($method->method_extras, true);

        $accessToken = $extras['application_id'];
        $locationId = $extras['location_id'];
        $apiConfig = new Configuration();
        $apiConfig->setAccessToken($accessToken);
        $apiClient = new ApiClient($apiConfig);
        $paymentsApi = new PaymentsApi($apiClient);

        // Prepare the payment request
        $amountMoney = new Money();
        $amountMoney->setAmount(100);  // 1 dollar as cents
        $amountMoney->setCurrency('USD');

        $createPaymentRequest = new CreatePaymentRequest(
            $request->input('sourceId'),  // Source ID from tokenized payment method
            $locationId,
            $amountMoney
        );

        // Make the payment request
        try {
            $response = $paymentsApi->createPayment($createPaymentRequest);
            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
 
}