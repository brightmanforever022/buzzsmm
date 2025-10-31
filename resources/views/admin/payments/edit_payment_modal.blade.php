<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Method</b></label>
        <select class="form-control" name="method">
            @if (!empty($payment_methods))
                @foreach ($payment_methods as $payment_method)
                    <option value="{{$payment_method->id}}" @if($payment->payment_method == $payment_method->id) selected @endif>{{ $payment_method->method_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>MEMO</b></label>
    <input type="text" class="form-control" name="note" value="{{$payment->payment_note}}">
</div>
<input type="hidden" name="id" value="{{encrypt($payment->primary_payment_id)}}" />
