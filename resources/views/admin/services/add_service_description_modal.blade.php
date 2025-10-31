<div class="form-group">
    <label class="form-label form-group__service-name"><b>Service Description</b></label>
    <textarea type="text" class="form-control" name="description" rows="10" required>{{ $service->service_description }}</textarea>
</div>
<input type="hidden" name="id" value="{{ $service->service_id }}">
