<?php

namespace App\Services\Payment\Gateways;

use App\Services\Payment\PaymentGatewayInterface;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Models\PaymentMethodDetail;
use App\Models\Payment;
use App\Http\Helpers;

class CashfreeGateway implements PaymentGatewayInterface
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
    
        $headers = [
      'Content-Type'    => 'application/json',
      'x-api-version'   => '2025-01-01',
      'x-client-id'     => $this->config['app_id'],
      'x-client-secret' => $this->config['secret_key'],
    ];
    
       $orderId = $icid; 
    
    
        $payload = [
            'order_id' => $orderId,
            'order_amount' => $amount,
            'order_currency' => $currency,
            'customer_details' => [
        'customer_id' => (string) ($user->id ?? 'guest_' . uniqid()),
        'customer_email' => !empty($user->email) ? $user->email : 'guest@example.com',
        'customer_phone' => !empty($user->phone) ? $user->phone : '9999999999',
    ],
    
            'order_note' => 'Payment for order',
            'order_meta' => [
               'return_url' => url('/addfunds?icid=' . $orderId . '&gateway=' . $this->config['name']),
                'notify_url' => url('/payment/cashfree/webhook'),
                'payment_methods' => 'upi,nb,cc,dc,app' 
    
            ]
        ];
    //\Log::debug('Cashfree Create Order Payload:', $payload);
    
        $response = Http::withHeaders($headers)
        ->post('https://sandbox.cashfree.com/pg/orders', $payload);
    
    if (!$response->ok()) {
      throw new \Exception('Cashfree order creation failed');
    }
    
    $data = $response->json();
    $paymentSessionId = $data['payment_session_id'] ?? null;
    
    if (!$paymentSessionId) {
      throw new \Exception('Payment session ID not found in Cashfree response');
    }
    
    
    $sessionsResponse = Http::withHeaders([
        'Content-Type'  => 'application/json',
        'x-api-version' => '2025-01-01',
    ])->post('https://sandbox.cashfree.com/pg/orders/sessions', [
        'payment_session_id' => $paymentSessionId,
        'payment_method' => [
            // 'app' => [
            //     'provider' => 'phonepe',       
            //     'channel' => 'link',           
            //   'phone' => $user->phone ?? '9876543210'
            // ],
            'upi' => [
            'channel' => 'link'
        ],
        
        ]
    ]);
    
    if (!$sessionsResponse->ok()) {
        throw new \Exception('Cashfree checkout session initiation failed');
    }
    
    $sessionsData = $sessionsResponse->json();
    $checkoutUrl = $sessionsData['data']['payload']['web']
        ?? $sessionsData['data']['payload']['default']
        ?? null;
    
    if (!$checkoutUrl) {
        // Log::error('Cashfree Checkout URL missing', ['session_response' => $sessionsData]);
        throw new \Exception('Final checkout URL not found');
    }
    
    return [
        'success' => true,
        'script' => "window.location.href = '{$checkoutUrl}';"
        
    ];
    
    }

    public function handleCallback(Request $request): array
    {
        $orderId = $request->input('icid');
    
        if (!$orderId) {
            return ['success' => false, 'message' => 'Missing order ID'];
        }
    
        try {
            $response = Http::withHeaders([
                'Content-Type'    => 'application/json',
                'x-api-version'   => '2025-01-01', 
                'x-client-id'     => $this->config['app_id'],
                'x-client-secret' => $this->config['secret_key'],
            ])->get("https://sandbox.cashfree.com/pg/orders/{$orderId}");
    
            $result = $response->json();
    
            if (!isset($result['order_status']) || strtolower($result['order_status']) !== 'paid') {
                return ['success' => false, 'message' => 'Payment not confirmed.'];
            }
    
            
            $existing = Payment::where('payment_extra', $orderId)
                ->where('website_id', WEBSITE_ID)
                ->where('payment_status', 3)
                ->first();
    
            if ($existing) {
                return ['success' => true, 'message' => 'Already processed', 'status' => 'captured'];
            }
    
            
            $payment = Payment::where('payment_extra', $orderId)
                ->where('website_id', WEBSITE_ID)
                ->first();
    
            if (!$payment) {
                return ['success' => false, 'message' => 'Payment not found.'];
            }
    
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
                ['ORDERID' => $orderId],
                $currency_detail,
                $extras
            );
    
            if ($result) {
                return [
                'success' => true,
                'message' => 'Payment success, wallet updated.',
                'status' => 'captured',
                'transaction_id' => $payment->id,
                'amount' => $payment->payment_amount ?? 0,
            ];
    
            } else {
                return ['success' => false, 'message' => 'Wallet update failed.'];
            }
    
        } catch (\Exception $e) {
            return ['success' => false, 'message' => 'Error: ' . $e->getMessage()];
        }
    }
}
