<form method="post" action="https://securegw.paytm.in/theia/api/v1/showPaymentPage?mid={{$mid}}&orderId={{$orderId}}" name="paytmForm">
    @foreach ($returnPaytmData as $key => $value)
        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
    @endforeach
    <input type="submit" value="Proceed to Paytm" style="display:none;">
</form>

<script type="text/javascript">
    document.forms['paytmForm'].submit();
</script>