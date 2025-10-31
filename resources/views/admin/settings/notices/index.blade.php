@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .card .card-header {
        min-height: auto;
    }
    .form-control, .form-select{
        background-color: var(--bs-body-bg) !important;
        border: 1px solid var(--bs-gray-300) !important;
        border-radius: 0.475rem !important;
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
        padding: 5px calc(1.5rem + 1px);
    }
</style>
@endsection
@section('content')
    <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0">
                <div class="row w-100 full-width">
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <a href="javascript:void(0);" class="btn btn-sm btn-sky add-payment-btn">New Notice</a>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                    </div>
                </div>
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body">
                <div class="table-responsive mt-5 custom-row">
                    <!--begin::Table-->
                    <table class="table table-rounded table-striped table-row-bordered table-row-gray-400 gy-7 gs-7" id="kt_table_payments">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="min-w-10px text-dark fw-bold">ID</th>
                                <th class="min-w-10px text-dark fw-bold">Subject</th>
                                <th class="min-w-10px text-dark fw-bold">Status</th>
                                <th class="min-w-10px text-dark fw-bold">Views</th>
                                <th class="min-w-10px text-dark fw-bold">Action</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-dark fw-semibold">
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
                <form action="{{ route('admin.storeNotices') }}" method="POST" id="addPaymentForm">
                    <div class="modal-header">
                        <h2>New Notice</h2>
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
                        <button type="submit" class="btn btn-primary">Submit</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <div class="modal fade" tabindex="-1" id="noticeViews">
        <div class="modal-dialog">
            <div class="modal-content" id="noticeViewsContent">
                <div class="modal-header">
                    <h3 class="modal-title">Notice Views</h3>

                    <div class="btn btn-icon btn-sm btn-active-light-primary ms-2" data-bs-dismiss="modal"
                        aria-label="Close">
                        <i class="ki-duotone ki-cross fs-1"><span class="path1"></span><span class="path2"></span></i>
                    </div>
                </div>

                <div class="modal-body">

                </div>

                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        var table = $('#kt_table_payments').DataTable({
            "lengthMenu": [200, 500, 1000],
            // ajax: "{{ route('admin.noticesSetting') }}",
            ajax: {
                url: "{{ route('admin.noticesSetting') }}",
                data: function (d) {
                    d.search = $('#searchFilter').val();
                }
            },
            serverSide: true,
            paging: true,
            info: false, 
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            columns: [{
                    data: 'notice_id',
                    name: 'notice_id',
                    orderable: true
                },
                {
                    data: 'notice_subject',
                    name: 'notice_subject',
                    orderable: true
                },
                {
                    data: 'notice_status',
                    name: 'notice_status',
                    orderable: true
                },
                {
                    data: 'notice_views',
                    name: 'notice_views',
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
                url: "{{ route('admin.addNoticesModel') }}",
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

        $(document).on('click', '.change-status-btn', function() {
            // $.LoadingOverlay("show");
            var formData = new FormData();
            formData.append('id', $(this).attr("data-id"));
            currentRequest = jQuery.ajax({
                type: 'POST',
                data: formData,
                url: "{{ route('admin.updateNoticesStatus') }}",
                dataType: 'JSON',
                processData: false,
                contentType: false,
                beforeSend: function() {
                    if (currentRequest != null) {
                        currentRequest.abort();
                    }
                },
                success: function(data) {
                    if(data.status == 1){
                        toastr.success('Success', 'Success');
                        table.ajax.reload();
                    }else{
                        toastr.error('Error', 'Error');
                    }
                    // $.LoadingOverlay("hide");
                    // window.location.reload();
                },
                error: function(e) {
                    // Error
                    // $.LoadingOverlay("hide");
                    return false;
                }
            });
            return false;
        })

        $(document).on('click', '.notice_views', function() {
            $.LoadingOverlay("show");
            var id = $(this).data("id");
            var formData = new FormData();
            formData.append('id', id);
            $.ajax({
                method: "POST",
                url: "{{ route('admin.notices.add_notice_views_modal') }}",
                data: formData,
                processData: false,
                contentType: false,
                success: function(response) {
                    $('#noticeViewsContent .modal-body').html(response.content);
                    $.LoadingOverlay("hide");
                    $('#noticeViews').modal('show');
                },
                error: function(error) {
                    $.LoadingOverlay("hide");
                    console.log(error);
                }
            });
        });
    </script>
@endsection
