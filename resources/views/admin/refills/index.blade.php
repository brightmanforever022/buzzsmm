@extends('admin.layouts.app')

@section('style')

<style>

    .margin-top-minus {

        margin-top: -20px;

    }

    @media (max-width: 992px) {

        .card-header.border-0.pt-6 {

            padding-bottom: 20px;

        }

        .margin-top-minus {

            margin-top: 0px;

        }

        .row.w-100.full-width {

            display: flex;

            align-items: flex-end;

        }

    }

    @media (max-width: 600px) {

        .form-control-sm{

            max-width: 100% !important;

        }

    }

     /* Sub-dropdown styling */
    .sub-dropdown {
        position: relative;
        display: block;
    }

    .sub-dropdown-content {
        display: none;
        position: absolute;
        top: 0;
        right: 100%;
        background-color: #fff;
        width: 100%;
    }

    .sub-dropdown-content a {
        padding: 7px 14px;
        display: block;
    }

    .sub-dropdown:hover .sub-dropdown-content {
        display: block;
    }
    span.approved_refill {
        font-size: 22px;
        font-weight: 600;
    }

    [data-bs-theme=dark] .dropdown-content a, [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        color: #fff !important;
    }

    [data-bs-theme=dark] .sub-dropdown-content{
        background-color: #1e1e2d;
    }

    [data-bs-theme=dark] .sub-dropdown-content a:hover{
        background-color: var(--bs-primary-light);
    }
    
    .sub-dropdown-content a:hover{
        background-color: var(--bs-primary-light);
    }

/* ✅ Apply modern font & styling to Subscriptions DataTable */
#kt_table_orders.dataTable,
#kt_table_orders.dataTable th,
#kt_table_orders.dataTable td {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 1.42 !important;
    color: #333 !important; /* default text for light mode */
    padding: 6px 16px !important;
    padding-top: 4px !important; 
    padding-bottom: 2px !important; /* tightened spacing */
    vertical-align: top !important; /* align to top */
}

/* ✅ Header style (light mode) */
#kt_table_orders.dataTable th {
    font-weight: 500 !important;   /* semi-bold but softer */
    font-size: 14.5px !important;
    color: #000 !important;
    border-bottom: 2px solid #ddd !important;
    background-color: #f8f8f8 !important;
}

/* ✅ Body cell style (light mode) */
#kt_table_orders.dataTable td {
    font-weight: 400 !important;
    border-color: 1px #ccc !important;
    background-color: #fff !important;  /* Light mode only */
    color: #333 !important;
}

/* 🌙 Dark Mode Overrides */
[data-bs-theme=dark] #kt_table_orders.dataTable,
[data-bs-theme=dark] #kt_table_orders.dataTable th,
[data-bs-theme=dark] #kt_table_orders.dataTable td {
    color: #f1f1f1 !important;  /* light text */
}

/* ✅ Fix dark mode bubble issue */
[data-bs-theme=dark] #kt_table_orders.dataTable td {
    border-color: #333 !important;
    background-color: #1e1e2d !important;  /* dark background instead of white */
}

[data-bs-theme=dark] #kt_table_orders.dataTable th {
    background-color: #2a2a3c !important; /* dark header */
    color: #ffffff !important;
    border-bottom: 1px solid #444 !important;
}

</style>

<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">

@endsection

