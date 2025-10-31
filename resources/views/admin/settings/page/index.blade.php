@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.css">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    div#registerPageOptions {
        padding: 10px;
        border: 1px solid #cfcfcf75;
    }
    .form-select.form-select-solid, .form-control[type=file]:not(:disabled):not([readonly]), .form-control.form-control-solid{
        background-color: unset;
        border-color: #e1e3ea;
        box-shadow: unset;
    }
    .card .card-header{
        min-height: auto;
    }
    .card-title{
        margin: 0;
    }
    @media screen and (max-width: 600px) {
        .pagination_display{
            justify-content: space-around;
        }
    }
    svg {
        width: 12px;
        height: 14px;
    }
    .btn-default{
        padding: 0px 20px !important;
    }
    .table:not(.table-bordered) td:first-child{
        padding-left: 10px;
    }
    .table:not(.table-bordered) tr{
        border-width: thin;
    }
    .btn-default{
        border: 1px solid #cfcfcf !important;
        border-radius: 3px !important; 
        font-size: 12px !important;
    }
    .sortable-placeholder {
        height: 40px;
        background-color: #f0f0f0;
        border: 2px dashed #ccc;
    }
</style>
@endsection
@section('content')
<div class="container">    
    <div class="card-body p-0">
        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif
        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif
        <form class="kt-form" action="{{ route('admin.updatePageSettings') }}" name="order_form" id="order_form"
            method="POST" enctype="multipart/form-data">
            @csrf
            @method('POST')
            <div class="row">
                    <div class="col-lg-12">
                        <div class="py-3">
                            <label for="register_page" class="form-label">Signup Form</label>
                            <select name="register_page" id="register_page" class="form-select form-select-solid">
                                <option value="2" {{ $settingModel->register_page == 2 ? 'selected' : '' }}>
                                    Enabled</option>
                                <option value="1" {{ $settingModel->register_page == 1 ? 'selected' : '' }}>
                                    Disabled</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div id="registerPageOptions" style="display: none">
                            <h4>Signup page options</h4>
                            <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPayment">Add field</button>
                            <table class="table mt-2">
                                <tbody class="signup-list__container" style="background-position: 56% 230.5px; height: auto;">
                                    <tr class="signup-list__item">
                                        <td class="item__handle">
                                            <span>Username</span>
                                        </td>
                                        <td class="item__name">
                                            <span>Required</span>
                                        </td>
                                    </tr>
                                    <tr class="signup-list__item">
                                        <td class="item__handle">
                                            <span>Email</span>
                                        </td>
                                        <td class="item__name">
                                            <span>Required</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                            <table class="table" id="signup_form_settings">
                                <tbody class="signup-list__container" style="background-position: 56% 230.5px; height: auto;">
                                    @if(isset($social_data) && count($social_data) > 0)
                                        @foreach($social_data as $d)
                                        <tr class="signup-list__item drag_item" data-id="{{$d->series_no}}" data-name="{{$d->name}}">
                                            <td class="item__handle">
                                                <span class="signup-sorttable__handle">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                                        <path d="M7 2c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm6-8c1.104 0 2-.896 2-2s-.896-2-2-2-2 .896-2 2 .896 2 2 2zm0 2c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2zm0 6c-1.104 0-2 .896-2 2s.896 2 2 2 2-.896 2-2-.896-2-2-2z"></path>
                                                    </svg>
                                                </span>
                                                <span>{{isset($d->name) && $d->name == "first_last_name" ? 'First Name - Last Name' : $d->name}}</span>
                                            </td>
                                            <td class="item__actions p-r text-center">
                                                <button type="button" class="pull-right btn btn-xs btn-default edit-btn" data-website_id="{{$d->website_id}}" data-id="{{$d->id}}" data-name="{{$d->name}}" data-required="{{$d->required}}">Edit</button>
                                            </td>
                                        </tr>
                                        @endforeach
                                    @endif
                                    <!-- Modal -->
                                    <div id="editModal" class="modal fade" tabindex="-1" role="dialog">
                                        <div class="modal-dialog" role="document">
                                            <div class="modal-content">
                                                <form id="editForm">
                                                    <div class="modal-header">
                                                    <h5 class="modal-title">Update Field</h5>
                                                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                                                        <span aria-hidden="true">&times;</span>
                                                    </button>
                                                    </div>
                                                    <div class="modal-body">
                                                    <input type="hidden" id="website_id" name="website_id">
                                                    <input type="hidden" id="id" name="id">
                                                    <div class="form-group">
                                                        <label for="userName">Field</label>
                                                        <select name="platform" id="platform" class="form-control">
                                                            <option value="whatsApp">WhatsApp</option>
                                                            <option value="skype">Skype</option>
                                                            <option value="website">Website</option>
                                                            <option value="first_last_name">First name & Last name</option>
                                                            <option value="phone">Phone</option>
                                                            <option value="telegram">Telegram</option>
                                                        </select>
                                                    </div>
                                                    <div class="form-group">
                                                        <label for="userEmail">Required</label>
                                                        <select name="required" id="required" class="form-control">
                                                            <option value="yes">Yes</option>
                                                            <option value="no">No</option>
                                                        </select>
                                                    </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                    <button type="button" class="btn btn-danger" id="delete_button">Delete</button>
                                                    <button type="button" class="btn btn-primary" id="edit_button">Save changes</button>
                                                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    </div>

                                </tbody>
                            </table>
                            <table class="table">
                                <tbody class="signup-list__container" style="background-position: 56% 230.5px; height: auto;">
                                    <tr class="signup-list__item">
                                        <td class="item__handle">
                                            <span>Password</span>
                                        </td>
                                        <td class="item__name">
                                            <span>Required</span>
                                        </td>
                                    </tr>
                                    <tr class="signup-list__item">
                                        <td class="item__handle">
                                            <span>Confirm password</span>
                                        </td>
                                        <td class="item__name">
                                            <span>Required</span>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                        <div class="modal fade" id="addPayment" tabindex="-1" aria-labelledby="addPaymentTitle" aria-hidden="true" data-bs-backdrop="static">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-header">
                                        <h5 class="modal-title" id="exampleModalLabel">Add field</h5>
                                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">
                                            <span class="svg-icon svg-icon-1">
                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor"></rect>
                                                    <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor"></rect>
                                                </svg>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="modal-body">
                                        <div class="form-group">
                                            <label>Select Platform</label>
                                            <select name="platform" id="platform_add" class="form-control">
                                                <option value="">-- Select Field --</option>
                                                @if(count($remaining_fields) > 0)
                                                    @foreach($remaining_fields as $fields)
                                                        <option value="{{$fields}}">{{$fields}}</option>
                                                    @endforeach
                                                @endif
                                                <!-- <option value="whatsApp">WhatsApp</option>
                                                <option value="skype">Skype</option>
                                                <option value="website">Website</option>
                                                <option value="first_last_name">First name & Last name</option>
                                                <option value="phone">Phone</option>
                                                <option value="telegram">Telegram</option> -->
                                            </select>
                                        </div>
                                        <div class="form-group">
                                            <label>Required</label>
                                            <select name="required" id="required" class="form-control">
                                                <option value="yes">Yes</option>
                                                <option value="no">No</option>
                                            </select>
                                        </div>
                                        <!-- <form action="#" method="post" class="form">
                                            </form> -->
                                        </div>
                                    <div class="modal-footer">
                                        <button type="button" class="btn btn-primary" id="social_submit">Save</button>
                                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <div class="py-3">
                        <div class="mb-10">
                            <button type="submit" class="btn btn-sm btn-primary">
                                Update Settings
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </form>
    </div>
    <!--end::Card body-->
