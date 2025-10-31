<form>
    @if($order_contents)
        @foreach($order_contents as $key => $oc)
            <div class="form-group mb-4">
                <label class="form-group__service-name"><b>{{ \Illuminate\Support\Str::title(str_replace('_', ' ', $key)) }}</b></label>
                <input type="text" class="form-control" value="{{ $oc }}" disabled />
            </div>
        @endforeach
    @endif

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Order ID</b></label>
        <input type="text" class="form-control" value="{{ $order_detail->api_orderid }}" disabled />
    </div>

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Last Update</b></label>
        <input type="text" class="form-control" value="{{ $order_detail->last_check }}" disabled />
    </div>

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>API Name</b></label>
        <input type="text" class="form-control" value="{{ $api_name }}" disabled />
    </div>

    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="margin-top: 10px;">Cancel</button>
</form>

<style>
/* Modal header/footer spacing */
.modal-header {
    padding: 1.3rem 1rem !important;
}
.modal-footer {
    padding: 0.75rem 1rem !important;
}

/* Inputs inside modals */
.modal .form-control,
.modal .form-select,
.modal textarea.form-control {
    display: block;
    width: 100%;
    padding: 0.5rem 0.75rem !important;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.5;
    background-color: var(--bs-body-bg) !important;   /* dark/light adaptive */
    color: var(--bs-body-color) !important;           
    border: 1px solid var(--bs-border-color) !important;
    transition: all 0.25s ease-in-out;
    border-radius: 4px;
}

/* ✅ Disabled inputs also adapt */
.modal .form-control:disabled,
.modal .form-control[readonly] {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
    opacity: 0.85; /* softer look */
}

/* Light mode border override */
[data-bs-theme="light"] .modal .form-control,
[data-bs-theme="light"] .modal .form-select {
    border-color: #ccc !important;
}

/* Focus state */
.modal .form-control:focus,
.modal .form-select:focus {
    border-color: #03a0e0 !important;
    box-shadow: 0 4px 12px rgba(3, 160, 224, 0.25) !important;
    outline: none;
}

/* Labels */
.modal .form-group__service-name {
    font-weight: 600;
    color: var(--bs-body-color) !important;
}
</style>