@section('content')

    <!--begin::Content container-->

    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>

        <div class="card">

             <div class="card-header border-0">

                <div class="row w-100 full-width">

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div class="form-group">

                            <label>Order status</label>

                            <select class="form-control filter_status" name="filter_status" aria-invalid="false" id="filter_status">

                                <option value="">All</option>

                                <option value="pending">Pending</option>

                                <option value="inprocess">In Progress</option>

                                <option value="completed">Completed</option>

                                <option value="processing">Processing</option>

                                <option value="rejected">Rejected</option>

                                <option value="canceled">Canceled</option>

                                <option value="fail">Fail</option>

                            </select>

                        </div>

                    </div>

                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>

                    </div>

                </div>

            </div>

            <div class="card-body py-4">

                <div class="table-responsive custom-row">

                    <!--begin::Table-->

                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_orders">

                        <!--begin::Table head-->

                        <thead>

                            <!--begin::Table row-->

                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">

                                <th class="text-dark fw-bold">ID</th>

                                <th class="text-dark fw-bold">User</th>

                                <th class="text-dark fw-bold">Order Id</th>

                                <th class="text-dark fw-bold">Start Count</th>

                                <th class="text-dark fw-bold">Quantity</th>

                                <th class="text-dark fw-bold">Remains</th>

                                <th class="min-w-150px text-dark fw-bold">Service</th>

                                <th class="text-dark fw-bold">Status</th>

                                <th class="text-dark fw-bold">Created</th>

                                <th class="text-dark fw-bold">Mode</th>
                                <th class="text-dark fw-bold">Check</th>

                                <th class="min-w-70px text-dark fw-bold">Action</th>

                                <!-- <th class="text-dark fw-bold">Check</th> -->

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

    </div>

    <!--end::Content container-->

    <!-- Modal -->

    <div class="modal fade" id="descriptionBox" tabindex="-1" role="dialog" aria-labelledby="descriptionBox"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-body">

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="orderDetails" tabindex="-1" role="dialog" aria-labelledby="orderDetailsTitle" aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                </div>
            </div>
        </div>
    </div>

    <div class="modal fade" id="popupModal" tabindex="-1" aria-labelledby="popupModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="popupModalLabel">Refill Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <h5><b>Note:- </b>Current Order Refill Quantity is set by Refill Percent(%) so admin can change is</h5>
                    <br>
                    <span class="approved_refill"></span>
                    <form action="{{ route('admin.neworder.createrefill') }}" method="POST" id="editServiceForm">
                        @csrf
                        <input type="hidden" name="refill_id" id="refill_id"  />
                        <input type="hidden" name="category" id="category"  />
                        <input type="hidden" name="neworder_services" id="neworder_services"  />
                        <input type="hidden" value="null" name="link" id="link"  />
                        <input type="hidden" name="refill_order_id" id="refill_order_id" />
                        <input type="hidden" name="refill_api_order_id" id="refill_api_order_id" />
                        <input type="hidden" name="refill_service_id" id="refill_service_id"  />
                        <input type="hidden" name="main_service_id" id="main_service_id"  />
                        <input type="hidden" name="website_id" id="website_id"  />
                        <input type="hidden" name="refill_percent" id="refill_percent"  />
                        <input type="hidden" name="refill_provider" id="refill_provider"  />
                        <input type="hidden" name="refill_client_id" id="refill_client_id"  />
                        <div class="form-group mb-4 input_field">
                            <label class="form-group__service-name">Prev Order Quantity</label>
                            <input type="number" class="form-control" name="prev_quantity" id="prev_quantity" disabled>
                        </div>
                        <div class="form-group mb-4 input_field">
                            <label class="form-group__service-name">Current Order Refill Quantity</label>
                            <input type="number" class="form-control" name="quantity" id="quantity">
                        </div>
                        <div class="form-group mb-4 input_field">
                            <label class="form-group__service-name">Refill Order Status</label>
                             <select name="refill_order_status" id="refill_order_status" class="form-control">
                                <option value="approve" selected>Approve</option>
                                <option value="disapprove">Disapprove</option>
                             </select>
                        </div>
                        <div class="modal-footer">
                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                            <button type="submit" class="btn btn-primary input_field" data-bs-dismiss="modal">Save</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>


@endsection



