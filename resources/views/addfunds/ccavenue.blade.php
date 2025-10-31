<form method="POST" action="https://secure.ccavenue.com/transaction/transaction.do?command=initiateTransaction">
    <input type="hidden" name="merchant_id" value="{{ config('ccavenue.merchant_id') }}">
    <input type="hidden" name="order_id" value="{{ $orderId }}">
    <input type="hidden" name="amount" value="{{ $amount }}">
    <input type="hidden" name="currency" value="INR">
    <input type="hidden" name="redirect_url" value="{{ config('ccavenue.redirect_url') }}">
    <input type="hidden" name="cancel_url" value="{{ config('ccavenue.cancel_url') }}">
    <input type="hidden" name="language" value="EN">
    
    <!-- Additional fields can be added here, like customer details -->

    <button type="submit">Pay Now</button>
</form>
