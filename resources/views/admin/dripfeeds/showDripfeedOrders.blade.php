@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    .table:not(.table-bordered) > :not(:last-child) > :last-child > *{
        font-size: 12px !important;
    }
    .table.gs-7 th:first-child, .table.gs-7 td:first-child{
        padding-left: 0.75rem !important;
    }
    .table.gy-7 th, .table.gy-7 td{
        padding-right: 10px !important;
    }
    /* ✅ Apply modern font & styling to generic rounded-bordered tables */
.table.table-rounded.table-row-bordered,
.table.table-rounded.table-row-bordered th,
.table.table-rounded.table-row-bordered td {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 1.5 !important;
    color: #333 !important; /* light mode text */
    padding: 6px 8px !important;
    vertical-align: middle !important;
}

/* ✅ Header style (light mode) */
.table.table-rounded.table-row-bordered th {
    font-weight: 500 !important;
    font-size: 14.5px !important;
    color: #000 !important;
    background-color: #f8f8f8 !important;
    border-bottom: 2px solid #ddd !important;
    white-space: nowrap; /* keep headers in one line */
}

/* ✅ Body cell style (light mode) */
.table.table-rounded.table-row-bordered td {
    font-weight: 400 !important;
    border-color: #ccc !important;
    background-color: #fff !important;
    color: #333 !important;
    font-size: 14px !important;
    line-height: 1.4 !important;
    word-break: break-word; /* long text like links will wrap */
}

/* 🌙 Dark Mode */
[data-bs-theme=dark] .table.table-rounded.table-row-bordered,
[data-bs-theme=dark] .table.table-rounded.table-row-bordered th,
[data-bs-theme=dark] .table.table-rounded.table-row-bordered td {
    color: #f1f1f1 !important;
}

[data-bs-theme=dark] .table.table-rounded.table-row-bordered td {
    border-color: #333 !important;
    background-color: #1e1e2d !important; /* dark background */
}

[data-bs-theme=dark] .table.table-rounded.table-row-bordered th {
    background-color: #2a2a3c !important;
    color: #fff !important;
    border-bottom: 1px solid #444 !important;
}

/* ✅ Links inside table */
.table.table-rounded.table-row-bordered td a {
    color: #333 !important;
    text-decoration: none;
}
.table.table-rounded.table-row-bordered td a:hover {
    color: #000 !important;
    text-decoration: underline;
}

[data-bs-theme=dark] .table.table-rounded.table-row-bordered td a {
    color: #9ecbff !important;
}
[data-bs-theme=dark] .table.table-rounded.table-row-bordered td a:hover {
    color: #fff !important;
}

</style>
@endsection
@section('content')
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <!--begin::Card-->
        <div class="card">
            <!--begin::Card header-->
            <div class="card-header border-0 pt-6">
                <!--begin::Card title-->
                <div class="card-title">
                </div>
                <!--begin::Card title-->
            </div>
            <!--end::Card header-->
            <!--begin::Card body-->
            <div class="card-body py-4">

                <div class="table-responsive">
                    <!--begin::Table-->
                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="text-dark fw-bold">Order Id</th>
                                <th class="text-dark fw-bold">Username</th>
                                <th class="min-w-200px text-dark fw-bold">Link</th>
                                <th class="text-dark fw-bold">Quantity</th>
                                <th class="min-w-200px text-dark fw-bold">Service</th>
                                <!--<th class="text-dark fw-bold">Interval</th>-->
                                <!--<th class="text-dark fw-bold">Total Quantity</th>-->
                                <th class="min-w-100px text-dark fw-bold">Created</th>
                                <th class="min-w-100px text-dark fw-bold">Status</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-dark fw-semibold">
                            @if (!empty($orders))
                            
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{$order->order_id}}</td>
                                        <td>{{$order->name}}</td>
                                        <td>{{$order->order_url}}</td>
                                        <td>{{$order->order_quantity}}</td>
                                        <td>{{$order->website_service_id . '-' . $order->service_name}}</td>
                                        <!--<td>{{$order->dripfeed_interval}}</td>-->
                                        <!--<td>{{$order->dripfeed_totalquantity}}</td>-->
                                        <td>{{$order->order_create}}</td>
                                        <td>{{ucwords($order->dripfeed_status)}}</td>
                                    </tr>
                                @endforeach
                                
                            @endif
                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
    </div>
    <!--end::Content container-->
@endsection

