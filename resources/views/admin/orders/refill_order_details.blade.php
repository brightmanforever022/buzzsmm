<form>

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Manual refill</b></label>
        <textarea class="form-control" disabled>{{ $service }}</textarea>
    </div>

    <div class="form-group mb-4">
        <label class="form-group__service-name"><b>Last Update</b></label>
        <input type="text" class="form-control" value="{{ $order_detail->last_check }}" disabled />
    </div>

    <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal" style="margin-top: 10px;">Cancel</button>
</form>
