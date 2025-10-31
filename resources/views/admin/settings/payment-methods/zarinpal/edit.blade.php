<div class="form-group">
    <label class="form-group__service-name">Method name</label>
    <input type="text" class="form-control" readonly value="{{ $payment_method->method_name }}">
</div>
<div class="service-mode__block">
    <div class="form-group">
        <label class="form-group__service-name">Visibility</label>
        <select class="form-control" name="method_type">
            <option value="2" @if ($payment_method->method_type == 2) selected @endif>Active</option>
            <option value="1" @if ($payment_method->method_type == 1) selected @endif>Inactive</option>
        </select>
    </div>
</div>
<div class="form-group">
    <label class="form-group__service-name">Visible name</label>
    <input type="text" class="form-control" name="name" value="{{ $extra['name'] }}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Minimum Payment</label>
    <input type="text" class="form-control" name="min" value="{{ $extra['min'] }}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Maximum Payment</label>
    <input type="text" class="form-control" name="max" value="{{ $extra['max'] }}">
</div>
<hr>
<p class="card-description">
    <ul>
        
    </ul>
</p>
<hr>
<div class="form-group">
    <label class="form-group__service-name">Merchant Id</label>
    <input type="text" class="form-control" name="merchantId" value="{{isset($extra['merchantId']) ? $extra['merchantId'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Commission, %</label>
    <input type="text" class="form-control" name="fee" value="{{isset($extra['fee']) ? $extra['fee'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Payment Method Notice</label>
    <textarea id="summernote" class="form-control" name="notice">{{isset($extra['fee']) ? $extra['notice'] : null }}</textarea>
</div>
