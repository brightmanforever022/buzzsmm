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
        <!-- <li>
            In You Developer Settings > Webhooks page set Webhook URL to <code> https://bulkfollows.in/addfunds/phonepe/callback </code>
            and fill fields below from Developer Settings > Api Keys page
        </li> -->
        <li></li>
    </ul>
</p>
<hr>

<div class="form-group">
    <label class="form-group__service-name">Client ID</label>
    <input type="text" class="form-control" name="client_id" value="{{isset($extra['client_id']) ? $extra['client_id'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Client Version</label>
    <input type="text" class="form-control" name="client_version" value="{{isset($extra['client_version']) ? $extra['client_version'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Client Secret</label>
    <input type="text" class="form-control" name="client_secret" value="{{isset($extra['client_secret']) ? $extra['client_secret'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Merchant Id</label>
    <input type="text" class="form-control" name="merchantId" value="{{isset($extra['merchantId']) ? $extra['merchantId'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Merchant User Id</label>
    <input type="text" class="form-control" name="merchant_user_id" value="{{isset($extra['merchant_user_id']) ? $extra['merchant_user_id'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Salt Key</label>
    <input type="text" class="form-control" name="saltKey" value="{{isset($extra['saltKey']) ? $extra['saltKey'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Commission, %</label>
    <input type="text" class="form-control" name="fee" value="{{isset($extra['fee']) ? $extra['fee'] : null}}">
</div>
<div class="form-group">
    <label class="form-group__service-name">Payment Method Notice</label>
    <textarea id="summernote" class="form-control" name="notice">{{isset($extra['fee']) ? $extra['notice'] : null }}</textarea>
</div>
