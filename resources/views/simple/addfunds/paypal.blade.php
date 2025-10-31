<form action="https://www.sandbox.paypal.com/cgi-bin/webscr" method="post" name="frmTransaction" id="frmTransaction">
<input type="hidden" value="{{csrf_token()}}" name="_token" id="token">
   <input type="hidden" name="business" value="{{$paramList['client_id']}}">

   <input type="hidden" name="cmd" value="_xclick">

    <input type="hidden" name="user_name" value="{{ $user->name }}">
	<input type="hidden" name="user_email" value="{{ $user->email }}">
   <input type="hidden" name="item_number" value="{{$icid}}">

   <input type="hidden" name="amount" value="{{$amount}}">   

   <input type="hidden" name="currency_code" value="USD">   
     <input type="hidden" custom="Hidden Element" name="ORDERID" value="{{ $icid }}">
	 <input type="hidden" custom="Hidden Element" name="method_id" value='1'>
	 
   <input type="hidden" name="cancel_return" value="{{url('addfunds/paypal-cancel')}}">

   <input type="hidden" name="return" value="{{url('addfunds/paypal')}}">
   
</form>

<script>document.frmTransaction.submit();</script>