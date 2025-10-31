<?php

namespace App\Http\Middleware;

use Illuminate\Foundation\Http\Middleware\VerifyCsrfToken as Middleware;

class VerifyCsrfToken extends Middleware
{
    /**
     * The URIs that should be excluded from CSRF verification.
     *
     * @var array<int, string>
     */
    protected $except = [
        'withdraw',
        'tickets/sendMessage',
        'admin/orders/updateOrderRemainCount',
        'admin/orders/updateOrderStartCount',
        'admin/orders/updateOrderStatus',
        'admin/orders/updateorderUrl',
        'addfunds/razorpay',
		'orders/cancelBtn',
		'orders/refillBtn',
		'addfunds/paytm',
		'addfunds/makePayment',
		'addfunds/perfect-money',
        'addfunds/paytm-callback',
        'addfunds/callback/*',
        'addfunds/webhook/*',
        '/addfunds/verify/*',
    ];
}
