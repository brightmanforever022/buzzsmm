<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use App\Models\PaymentMethodDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use App\Http\Helpers;

class PayUGateway implements PaymentGatewayInterface
{
    protected $config;
    protected $methodId;

    public function __construct($methodId)
    {
        $this->methodId = $methodId;

        $gateway = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $this->config = (array) $gateway->method_extras;
    }

    public function initiatePayment($amount, $currency, $user, $icid)
{
    if ($amount < $this->config['min'] || $amount > $this->config['max']) {
        throw new \Exception('Amount out of allowed range');
    }

    $productinfo = 'Product Purchase';
    $firstname = $user->name ?? 'User';
    $email = $user->email ?? 'guest@example.com';
    $phone = $user->phone ?? '9999999999';

    $key = $this->config['merchant_key'];
    $salt = $this->config['salt'];

    // You don't send txnid manually — PayU generates it
    // But PayU **requires** txnid — so we generate a temp one for the form
    // But it is PayU's txnid from callback that will be used to verify

    $txnid = strtoupper(Str::random(10)); // TEMP ONLY — not used for tracking

    $hashString = $key . "|" . $txnid . "|" . $amount . "|" . $productinfo . "|" . $firstname . "|" . $email . "|||||||||||" . $salt;
    $hash = strtolower(hash('sha512', $hashString));

    $payuUrl = 'https://test.payu.in/_payment';
    $returnUrl = url('/addfunds?icid=' . $icid . '&gateway=' . $this->config['name']);

    $form = "<form id='payuForm' method='POST' action='{$payuUrl}'>";
    $form .= "<input type='hidden' name='key' value='{$key}' />";
    $form .= "<input type='hidden' name='txnid' value='{$txnid}' />";
    $form .= "<input type='hidden' name='amount' value='{$amount}' />";
    $form .= "<input type='hidden' name='productinfo' value='{$productinfo}' />";
    $form .= "<input type='hidden' name='firstname' value='{$firstname}' />";
    $form .= "<input type='hidden' name='email' value='{$email}' />";
    $form .= "<input type='hidden' name='phone' value='{$phone}' />";
    $form .= "<input type='hidden' name='surl' value='{$returnUrl}' />";
    $form .= "<input type='hidden' name='furl' value='{$returnUrl}' />";
    $form .= "<input type='hidden' name='hash' value='{$hash}' />";
    $form .= "<input type='hidden' name='service_provider' value='payu_paisa' />";
    $form .= "</form>";

    $escapedForm = addslashes($form);
    $script = "document.body.innerHTML = \"{$escapedForm}\"; document.getElementById('payuForm').submit();";

    return [
        'success' => true,
        'script' => $script,
        'sdk_url' => null,
        'sdk_global' => null,
        'icid' => $icid,
        'post_script' => '',
        'url_callback' => route('addfunds.callback', ['gatewayName' => $this->config['name']]),
        'url_return'   => $returnUrl,
        'url_success'  => $returnUrl,
    ];
}


   public function handleCallback(Request $request)
{
    \Log::info('📌 PayU Callback Hit', ['request' => $request->all()]);

    $icid = $request->input('icid');
    if (!$icid) {
        return ['success' => false, 'message' => 'Missing transaction ID'];
    }

    // Find the payment using ICID
    $payment = Payment::where('payment_extra', $icid)
        ->where('website_id', WEBSITE_ID)
        ->first();

    if (!$payment) {
        \Log::error('🚫 Payment not found for ICID: ' . $icid);
        return ['success' => false, 'message' => 'Payment not found.'];
    }

    // Check if already processed
    if ($payment->payment_status == 3) {
        return [
            'success' => true,
            'message' => 'Already processed',
            'status' => 'captured',
        ];
    }

    // Prepare txnid from PayU response directly
    $txnid = $request->input('txnid');


    if (!$txnid) {
        \Log::error('🚨 Missing txnid in header for ICID: ' . $icid);
        return ['success' => false, 'message' => 'Transaction ID (txnid) missing'];
    }

    $key = $this->config['merchant_key'];
    $salt = $this->config['salt'];
    $command = 'verify_payment';

    $hash = strtolower(hash('sha512', "$key|$command|$txnid|$salt"));

    try {
        $response = Http::asForm()->post('https://test.payu.in/merchant/postservice?form=2', [
            'key' => $key,
            'command' => $command,
            'var1' => $txnid,
            'hash' => $hash,
        ]);

        $body = $response->json();
        \Log::debug('✅ PayU Response', ['response' => $body]);

        $details = $body['transaction_details'][$txnid] ?? null;
        $status = $details['status'] ?? null;
        $amount = $details['transaction_amount'] ?? null;

        if (!$details || strtolower($status) !== 'success' || strtolower($details['unmappedstatus'] ?? '') !== 'captured') {
            return [
                'success' => false,
                'message' => 'Payment not confirmed.',
                'status' => 'failed',
            ];
        }

        // Proceed to update wallet using Heleket-style flow
        $method = PaymentMethodDetail::join('payment_methods', 'payment_methods_details.method_id', '=', 'payment_methods.id')
            ->where('payment_methods_details.method_id', $payment->payment_method)
            ->where('payment_methods_details.website_id', WEBSITE_ID)
            ->first();

        if (!$method) {
            return ['success' => false, 'message' => 'Payment method not found.'];
        }

        $extras = (array) $method->method_extras;

        $currency_detail = DB::connection('primary')->table('currency')
            ->where('currency_get', 'USD')
            ->first();

        if (!$currency_detail) {
            return ['success' => false, 'message' => 'Currency config missing.'];
        }

        $result = Helpers::CalculateSettings(
            $method->method_id,
            ['ORDERID' => $icid],
            $currency_detail,
            $extras
        );

        if ($result) {
            return [
                'success' => true,
                'message' => 'Payment success, wallet updated.',
                'status' => 'captured',
                'transaction_id' => $txnid,
            ];
        } else {
            return ['success' => false, 'message' => 'Wallet update failed.'];
        }

    } catch (\Exception $e) {
        \Log::error('🔥 PayU Error', ['error' => $e->getMessage()]);
        return ['success' => false, 'message' => 'Callback failed: ' . $e->getMessage()];
    }
}



}
