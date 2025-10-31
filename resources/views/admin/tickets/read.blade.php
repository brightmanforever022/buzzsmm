@extends('admin.layouts.app')
@section('style')
<style>
    /* new */
    .text-gray-900{
        font-size: 12px !important;
    }
    [data-bs-theme=light] body, [data-bs-theme=light] .app-default {
       background-color: var(--bs-app-bg-color);
    }
    [data-bs-theme=dark] body, [data-bs-theme=dark] .app-default {
        background-color: #1e1e2d !important;
    }
    .form-control.form-control-flush{
        background-color: #f9f9f9;
        height: 200px;
    }
    .btn.btn-light-primary:hover:not(.btn-active){
        background-color: #239cf5 !important;
    }

    /* old */
    .chat-container {
        width: 100%;
        float: left;
        margin: 0 auto;
        padding: 20px 0px;
        border-radius: 10px;
    }

    /* Message Bubble */
    .message {
        margin-bottom: 10px;
        padding: 0px;
        position: relative;
    }

    .message.sender {
        float: left;
        width: 100%;
        display: flex;
        flex-direction: row;
        align-content: flex-start;
        justify-content: flex-start;
        flex-wrap: wrap;
    }

    .message.receiver {
        float: left;
        width: 100%;
        display: flex;
        flex-direction: column;
        align-content: flex-end;
        flex-wrap: wrap;
    }

    .message.receiver span.timestamp {
        float: right;
    }

    .message.sender span.timestamp {
        float: left;
        width: 100%;
    }

    .message.sender .sender_div {
        background-color: #e3f2fd;
        color: #0d47a1;
        text-align: left;
        padding: 10px;
        float: left;
        border-radius: 15px;
    }

    .message.receiver .receiver_div {
        background-color: #f1f8e9;
        color: #33691e;
        text-align: left;
        padding: 10px;
        float: right;
        border-radius: 15px;
    }

    .message p {
        margin: 0;
        font-size: 14px;
        line-height: 1.5;
    }

    .timestamp {
        font-size: 10px;
        color: #757575;
        margin-top: 5px;
        align-self: flex-end;
    }

    .scroll-y.me-n5.pe-5 {
        height: auto !important;
    }
    ul.redirect_menu {
        padding-left: 0px;
        list-style-type: none;
    }
    .card.background_transparent {
        background: transparent;
        border: 1px solid #cfcfcfab ;
        border-radius: 0;
    }
    .card .card-header{
        background: #f9f9f9;
        border-radius: 0;
        border-bottom: 1px solid #cfcfcfab  !important;
    }
    .card .card-footer, .card .card-header, .card .card-body{
        padding: 0 1rem;
    }
    div#kt_drawer_chat_messenger_footer {
        border-bottom: 1px solid #cfcfcfab ;
    }
    ul.redirect_menu li a {
        font-size: 14px;
    }
    @media (max-width: 580px) {
        .row.in_mobile_revert {
            flex-direction: column-reverse;
            margin-top: 30px;
        }
        .form-control.form-control-flush{
            height: 100px;
        }
        .me-n5{
            margin-right: 0px !important;
        }
        a.fs-5.fw-bold.text-dark.text-hover-primary.me-1, .text-gray-900 {
            font-size: 10px !important;
        }
        .message p{
            font-size: 12px;
        }
        .card-header.border-0.pt-2 {
            padding: 0px;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
            flex-direction: column-reverse;
        }
        .panel-heading{
            padding: 15px 10px;
        }
        span.ticket_id_display{
            padding-left: 10px;
            display: block;
        }
    }
    ul.ul_action {
        padding: 0px;
        list-style-type: none;
        text-align: end;
    }
    ul.ul_action li {
        display: inline-block;
        padding: 5px;
        border: 1px solid #cfcfcf;
        line-height: 0;
    }
    .ck.ck-reset.ck-editor.ck-rounded-corners {
        margin-bottom: 10px;
    }
    button.btn.btn-sm.mb-4.back_btn, button.btn.btn-sm.mb-4.back_btn i {
        font-size: 15px;
        color: rgba(var(--bs-link-color-rgb), var(--bs-link-opacity, 1));
        padding-left: 0px !important;
    }
    span.ticket_id_display {
        font-size: 18px;
        display: flex;
        align-items: center;
        color: #808080;
    }

    /* === DARK/LIGHT FIXES ADDED === */

    /* Inputs + selects theme-aware */
    .form-control,
    .form-select,
    textarea.form-control,
    .ck.ck-editor__editable {
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        border: 1px solid var(--bs-border-color) !important;
        transition: all 0.25s ease-in-out;
    }
    [data-bs-theme=light] .form-control,
    [data-bs-theme=light] .form-select,
    [data-bs-theme=light] textarea.form-control {
        border-color: #ccc !important;
    }
    .form-control:focus,
    .form-select:focus {
        border-color: #03a0e0 !important;
        box-shadow: 0 4px 12px rgba(3, 160, 224, 0.25) !important;
    }

    /* CKEditor editable area */
    .ck.ck-editor__main>.ck-editor__editable {
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
    }

    /* Cards dark/light */
    .card,
    .card.background_transparent {
        background-color: var(--bs-body-bg) !important;
        color: var(--bs-body-color) !important;
        border: 1px solid var(--bs-border-color) !important;
    }
    [data-bs-theme=light] .card {
        border-color: #ccc !important;
    }
    .card .card-header,
    .card .card-footer {
        background-color: var(--bs-body-bg) !important;
        border-bottom: 1px solid var(--bs-border-color) !important;
    }
    [data-bs-theme=light] .card .card-header,
    [data-bs-theme=light] .card .card-footer {
        border-bottom-color: #ccc !important;
    }

    /* Chat bubbles adapt */
    [data-bs-theme=dark] .message.sender .sender_div {
        background-color: #2a3650;
        color: #cfe2ff;
    }
    [data-bs-theme=dark] .message.receiver .receiver_div {
        background-color: #2c3b2c;
        color: #b6e7b6;
    }

    /* Panel heading + ticket id */
    .panel-heading.edit-theme-title strong {
        color: var(--bs-body-color) !important;
    }
    .ticket_id_display {
        color: var(--bs-gray-600, #808080) !important;
    }

    /* Dropdown menu (close ticket) */
    .dropdown-menu {
        background-color: var(--bs-body-bg) !important;
        border: 1px solid var(--bs-border-color) !important;
    }
    .dropdown-item {
        color: var(--bs-body-color) !important;
    }
    .dropdown-item:hover {
        background-color: rgba(3, 160, 224, 0.1) !important;
    }
</style>


@endsection
@section('content')
<meta name="csrf-token" content="{{ csrf_token() }}">
<div class="row">
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
        <div class="container">
            <div class="back_button_div">
                <button onclick="window.location.href='{{ url()->previous() }}'" class="btn btn-sm mb-4 back_btn"><i class="fas fa-angle-left"></i> Back</button>
                <!-- <button type="button" onclick="window.location.href='{{ url()->previous() }}'" class="btn">< Back</button> -->
            </div>
            <div class="row in_mobile_revert">
                <div class="col-lg-10 col-md-10 col-sm-12 col-xs-12">
                    <div class="card background_transparent">
                        <div class="card-header border-0 pt-2">
                            <div class="panel-heading edit-theme-title">
                                @if($ticketMessages->count() > 0)
                                    <strong>{{$ticket->subject}}</strong>
                                    @if( $ticketMessages[0]->canmessage == 1 )
                                        <span class="badge"><span class="fa fa-lock"></span> Ticket is locked so user cannot answer</span>
                                    @endif
                                @endif
                            </div>
                            <span class="ticket_id_display">{{$ticket->ticket_id}}</span>
                        </div>
                        <div class="card-footer pt-4 pb-4" id="kt_drawer_chat_messenger_footer">
                            <form action="{{route('admin.tickets.read_ticket_post')}}" method="post">
                                @csrf
                                @method('POST')
                                <input type="hidden" name="ticket_id" value="{{$ticket->primary_ticket_id}}" />
                                <textarea id="editor" class="form-control mb-5" name="message" placeholder="Type a message">{{ old('message') }}</textarea>
                                <!-- <textarea class="form-control form-control-flush mb-3" rows="1" name="message" placeholder="Type a message" required></textarea> -->
                                <div class="col-md-12 d-flex">
                                    <button class="btn btn-primary btn-sm " type="submit" name="send">Submit reply</button>
                                    <div class="dropdown" style="margin-left: 10px;">
                                        <button type="button" class="btn dropdown-toggle btn-secondary btn-sm" data-toggle="dropdown">
                                            Close Ticket
                                        </button>
                                        <div class="dropdown-menu">
                                            @if( $ticket->client_new == 1 )
                                                <a href="javascript:void(0);" class="dropdown-item btn change-ticket-data-btn" data-action="unread" data-id="{{$ticket->primary_ticket_id}}" title="Mark as unread">Mark as Unread</a>
                                            @endif
                                            @if( $ticket->canmessage == 2 )
                                                <a href="javascript:void(0);" class="dropdown-item btn change-ticket-data-btn" data-action="lock" data-id="{{$ticket->primary_ticket_id}}" title="Lock Support Request">Lock Support Request</a>
                                            @else
                                                <a href="javascript:void(0);" class="dropdown-item btn change-ticket-data-btn" data-action="unlock" data-id="{{$ticket->primary_ticket_id}}" title="Unlock Support Request">Unlock Support Request</a>
                                            @endif
                                            @if( $ticket->status != "closed" )
                                                <a href="javascript:void(0);" class="dropdown-item btn change-ticket-data-btn" data-action="close" data-id="{{$ticket->primary_ticket_id}}" title="Close Support Request">Close Support Request</a>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </form>
                        </div>
                        <div id="alertMessages"></div>
                        <div class="card-body" id="kt_drawer_chat_messenger_body">
                            <div class="scroll-y me-n5" data-kt-element="messages" data-kt-scroll="true" data-kt-scroll-activate="true" data-kt-scroll-height="auto" data-kt-scroll-dependencies="#kt_drawer_chat_messenger_header, #kt_drawer_chat_messenger_footer" data-kt-scroll-wrappers="#kt_drawer_chat_messenger_body" data-kt-scroll-offset="0px">
                                <div class="chat-container">
                                @if($ticketMessages->count() > 0)
                                    @php
                                        $groupedMessages = $ticketMessages->groupBy(function($item) {
                                            return \Carbon\Carbon::parse($item->time)->format('Y-m-d');
                                        });
                                    @endphp
                                    @foreach ($groupedMessages as $date => $messages)
                                        <div class="text-center my-4">
                                            <strong>{{ \Carbon\Carbon::parse($date)->format('d M Y') }}</strong>
                                        </div>
                                        @foreach ($messages as $message)
                                            @php
                                                $messageTime = \Carbon\Carbon::parse($message->time)->format('h:i A');
                                            @endphp

                                            @if($message->support == 1)
                                                <div class="message sender">
                                                    <div class="sender_div">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <a href="javascript:void(0)" class="fs-5 fw-bold text-dark text-hover-primary me-1">{{ $message->username }}</a>
                                                        </div>
                                                        <p data-kt-element="message-text">
                                                          {!! $message->message !!}
                                                        </p>
                                                    </div>
                                                    <span class="timestamp">{{ $messageTime }}</span>
                                                </div>
                                            @else
                                                <div class="message receiver">
                                                    <div class="receiver_div">
                                                        <div class="d-flex align-items-center mb-2">
                                                            <a href="javascript:void(0)" class="fs-5 fw-bold text-gray-900 text-hover-primary">Support Team</a>
                                                            </div>
                                                            <p data-kt-element="message-text">
                                                            {!! $message->message !!}
                                                            </p>
                                                        </div>
                                                    <span class="timestamp">{{ $messageTime }}</span>
                                                    <ul class="ul_action">
                                                        <li><a href="javascript:void(0)" onclick="EditMessage({{$message->id}})"><i class="fas fa-edit"></i></a></li>
                                                        <li><a href="javascript:void(0)" onclick="DeleteMessage({{$message->id}})"><i class="fas fa-trash-alt"></i></a></li>
                                                    </ul>
                                                </div>
                                            @endif
                                        @endforeach
                                    @endforeach
                                @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12">
                    <div class="card">
                        <div class="card-body">
                            <h2>{{$client->name}}</h2>
                            <ul class="redirect_menu mt-5">
                                <li><a href="{{ route('admin.orders')}}?id={{$client->client_id}}">Orders</a></li>
                                <li><a href="{{ url('admin/payments/online') }}?id={{$client->client_id}}">Payments</a></li>
                                <li><a href="{{ route('admin.refills')}}?id={{$client->client_id}}">Refill</a></li>
                                <li><a href="{{ route('admin.subscriptions')}}?id={{$client->client_id}}">Subscriptions</a></li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
</div>
<div class="modal fade" id="editMessageModal" tabindex="-1" role="dialog" aria-labelledby="editMessageLabel" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <form id="editMessageForm">
      @csrf
      <div class="modal-content">
        <div class="modal-header">
          <h5 class="modal-title">Edit Message</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
          <input type="hidden" id="edit_message_id" name="id">
          <div class="form-group">
            <label for="edit_message_text">Message</label>
            <textarea id="edit_message_text" class="form-control mb-5" name="message" placeholder="Type a message">{{ old('message') }}</textarea>
            <!-- <textarea id="edit_message_text" name="message" class="form-control" rows="4" required></textarea> -->
          </div>
        </div>
        <div class="modal-footer">
          <button type="submit" class="btn btn-primary">Update</button>
        </div>
      </div>
    </form>
  </div>
</div>
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script src="https://cdn.ckeditor.com/ckeditor5/35.0.1/classic/ckeditor.js"></script>
<script>
    // var table = $('#kt_table_tickets').DataTable({
    //     processing: true,
    //     serverSide: true,
    //     ajax: {
    //         url: "{{ route('admin.tickets') }}",
    //         data: function (d) {
    //             // You can send additional data to the server here
    //         }
    //     },
    //     columns: [
    //         {data: 'primary_ticket_id', name: 'primary_ticket_id', orderable: true},
    //         {data: 'username', name: 'username', orderable: false},
    //         {data: 'subject', name: 'subject', orderable: false},
    //         {data: 'status', name: 'status', orderable: false},
    //         {data: 'time', name: 'time', orderable: false},
    //         {data: 'lastupdate_time', name: 'lastupdate_time', orderable: false},
    //         {data: 'action', name: 'action', orderable: false},
    //     ]
    // });

    var currentRequest = null;
    $(document).on('click', '.change-ticket-data-btn', function () {
        var $this = $(this);
        var id = $this.data('id');
        var action = $this.data('action');

        var statusText = 'Mark as Unread';
        if (action === 'lock') statusText = 'Lock support request';
        if (action === 'unlock') statusText = 'Unlock support request';
        if (action === 'close') statusText = 'Close support request';

        Swal.fire({
            title: 'Are you sure?',
            text: "You want to " + statusText,
            icon: "warning",
            showCancelButton: true,
            confirmButtonColor: "#DD6B55",
            confirmButtonText: "Yes",
            cancelButtonText: "Cancel"
        }).then((result) => {
            if (result.isConfirmed) {
                var formData = new FormData();
                formData.append('id', id);
                formData.append('action', action);

                $.ajax({
                    type: 'POST',
                    url: "{{ route('admin.tickets.change_ticket_data') }}",
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    data: formData,
                    dataType: 'JSON',
                    processData: false,
                    contentType: false,
                    success: function (data) {
                        $('#alertMessages').removeClass().addClass('alert alert-success').text(data.message);
                        setTimeout(function () {
                            window.location.reload();
                        }, 1000);
                    },
                    error: function () {
                        $('#alertMessages').removeClass().addClass('alert alert-danger').text('Something went wrong.');
                    }
                });
            }
        });
    });

    let editMessageEditor;

    ClassicEditor
        .create(document.querySelector('#edit_message_text'))
        .then(editor => {
            editMessageEditor = editor;
        })
        .catch(error => {
            console.error(error);
        });

    function EditMessage(id){
        $.ajax({
            url: "{{ url('admin/get-ticket-message') }}/" + id,
            type: 'GET',
            success: function (response) {
                if (response.success) {
                    $('#edit_message_id').val(response.data.id);
                    //$('#edit_message_text').val(response.data.message);
                    if (editMessageEditor) {
                        editMessageEditor.setData(response.data.message);
                    }
                    $('#editMessageModal').modal('show');
                }
            },
            error: function () {
                alert("Error fetching message data.");
            }
        });
    }

    function DeleteMessage(id) {
        Swal.fire({
            title: 'Are you sure?',
            text: "You won't be able to revert this!",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Yes, delete it!'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: "{{ url('admin/delete-ticket-message') }}/" + id,
                    type: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function (response) {
                        if (response?.success == true) {
                            Swal.fire(
                                'Deleted!',
                                response.message,
                                'success'
                            );
                            setTimeout(function () {
                                window.location.reload();
                            }, 1000);
                        } else {
                            Swal.fire(
                                'Error!',
                                response.message || 'Something went wrong.',
                                'error'
                            );
                        }
                    },
                    error: function () {
                        Swal.fire(
                            'Error!',
                            'Delete request failed.',
                            'error'
                        );
                    }
                });
            }
        });
        // if (!confirm('Are you sure to delete?')) return;

        
    }

    $('#editMessageForm').on('submit', function (e) {
        e.preventDefault();
        var id = $('#edit_message_id').val();
        var message = $('#edit_message_text').val();

        $.ajax({
            url: "{{ url('admin/update-ticket-message') }}/" + id,
            type: 'POST',
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                message: message
            },
            success: function (response) {
                if (response.success) {
                    $('#editMessageModal').modal('hide');
                    toastr.success(response.message, 'Success');
                    setTimeout(function() {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(response.message, 'Error');
                }
            },
            error: function () {
                alert('AJAX error occurred.');
            }
        });
    });

    ClassicEditor
        .create(document.querySelector('#editor'))
        .catch(error => {
            console.error(error);
        });

</script>
@endsection
