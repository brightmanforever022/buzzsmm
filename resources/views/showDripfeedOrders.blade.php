@extends('admin.layouts.app')

@section('content')
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <div class="p-2"></div>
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

                <div class="table-responsive mt-5">
                    <!--begin::Table-->
                    <table class="table table-rounded table-row-bordered table-row-gray-400 gy-7 gs-7">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="text-dark fw-bold">Order Id</th>
                                <th class="text-dark fw-bold">Username</th>
                                <th class="text-dark fw-bold">Link</th>
                                <th class="text-dark fw-bold">Quantity</th>
                                <th class="min-w-300px text-dark fw-bold">Service</th>
                                <th class="text-dark fw-bold">Interval</th>
                                <th class="text-dark fw-bold">Total Quantity</th>
                                <th class="text-dark fw-bold">Created</th>
                                <th class="text-dark fw-bold">Status</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-900 fw-semibold">
                            @if (!empty($orders))
                            
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{$order->order_id}}</td>
                                        <td>{{$order->name}}</td>
                                        <td>{{$order->order_url}}</td>
                                        <td>{{$order->order_quantity}}</td>
                                        <td>{{$order->website_service_id . '-' . $order->service_name}}</td>
                                        <td>{{$order->dripfeed_interval}}</td>
                                        <td>{{$order->dripfeed_totalquantity}}</td>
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

