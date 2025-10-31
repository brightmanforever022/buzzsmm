<div class="modal-header">
    <h3 class="modal-title">Order Comments</h3>

    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal" aria-label="Close">
        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
    </div>
</div>


<div class="modal-body">
    @if ($order)
        @php
            $comments = '';
            $extras = json_decode($order->order_extras);
            if(isset($extras->comments) && $extras->comments != null){
                $comments .= "Comments: ".$extras->comments;
            }
            if(isset($extras->hashtags) && $extras->hashtags != null){
                $comments .= "\nHashtags: ".$extras->hashtags;
            }
            if(isset($extras->usernames) && $extras->usernames != null){
                $comments .= "\nUsernames: ".$extras->usernames;
            }
        @endphp
        <div class="service-mode__block">
            <div class="form-group">
                <textarea rows="15" class="form-control">@if($order) {{ $comments }} @endif</textarea>
                <a class="label-id mt-3"
                    href="{{ route('admin.orders.download_comments', ['id' => $order->order_id]) }}">Download File</a>
            </div>
        </div>
    @else
        <div class="alert alert-danger alert-dismissible fade show mt-2">
            Order Not Found!!!
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
</div>


<div class="modal-footer">
    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
</div>
