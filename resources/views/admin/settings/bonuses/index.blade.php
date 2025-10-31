@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .app-container {
        padding-left: 0px !important;
        padding-right: 0px !important;
    }
    .table tr td:last-child {
        position: relative;
        overflow: visible;
    }
    .table-dropdown{
        position: absolute;
    }
    [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        background-color: #141418;
        color: #fff;
    }
    .card .card-header{
        min-height: auto;
    }
    .card-title{
        margin: 0 !important;
    }
    .form-select.form-select-solid, .form-control[type=file]:not(:disabled):not([readonly]), .form-control.form-control-solid{
        background-color: unset;
        border-color: #e1e3ea;
        box-shadow: unset;
    }

    @media screen and (max-width: 600px) {
        .pagination_display{
            justify-content: space-around;
        }
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
        padding: 5px calc(1.5rem + 1px);
    }
    label.form-group__service-name{
        font-size: 14px;
    }
</style>
@endsection
@section('content')
    <!--begin::Content container-->
    <!--<div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>-->
        <!--begin::Card-->
        <!--end::Card-->
    <!--</div>-->
    <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0">
                <!--begin::Card title-->
                <div class="row w-100">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div class="card-title">
                            <a href="javascript:void(0);" class="btn btn-sm fw-bold btn-sky add-payment-btn">Add New Bonus</a>
                        </div>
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
                <div class="table-responsive mt-5 custom-row">
                    <!--begin::Table-->
                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_payments">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="text-dark fw-bold">Method Name</th>
                                <th class="text-dark fw-bold">From</th>
                                <th class="text-dark fw-bold">Bonus</th>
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
    <div class="modal fade" id="addPayment" tabindex="-1" role="dialog" aria-labelledby="addPaymentTitle"
        aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.storeBonuses') }}" method="POST" id="addPaymentForm">
                    <div class="modal-header">
                        <h2>Add Bonus</h2>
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
    <div class="modal fade" id="editPayment" tabindex="-1" role="dialog" aria-labelledby="editPaymentTitle"
        aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <form action="{{ route('admin.updateBonuses') }}" method="POST" id="editPaymentForm">
                    <div class="modal-header">
                        <h2>Edit Bonus</h2>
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
        var table = $('#kt_table_payments').DataTable({
            "lengthMenu": [100, 200, 500],
            serverSide: true,
            paging: true,
            info: false, 
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            // ajax: "{{ route('admin.settingBonuses') }}",
            ajax: {
                url: "{{ route('admin.settingBonuses') }}",
                data: function (d) {
                    d.search = $('#searchFilter').val();
                }
            },
            columns: [{
                    data: 'method_name',
                    name: 'method_name',
                    orderable: true
                },
                {
                    data: 'bonus_from',
                    name: 'bonus_from',
                    orderable: true
                },
                {
                    data: 'bonus_amount',
                    name: 'bonus_amount',
                    orderable: true
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: true
                },
            ],
            order: false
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
                url: "{{ route('admin.addBonusesModel') }}",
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
                url: "{{ route('admin.editBonusesModel') }}",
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
        });
    </script>
@endsection
