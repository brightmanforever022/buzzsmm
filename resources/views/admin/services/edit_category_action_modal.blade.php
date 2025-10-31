{{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
<style>
    .hideDiv {
        display: none;
    }
</style>

<div class="modal-header">
    <h3 class="modal-title">Edit Category</h3>

    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
    </div>
</div>

<form class="form" action="{{ route('admin.services.update_category') }}" method="post" data-xhr="true">
    @csrf
    <div class="modal-body">
        <div id="emoji-selector" style="display: none;">
            <span class="emoji" data-emoji="😀">😀</span>
            <span class="emoji" data-emoji="😂">😂</span>
            <span class="emoji" data-emoji="😍">😍</span>
            <span class="emoji" data-emoji="😎">😎</span>
            <span class="emoji" data-emoji="😢">😢</span>
        </div>
        <div class="form-group">
            <label class="form-group__service-name">Category Name</label>
            <input type="text" class="form-control" name="name" value="{{ $category->category_name }}">
        </div>

        <div class="form-group mt-5">
            <label>Hidden Category</label>
            <select class="form-control" name="secret">
                <option value="2" {{ $category->category_secret == 2 ? 'selected' : '' }}>No</option>
                <option value="1" {{ $category->category_secret == 1 ? 'selected' : '' }}>Yes</option>
            </select>
        </div>

        <div class="form-group mt-5">
            <label class="form-group__service-name">Category Icon</label>
            <select class="form-select" id="selectIcons" name="icon" data-control="select2"
                data-placeholder="Select Category Icon" title="Category Icon">
                <option value="-1" {{ $category->category_icon == '-1' ? 'selected' : '' }}>Custom Icon</option>
                @foreach ($icons as $icon)
                    <option value="{{ $icon->icon_id }}"
                        data-imgsrc="https://everve.net/assets-v2/img/{{ $icon->icon_code }}.svg"
                        {{ $icon->icon_id == $category->category_icon ? 'selected' : '' }}>
                        {{ $icon->icon_name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div id="customIcon" class="form-group mt-5 hideDiv">
            <label class="form-group__service-name">Custom Icon Link<br><span class="tx-color-03 tx-12">Paste the link
                    of icon (SVG Icons recommended)</span></label>
            <input type="text" class="form-control" name="custom_icon" value="{{ $category->custom_icon_link }}" />
        </div>
    </div>

    <input type="hidden" name="catId" value="{{ $category->category_id }}">

    <div class="modal-footer">
        <button type="button" class="btn btn-primary" id="updateCategorySubmit">Update Category</button>
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
    </div>
</form>

<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
<script>
    $(document).ready(function() {
        $('#selectIcons').select2({
            minimumResultsForSearch: -1,
            templateResult: function(data, container) {
                if (!data.id) {
                    return data.text;
                }
                var imgSrc = $(data.element).data('imgsrc');
                if (imgSrc) {
                    return $('<img class="chose-image-small img-fluid pe-2" src="' + imgSrc +
                        '" alt=""/><span>' + data.text + '</span>');
                } else {
                    return $('<span>' + data.text + '</span>');
                }
            },
            templateSelection: function(data, container) {
                var imgSrc = $(data.element).data('imgsrc');
                if (imgSrc) {
                    return $('<img class="chose-image-small img-fluid pe-2" src="' + imgSrc +
                        '" alt=""/><span>' + data.text + '</span>');
                } else {
                    return $('<span>' + data.text + '</span>');
                }
            }
        });


        $(document).on('change', '#selectIcons', function() {
            if ($(this).val() == "-1") {
                $("#customIcon").show();
            } else {
                $("#customIcon").hide();
            }
        });
    });
</script>
