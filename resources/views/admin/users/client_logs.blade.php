@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    .card .card-header{
        padding-top: 0;
        min-height: auto;
    }
    .card-title {
        margin: 0 !important;
    }

    .card .card-header .card-title, .card .card-header .card-title .card-label{
        line-height: 20px;
    }
</style>
@endsection
@section('content')
<?php

// $currency_value = $currency->currency_value;
// $currency_symbol = $currency->currency_symbol;
// $currency_get = $currency->currency_get;
?>
<!--begin::Content container-->
<!-- <div id="kt_app_content_container" class="app-container container-xxl" data-bs-backdrop='static'>
    
</div> -->
<div class="card">
    <!--begin::Card header-->
    <div class="card-header border-0">
        <!--begin::Card title-->
        <div class="card-title">Client Logs</div>
        <!--begin::Card title-->
    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body py-4">
        <div class="table-responsive mt-5 custom-row">
        <!--begin::Table-->
            <table class="table table-rounded table-striped table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_client_logs">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                        <th class="w-10px pe-2 text-dark fw-bold">#</th>
                        <th class="min-w-125px text-dark fw-bold">Action</th>
                        <th class="min-w-125px text-dark fw-bold">IP</th>
                        <th class="min-w-125px text-dark fw-bold">Date</th>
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
@endsection

@section('script')
<script>
var table = $('#kt_table_client_logs').DataTable({

    ajax: {
        "method": "GET",
        serverSide: true,
        paging: true,
        info: false, 
        language: {
            lengthMenu: "Display_MENU_",
        },
        responsive: true,
        "url": "{{ route('admin.users.user_client_logs', ['id' => $client_detail->primary_client_id]) }}",
        "data": function ( d ) {
        }
    },
    columns: [
        {data: 'id', name: 'id', orderable: true},
        {data: 'action', name: 'action', orderable: true},
        {data: 'report_ip', name: 'report_ip', orderable: true},
        {data: 'report_date', name: 'report_date', orderable: true},
    ]
});
$('.dataTables_length').appendTo('.custom-row > .pagination_display');

$('.dataTables_paginate').appendTo('.custom-row > .pagination_display');
</script>
@endsection
