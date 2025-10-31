@extends('bootstrap.layouts.app')

@section('content')
<div class="wrapper-content">
    <div class="wrapper-content__header">
    </div>
    <div class="wrapper-content__body">
        <div id="block_76">
            <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
                <div class="table-responsive">
                    <table class="table table-rounded table-row-bordered table-row-gray-400 gy-7 gs-7">
                        <thead>
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="text-dark fw-bold" style="min-width: 80px;">Order Id</th>
                                <th class="text-dark fw-bold">Username</th>
                                <th class="text-dark fw-bold">Link</th>
                                <th class="text-dark fw-bold">Quantity</th>
                                <th class="min-w-300px text-dark fw-bold">Service</th>
                                <th class="text-dark fw-bold">Charge</th>
                                <th class="text-dark fw-bold" style="min-width: 100px;">Start Count</th>
                                <th class="text-dark fw-bold">Created</th>
                                <th class="text-dark fw-bold">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-900 fw-semibold">
                            @if (!empty($orders))
                            
                                @foreach ($orders as $order)
                                    <tr>
                                        <td>{{$order->order_id}}</td>
                                        <td>{{$order->name}}</td>
                                        <td><a href="javascript:void(0)" class="link">{{$order->order_url}}</a></td>
                                        <td>{{$order->order_quantity}}</td>
                                        <td style="min-width: 350px;">{{$order->website_service_id . '-' . $order->service_name}}</td>
                                        <td>{{ $currency_detail->currency_symbol . '' . getCurrentCurrencyExchnage($order->order_charge, $currency_detail->currency_value) }}</td>
                                        <td>{{$order->order_start}}</td>
                                        <td style="min-width: 100px;">{{$order->order_create}}</td>
                                        <td>{{ucwords($order->dripfeed_status)}}</td>
                                    </tr>
                                @endforeach
                                
                            @endif
                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                <!--end::Card-->
            </div>
        </div>
    </div>
</div>
@endsection

