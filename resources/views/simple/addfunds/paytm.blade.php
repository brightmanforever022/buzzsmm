     <form method="post" action="https://securegw.paytm.in/theia/processTransaction" name="f1">
	 
                    		<table border="1">
                    			<tbody>
                    		
						<input type="hidden" name="MID" value="{{$paramList['MID']}}"> 
						<input type="hidden" name="ORDER_ID" value="{{$paramList['ORDER_ID']}}">
						<input type="hidden" name="CUST_ID" value="{{$paramList['CUST_ID']}}">
						<input type="hidden" name="EMAIL" value="{{$paramList['EMAIL']}}">
						<input type="hidden" name="INDUSTRY_TYPE_ID" value="{{$paramList['INDUSTRY_TYPE_ID']}}">
						<input type="hidden" name="CHANNEL_ID" value="{{$paramList['CHANNEL_ID']}}">
						<input type="hidden" name="TXN_AMOUNT" value="{{$paramList['TXN_AMOUNT']}}">
						<input type="hidden" name="WEBSITE" value="WEBSTAGING">
						<input type="hidden" name="CALLBACK_URL" value="{{$paramList['CALLBACK_URL']}}">
						 <input type="hidden" custom="Hidden Element" name="amount" value="{{$amount}}">
						 
                    	<input type="hidden" name="CHECKSUMHASH" value="{{$checkSum}}">
						<input type="hidden" name="_token" value="{{csrf_token()}}" />
							
                    			</tbody>
                    		</table>
                    	<script type="text/javascript">
                    			document.f1.submit();
                    		</script>
                    	</form>