<div class="modal-header">
    <h3 class="modal-title">Edit Category Line</h3>

    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
    </div>
</div>

<form class="form" action="{{ route('admin.services.update_category_line') }}" method="post" data-xhr="true">
    @csrf
    <div class="modal-body">
        <div class="form-group">
            <label class="form-group__service-name">Category Line Number</label>
            <input type="number" class="form-control" name="category_line" value="{{ $category->category_line }}">
        </div>
    </div>

    <input type="hidden" name="catId" value="{{ $category->category_id }}">

    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="updateCategoryLineSubmit">Update Category Line</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
    </div>
</form>
