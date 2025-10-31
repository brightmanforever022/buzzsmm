<script type="text/javascript" src="https://code.jquery.com/jquery-3.3.1.min.js"></script>
        <form action="{{ $paramList['CALLBACK_URL']}} " method="POST">

    <script type="text/javascript" src="https://checkout.razorpay.com/v1/checkout.js"
        data-key="{{ $paramList['public_key'] }}"
        data-amount="{{($amount*100)}}"
        data-currency="INR"
        data-buttontext="Pay with Razorpay"
        data-name="{{ $user->name }}"
        data-description=""
        data-image="http://ashvinstech.com/panel/assets/images/logo-white.png" 
        data-prefill.name="{{ $user->name }}"
        data-prefill.email="{{ $user->email }}"
        data-theme.color="#F37254"></script>

    <input type="hidden" custom="Hidden Element" name="ORDERID" value='{{ $icid }}'>
        <input type="hidden" custom="Hidden Element" name="amount" value='{{ $amount }}'>
		<input type="hidden" value="{{csrf_token()}}" name="_token" id="token">
</form>
<script>$(document).ready(function(){

    $(".razorpay-payment-button").click();
});</script>