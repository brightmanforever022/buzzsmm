<style>
.modal-footer {
    padding: 0.75rem 1rem !important;
}

.modal-header {
    padding: 1.3rem 1rem !important;
}

/* Base inputs + selects */
.form-control,
.form-select,
.form-control.text-gray-800,
.form-control.form-control-solid,
.form-select.form-select-solid {
    display: block;
    width: 100%;
    padding: 0.5rem 0.75rem !important;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.5;
    background-color: var(--bs-body-bg) !important;   
    color: var(--bs-body-color) !important;           
    border: 1px solid var(--bs-border-color) !important; 
    transition: all 0.25s ease-in-out;
}

/* ✅ Light mode override */
[data-bs-theme="light"] .form-control,
[data-bs-theme="light"] .form-select,
[data-bs-theme="light"] .form-control.text-gray-800,
[data-bs-theme="light"] .form-control.form-control-solid,
[data-bs-theme="light"] .form-select.form-select-solid {
    border-color: #ccc !important;
}

/* Options inside selects also adapt */
.form-select option {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Focus state */
.form-control:focus,
.form-select:focus,
.form-control.form-control-solid:focus,
.form-select.form-select-solid:focus {
    border-color: #03a0e0 !important;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
    outline: none;
}

/* Summernote editor wrapper */
.note-editor.note-frame {
    background-color: var(--bs-body-bg) !important;
    border: 1px solid var(--bs-border-color) !important;
    color: var(--bs-body-color) !important;
}

/* ✅ Light mode override */
[data-bs-theme="light"] .note-editor.note-frame {
    border-color: #ccc !important;
}

/* Toolbar */
.note-editor .note-toolbar {
    background-color: var(--bs-body-bg) !important;
    border-bottom: 1px solid var(--bs-border-color) !important;
}

/* ✅ Light mode override */
[data-bs-theme="light"] .note-editor .note-toolbar {
    border-bottom: 1px solid #ccc !important;
}

/* Editable area */
.note-editor .note-editing-area .note-editable {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Placeholder */
.note-editor .note-placeholder {
    color: var(--bs-gray-500, #999) !important;
}
</style>


<div class="form-group">
    <label class="form-group__service-name">Method name</label>
    <input type="text" class="form-control text-gray-700" name="name" readonly value="{{ $payment_method->method_get }}">
</div>

<div class="service-mode__block">
    <div class="form-group">
        <label class="form-group__service-name">Visibility</label>
        <select class="form-control text-gray-700" name="method_type">
            <option value="2" @if ($payment_method->method_type == 2) selected @endif>Active</option>
            <option value="1" @if ($payment_method->method_type == 1) selected @endif>Inactive</option>
        </select>
    </div>
</div>

<div class="form-group">
    <label class="form-group__service-name">Visible name</label>
    <input type="text" class="form-control text-gray-700" name="visible_name" value="{{ $method_extras['visible_name'] ?? '' }}">
</div>

<div class="form-group">
    <label class="form-group__service-name">Minimum Payment</label>
    <input type="text" class="form-control text-gray-700" name="min" value="{{ $method_extras['min'] ?? '' }}">
</div>

<div class="form-group">
    <label class="form-group__service-name">Maximum Payment</label>
    <input type="text" class="form-control text-gray-700" name="max" value="{{ $method_extras['max'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Checkout currency</label>
    <select class="form-control text-gray-700" name="checkout_currency">
        <option value="USD" @if (isset($method_extras) && $method_extras["checkout_currency"] == 'USD') selected @endif>USD</option>
    </select>
</div>

<div class="form-group">
    <label class="form-group__service-name">Extra Fee, %</label>
    <input type="text" class="form-control text-gray-700" name="fee" value="{{ $method_extras['fee'] ?? '' }}">
</div>

<hr>

<p class="card-description">
    <ul>
        <li>API callback address: <code>{{ url('/payment') }}/{{ $payment_method->method_get }}</code></li>
        <li>Go to <a href="https://dash.heleket.com/" target="_blank">Heleket Dashboard</a>.</li>
        <li>Copy your <b>Payment API Key</b> and paste it into the <b>Payment Key</b> field here.</li>
        <li>Copy your <b>Merchant ID</b> and paste it into the <b>Merchant UUID</b> field here.</li>
        <li>
            Fill <b>Subtract</b> (percentage of the payment commission charged to the client).
            <ul>
                <li><b>0</b> = Merchant pays all fees (client pays exactly invoice).</li>
                <li><b>50</b> = Fee split equally (client pays invoice + half the fee).</li>
                <li><b>100</b> = Client pays all fees (you receive full invoice amount).</li>
            </ul>
        </li>
        <li>
            <b>Domain Verification:</b>
            <ol>
                <li>Open <b>Merchant Settings</b> in your Heleket Dashboard.</li>
                <li>Select <b>Using a meta tag on the site</b>.</li>
                <li>In Admin → <b>Settings → Integrations</b>, paste the meta tag into <b>Code snippet</b>.</li>
                <li>Return to Heleket Dashboard and finish verification.</li>
            </ol>
        </li>
    </ul>
</p>

<hr>

<div class="form-group">
    <label class="form-group__service-name">Payment API Key</label>
    <input type="text" class="form-control text-gray-700" name="payment_key" value="{{ $method_extras['payment_key'] ?? '' }}">
</div>

<div class="form-group">
    <label class="form-group__service-name">Merchant ID</label>
    <input type="text" class="form-control text-gray-700" name="merchant_uuid" value="{{ $method_extras['merchant_uuid'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Subtract</label>
    <select class="form-control text-gray-700" name="heleket_fee_percent">
        <option value="0"  @if(isset($method_extras['heleket_fee_percent']) && $method_extras['heleket_fee_percent'] == 0) selected @endif>
            0% - Merchant pays all commission (client pays invoice only)
        </option>
        <option value="50" @if(isset($method_extras['heleket_fee_percent']) && $method_extras['heleket_fee_percent'] == 50) selected @endif>
            50% - Client and Merchant pays a part of the fee (50-50)
        </option>
        <option value="100" @if(isset($method_extras['heleket_fee_percent']) && $method_extras['heleket_fee_percent'] == 100) selected @endif>
            100% - Client pays full commission (you receive exact invoice amount)
        </option>
    </select>
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Instruction</label>
<textarea id="summernote" class="form-control form-control-solid" name="notice">
    {{ $method_extras['notice'] ?? '' }}
</textarea>
</div>

