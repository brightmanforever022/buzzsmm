<div class="form-group custom_dropdown_div">
    @if(isset($label))
        <label class="control-label">{{ $label }}</label>
    @endif
    <select name="{{ $name ?? 'default_name' }}" id="{{ $id ?? 'default_name' }}" class="form-control custom-dropdown select-chosen" style="width: 100%;">
        <option value="">--- Select ---</option>
        @foreach($options as $key => $value)
            <option value="{{ $value->id }}" {{ $selected == $value->id ? 'selected' : '' }}>
                {{ $value->api_name}}
            </option>
        @endforeach
    </select>
</div>

@push('styles')
<style>
    .select2-container .select2-selection--single {
        height: 40px !important;
        border: 1px solid #ccc;
        border-radius: 6px;
        padding: 6px 12px;
    }
</style>
@endpush

@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
   
</script>
@endpush
