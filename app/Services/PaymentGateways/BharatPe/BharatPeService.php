<?php

namespace App\Services\PaymentGateways\BharatPe;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Models\PaymentMethod;

class BharatPeService {
    public function createPayment($methodId, $user, $amount)
    {
        // dump($methodId);
        // dump($user);
        // dump($amount);
        try {
            DB::beginTransaction();

            $payment_details = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
                ->where("payment_methods_details.method_id", $methodId)
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->first();

            $method_extras = "";
            if($payment_details){
                $method_extras = json_decode($payment_details->method_extras);
            }

            $response1 = Http::get('https://api.bharatpays.in/api/om_dmt/search_sender', [
                'token' => $method_extras->token,
                'mobile_no' => $user->telephone,
            ]);

            $data = $response1->json();
            dd($data);

            // Payout Request
            $payout = Http::get('https://api.bharatpays.in/api/upi_payout/create_payout', [
                'token'          => $method_extras->token,
                'vpa'            => $method_extras->vpa,
                'recepient_name' => $user->name,
                'email_id'       => $user->email,
                'mobile_no'      => $user->telephone,
                'amount'         => $amount,
                // 'reference_id'   => '10',
            ]);

            // dump($payout);

            // $data = $payout->json();
            // dd($data);
            // Check Status
            $status_check = Http::get('https://api.bharatpays.in/api/upi_payout/check_status', [
                'token'    => $method_extras->token,
                // 'order_id' => 'CICAgKi4h_ivHg',
                'order_id' => '514775760990',
            ]);

            $status_data = $status_check->json(); 
            dd($status_data);

            // Upi ID Verify
            $upi_verify = Http::get('https://api.bharatpays.in/api/upi_payout/upiVerification', [
                'token'   => '6aczq5q16arnb7g12wp0XXXXXXXX',
                'upi_id'  => 'testing@okhdfcbank',
            ]);

            $verify_data = $upi_verify->json();


            dd($data);
            // $result_data = json_decode($result, true);

            return $result_data;
        } catch (\Exception $e) {
            DB::rollBack();
            return false;
        }
    }
}
