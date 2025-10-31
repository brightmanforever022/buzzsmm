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

<div class="form-group mb-4">
   <label class="form-group__service-name">Method name</label>
    <input type="text" class="form-control text-gray-700" name="name" readonly value="{{ $payment_method->method_get }}">
</div>

<div class="service-mode__block mb-4">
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

<div class="form-group mb-4">
    <label class="form-group__service-name">Minimum Payment</label>
    <input type="text" class="form-control text-gray-700" name="min" value="{{ $method_extras['min'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Maximum Payment</label>
    <input type="text" class="form-control text-gray-700" name="max" value="{{ $method_extras['max'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Checkout currency</label>
    <select class="form-control text-gray-700" name="checkout_currency">
        <option value="AZN" @if (($method_extras['checkout_currency'] ?? '') == 'AZN') selected @endif>AZN</option>
        <!--<option value="USD" @if (($method_extras['checkout_currency'] ?? '') == 'USD') selected @endif>USD</option>-->
    </select>
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Extra Fee, %</label>
    <input type="text" class="form-control text-gray-700" name="fee" value="{{ $method_extras['fee'] ?? '' }}">
</div>

<hr>

<div class="notes">
    <ul class="numeric_list">
        <li>
            Login to your Epoint.az
        </li>
        <li>
            Go to the <strong>API Managment</strong> section in the dashboard.
        </li>
        <li>
            Set the following URLs for your integration:
            <ul>
                <li>Website: <code>{{ url('') }}</code></li>
                <li>Success URL: <code>{{ url('/addfunds') }}</code></li>
                <li>Failed URL: <code>{{ url('/addfunds') }}</code></li>
                <li>Callback (Result) URL: <code>{{ url('/addfunds/webhook') }}/{{ $payment_method->method_get }}</code></li>
            </ul>
        </li>
        <li>1. Save it and wait untill moderation complete and API access is enabled.</li>
        <li>2. Copy your Public key and Private key credentials and enter them below.</li>
    </ul>
</div>

<hr>

<div class="form-group mb-4">
    <label class="form-group__service-name">Public Key</label>
    <input type="text" class="form-control text-gray-700" name="public_key" value="{{ $method_extras['public_key'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Private Key</label>
    <input type="text" class="form-control text-gray-700" name="private_key" value="{{ $method_extras['private_key'] ?? '' }}">
</div>

<div class="form-group mb-4">
    <label class="form-group__service-name">Instruction</label>
<textarea id="summernote" class="form-control form-control-solid" name="notice">
    {{ $method_extras['notice'] ?? '' }}
</textarea>
</div>

