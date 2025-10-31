@extends('admin.layouts.app')

@section('style')

<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">

<style>

    @media (max-width: 992px) {

        .row.w-100.full-width {

            display: flex;

            align-items: center;
        }
    }
    [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        background-color: #141418;
        color: #fff;
    }
    .card .card-header{
        min-height: auto;
    }

    .form-group__service-name, .sweet-alert button{
        font-size: 14px;
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon), .sweet-alert button {
        padding: 5px calc(1.5rem + 1px);
    }
    
    
    /* ✅ Apply modern font & styling to Subscriptions DataTable */
#kt_table_tickets.dataTable,
#kt_table_tickets.dataTable th,
#kt_table_tickets.dataTable td {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 2 !important;
    color: #333 !important; /* default text for light mode */
    padding: 6px 8px !important;
   
    padding-bottom: 6px !important; /* tightened spacing */
    vertical-align: top !important; /* align to top */
}

/* ✅ Header style (light mode) */
#kt_table_tickets.dataTable th {
    font-weight: 500 !important;   /* semi-bold but softer */
    font-size: 14.5px !important;
    color: #000 !important;
    border-bottom: 2px solid #ddd !important;
}

/* ✅ Body cell style (light mode) */
#kt_table_tickets.dataTable td {
    font-weight: 400 !important;
    border-color: 1px #ccc !important;
    background-color: #fff !important;  /* Light mode only */
    color: #333 !important;
}

/* 🌙 Dark Mode Overrides */
[data-bs-theme=dark] #kt_table_tickets.dataTable,
[data-bs-theme=dark] #kt_table_tickets.dataTable th,
[data-bs-theme=dark] #kt_table_tickets.dataTable td {
    color: #f1f1f1 !important;  /* light text */
}

/* ✅ Fix dark mode bubble issue */
[data-bs-theme=dark] #kt_table_tickets.dataTable td {
    border-color: #333 !important;
    background-color: #1e1e2d !important;  /* dark background instead of white */
}

[data-bs-theme=dark] #kt_table_tickets.dataTable th {
    background-color: #2a2a3c !important; /* dark header */
    color: #ffffff !important;
    border-bottom: 1px solid #444 !important;
}
</style>


<style>
  .modal-footer {
    padding: 0.75rem 1rem !important;
}

.modal-header {
    padding: 0.75rem 1rem !important;
}

/* Base inputs + selects */
.form-control,
.form-select,
.form-control.text-gray-800,
.form-control.form-control-solid,
.form-select.form-select-solid {
    display: block;
    width: 100%;
    padding: 0.5rem 0.75rem !important;
    font-size: 1rem;
    font-weight: 500;
    line-height: 1.5;
    background-color: var(--bs-body-bg) !important;   /* auto adapt */
    color: var(--bs-body-color) !important;           
    border: 1px solid var(--bs-border-color) !important; 
    transition: all 0.25s ease-in-out;
}

/* Light mode override */
[data-bs-theme="light"] .form-control,
[data-bs-theme="light"] .form-select,
[data-bs-theme="light"] .form-control.text-gray-800,
[data-bs-theme="light"] .form-control.form-control-solid,
[data-bs-theme="light"] .form-select.form-select-solid {
    border-color: #ccc !important;  /* ✅ only in light mode */
}

/* Options inside selects also adapt */
.form-select option {
    background-color: var(--bs-body-bg) !important;
    color: var(--bs-body-color) !important;
}

/* Focus state */
.form-control:focus,
.form-select:focus,
.form-control.form-control-solid:focus,
.form-select.form-select-solid:focus {
    border-color: #03a0e0 !important;
    box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
    outline: none;
}

</style>

@endsection

@section('content')

<?php

$access = Session::get('access');

$access = json_decode($access);

$usertype = Session::get('type');

?>

    <div class="card">

            <!--begin::Card header-->

            <div class="card-header border-0">

                <!--begin::Card title-->

                <div class="row w-100 full-width">

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                        @if((isset($access->ticket_add_ticket) && $access->ticket_add_ticket == 1) || $usertype == 'admin')

                        <div class="card-title m-0">

                            <a href="javascript:void(0)" class="btn btn-sm fw-semibold mx-1 create-ticket-modal-btn btn-sky">Add ticket</a>

                        </div>

                        @endif

                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>

                    </div>

                </div>

                <!--begin::Card title-->

            </div>

            <div id="alertMessages"></div>

            <!--end::Card header-->

            <!--begin::Card body-->

            <div class="card-body py-4">

                <div class="table-responsive mt-5 custom-row">

                    <!--begin::Table-->

                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_tickets">

                        <!--begin::Table head-->

                        <thead>

                            <!--begin::Table row-->

                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">

                                <th class="text-dark fw-bold">ID</th>

                                <th class="text-dark fw-bold">Member</th>

                                <th class="min-w-100px text-dark fw-bold">Topic</th>

                                <th class="text-dark fw-bold">Status</th>

                                <th class="min-w-100px text-dark fw-bold">Date Created</th>

                                <th class="min-w-100px text-dark fw-bold">Last Updated</th>

                                <th class="min-w-100px text-dark fw-bold">Action</th>

                            </tr>

                            <!--end::Table row-->

                        </thead>

                        <!--end::Table head-->

                        <!--begin::Table body-->

                        <tbody class="text-dark">

                        </tbody>

                        <!--end::Table body-->

                    </table>

                    <div class="pagination_display"></div>

                </div>

                <!--end::Table-->

            </div>

            <!--end::Card body-->

        </div>

    <!--end::Content container-->

    <div class="modal fade" id="kt_modal_create_ticket" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

        <!--begin::Modal dialog-->

        <div class="modal-dialog modal-dialog-centered mw-900px">

            <!--begin::Modal content-->

            <div class="modal-content">

                <!--begin::Modal header-->

                <div class="modal-header">

                    <!--begin::Modal title-->

                    <h2>Add Ticket</h2>

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                        <span class="svg-icon svg-icon-1">

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                xmlns="http://www.w3.org/2000/svg">

                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                    transform="rotate(45 7.41422 6)" fill="currentColor" />

                            </svg>

                        </span>

                        <!--end::Svg Icon-->

                    </div>

                    <!--end::Close-->

                </div>

                <!--end::Modal header-->

                <!--begin::Modal body-->

                <div class="create_ticket_errors"></div>

                <div class="create_ticket_success"></div>

                <form class="form" action="{{ route('admin.tickets.store') }}" method="post" id="createTicketForm"

                    data-xhr="true">

                    @csrf

                    @method('POST')

                    <div class="modal-body">

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Username</b></label>

                            <input type="text" class="form-control" name="username" value="">

                        </div>

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Subject</b></label>

                            <input type="text" class="form-control" name="subject" value="">

                        </div>

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Message</b></label>

                            <textarea class="form-control" name="message" rows="4"></textarea>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Create</button>

                    </div>

                </form>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

