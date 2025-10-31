@extends('admin.layouts.app')

@section('style')

<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">

<style>
    .full-width {
        display: flex;
        align-items: center;
    }
    [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        background-color: #141418;
        color: #fff;
    }
    .card .card-header{
        min-height: auto;
    }
    .form-group__service-name {
        font-size: 14px;
    }
    .form-select{
        height: 34px;
        padding: 0px 3rem 0px 1rem;
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon){
        padding: 5px calc(1.5rem + 1px);
    }
    
    
  
    
    /* ✅ Apply modern font & styling to Subscriptions DataTable */
#kt_table_payments.dataTable,
#kt_table_payments.dataTable th,
#kt_table_payments.dataTable td {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 2 !important;
    color: #333 !important; /* default text for light mode */
    padding: 6px 7px !important;
    padding-bottom: 2px !important; /* tightened spacing */
    vertical-align: Middle !important; /* align to top */
}

/* ✅ Header style (light mode) */
#kt_table_payments.dataTable th {
    font-weight: 500 !important;   /* semi-bold but softer */
    font-size: 14.5px !important;
    color: #000 !important;
    border-bottom: 2px solid #ddd !important;
}

/* ✅ Body cell style (light mode) */
#kt_table_payments.dataTable td {
    font-weight: 400 !important;
    border-color: 1px #ccc !important;
    background-color: #fff !important;  /* Light mode only */
    color: #333 !important;
}

/* 🌙 Dark Mode Overrides */
[data-bs-theme=dark] #kt_table_payments.dataTable,
[data-bs-theme=dark] #kt_table_payments.dataTable th,
[data-bs-theme=dark] #kt_table_payments.dataTable td {
    color: #f1f1f1 !important;  /* light text */
}

/* ✅ Fix dark mode bubble issue */
[data-bs-theme=dark] #kt_table_payments.dataTable td {
    border-color: #333 !important;
    background-color: #1e1e2d !important;  /* dark background instead of white */
}

[data-bs-theme=dark] #kt_table_payments.dataTable th {
    background-color: #2a2a3c !important; /* dark header */
    color: #ffffff !important;
    border-bottom: 1px solid #444 !important;
}
</style>

@endsection

@section('content')

<?php
    $access = Session::get('access');

    $access = json_decode($access);

    $usertype = Session::get('type');
?>

    <!--begin::Content container-->

    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>

        <!--begin::Card-->

        <div class="card">

            <!--begin::Card header-->

            <div class="card-header border-0 card-display-flex">

            <div class="row w-100">

                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                    <!--begin::Card title-->

                    @if((isset($access->payment_add_payment) && $access->payment_add_payment == 1) || $usertype == 'admin')

                    <div class="card-title m-0">

                        <a href="javascript:void(0);" class="btn btn-sm fw-semibold add-payment-btn btn-sky">Add Payment</a>

                    </div>

                    @endif

                </div>

                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">

                    <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>

                </div>

            </div>

                <!--begin::Card title-->

            </div>

            <!--end::Card header-->

            <!--begin::Card body-->

            <div class="card-body py-4">

                <div class="custom-row">

                    <div class="table-responsive mt-3">

                        <!--begin::Table-->

                        <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_payments">

                            <!--begin::Table head-->

                            <thead>

                                <!--begin::Table row-->

                                <tr class="fs-6 border-bottom border-gray-700">

                                    <th class="text-dark fw-bold">ID</th>

                                    <th class="text-dark fw-bold">Username</th>

                                    <th class="text-dark fw-bold">Balance</th>

                                    <th class="text-dark fw-bold">Amount</th>

                                    <th class="text-dark fw-bold">Method</th>

                                    <th class="text-dark fw-bold">Status</th>
                                    
                                    <th class="min-w-100px text-dark fw-bold">Memo</th>

                                    <th class="min-w-100px text-dark fw-bold">Created</th>

                                    <th class="text-dark fw-bold">Mode</th>

                                    <th class="min-w-100px text-dark fw-bold">Actions</th>

                                </tr>

                                <!--end::Table row-->

                            </thead>

                            <!--end::Table head-->

                            <!--begin::Table body-->

                            <tbody class="text-dark semi-bold">

                            </tbody>

                            <!--end::Table body-->

                        </table>

                    </div>

                    <div class="pagination_display"></div>

                </div>

                <!--end::Table-->

            </div>

            <!--end::Card body-->

        </div>

        <!--end::Card-->

    </div>

    <!--end::Content container-->

    <div class="modal fade" id="addPayment" tabindex="-1" role="dialog" aria-labelledby="addPaymentTitle"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('admin.users.add_user_payment_store') }}" method="POST" id="addPaymentForm">

                    <div class="modal-header">

                        <h2>Add Payment</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"

                            aria-label="Close">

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

                    </div>

                    <div class="modal-body">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="editPayment" tabindex="-1" role="dialog" aria-labelledby="editPaymentTitle"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('admin.users.edit_user_payment_store') }}" method="POST" id="editPaymentForm">

                    <div class="modal-header">

                        <h2>Edit Payment</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal"

                            aria-label="Close">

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

                    </div>

                    <div class="modal-body">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

