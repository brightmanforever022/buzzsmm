<?php
$payment_method_get = $payment_method->method_get;
$extra = $payment_method->method_extras;  // always array 🚀

if (empty($extra)) {
    $extra['name'] = $extra['min'] = $extra['max'] = $extra['client_id'] = $extra['client_secret'] = $extra['fee'] = $extra['notice'] = $extra['stripe_publishable_key'] = $extra['stripe_secret_key'] = $extra['stripe_webhooks_secret'] = $extra['merchant_key'] = $extra['merchant_mid'] = $extra['merchant_website'] = $extra['account']  = $extra['apiId']  = $extra['apiPass']  = '';
}
?>
<div class="edit_payment_method_errors"></div>
<div class="edit_payment_method_success"></div>
@csrf
@method('POST')
<input type="hidden" value="{{ $payment_method->id }}" name="payment_method_id" />
@include('admin.settings.payment-methods.'.$payment_method_get.'.edit')
