<div class="edit_user_payment_errors"></div>
<div class="edit_user_payment_success"></div>
@csrf
@method('POST')
<input type="hidden" value="{{$paymentBonuses->bonus_id}}" name="id">
<div class="col-lg-12">
    <div class="py-3">
        <label for="method_type" class="form-label form-group__service-name"><b>Registration page</b></label>
        <select name="method_type" id="method_type" class="form-select form-select-solid">
            @foreach ($methodList as $method)
                <option value="{{$method->method_id}}" @if( $method->method_id == $paymentBonuses->bonus_method ) select @endif>{{$method->method_name}}</option>
            @endforeach
        </select>
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="amount" class="form-label form-group__service-name"><b>Bonus amount (%)</b></label>
        <input type="text" value="{{ $paymentBonuses->bonus_amount }}" name="amount" id="amount" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
    </div>
</div>

<div class="col-lg-12">
    <div class="py-3">
        <label for="from" class="form-label form-group__service-name"><b>Bonus From (INR)</b></label>
        <input type="text" value="{{$paymentBonuses->bonus_from}}" name="from" id="from" class="form-control form-control-lg form-control-solid mb-3 mb-lg-0" />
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