@endsection



@section('script')

    <script>

        const params = new URLSearchParams(window.location.search);
        const id = params.get('id');

        var table = $('#kt_table_payments').DataTable({

            "lengthMenu": [100, 500, 1000],

            serverSide: true,

            paging: true,

            info: false, 

            language: {

                lengthMenu: "Display_MENU_",

            },

            responsive: true,

            ajax: {

                url: "{{ route('admin.payments') }}",

                data: function (d) {
                    d.search = $('#searchFilter').val(),
                    d.candidate_id = id
                }

            },

            // ajax: "{{ route('admin.payments') }}",

            columns: [{

                    data: 'primary_payment_id',

                    name: 'primary_payment_id',

                    orderable: true

                },

                {

                    data: 'username',

                    name: 'username',

                    orderable: true

                },

                {

                    data: 'client_balance',

                    name: 'client_balance',

                    orderable: true

                },

                {

                    data: 'payment_amount',

                    name: 'payment_amount',

                    orderable: true

                },

                {

                    data: 'payment_method',

                    name: 'payment_method',

                    orderable: true

                },

                {

                    data: 'payment_status',

                    name: 'payment_status',

                    orderable: true

                },
                
                {

                    data: 'memo',

                    name: 'memo',

                    orderable: true

                },

                {

                    data: 'payment_create_date',

                    name: 'payment_create_date',

                    orderable: true

                },

                {

                    data: 'payment_mode',

                    name: 'payment_mode',

                    orderable: true

                },

                {

                    data: 'action',

                    name: 'action',

                    orderable: true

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

        $(document).on('click', '.add-payment-btn', function() {

            $.LoadingOverlay("show");

            var formData = new FormData();

            formData.append('id', '');

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.users.add_user_payment_modal') }}",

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

                    $('#addPayment .modal-body').html(data.htmls)

                    $('#addPayment').modal('show')

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $(document).on('click', '.edit-payment-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.users.edit_user_payment_modal') }}",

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

                    $('#editPayment .modal-body').html(data.htmls)

                    $('#editPayment').modal('show')

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $("#addPaymentForm").validate({

            rules: {

                username: {

                    required: true

                },

                amount: {

                    required: true

                },

                payment_type: {

                    required: true

                },

                method: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.add_user_payment_errors').html('');

                $('.add_user_payment_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.add_user_payment_store') }}",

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
                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#addPayment').modal('hide');
                            table.ajax.reload();
                        }else{
                            toastr.error(data.message, 'Error');
                        }

                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.add_user_payment_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.add_user_payment_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     window.location.href = '{{ route('admin.payments') }}';

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.add_user_payment_errors').html('');

                        //     $('.add_user_payment_success').html('');

                        // }, 3000);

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

        $("#editPaymentForm").validate({

            rules: {

                username: {

                    required: true

                },

                amount: {

                    required: true

                },

                payment_type: {

                    required: true

                },

                method: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.edit_user_payment_errors').html('');

                $('.edit_user_payment_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.edit_user_payment_store') }}",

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

                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            toastr.options = {
                                "closeButton": true,
                                "progressBar": true,
                                "positionClass": "toast-top-right",  // Customize position
                                "timeOut": "50000",  // Set timeout duration (5 seconds)
                                "extendedTimeOut": "10000",  // Time before notification disappears on hover
                                "showMethod": "slideDown",  // Animation when the notification appears
                                "hideMethod": "slideUp",  // Animation when the notification disappears
                            };
                            $('#editPayment').modal('hide');
                            table.ajax.reload();
                        }else{
                            toastr.error(data.message, 'Error');
                        }

                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.edit_user_payment_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.edit_user_payment_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     window.location.href = '{{ route('admin.payments') }}';

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.edit_user_payment_errors').html('');

                        //     $('.edit_user_payment_success').html('');

                        // }, 3000);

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

