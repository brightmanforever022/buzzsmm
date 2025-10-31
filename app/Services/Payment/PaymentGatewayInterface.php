<?php

namespace App\Services\Payment;

use Illuminate\Http\Request;

interface PaymentGatewayInterface
{
    public function initiatePayment($amount, $currency, $user, $icid);
    public function handleCallback(Request $request): array;
    public function handleWebhook(Request $request): array; // optional, for webhooks
    public function verifyPayment($transactionId): bool; // optional, for manual API verification
}
