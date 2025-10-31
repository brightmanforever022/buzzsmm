@extends('admin.layouts.app')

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
                    <table class="table align-middle table-row-dashed fs-6 gy-5">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>Order Id</th>
                                <th>Username</th>
                                <th>Link</th>
                                <th>Quantity</th>
                                <th>Service</th>
                                <th>Interval</th>
                                <th>Total Quantity</th>
                                <th>Created</th>
                                <th>Status</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-800 fw-semibold">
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

