<div class="add_user_payment_errors"></div>
<div class="add_user_payment_success"></div>
@csrf
@method('POST')
<?php
$username = '';
if(!empty($user)) {
    $username = $user->username;
}
?>

<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Username</b></label>
    <input type="text" class="form-control" name="username" value="{{$username}}">
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Amount</b></label>
    <input type="number" class="form-control" name="amount" value="">
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Payment Type</b></label>
    <select class="form-select" name="payment_type">
        <option value="add">Add ➕</option>
        <option value="deduct">Deduct ➖</option>
    </select>
</div>
<div class="service-mode__block">
    <div class="form-group mb-4">
        <label><b>Method</b></label>
        <select class="form-select" name="method">
            @if (!empty($payment_methods))
                @foreach ($payment_methods as $payment_method)
                    <option value="{{$payment_method->id}}">{{ $payment_method->method_name }}</option>
                @endforeach
            @endif
        </select>
    </div>
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>MEMO</b></label>
    <input type="text" class="form-control" name="note" value="This payment is made manually by Admin">
</div>


<style>
  .modal-footer {
    padding: 0.75rem 1rem !important;
}

.modal-header {
    padding: 0.75rem 1rem !important;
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