@extends('admin.layouts.app')

@section('style')

    <link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">

    <style>

        @media (max-width: 767px) {

            .form-control-sm{

                max-width: 100%;

            }

            div.dataTables_filter_custom{

                margin-left: 0;

                margin-bottom: 10px;

            }

        }

        .card .card-header{
            min-height: 50px;
        }

        [data-bs-theme=dark] .dropdown-content a, [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
            color: #fff !important;
        }
         /* ✅ Apply modern font & styling to Subscriptions DataTable */
#kt_table_dripfeeds.dataTable,
#kt_table_dripfeeds.dataTable th,
#kt_table_dripfeeds.dataTable td {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 1.5 !important;
    color: #333 !important; /* default text for light mode */
    padding: 6px 7px !important;
    padding-top: 4px !important; 
    padding-bottom: 2px !important; /* tightened spacing */
    vertical-align: top !important; /* align to top */
}

/* ✅ Header style (light mode) */
#kt_table_dripfeeds.dataTable th {
    font-weight: 500 !important;   /* semi-bold but softer */
    font-size: 14.5px !important;
    color: #000 !important;
    border-bottom: 2px solid #ddd !important;
    background-color: #f8f8f8 !important;
}

/* ✅ Body cell style (light mode) */
#kt_table_dripfeeds.dataTable td {
    font-weight: 400 !important;
    border-color: 1px #ccc !important;
    background-color: #fff !important;  /* Light mode only */
    color: #333 !important;
}

/* 🌙 Dark Mode Overrides */
[data-bs-theme=dark] #kt_table_dripfeeds.dataTable,
[data-bs-theme=dark] #kt_table_dripfeeds.dataTable th,
[data-bs-theme=dark] #kt_table_dripfeeds.dataTable td {
    color: #f1f1f1 !important;  /* light text */
}

/* ✅ Fix dark mode bubble issue */
[data-bs-theme=dark] #kt_table_dripfeeds.dataTable td {
    border-color: #333 !important;
    background-color: #1e1e2d !important;  /* dark background instead of white */
}

[data-bs-theme=dark] #kt_table_dripfeeds.dataTable th {
    background-color: #2a2a3c !important; /* dark header */
    color: #ffffff !important;
    border-bottom: 1px solid #444 !important;
}

    </style>

@endsection

@section('content')

    <!--begin::Content container-->

    <!--<div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>-->

        <!--begin::Card-->

    <!--</div>-->

    <div class="card">

            <!--begin::Card header-->

            <div class="card-header border-0">

                <div class="row w-100 full-width">

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div class="form-group">

                            <select name="filter_status" class="filter_status form-control" id="filter_status">

                                <option value="">All</option>

                                <option value="active">Active</option>

                                <option value="paused">Paused</option>

                                <option value="completed">Completed</option>

                                <option value="canceled">Cancelled</option>

                                <option value="expired">Expired</option>

                                <option value="limit">Limit</option>

                            </select>

                        </div>

                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>

                    </div>

                </div>

                <!--begin::Card title-->

                <div class="card-title">

                    

                </div>

                <div id="alertMessages"></div>

                <!--begin::Card title-->

            </div>

            <!--end::Card header-->

            <!--begin::Card body-->

            

            <div class="card-body py-4">

                

                <div class="table-responsive custom-row">

                    <!--begin::Table-->

                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_dripfeeds">

                        <!--begin::Table head-->

                        <thead>

                            <!--begin::Table row-->

                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">

                                <th class="text-dark fw-bold">Order Id</th>

                                <th class="text-dark fw-bold">Username</th>

                                <th class="text-dark fw-bold">Charges</th>

                                <th class="text-dark fw-bold">Link</th>

                                <th class="text-dark fw-bold">Quantity</th>

                                <th class="min-w-200px text-dark fw-bold">Service</th>

                                <th class="text-dark fw-bold">Runs</th>

                                <th class="text-dark fw-bold">Interval</th>

                                <th class="text-dark fw-bold">Total Quantity</th>

                                <th class="text-dark fw-bold">Created</th>

                                <th class="text-dark fw-bold">Status</th>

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

            <!--end::Card-->

    <!--end::Content container-->

@endsection



@section('script')

    <script>

        var table = $('#kt_table_dripfeeds').DataTable({

            "lengthMenu": [100, 200, 500],

            serverSide: true,

            paging: true,

            info: false, 

            language: {

                lengthMenu: "Display_MENU_",

            },

            responsive: true,

            ajax: {

                url: "{{ route('admin.dripfeeds') }}",

                data: function(d) {
                    d.filter_status = $('#filter_status option:selected').val(),
                    d.search = $('#searchFilter').val()
                }

            },

            columns: [{

                    data: 'order_id',

                    name: 'order_id',

                    orderable: true

                },

                {

                    data: 'username',

                    name: 'username',

                    orderable: true

                },

                {

                    data: 'charges',

                    name: 'charges',

                    orderable: false

                },

                {

                    data: 'order_url',

                    name: 'order_url',

                    orderable: false

                },

                {

                    data: 'order_quantity',

                    name: 'order_quantity',

                    orderable: false

                },

                {

                    data: 'service_name',

                    name: 'service_name',

                    orderable: false

                },

                {

                    data: 'dripfeed_delivery',

                    name: 'dripfeed_delivery',

                    orderable: false

                },

                {

                    data: 'dripfeed_interval',

                    name: 'dripfeed_interval',

                    orderable: false

                },

                {

                    data: 'dripfeed_totalquantity',

                    name: 'dripfeed_totalquantity',

                    orderable: false

                },

                {

                    data: 'order_create',

                    name: 'order_create',

                    orderable: false

                },

                {

                    data: 'dripfeed_status',

                    name: 'dripfeed_status',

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

        

        $(document).on('change', '#filter_status', function() {

            table.ajax.reload();

        })



        var currentRequest = null;

        $(document).on('click', '.update-dripfeed-status', function() {



            var order_id = $(this).attr('data-id');

            var status = $(this).attr('data-status');

            var statusText = '';

            if (status == 'dripfeeds_pause') {

                statusText = 'Stop dripfeed';

            }

            if (status == 'dripfeeds_complete') {

                statusText = 'Complete dripfeed';

            }

            if (status == 'dripfeeds_active') {

                statusText = 'Activate dripfeed';

            }

            if (status == 'dripfeeds_canceled') {

                statusText = 'Cancel dripfeed';

            }

            swal({

                title: 'Are you sure?',

                text: "You want to continue?",

                type: "warning",

                showCancelButton: true,

                confirmButtonColor: "#DD6B55",

                confirmButtonText: "Yes",

                cancelButtonText: "Cancel",

                closeOnConfirm: true,

                closeOnCancel: true

            }, function(isConfirm) {

                if (isConfirm) {

					$.LoadingOverlay("show");

                    var formData = new FormData();

                    formData.append('id', order_id);

                    formData.append('status', status);



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.dripfeeds.change_dripfeed_status') }}",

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

                            $('#alertMessages').addClass('alert alert-success');

                            $('#alertMessages').text(data.message);

                            table.ajax.reload();

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

                $.LoadingOverlay("hide");

            });

        })

    </script>

@endsection

