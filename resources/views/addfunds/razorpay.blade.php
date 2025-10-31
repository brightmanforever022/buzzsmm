<script>
    function onRazorpayClose() {
        console.log("Razorpay modal closed!");
        // Avoid blank screen: redirect or show message
        window.location.href = "/payment/cancelled";
    }
</script>

<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
    <form action="{{ $paramList['CALLBACK_URL']}} " method="POST">

    <script type="text/javascript" src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="{{ $paramList['public_key'] }}"
        data-amount="{{($amount*100)}}"
        data-currency="{{$currency}}"
        data-buttontext="Pay with Razorpay"
        data-name="{{ $user->name }}"
        data-description=""
        data-image="http://ashvinstech.com/panel/assets/images/logo-white.png" 
        data-prefill.name="{{ $user->name }}"
        data-prefill.email="{{ $user->email }}"
        data-theme.color="#F37254"
        data-modal.onclose="onRazorpayClose()">
    </script>

    <input type="hidden" custom="Hidden Element" name="ORDERID" value='{{ $icid }}'>
    <input type="hidden" custom="Hidden Element" name="amount" value='{{ $amount }}'>
    <input type="hidden" value="{{csrf_token()}}" name="_token" id="token">
</form>
<script>
    function onRazorpayClose() {
        console.log("Razorpay modal closed!");
        // Avoid blank screen: redirect or show message
        window.location.href = "/payment/cancelled";
    }
    // $(document).ready(function () {
    //     $('[data-testid="confirm-positive"]').on('click', function () {
    //         console.log("=================");
    //         // Redirect to a new URL (change as needed)
    //         window.location.href = "/payment/cancelled";
    //     });
    // });
    $(document).ready(function(){
        // $(".razorpay-payment-button").css('display','none');
        // $(".razorpay-payment-button").click();
        $(".razorpay-payment-button").hide().click();
    });
</script>
