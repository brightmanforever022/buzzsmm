<div class="modal-header">
    <h3 class="modal-title"><b>Edit Service Price</b></h3>

    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
    </div>
</div>

<form class="form" action="{{ route('admin.services.update_service_price') }}" method="post" data-xhr="true">
    @csrf
    @method('post')
    <div class="modal-body">
        <div class="form-group">
            <label class="form-label form-group__service-name"><b>Service Price</b></label>
            <input type="number" class="form-control" name="price" value="{{ $service->service_price }}" required/>
        </div>
        <input type="hidden" name="id" value="{{ $service->service_id }}">
    </div>

    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="servicePriceSubmit">Update</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
    </div>
</form>
