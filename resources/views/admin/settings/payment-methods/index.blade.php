@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .row.w-100.full-width {
        display: flex;
        align-items: center;
    }
    [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        background-color: #141418;
        color: #fff;
    }
    label.label-title {
        width: 100%;
        background: #e4e4e4;
        padding: 5px;
        margin-bottom: 5px;
    }
    .note-dropdown-menu {
        display: none;
    }

    .note-dropdown-menu.show {
        display: block;
    }

    .show{
        display: block;
    }

    .card .card-header{
        min-height: auto;
    }

    .card-title{
        margin: 0 !important;
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
        padding: 5px calc(1.5rem + 1px);
    }
    label.form-group__service-name {
        font-weight: 700;
        font-size: 14px;
    }
    .form-group {
        margin-bottom: 15px;
    }
    button.btn.btn-dark {
        background-color: #337ab7;
    }
    .form-check-input:checked {
        background-color: #337ab7;
        border-color: #337ab7;
    }
    /* .select2-results{
        background: transparent !important;
    }
    .select2-container--bootstrap5 .select2-dropdown .select2-results__option{
        color: #000;
    } */
</style>
@endsection
@section('content')
<link href="https://cdn.datatables.net/2.0.1/css/dataTables.dataTables.css">
<link href="https://cdn.datatables.net/rowreorder/1.5.0/css/rowReorder.dataTables.css">
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.css" rel="stylesheet">
<!-- <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet"> -->
<link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/css/select2.min.css" rel="stylesheet">
<!-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" /> -->
<div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
    <!--begin::Card-->
    <div class="container">
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0">
            <!--begin::Card title-->
            <div class="row w-100">
                <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
                <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12 p-0">
                    <div class="row">
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 p-0">
                            <div class="card-title">
                                <a href="javascript:void(0);" class="btn btn-sm fw-bold btn-sky add-payment-btn">Add New Method</a>
                            </div>
                        </div>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 p-0">
                            <div id="kt_table_users_filter_top" class="dataTables_filter_custom" style="margin-right: -12px;"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
            </div>
            <!--begin::Card title-->
        </div>
        <div id="alertMessages"></div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body padding-top-0" style="padding-top: 0px !important;">
            
                <div class="row">
                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
                    <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
                        <div class="table-responsive mt-5 custom-row">
                            <!--begin::Table-->
                            <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7 display_in_mobile kt_table_users" id="kt_table_payments">
                                <!--begin::Table head-->
                                <thead>
                                    <!--begin::Table row-->
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                        <th class="text-dark fw-bold"></th>
                                        <th class="text-dark fw-bold">Method</th>
                                        <th class="text-dark fw-bold">Visible Name</th>
                                        <th class="text-dark fw-bold">Min</th>
                                        <th class="text-dark fw-bold">Max</th>
                                        <!-- <th class="text-dark fw-bold">Status</th> -->
                                        <th class="text-dark fw-bold">Status</th>
                                        <th class="text-dark fw-bold">Action</th>
                                        <!-- <th class="text-dark fw-bold"></th> -->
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
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
                </div>
            </div>
            <!--end::Table-->
        </div>
        <!--end::Card body-->
    </div>
    <!--end::Card-->
</div>
<!--end::Content container-->
<div class="modal fade" id="addPaymentMethod" tabindex="-1" role="dialog" aria-labelledby="addPaymentMethodTitle"
    aria-hidden="true" data-bs-backdrop='static'>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.storeAddPaymentMethodModel') }}" method="POST" id="addPaymentMethodForm">
                <div class="modal-header">
                    <h2>Add Payment Method</h2>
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
                    <button type="submit" class="btn btn-primary">Add new method</button>
                </div>
            </form>
        </div>
    </div>
