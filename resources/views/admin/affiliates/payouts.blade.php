@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    .row.w-100.full-width {
        display: flex;
        align-items: center;
    }
    
    @media (max-width: 625px) {
        .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon).btn-sm{
            padding: 7px 10px;
        }
        .form-control-sm{
            max-width: 100%;
        }
        .display-flex {
            display: flex;
            justify-content: space-between;
        }
    }
    [data-bs-theme=dark] .active-btn {
        background: #323248 !important;
        border: none !important;
    }
    .card .card-header{
        min-height: 50px;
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
            <div class="row w-100">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 display-flex">
                    <a href="{{ route('admin.affiliates') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-service-modal-btn @if ($action == 'affiliates') active-btn @endif">Affiliates</a>
                    <a href="{{ route('admin.referrals') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-subscriptions-modal-btn @if ($action == 'referrals') active-btn @endif">Referrals</a>
                    <a href="{{ route('admin.payouts') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-category-modal-btn @if ($action == 'payouts') active-btn @endif">Payouts</a>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                </div>
            </div>
            
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body py-4">
            <div class="table-responsive custom-row">
            <!--begin::Table-->
            <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_services">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                        <th class="text-dark fw-bold">User ID</th>
                        <th class="text-dark fw-bold">Affiliate</th>
                        <th class="text-dark fw-bold">Payout amount</th>
                        <th class="min-w-100px text-dark fw-bold">Created</th>
                        <th class="min-w-100px text-dark fw-bold">Updated</th>
                        <th class="text-dark fw-bold">Status</th>
                        <th class="text-dark fw-bold">Mode</th>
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
@endsection

@section('script')
<script>
    var table = $('#kt_table_services').DataTable({
        "lengthMenu": [ 100, 200, 500],
        serverSide: true,
        paging: true,
        info: false, 
        language: {
            lengthMenu: "Display_MENU_",
        },
        responsive: true,
        ajax: {
            url: "{{ route('admin.payouts') }}",
        },
        columns: [
            {data: 'user_id', name: 'user_id', orderable: true},
            {data: 'username', name: 'username', orderable: true},
            {data: 'payout_amount', name: 'payout_amount', orderable: true},
            {data: 'created', name: 'created', orderable: true},
            {data: 'updated', name: 'updated ', orderable: true},
            {data: 'status', name: 'status ', orderable: true},
            {data: 'mode', name: 'mode ', orderable: true},
            {data: 'action', name: 'action ', orderable: true},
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
</script>
@endsection
