@extends('bootstrap.layouts.app')

<?php
use App\Models\Order;
?>

@section('content')
        <!--begin::Content container-->
        <div class="wrapper-content">
            <div class="wrapper-content__header">
            </div>
            <div class="wrapper-content__body">
                <div id="block_76">
                    @php
    $url = explode("/",url()->current());
    $all = '';
    $active = '';
    $completed = '';
    $canceled = '';
    if(isset($url[4])){
        if($url[4] == 'active'){
            $active = 'active';
        }
        if($url[4] == 'completed'){
            $completed = 'active';
        }
        if($url[4] == 'canceled'){
            $canceled = 'active';
        }
    }else{
        $all = 'active';
    }
@endphp
                    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
                        <!-- @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                            <div class="card mb-3 notification_block">
                                {!! $pageContent->page_content_top !!}
                            </div>
                        @endif -->
                        <div class="row">
                            <div class="col">
                                <div class="orders-history__margin-tab">
                                    <div class="component_status_tabs">
                                        <div class="">
                                            <ul class="nav nav-pills tab">
                                                <li class="nav-item">
                                                    <a class="nav-link {{$all}}" href="/dripfeeds">All</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{$active}}" href="/dripfeeds/active">Active</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{$completed}}" href="/dripfeeds/completed">Completed</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{$canceled}}" href="/dripfeeds/canceled">Canceled</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (count($data) != 0)
                            <div class="table-responsive mt-3">
                                <!--begin::Table-->
                                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_dripfeeds">
                                    <!--begin::Table head-->
                                    <thead>
                                        <!--begin::Table row-->
                                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                            <th style="min-width: 80px;">Order Id</th>
                                            <th>Charges</th>
                                            <th>Link</th>
                                            <th>Quantity</th>
                                            <th>Service</th>
                                            <th>Runs</th>
                                            <th>Interval</th>
                                            <th style="min-width: 100px;">Total Quantity</th>
                                            <th>Created</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-800 fw-semibold">
                                        @php
                                            $currency = current_currency();
                                            $currency_symbol = $currency->currency_symbol;
                                            $currency_value = $currency->currency_value;
                                        @endphp
                                        @foreach ($data as $item)
                                            @php
                                                $btn = '';
                                                if ($item->dripfeed_status == 'active') {
                                                    $btn =
                                                        '<div class="dropdown">
                                                <button class="btn btn-light dropdown-toggle" type="button" id="dropdownMenuButton" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                                Actions
                                                </button>
                                                <div class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                                                <a href="javascript:void(0);" class="dropdown-item update-dripfeed-status" data-id="' .
                                                        $item->primary_order_id .
                                                        '" data-status="dripfeed_canceled">Cancel</a>
                                                <a href="javascript:void(0);" class="dropdown-item update-dripfeed-status" data-id="' .
                                                        $item->primary_order_id .
                                                        '" data-status="dripfeed_completed">Complete</a>
                                                <a href="javascript:void(0);" class="dropdown-item update-dripfeed-status" data-id="' .
                                                        $item->primary_order_id .
                                                        '" data-status="dripfeed_canceledbalance">Cancel and refund</a>
                                                </div>
                                            </div>';

                                                    if (is_null($item->dripfeed_runs)) {
                                                        $item->dripfeed_runs = '';
                                                    }
                                                }
                                            @endphp
                                            <tr>
                                                <td>{{ $item->order_id }}</td>
                                                <td>{{ $item->dripfeed_totalcharges }}
                                                </td>
                                                <td>{{ $item->order_url }}</td>
                                                <td>{{ $item->order_quantity }}</td>
                                                <td style="min-width: 350px;">{{ $item->service_name }}</td>
                                                <td><?php echo '<a href="' . route('dripfeeds.dripfeedOrders', $item->order_id) . '">' . $item->dripfeed_delivery . '</a>/' . $item->dripfeed_runs; ?></td>
                                                <td>{{ $item->dripfeed_interval }}</td>
                                                <td>{{ $item->dripfeed_totalquantity }}</td>
                                                <td style="min-width: 100px;">{{ date('d.m.Y H:i:s', strtotime($item->order_create)) }}</td>
                                                <td>{{ Order::orderStatus($item->dripfeed_status) }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                    <!--end::Table body-->
                                </table>
                            </div>
                        @endif
                       
                        <!-- <div class="card mt-3 notification_block">
                            @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
                                {!! $pageContent->page_content_bottom !!}
                            @endif
                        </div> -->
                    </div>
                </div>
            </div>
        </div>
        <!--end::Content container-->
@endsection

@section('script')
    <script>
        // var table = $('#kt_table_dripfeeds').DataTable({
        //     "lengthMenu": [200, 500, 1000],
        //     ajax: {
        //         url: "{{ route('dripfeeds') }}",
        //         data: function(d) {
        //             d.filter_status = $('#filter_status option:selected').val()
        //         }
        //     },
        //     columns: [{
        //             data: 'order_id',
        //             name: 'order_id',
        //             orderable: true
        //         },
        //         {
        //             data: 'charges',
        //             name: 'charges',
        //             orderable: false
        //         },
        //         {
        //             data: 'order_url',
        //             name: 'order_url',
        //             orderable: false
        //         },
        //         {
        //             data: 'order_quantity',
        //             name: 'order_quantity',
        //             orderable: false
        //         },
        //         {
        //             data: 'service_name',
        //             name: 'service_name',
        //             orderable: false
        //         },
        //         {
        //             data: 'dripfeed_delivery',
        //             name: 'dripfeed_delivery',
        //             orderable: false
        //         },
        //         {
        //             data: 'dripfeed_interval',
        //             name: 'dripfeed_interval',
        //             orderable: false
        //         },
        //         {
        //             data: 'dripfeed_totalquantity',
        //             name: 'dripfeed_totalquantity',
        //             orderable: false
        //         },
        //         {
        //             data: 'order_create',
        //             name: 'order_create',
        //             orderable: false
        //         },
        //         {
        //             data: 'dripfeed_status',
        //             name: 'dripfeed_status',
        //             orderable: false
        //         },
        //         {
        //             data: 'action',
        //             name: 'action',
        //             orderable: false
        //         },
        //     ],
        //     order: [
        //         [0, 'desc']
        //     ]
        // });
        $(document).on('change', '#filter_status', function() {
            table.ajax.reload();
        })

        var currentRequest = null;
        $(document).on('click', '.update-dripfeed-status', function() {

            var order_id = $(this).attr('data-id');
            var status = $(this).attr('data-status');
            var statusText = '';
            if (status == 'dripfeeds_pause') {
                statusText = 'Stop dripfeed';
            }
            if (status == 'dripfeeds_complete') {
                statusText = 'Complete dripfeed';
            }
            if (status == 'dripfeeds_active') {
                statusText = 'Activate dripfeed';
            }
            if (status == 'dripfeeds_canceled') {
                statusText = 'Cancel dripfeed';
            }

            swal({
                title: 'Are you sure?',
                text: "You want to continue?",
                type: "warning",
                showCancelButton: true,
                confirmButtonColor: "#DD6B55",
                confirmButtonText: "Yes",
                cancelButtonText: "Cancel",
                closeOnConfirm: true,
                closeOnCancel: true
            }, function(isConfirm) {
                if (isConfirm) {
                    $.LoadingOverlay("show");
                    var formData = new FormData();
                    formData.append('id', order_id);
                    formData.append('status', status);

                    currentRequest = jQuery.ajax({
                        type: 'POST',
                        data: formData,
                        url: "{{ route('dripfeeds.change_dripfeed_status.front') }}",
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

                            $('#alertMessages').addClass('alert alert-success');
                            $('#alertMessages').text(data.message);
                            // swal({
                            //     'title': data.message,
                            //     'type': 'success'
                            // });
                            table.ajax.reload();
                        },
                        error: function(e) {
                            // Error
                            $.LoadingOverlay("hide");
                            return false;
                        }
                    });
                }
                $.LoadingOverlay("hide");
            });
        })
    </script>
@endsection