</div>
<!--end::Card-->
    <!-- <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <div class="p-2"></div>
    </div> -->
@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.0/jquery.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        $(document).ready(function() {
            var registerPageVal = $("#register_page").val();
            if (registerPageVal == 2) {
                $('#registerPageOptions').show();
            }
            $(document).on('change', '#register_page', function() {
                if ($(this).val() == 2) {
                    $('#registerPageOptions').show();
                } else {
                    $('#registerPageOptions').hide();
                }
            })
        })

        $(function() {
            $("#signup_form_settings tbody").sortable({
                items: "tr.drag_item",
                cursor: "move",
                axis: "y",
                handle: ".item__handle",
                placeholder: "sortable-placeholder",
                update: function(event, ui) {
                    let name = $(this).sortable("toArray", { attribute: "data-name" });

                    let order = [];
                    $(this).find("tr.drag_item").each(function(index) {
                        $(this).attr("data-id", index + 1);
                        let name = $(this).data("name");
                        let id = $(this).attr("id");
                        order.push({ name: name, series_no: index + 1 });
                    });

                    $.ajax({
                        type: 'POST',
                        url: "{{route('admin.updatePlatformSocial')}}", 
                        data: JSON.stringify({ order: order }),
                        contentType: 'application/json',
                        headers: {
                            'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                        },
                        success: function(response) {
                            if(response == true){
                                window.location.reload();
                            }
                        },
                        error: function(xhr, status, error) {
                            alert('An error occurred: ' + error);
                        }
                    });
                    console.log("order--->>> ",order);
                    console.log("name--->>> ",name);
                }
            }).disableSelection();
        });

        $('#social_submit').on('click', function(e) {
            e.preventDefault(); 

            var name = $('#platform_add').val();
            var required = $('#required').val();

            $.ajax({
                type: 'POST',
                url: "{{route('admin.updateSignupSettingSocial')}}", 
                data: {'name': name, 'required': required}, 
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                },
                success: function(response) {
                    if(response == true){
                        window.location.reload();
                    }
                },
                error: function(xhr, status, error) {
                    alert('An error occurred: ' + error);
                }
            });
        });

        $(document).ready(function() {
            $('.edit-btn').on('click', function() {

                var id = $(this).data('id');
                var website_id = $(this).data('website_id');
                var name = $(this).data('name');
                var required = $(this).data('required');

                
                $('#id').val(id);
                $('#website_id').val(website_id);
                $('#platform').val(name);
                $('#required').val(required);
                $('#delete_button').attr('data-id', id);
                
                $('#editModal').modal('show');
            });

            $('#edit_button').on('click', function(e) {
                e.preventDefault();

                var website_id = $('#website_id').val();
                var name = $('#platform').val();
                var required = $('#required').val();
                var id = $('#id').val();

                $.ajax({
                    type: 'POST',
                    url: "{{route('admin.editSignupSettingSocial')}}", 
                    data: {'id': id,'name': name, 'required': required, 'website_id': website_id}, 
                    headers: {
                        'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                    },
                    success: function(response) {
                        if(response == true){
                            window.location.reload();
                        }
                    },
                    error: function(xhr, status, error) {
                        alert('An error occurred: ' + error);
                    }
                });
            });
        });

        $(document).ready(function() {
            $('#delete_button').on('click', function(e) {
                e.preventDefault();

                var itemId = $(this).data('id');
                var url = "{{url('admin/delete-signup-setting')}}"+"/"+itemId;

                Swal.fire({
                    title: 'Are you sure?',
                    text: "This action cannot be undone.",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Yes, delete it!'
                }).then((result) => {
                    if (result.isConfirmed) {

                        $.ajax({
                            url: url,
                            type: 'DELETE',
                            data: {
                                _token: $('meta[name="csrf-token"]').attr('content')
                            },
                            success: function(response) {
                                if(response == true){
                                    Swal.fire(
                                        'Deleted!',
                                        'The item has been deleted.',
                                        'success'
                                    );

                                    $('#editModal').modal('hide');

                                    window.location.reload();
                                }else{
                                    Swal.fire(
                                        'Error!',
                                        'An error occurred while deleting the item.',
                                        'error'
                                    ); 
                                }
                            },
                            error: function(xhr) {
                                Swal.fire(
                                    'Error!',
                                    'An error occurred while deleting the item.',
                                    'error'
                                );
                            }
                        });
                    }
                });
            });
        });

        $(document).ready(function() {
            $('#addPayment').on('show.bs.modal', function () {
               
                var url = "{{url('admin/dynamic-fields-get')}}";
                $.ajax({
                    url: url,
                    type: 'GET',
                    success: function(response) {
                        if(response.length > 0){

                            let select = $('#fieldSelect');
                            select.empty();
                            select.append('<option value="">-- Select Field --</option>');

                            $.each(response, function(index, value) {
                                select.append('<option value="' + value + '">' + value + '</option>');
                            });
                        }
                    },
                });
            });
        });

    </script>
@endsection
