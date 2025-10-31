<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use App\Models\PaymentMethodDetail;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use App\Http\Helpers;


class EpointGateway implements PaymentGatewayInterface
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

        Log::info("[Epoint] Gateway initialized", [
            'method_id' => $methodId,
            'config'    => $this->config,
        ]);
    }

    /**
     * Initiate payment
     */
    public function initiatePayment($amount, $currency, $user, $icid)
    {
        if ($amount < $this->config['min']) {
            throw new \Exception('Minimal amount $' . number_format($this->config['min'], 2));
        }
        
        if ($amount > $this->config['max']) {
            throw new \Exception('Maximum amount $' . number_format($this->config['max'], 2));
        }
    
        $payload = [
            'public_key'           => $this->config['public_key'],
            'amount'               => $amount,
            'currency'             => $this->config['checkout_currency'] ?? 'AZN',
            'language'             => $this->config['language'] ?? 'en',
            'order_id'             => $icid,
            'description'          => 'Payment for Order ' . $icid,
            'success_redirect_url' => route('addfunds'),
            'error_redirect_url'   => route('addfunds'),
            'result_url'           => route('addfunds.webhook', ['gatewayName' => $this->config['name']]),
        ];
    
        $data      = base64_encode(json_encode($payload));
        $signature = base64_encode(sha1($this->config['private_key'] . $data . $this->config['private_key'], true));
    
        $response = Http::asForm()->post('https://epoint.az/api/1/request', [
            'data'      => $data,
            'signature' => $signature,
        ]);
    
        $res = $response->json();
    
        if (!$response->successful() || empty($res['redirect_url'])) {
            throw new \Exception('Unable to initiate Epoint payment');
        }
    
        return [
            'order_id' => $icid,
            'script'   => "window.location.href = '{$res['redirect_url']}';",
        ];
    }
    /**
     * Webhook handler (result_url from Epoint)
     */
    public function handleWebhook(Request $request): array
    {
        $data      = $request->input('data');
        $signature = $request->input('signature');
    
        if (!$data || !$signature) {
            return ['success' => false, 'message' => 'Invalid callback payload'];
        }
    
        // Verify signature
        $calcSignature = base64_encode(sha1($this->config['private_key'] . $data . $this->config['private_key'], true));
        if ($calcSignature !== $signature) {
            return ['success' => false, 'message' => 'Invalid signature'];
        }
    
        $decoded = json_decode(base64_decode($data), true);
    
        $orderId = $decoded['order_id'] ?? null; // your own order_id
        if (!$orderId) {
            return ['success' => false, 'message' => 'Missing order ID'];
        }
    
        
        $payload = [
            'public_key' => $this->config['public_key'],
            'order_id'   => $orderId,
        ];
    
        $statusData = base64_encode(json_encode($payload));
        $statusSign = base64_encode(sha1($this->config['private_key'] . $statusData . $this->config['private_key'], true));
    
        $statusResponse = Http::asForm()->post('https://epoint.az/api/1/get-status', [
            'data'      => $statusData,
            'signature' => $statusSign,
        ]);
    
        $statusRes = $statusResponse->json();
    
        $status      = strtolower($statusRes['status'] ?? '');
        $paidAmount  = isset($statusRes['amount']) ? floatval($statusRes['amount']) : 0;
        $epointTxnId = $statusRes['transaction'] ?? null;
    
        if ($status !== 'success' || $paidAmount <= 0) {
            return ['success' => false, 'message' => "Payment not successful or invalid amount"];
        }
    
        $existing = Payment::where('payment_extra', $orderId)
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
            return ['success' => false, 'message' => 'Payment method not found'];
        }
    
        $extras = (array) $method->method_extras;
    
        // Site currency
        $siteCurrency = DB::table('settings')
            ->where('website_id', WEBSITE_ID)
            ->value('site_currency');
    
        if (!$siteCurrency) {
            return ['success' => false, 'message' => 'Site currency missing'];
        }
    
        $calc = Helpers::CalculateSettings(
            $method->method_id,
            ['ORDERID' => $orderId],
            (object) ['currency_get' => $siteCurrency],
            $extras,
            $paidAmount
        );
    
        if ($calc) {
            if (!empty($epointTxnId)) {
                Payment::where('payment_extra', $orderId)
                    ->where('website_id', WEBSITE_ID)
                    ->update(['memo' => $epointTxnId]);
            }
    
            return [
                'success'        => true,
                'message'        => 'Payment success, wallet updated.',
                'status'         => 'captured',
                'order_id'       => $orderId,
                'epoint_txn'     => $epointTxnId,
            ];
        }
    
        return ['success' => false, 'message' => 'Wallet update failed'];
    }

    /**
     * Callback handler (just uses webhook)
     */
    public function handleCallback(Request $request): array
    {
        return $this->handleWebhook($request);
    }

    /**
     * Manual verify (using Epoint get-status API)
     */
    public function verifyPayment($orderId): bool
    {
        $result = $this->verifyPaymentDetail($orderId);
        return $result !== null;
    }

}