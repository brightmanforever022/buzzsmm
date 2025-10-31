<form action="{{ route('paywithpaypal') }}" method="get">
    @csrf
    <input type="number" name="amount" value="25" required />
    <button type="submit">Pay with PayPal</button>
</form>