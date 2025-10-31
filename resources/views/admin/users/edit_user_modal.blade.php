<div class="edit_user_errors"></div>
<div class="edit_user_success"></div>
@csrf
@method('POST')
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Name</b></label>
    <input type="text" class="form-control" name="name" value="{{ $user->name }}">
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>E-mail</b></label>
    <input type="text" name="email" value="{{ $user->email }}" class="form-control">
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Username</b></label>
    <input type="text" name="username" class="form-control" readonly="" disabled value="{{ $user->username }}">
</div>
<div class="form-group mb-4">
    <label class="form-group__service-name"><b>Phone</b></label>
    <input type="text" name="telephone" class="form-control" value="{{ $user->telephone }}">
</div>
<!-- <div class="service-mode__block">
    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Debit status</b></label>
        <select class="form-control" id="debit_edit_user" name="balance_type">
            <option value="2" @if ($user->balance_type == 2) selected @endif>Can not make a debt</option>
            <option value="1" @if ($user->balance_type == 1) selected @endif>Can make a debt</option>
        </select>
    </div>
</div> -->
<!-- <div class="form-group mb-4" id="debit_limit_edit_user" style="display: none;">
    <label class="form-group__service-name"><b>Debit Limit</b></label>
    <input type="text" name="debit_limit" class="form-control" value="{{$user->debit_limit}}">
</div> -->
<div class="service-mode__block">
    <div class="form-group mb-4 inline-text">
        <label class="form-group__service-name"><b>Payment Methods</b></label>
        <div class="form-group">
            <?php
            $methods_access = json_decode($user->payments_access, true);
            if (empty($methods_access)) {
                $methods_access = [0];
            }
            ?>
            <div class="row">
                @if (!empty($payment_methods))
                    @foreach ($payment_methods as $payment_method)
                        <div class="col-lg-6 col-md-6 col-sm-12">
                            <label class="checkbox-inline">
                                <input type="hidden" name="methods[{{ $payment_method->method_get }}]" value="0"> <input
                                    type="checkbox" class="access" name="methods[{{ $payment_method->method_get }}]"
                                    @if (!empty($methods_access[$payment_method->method_get]) && $methods_access[$payment_method->method_get] != 0) checked @endif value="1">
                                {{ $payment_method->method_name }} [
                                Min : {{ $payment_method->method_min }} ]
                            </label>
                        </div>
                    @endforeach
                @endif
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="id" value="{{ encrypt($user->primary_client_id) }}" />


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
    border-color: #ccc !important;  /* in light mode */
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