</div>
<div class="modal fade" id="editPaymentMethod" tabindex="-1" role="dialog" aria-labelledby="editPaymentMethodTitle" aria-hidden="true" data-bs-backdrop='static'>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <form action="{{ route('admin.updatePaymentMethodModel') }}" method="POST" id="editPaymentMethodForm">
                <div class="modal-header">
                    <h2>Edit Payment Method</h2>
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
                    <button type="submit" class="btn btn-dark">Update</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('script')
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/dataTables.rowReorder.js"></script>
<script src="https://cdn.datatables.net/rowreorder/1.5.0/js/rowReorder.dataTables.js"></script>
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.18/dist/summernote.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script> -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.2.1/jquery.min.js"></script> -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
    $(document).ready(function() {
        // $("#summernote").summernote();
        $('#summernote').summernote({
            height: 300,
        });

        var table = $('#kt_table_payments').DataTable({
            "lengthMenu": [100, 200, 500],
            // ajax: "{{ route('admin.paymentMethods') }}",
            processing: true,
            serverSide: true,
            paging: true,
            info: false, 
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            ajax: {
                url: "{{ route('admin.paymentMethods') }}",
                data: function (d) {
                    d.search = $('#searchFilter').val();
                }
            },
            columns: [
                {
                    data: 'method_line',
                    className: 'reorder',
                    render: function (data, type, row) {
                        return '<i class="fas fa-grip-vertical" data-id="' + data + '"></i>';
                    }
                },
                // {
                //     data: 'method_line',
                //     name: 'method_line',
                //     orderable: false,
                // },
                {
                    data: 'method_name',
                    name: 'method_name',
                    orderable: false
                },
                {
                    data: 'name',
                    name: 'name',
                    orderable: false
                },
                {
                    data: 'method_min',
                    name: 'method_min',
                    orderable: false
                },
                {
                    data: 'method_max',
                    name: 'method_max',
                    orderable: false
                },
                // {
                //     data: 'status',
                //     name: 'status',
                //     orderable: false, 
                // },
                {
                    data: 'action_1',
                    name: 'action_1',
                    orderable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                },
                //{
                //    data: 'allow_disallow',
                //    name: 'allow_disallow',
                //    orderable: false
                //},
            ],
            rowReorder: {
                dataSrc: 'method_line',
            },
            columnDefs: [{
                    orderable: true,
                    className: 'reorder',
                    targets: 0
                },
                {
                    orderable: false,
                    targets: '_all'
                }
            ],
            order: false,
        });

        $('.dataTables_length').appendTo('.custom-row > .pagination_display');
        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

        let typingTimer;
        $('#searchFilter').on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                table.ajax.reload(null, false);
            }, 300);
        })

        table.on('row-reorder', function(e, diff, edit) {
            $.LoadingOverlay("show");

            let newOrder = [];
            
            for (var i = 0, ien = diff.length; i < ien; i++) {
                const rowNode = diff[i].node;
                const rowData = table.row(rowNode).data();
                const domDataId = $(rowNode).find('.fa-grip-vertical').data('id');
                const methodId = rowData.method_id;

                newOrder.push({
                    id: methodId || domDataId, // fallback if needed
                    position: diff[i].newData
                });
                // newOrder.push({
                //     id: table.row(diff[i].node).data().method_id,
                //     method_line: diff[i].newData
                // });
            }

            $.ajax({
                url: "{{ route('admin.updatePaymentMethodsOrder') }}",
                type: "POST",
                data: {
                    newOrder: newOrder
                },
                success: function(response) {
                    $.LoadingOverlay("hide");
                    table.ajax.reload();
                },
                error: function(xhr, status, error) {
                    $.LoadingOverlay("hide");
                    console.log(error);
                }
            });
        });

        var currentRequest = null;
        $(document).on('click', '.add-payment-btn', function() {
            $.LoadingOverlay("show");
            var formData = new FormData();
            formData.append('id', '');
            currentRequest = jQuery.ajax({
                type: 'POST',
                data: formData,
                url: "{{ route('admin.addPaymentMethodModel') }}",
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
                    $('#addPaymentMethod .modal-body').html(data.htmls);
                    $('#addPaymentMethod').modal('show');
                    // $('#payment_method').select2({
                    //     placeholder: "Select a payment method",
                    //     allowClear: true,
                    //     width: '100%'
                    // });
                },
                error: function(e) {
                    // Error
                    $.LoadingOverlay("hide");
                    return false;
                }
            });
            return false;
        });

        $(document).on('click', '.edit-payment-btn', function() {
            $.LoadingOverlay("show");
            var id = $(this).attr('data-id');
            var formData = new FormData();
            formData.append('id', id);
            $.ajax({
                type: 'POST',
                data: formData,
                url: "{{ route('admin.editPaymentMethodModel') }}",
                dataType: 'JSON',
                processData: false,
                contentType: false,
                success: function(data) {
                    $.LoadingOverlay("hide");
                    $('#editPaymentMethod .modal-body').html(data.htmls)
                    // $("#summernote").summernote();
                    $('#summernote').summernote({
                        height: 300,
                        // toolbar: [
                        //     ['style', ['style']],
                        //     ['font', ['bold', 'italic', 'underline', 'clear']],
                        //     ['fontname', ['fontname']],
                        //     ['fontsize', ['fontsize']],
                        //     ['color', ['color']],
                        //     ['para', ['ul', 'ol', 'paragraph']],
                        //     ['table', ['table']],
                        //     ['insert', ['link', 'picture', 'video']],
                        //     ['view', ['fullscreen', 'codeview', 'help']]
                        // ]
                    });
                    $('#editPaymentMethod').modal('show')
                },
                error: function(e) {
                    // Error
                    $.LoadingOverlay("hide");
                    return false;
                }
            });
            return false;
        });

        $("#editPaymentMethodForm").validate({
            rules: {
                name: {
                    required: true
                },
                min: {
                    required: true
                },
                max: {
                    required: true
                },
                method_type: {
                    required: true
                }
            },
            messages: {},
            submitHandler: function(form) {
                $.LoadingOverlay("show");
                $('.edit_payment_method_errors').html('');
                $('.edit_payment_method_success').html('');
                var formData = new FormData(form);
                currentRequest = jQuery.ajax({
                    type: 'POST',
                    data: formData,
                    url: "{{ route('admin.updatePaymentMethodModel') }}",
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
                        if(data.status == 1){
                            toastr.success(data.message, 'Success');
                            $('#editPaymentMethod').modal('hide');
                            table.ajax.reload();
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        // if (data.errors) {
                        //     var errors = data.errors;
                        //     $.each(errors, function(i, val) {
                        //         $('.edit_payment_method_errors').append(
                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        //             val[0] + '</div>');
                        //     })
                        // } else if (data.status == 0) {
                        //     $('.edit_payment_method_errors').html(
                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        //         data.message + '</div>');
                        // } else {
                        //     $('#alertMessages').addClass('alert alert-success');
                        // $('#alertMessages').text(data.message);
                        //     table.ajax.reload();
                        //     $('#editPaymentMethod').modal('hide')
                        // }
                        // $('.modal').animate({
                        //     scrollTop: 0
                        // }, 1000);
                        // setTimeout(() => {
                        //     $('.edit_payment_method_errors').html('');
                        //     $('.edit_payment_method_success').html('');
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

        $("#addPaymentMethodForm").validate({
            rules: {},
            messages: {},
            submitHandler: function(form) {
                $.LoadingOverlay("show");
                $('.add_payment_method_errors').html('');
                $('.add_payment_method_success').html('');
                var formData = new FormData(form);
                currentRequest = jQuery.ajax({
                    type: 'POST',
                    data: formData,
                    url: "{{ route('admin.storeAddPaymentMethodModel') }}",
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
                        if(data.status == 1){
                            toastr.success(data.message, 'Success');
                            $('#addPaymentMethod').modal('hide');
                            table.ajax.reload();
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        // if (data.errors) {
                        //     var errors = data.errors;
                        //     $.each(errors, function(i, val) {
                        //         $('.add_payment_method_errors').append(
                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        //             val[0] + '</div>');
                        //     })
                        // } else if (data.status == 0) {
                        //     $('.add_payment_method_errors').html(
                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                        //         data.message + '</div>');
                        // } else {
                        //     table.ajax.reload();
                        //     $('#addPaymentMethod').modal('hide')
                        // }
                        // $('.modal').animate({
                        //     scrollTop: 0
                        // }, 1000);
                        // setTimeout(() => {
                        //     $('.add_payment_method_errors').html('');
                        //     $('.add_payment_method_success').html('');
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
    });

    $(document).on('keyup', '#search_bar_text', function() {
        var text = $(this).val();

        $.ajax({
            url: "{{ route('admin.paymentMethodSearch') }}",
            type: "POST",
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            },
            data: {
                search: text
            },
            success: function(data) {
                $.LoadingOverlay("hide");
                $('#addPaymentMethod .modal-body').html(data.htmls);
                $('#addPaymentMethod').modal('show');
                // table.ajax.reload();
            },
            error: function(xhr, status, error) {
                $.LoadingOverlay("hide");
                // console.log(error);
            }
        });
    });

    $(document).ready(function () {
        $(document).on('change', '.toggle-switch', function() {
            let isChecked = $(this).is(':checked');
            let itemId = $(this).data('id');

            Swal.fire({
                title: 'Are you sure?',
                text: "You won't be able to undo this!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#d33',
                cancelButtonColor: '#3085d6',
                confirmButtonText: 'Status Change!'
            }).then((result) => {
                if (result.isConfirmed) {
                    Swal.fire('Update !', 'Your item status has been changed.', 'success');
                    $.ajax({
                        url: '{{ route("admin.paymentstatusUpdate") }}',
                        method: 'POST',
                        data: {
                            id: itemId,
                            status: isChecked ? 1 : 0
                        },
                        success: function (response) {
                            if(response == true){
                                window.location.reload();
                            }
                        },
                        error: function (xhr) {
                            $(this).prop('checked', !isChecked);
                        }
                    });
                }
            });
        });
    });

</script>
@endsection
