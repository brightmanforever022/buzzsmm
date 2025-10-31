<form class="kt-form" action="{{ route('admin.integrations.update', ['integrations' => $int_id]) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="row">
        <!-- Status Dropdown -->
        <div class="col-lg-12">
            <div class="form-group py-3">
                <label for="status" class="form-label">Status</label>
                <select name="data[status]" id="status" class="form-select">
                    <option value="0" {{ old('data.status', optional($integrationsData->data)['status'] ?? '') == 0 ? 'selected' : '' }}>Disable</option>
                    <option value="1" {{ old('data.status', optional($integrationsData->data)['status'] ?? '') == 1 ? 'selected' : '' }}>Enable</option>
                </select>
            </div>
        </div>

        <!-- Code Textarea -->
        <div class="col-lg-12">
            <div class="form-group py-3">
                <label for="code" class="form-label">Post Content Brief</label>
                <textarea rows="10" name="data[code]" id="code" class="form-control form-control-lg mb-3 mb-lg-0">{{ old('data.code', optional($integrationsData->data)['code'] ?? '') }}</textarea>
                @error('data.code')
                    <span class="error text-danger">{{ $message }}</span>
                @enderror
            </div>
        </div>

        <!-- Visibility Dropdown -->
        <div class="col-lg-12">
            <div class="form-group py-3">
                <label for="visibility" class="form-label">Visibility</label>
                @php
                    $visibility = old('data.visibility', optional($integrationsData->data)['visibility'] ?? '');
                @endphp
                <select name="data[visibility]" id="visibility" class="form-select">
                    <option value="All" {{ $visibility == 'All' ? 'selected' : '' }}>All</option>
                    <option value="Public" {{ $visibility == 'Public' ? 'selected' : '' }}>Public</option>
                    <option value="Internal" {{ $visibility == 'Internal' ? 'selected' : '' }}>Internal</option>
                </select>
            </div>
        </div>
    </div>

    <button type="submit" class="btn btn-primary">Save Changes</button>
    <button type="reset" class="btn btn-secondary">Close</button>
</form>
