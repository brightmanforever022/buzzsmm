<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')
<input type="hidden" name="id" value="{{$serviceApi->id}}"/>
<div class="col-lg-12">
    <div class="py-3">
        <label for="name" class="form-label form-group__service-name"><b>API Name</b></label>
        <input type="text" value="{{$serviceApi->api_name}}" name="name" id="name" class="form-control text-gray-700" />
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="url" class="form-label form-group__service-name"><b>API URL</b></label>
        <input type="text" value="{{$serviceApi->api_url}}" name="url" id="url" class="form-control text-gray-700" />
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="apikey" class="form-label form-group__service-name"><b>API Key</b></label>
        <input type="text" value="{{$serviceApi->api_key}}" name="apikey" id="apikey" class="form-control text-gray-700" />
    </div>
</div>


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
    background-color: var(--bs-body-bg) !important;   /* auto adapt */
    color: var(--bs-body-color) !important;           
    border: 1px solid var(--bs-border-color) !important; 
    transition: all 0.25s ease-in-out;
}

/* Light mode override */
[data-bs-theme="light"] .form-control,
[data-bs-theme="light"] .form-select,
[data-bs-theme="light"] .form-control.text-gray-800,
[data-bs-theme="light"] .form-control.form-control-solid,
[data-bs-theme="light"] .form-select.form-select-solid {
    border-color: #ccc !important;  /* ✅ only in light mode */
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

</style>