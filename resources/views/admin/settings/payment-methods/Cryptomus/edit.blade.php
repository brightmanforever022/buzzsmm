<div class="form-group mb-5">
    <label class="form-group__service-name">Method name</label>
    <input type="text" class="form-control" readonly value="{{ $payment_method->method_name }}">
</div>
<div class="service-mode__block">
    <div class="form-group mb-5">
        <label class="form-group__service-name">Visibility</label>
        <select class="form-control" name="method_type">
            <option value="2" @if ($payment_method->method_type == 2) selected @endif>Active</option>
            <option value="1" @if ($payment_method->method_type == 1) selected @endif>Inactive</option>
        </select>
    </div>
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Visible name</label>
    <input type="text" class="form-control" name="name" value="{{ $extra['name'] }}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Minimum Payment</label>
    <input type="text" class="form-control" name="min" value="{{ $extra['min'] }}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Maximum Payment</label>
    <input type="text" class="form-control" name="max" value="{{ $extra['max'] }}">
</div>
<hr>
<p class="card-description">
    <ul>
        <li>
            API callback address: <code> {{ url('/payment') }}/{{ $payment_method->method_get }}</code>
        </li>
    </ul>
</p>
<hr>
<div class="form-group mb-5">
    <label class="form-group__service-name">Account No / Merchant ID</label>
    <input type="text" class="form-control" name="account" value="{{ isset($extra['account']) ? $extra['account'] : ''}}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">API Type</label>
    <select name="api_type" class="form-control">
        <option value="Personal" @if ($method_extras["api_type"] == "Personal") selected @endif>Personal</option>
        <option value="Business" @if ($method_extras["api_type"] == "Business") selected @endif>Business</option>
    </select>
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">UUID</label>
    <input type="text" class="form-control" name="uuid" value="{{ isset($extra['uuid']) ? $extra['uuid'] : ''}}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Payment key</label>
    <input type="text" class="form-control" name="payment_key" value="{{ isset($extra['payment_key']) ? $extra['payment_key'] : ''}}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Payout key</label>
    <input type="text" class="form-control" name="payout_key" value="{{ isset($extra['payout_key']) ? $extra['payout_key'] : ''}}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Commission, %</label>
    <input type="text" class="form-control" name="fee" value="{{ isset($extra['fee']) ? $extra['fee'] : ''}}">
</div>
<div class="form-group mb-5">
    <label class="form-group__service-name">Payment Method Notice</label>
    <textarea id="summernote" class="form-control" name="notice">{{ isset($extra['notice']) ? $extra['notice'] : '' }}</textarea>
</div>