@endsection



@section('script')

    <script>

        var table = $('#kt_table_tickets').DataTable({

            "lengthMenu": [100, 200, 500],

            serverSide: true,

            paging: true,

            info: false, 

            language: {

                lengthMenu: "Display_MENU_",

            },

            responsive: true,

            ajax: {

                url: "{{ route('admin.tickets') }}",

                data: function(d) {
                    d.search = $('#searchFilter').val(); 
                }

            },

            columns: [{

                    data: 'primary_ticket_id',

                    name: 'primary_ticket_id',

                    orderable: true

                },

                {

                    data: 'username',

                    name: 'username',

                    orderable: false

                },

                {

                    data: 'subject',

                    name: 'subject',

                    orderable: false

                },

                {

                    data: 'status',

                    name: 'status',

                    orderable: false

                },

                {

                    data: 'time',

                    name: 'time',

                    orderable: false

                },

                {

                    data: 'lastupdate_time',

                    name: 'lastupdate_time',

                    orderable: false

                },

                {

                    data: 'action',

                    name: 'action',

                    orderable: false

                },

            ],

            order: [

                [0, 'desc']

            ]

        });

        let typingTimer;

        $('#searchFilter').on('keyup', function () {

            clearTimeout(typingTimer);

            typingTimer = setTimeout(function () {

                table.ajax.reload(null, false);

            }, 300);

        })



        $('.dataTables_length').appendTo('.custom-row > .pagination_display');

        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');



        var currentRequest = null;

        $(document).on('click', '.change-ticket-data-btn', function() {

            //$.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            var action = $(this).attr('data-action');

            var statusText = 'Mark as Unread';

            if (action == 'lock') {

                statusText = 'Lock support request';

            }

            if (action == 'unlock') {

                statusText = 'Unlock support request';

            }

            if (action == 'close') {

                statusText = 'Close support request';

            }

            swal({

                title: 'Are you sure?',

                text: "You want to " + statusText,

                type: "warning",

                showCancelButton: true,

                confirmButtonColor: "#DD6B55",

                confirmButtonText: "Yes",

                cancelButtonText: "Cancel",

                closeOnConfirm: true,

                closeOnCancel: true

            }, function(isConfirm) {

                if (isConfirm) {

                    var formData = new FormData();

                    formData.append('id', id);

                    formData.append('action', action);



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.tickets.change_ticket_data') }}",

                        dataType: 'JSON',

                        processData: false,

                        contentType: false,

                        beforeSend: function() {

                            if (currentRequest != null) {

                                currentRequest.abort();

                            }

                        },

                        success: function(data) {

                            //$.LoadingOverlay("hide");

                            

                            $('#alertMessages').addClass('alert alert-success');

                            $('#alertMessages').text(data.message);

                        

                            // swal({

                            //     'title': data.message,

                            //     'type': 'success'

                            // });

                            table.ajax.reload();

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

                //$.LoadingOverlay("hide");

            });

        })



        $(document).on('click', '.create-ticket-modal-btn', function() {

            $('#kt_modal_create_ticket').modal('show')

        })



        $("#createTicketForm").validate({

            rules: {

                username: {

                    required: true

                },

                subject: {

                    required: true

                },

                message: {

                    required: true

                }

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.create_ticket_errors').html('');

                $('.create_ticket_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.tickets.store') }}",

                    dataType: 'JSON',

                    processData: false,

                    contentType: false,

                    beforeSend: function() {

                        if (currentRequest != null) {

                            currentRequest.abort();

                        }

                    },

                    success: function(data) {

                        $.LoadingOverlay("hide");

                        if (data.errors) {

                            var errors = data.errors;

                            $.each(errors, function(i, val) {

                                $('.create_ticket_errors').append(

                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                    val[0] + '</div>');

                            })

                        } else if (data.status == 0) {

                            $('.create_ticket_errors').html(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                        } else {

                            table.ajax.reload();

                            $('#kt_modal_create_ticket').modal('hide');

                        }

                        $('.modal').animate({

                            scrollTop: 0

                        }, 1000);

                        setTimeout(() => {

                            $('.create_ticket_errors').html('');

                            $('.create_ticket_success').html('');

                        }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });

    </script>

@endsection

