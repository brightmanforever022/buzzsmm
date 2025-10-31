<div class="modal-header">
    <h3 class="modal-title"><b>Edit Service Name</b></h3>

    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
    </div>
</div>

<form class="form" action="{{ route('admin.services.update_service_name') }}" method="post" data-xhr="true">
    @csrf
    @method('post')
    <div class="modal-body">
        <div class="form-group">
            <label class="form-label form-group__service-name"><b>Service Name</b></label>
            <input type="text" class="form-control" name="name" value="{{ $service->service_name }}" required/>
        </div>
        <input type="hidden" name="id" value="{{ $service->service_id }}">
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="serviceNameSubmit">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
    </div>
</form>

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