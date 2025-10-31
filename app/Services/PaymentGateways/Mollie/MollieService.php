<?php

namespace App\Services\PaymentGateways\Mollie;

use App\Models\{PaymentMethod, PanelOrder, Payment};
// use Mollie\Laravel\MollieApiClient;

class MollieService
{
    protected $mollie;

    public function __construct()
    {
        // $this->mollie = new MollieApiClient();
        // $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
        //     ->where("payment_methods_details.method_id", $methodId)
        //     ->where("payment_methods_details.website_id", WEBSITE_ID)
        //     ->first();

        // $extra = json_decode($method->method_extras, true);
        // $this->mollie->setApiKey($extra['mollie_key']);
    }

    public function createPayment($methodId, $user, $amount)
    {
        $method = PaymentMethod::join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.method_id", $methodId)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();

        $extra = json_decode($method->method_extras, true);
        $payment = $this->mollie->payments->create([
            'amount' => [
                'currency' => 'USD',
                'value' => $amount, 
            ],
            'description' => 'test',
            'redirectUrl' => route('mollie.success'),
            'webhookUrl' => route('mollie.notify'),
        ]);

        return redirect($payment->getCheckoutUrl(), 303);

    }
}
