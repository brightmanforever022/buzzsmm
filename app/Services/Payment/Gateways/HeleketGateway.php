<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use App\Models\PaymentMethodDetail;
use App\Models\PaymentMethod;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Helpers;

class HeleketGateway implements PaymentGatewayInterface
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

        Log::info("HeleketGateway initialized", [
            'method_id' => $methodId,
            'config' => $this->config,
        ]);
    }

    /**
     * Initiate payment
     */
    public function initiatePayment($amount, $currency, $user, $icid)
    {
        // Log::info("Heleket initiatePayment called", compact('amount', 'currency', 'user', 'icid'));

        if ($amount < $this->config['min'] || $amount > $this->config['max']) {
            throw new \Exception('Amount out of allowed range');
        }

        $callbackUrl = route('addfunds.webhook', ['gatewayName' => $this->config['name']]);

        $payload = [
            'amount'             => $amount,
            'currency'           => $this->config['checkout_currency'] ?? 'USD',
            'order_id'           => $icid,
            'is_payment_multiple'=> false,
            'url_callback'       => route('addfunds.webhook', ['gatewayName' => $this->config['name']]),
            'url_return'         => route('addfunds'),
            'client_id'          => $user->client_id,
            'email'              => $user->email,
            'subtract'           => isset($this->config['heleket_fee_percent']) ? intval($this->config['heleket_fee_percent']) : 0,
        ];

        // Log::info("Heleket initiatePayment payload", $payload);

        $sign = md5(base64_encode(json_encode($payload)) . $this->config['payment_key']);

        $response = Http::withHeaders([
            'merchant' => $this->config['merchant_uuid'],
            'sign' => $sign,
            'Content-Type' => 'application/json',
        ])->post('https://api.heleket.com/v1/payment', $payload);

        $data = $response->json();
        // Log::info("Heleket initiatePayment response", $data);

        if (!$response->successful() || !isset($data['result']['url'])) {
            // Log::error("Heleket payment initiation failed", $data);
            throw new \Exception('Unable to initiate payment');
        }

        return [
            'order_id' => $icid,
            'script'   => "window.location.href = '{$data['result']['url']}';",
        ];
    }

    /**
     * Webhook handler (automatic confirmation)
     */
   /**
 * Webhook handler (automatic confirmation)
 */

  public function handleWebhook(Request $request): array
{
    $data = $request->json()->all();
    $transactionId = $data['order_id'] ?? $request->query('icid');

    if (!$transactionId) {
        return ['success' => false, 'message' => 'Missing transaction ID'];
    }

    try {
        // Verify with Heleket API
        $payload = ['order_id' => $transactionId];
        $jsonBody = json_encode($payload);
        $sign = md5(base64_encode($jsonBody) . $this->config['payment_key']);

        $response = Http::withHeaders([
            'merchant' => $this->config['merchant_uuid'],
            'sign'     => $sign,
            'Content-Type' => 'application/json',
        ])->withBody($jsonBody, 'application/json')
          ->post('https://api.heleket.com/v1/payment/info');

        $result = $response->json();

        $status = strtolower($result['result']['status'] ?? '');
        $successStatuses = ['paid', 'paid_over'];

        if (!in_array($status, $successStatuses)) {
            return ['success' => false, 'message' => "Payment not confirmed. Status: {$status}"];
        }

        // ✅ Always use invoice "amount" (what you asked Heleket to charge)
        $paidAmount = isset($result['result']['amount']) ? floatval($result['result']['amount']) : 0;
        if ($paidAmount <= 0) {
            return ['success' => false, 'message' => 'Invalid amount from Heleket API'];
        }

        // Prevent duplicate
        $existing = Payment::where('payment_extra', $transactionId)
            ->where('website_id', WEBSITE_ID)
            ->where('payment_status', 3)
            ->first();

        if ($existing) {
            return ['success' => true, 'message' => 'Already processed', 'status' => 'captured'];
        }

        // Get method
        $method = PaymentMethodDetail::where('method_id', $this->methodId)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (!$method) {
            return ['success' => false, 'message' => 'Payment method not found.'];
        }

        $extras = (array) $method->method_extras;

        // ✅ Get site currency from settings
        $siteCurrency = DB::table('settings')
            ->where('website_id', WEBSITE_ID)
            ->value('site_currency');

        if (!$siteCurrency) {
            return ['success' => false, 'message' => 'Site currency missing in settings.'];
        }

        // === Centralized wallet update ===
        $calc = Helpers::CalculateSettings(
            $method->method_id,
            ['ORDERID' => $transactionId],
            (object) ['currency_get' => $siteCurrency],
            $extras,
            $paidAmount // exact invoice amount
        );

        if ($calc) {
            if (!empty($result['result']['uuid'])) {
                Payment::where('payment_extra', $transactionId)
                    ->where('website_id', WEBSITE_ID)
                    ->update(['memo' => $result['result']['uuid']]);
            }

            return [
                'success'        => true,
                'message'        => 'Payment success, wallet updated.',
                'status'         => 'captured',
                'transaction_id' => $transactionId,
            ];
        }

        return ['success' => false, 'message' => 'Wallet update failed.'];

    } catch (\Exception $e) {
        return ['success' => false, 'message' => 'Heleket webhook error: ' . $e->getMessage()];
    }
}


    /**
     * Required by interface: redirect callback just uses webhook
     */
    public function handleCallback(Request $request): array
    {
        return $this->handleWebhook($request);
    }

    /**
     * Required by interface: Heleket does not support manual verify
     */
    public function verifyPayment($transactionId): bool
    {
        // Log::info("Heleket verifyPayment called", ['transaction_id' => $transactionId]);
        return false;
    }
}