@section('script')

    <script>
        const params = new URLSearchParams(window.location.search);
        const id = params.get('id');

        var table = $('#kt_table_orders').DataTable({

            "lengthMenu": [200, 500, 1000],

            serverSide: true,

            paging: true,

            info: false, 

            language: {

                lengthMenu: "Display_MENU_",

            },

            responsive: true,

            ajax: {

                url: "{{ route('admin.refills') }}",

                data: function(d) {
                    d.filter_status = $('#filter_status option:selected').val()
                    d.search = $('#searchFilter').val(),
                    d.candidate_id = id
                }

            },

            columns: [{

                    data: 'ID',

                    name: 'ID',

                    orderable: true

                },

                {

                    data: 'username',

                    name: 'username',

                    orderable: true

                },

                {

                    data: 'order_id',

                    name: 'order_id',

                    orderable: true

                },

                {

                    data: 'order_start',

                    name: 'order_start',

                    orderable: true

                },

                {

                    data: 'order_quantity',

                    name: 'order_quantity',

                    orderable: true

                },

                {

                    data: 'order_remains',

                    name: 'order_remains',

                    orderable: true

                },

                {

                    data: 'service',

                    name: 'service',

                    orderable: true

                },

                {

                    data: 'refill_status',

                    name: 'refill_status',

                    orderable: true

                },

                {

                    data: 'refill_created',

                    name: 'refill_created',

                    orderable: true

                },

                {

                    data: 'refill_mode',

                    name: 'refill_mode',

                    orderable: true

                },
                {

                    data: 'paid_order',

                    name: 'paid_order',

                    orderable: true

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

        var currentRequest = null;

        $(document).on('change', '#filter_status', function() {

            table.ajax.reload();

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

        $(document).on('click', '.refill-order-details-btn', function() {
            var id = $(this).data('id');
            $('#popupModal').modal('show');

            $.ajax({
                url: "{{ route('admin.orders.getRefillOrder', '') }}/" + id,
                type: 'GET',
                success: function(response) {
                    if (response.result == true) {
                        $('#prev_quantity').val(response.data.prev_quantity);
                        $('#quantity').val(response.data.quantity);
                        $('#refill_id').val(response.data.refill.refill_id);
                        $('#refill_order_id').val(response.data.refill.refill_order_id);
                        $('#refill_api_order_id').val(response.data.refill.refill_api_order_id);
                        $('#refill_service_id').val(response.data.refill.refill_service_id);

                        var refill_approved = response?.data?.refill_approved;
                        var link = response?.data?.refill?.order?.order_url;
                        var services = response?.data?.refill?.service?.refill_detail;
                        var jsonObject = JSON.parse(services);
                        $('#category').val(jsonObject?.category);
                        $('#main_service_id').val(jsonObject?.main_service_id);
                        $('#neworder_services').val(jsonObject?.refill_service);
                        $('#website_id').val(jsonObject?.website_id);
                        $('#refill_percent').val(jsonObject?.refill_percent);
                        $('#refill_provider').val(jsonObject?.refill_provider);
                        $('#refill_client_id').val(response.data.refill?.refill_client_id);
                        $('#link').val(link);

                        if(refill_approved == true){
                            $('.input_field').hide();
                            $('h5').hide();
                            $('br').hide();
                            $('.modal-body').css('padding-top', '0px');
                            $('.modal-body').css('padding-bottom', '0px');
                            // $('.approved_refill').append("Refill Approved");
                            $('.approved_refill').replaceWith("<span class='approved_refill'>Refill Approved</span>");
                        }
                        // Swal.fire('Success', 'Order status updated successfully!', 'success');
                        // fetchData(null)
                        // table.ajax.reload(null, false);
                    } else {
                        Swal.fire('Error', 'Failed to update the order status.', 'error');
                    }
                },
                error: function(xhr, status, error) {
                    Swal.fire('Error', 'An error occurred. Please try again.', 'error');
                }
            });
        });

        // $(document).ready(function() {
        //     // Toggle main dropdown on click
        //     $(document).on('click', '.dropbtn', function(e) {
        //     // $('.dropbtn').click(function (e) {
        //         e.preventDefault();
        //         console.log("---->>>", $(this))
        //         // $(this).next('.dropdown-content').toggleClass('show');
        //         $(this).next('.dropdown-content').addClass('show');
        //     });

        //     // Toggle sub-dropdown on click
        //     $('.dropdown-submenu > a').click(function (e) {
        //         e.preventDefault();
        //         $(this).next('.dropdown-menu').toggleClass('show');
        //     });

        //     // Close dropdown if clicked outside
        //     $(document).click(function (e) {
        //         if (!$(e.target).closest('.dropdown').length) {
        //             $('.dropdown-menu').removeClass('show');
        //         }
        //     });
        // });

        // $(document).on('click', '.sub-dropdown > a', function(e) {
        //     e.preventDefault(); 
        //     $(this).next(".sub-dropdown-content").css('display','block');
        //     $(this).parent().parent().addClass('show');
        // });

        function changeStatusSwal(refill_id, orderId, status){
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to change the status of order ' + orderId + ' to ' + status + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'No, cancel!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{route('admin.orders.updateRefillOrderStatus')}}",
                        type: 'POST',
                        data: {
                            order_id: orderId,
                            refill_id: refill_id,
                            status: status,
                            _token: '{{ csrf_token() }}'
                        },
                        success: function(response) {
                            if (response.success) {
                                Swal.fire('Success', 'Order status updated successfully!', 'success');
                                // fetchData(null)
                                table.ajax.reload(null, false);
                            } else {
                                Swal.fire('Error', 'Failed to update the order status.', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            Swal.fire('Error', 'An error occurred. Please try again.', 'error');
                        }
                    });
                    // Proceed with the action, e.g., send an AJAX request to update the order status
                    // Example: updateOrderStatus(orderId, status);
                }
            });
        }

        // $(document).on('click', '.refill-order-details-btn', function() {
        //     $.LoadingOverlay("show");
        //     var id = $(this).attr('data-id');
        //     jQuery.ajax({
        //         type: 'POST',
        //         data: {
        //             'id': id
        //         },
        //         url: "{{ route('admin.orders.orderRefillDetails') }}",
        //         beforeSend: function() {
        //             if (currentRequest != null) {
        //                 currentRequest.abort();
        //             }
        //         },
        //         success: function(data) {
        //             $.LoadingOverlay("hide");
        //             $('#orderDetails .modal-body').html(data.html);
        //             $('#orderDetails').modal('show')
        //         },
        //         error: function(e) {
        //             $.LoadingOverlay("hide");
        //             return false;
        //         }
        //     });
        //     return false;
        // });

    </script>

@endsection

