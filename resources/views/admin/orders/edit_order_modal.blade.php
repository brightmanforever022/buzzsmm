
    <div class="edit_order_errors"></div>
    <div class="edit_order_success"></div>
    @method('POST')
    @csrf
    <div class="form-group pooja">
        <label class="form-group__service-name">Remaining Order</label>
        <input type="text" class="form-control" name="order_remains">
    </div>
    <input type="hidden" name="id" value="{{encrypt($order->order_id)}}" />

