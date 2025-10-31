<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use App\Models\Currency;
use App\Models\Payment;
use App\Models\PaymentMethodDetail;
use App\Models\PaymentBonuses;
use App\Models\User;
use Illuminate\Http\Request;
use Razorpay\Api\Api;
use App\Http\Helpers;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class RazorpayGateway implements PaymentGatewayInterface
{
    protected $api;
    protected $config;
    protected $methodId;
    protected $amount;

    public function __construct($methodId)
    {
        $this->methodId = $methodId;
        $gateway = PaymentMethodDetail::where('method_id', $methodId)
            ->where('website_id', WEBSITE_ID)
            ->firstOrFail();

        $this->config = (array) $gateway->method_extras;
        $this->api = new Api($this->config['public_key'], $this->config['key_secret']);
    }

    public function initiatePayment($amount, $currency, $user, $icid)
    {
        if ($amount < $this->config['min']) {
            throw new \Exception('Minimal amount $' . number_format($this->config['min'], 2));
        }
        
        if ($amount > $this->config['max']) {
            throw new \Exception('Maximum amount $' . number_format($this->config['max'], 2));
        }

        try {
            $this->amount = $amount;
            $order = $this->api->order->create([
                'amount'   => $amount * 100,
                'currency' => $currency,
                'receipt'  => 'order_' . time(),
            ]);

            $callbackUrl = route('addfunds.callback', ['gatewayName' => $this->config['name']]) . '?icid=' . urlencode($icid);

            $script = "
                var options = {
                    key: '{$this->config['public_key']}',
                    amount: '" . ($amount * 100) . "',
                    display_amount: '" . ($amount) . "',
                    currency: '$currency',
                    order_id: '{$order->id}',
                    name: '" . config('app.name') . "',
                    description: 'Add Funds to Wallet',
                    callback_url: '{$callbackUrl}',
                    redirect: true,
                    prefill: {
                        email: " . json_encode((string)$user->email) . ",
                        contact: " . json_encode((string)($user->phone ?? '')) . "
                    },
                    theme: { color: '#3399cc' }
                };
                var rzp = new Razorpay(options);
                rzp.open();
            ";

            return [
                'order_id'  => $order->id,
                'script'    => $script,
                'sdk_url'   => 'https://checkout.razorpay.com/v1/checkout.js',
                'sdk_global'=> 'Razorpay',
                'icid'      => $icid,
                'orignal_amount' => $amount,
            ];
        } catch (\Exception $e) {
            // Log::error('Razorpay Error: ' . $e->getMessage());
            throw new \Exception('Razorpay payment initiation failed.');
        }
    }

    public function verifyPayment($transactionId): bool
{
    try {
        $payment = $this->api->payment->fetch($transactionId);
        return strtolower($payment->status) === 'captured';
    } catch (\Exception $e) {
        // Log::error('Razorpay Verification Error: ' . $e->getMessage());
        return false;
    }
}


public function handleCallback(Request $request): array
{
    try {
        // Debug incoming callback
        // Log::info('Razorpay Callback: ' . json_encode($request->all()));

        // Razorpay parameters
        $razorpayOrderId   = $request->input('razorpay_order_id');
        $razorpayPaymentId = $request->input('razorpay_payment_id');
        $razorpaySignature = $request->input('razorpay_signature');
        $transactionId     = $request->input('icid'); // internal ID (unique reference)

        if (!$razorpayOrderId || !$razorpayPaymentId || !$razorpaySignature || !$transactionId) {
            return ['success' => false, 'message' => 'Missing required Razorpay parameters'];
        }

        // Verify Razorpay signature
        $attributes = [
            'razorpay_order_id'   => $razorpayOrderId,
            'razorpay_payment_id' => $razorpayPaymentId,
            'razorpay_signature'  => $razorpaySignature,
        ];
        $this->api->utility->verifyPaymentSignature($attributes);

        // Fetch payment info
        $payment = $this->api->payment->fetch($razorpayPaymentId);

        if ($payment->status !== 'captured') {
            // Try capturing
            $payment = $this->api->payment->fetch($razorpayPaymentId)->capture([
                'amount'   => $payment->amount,
                'currency' => $payment->currency,
            ]);
        }

        if (strtolower($payment->status) !== 'captured') {
            return ['success' => false, 'message' => 'Payment not captured.'];
        }

        // Prevent duplicate
        $existing = Payment::where('payment_extra', $transactionId)
            ->where('website_id', WEBSITE_ID)
            ->where('payment_status', 3)
            ->first();

        if ($existing) {
            return ['success' => true, 'message' => 'Already processed', 'status' => 'captured'];
        }

        // Get gateway method config
        $method = PaymentMethodDetail::join('payment_methods', 'payment_methods_details.method_id', '=', 'payment_methods.id')
            ->where('payment_methods_details.method_id', $this->methodId)
            ->where('payment_methods_details.website_id', WEBSITE_ID)
            ->first();

        if (!$method) {
            return ['success' => false, 'message' => 'Payment method not found.'];
        }

        $extras = (array) $method->method_extras;

        // ✅ Fetch default site currency from settings table
        $siteCurrency = DB::table('settings')
            ->where('website_id', WEBSITE_ID)
            ->value('site_currency'); // example: 'USD' or 'INR'

        if (!$siteCurrency) {
            return ['success' => false, 'message' => 'Site currency missing in settings.'];
        }

        // === Run centralized CalculateSettings ===
        $result = Helpers::CalculateSettings(
            $method->method_id,
            [
                'ORDERID'          => $transactionId,
                'razorpay_order'   => $razorpayOrderId,
                'razorpay_payment' => $razorpayPaymentId,
            ],
            (object) ['currency_get' => $siteCurrency], // fake object like earlier
            $extras,
            $payment->amount // raw Razorpay amount
        );

        if ($result) {
            return [
                'success'        => true,
                'message'        => 'Payment successful!',
                'status'         => 'captured',
                'transaction_id' => $transactionId,
            ];
        }

        return ['success' => false, 'message' => 'Wallet update failed.'];

    } catch (\Exception $e) {
        // Log::error("Razorpay Callback Error: " . $e->getMessage());
        return ['success' => false, 'message' => 'Payment verification failed: ' . $e->getMessage()];
    }
}



 public function handleWebhook(Request $request): array
{
    // Razorpay does not use webhook in your flow, so just call callback
    return $this->handleCallback($request);
}


}