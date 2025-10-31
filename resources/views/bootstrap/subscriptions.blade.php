@extends('bootstrap.layouts.app')

@section('content')
    <!--begin::Content container-->
    <div class="wrapper-content">
        <div class="wrapper-content__header">
        </div>
        <div class="wrapper-content__body">
            <div id="block_76">
                @php
                    $url = explode('/', url()->current());
                    $all = '';
                    $active = '';
                    $paused = '';
                    $expired = '';
                    $canceled = '';
                    $completed = '';
                    if (isset($url[4])) {
                        if ($url[4] == 'active') {
                            $active = 'active';
                        }
                        if ($url[4] == 'paused') {
                            $paused = 'active';
                        }
                        if ($url[4] == 'expired') {
                            $expired = 'active';
                        }
                        if ($url[4] == 'canceled') {
                            $canceled = 'active';
                        }
                        if ($url[4] == 'completed') {
                            $completed = 'active';
                        }
                    } else {
                        $all = 'active';
                    }
                @endphp
                <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
                        <!-- <div class="card mb-3 notification_block">
                            @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                                {!! $pageContent->page_content_top !!}
                            @endif
                        </div> -->
                        <div class="row">
                            <div class="col">
                                <div class="orders-history__margin-tab">
                                    <div class="component_status_tabs">
                                        <div class="">
                                            <ul class="nav nav-pills tab">
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $all }}" href="{{url('/subscriptions')}}">All</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $active }}"
                                                        href="{{url('/subscriptions/active')}}">Active</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $paused }}"
                                                        href="{{url('/subscriptions/paused')}}">Paused</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $expired }}"
                                                        href="{{url('/subscriptions/expired')}}">Expired</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $canceled }}"
                                                        href="{{url('/subscriptions/canceled')}}">Canceled</a>
                                                </li>
                                                <li class="nav-item">
                                                    <a class="nav-link {{ $completed }}"
                                                        href="{{url('/subscriptions/completed')}}">Completed</a>
                                                </li>
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @if (count($data) != 0)
                            <div class="table-responsive">
                                <table class="table align-middle table-row-dashed fs-6 gy-5 mt-3" id="kt_table_orders">
                                    <thead>
                                        <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                            <th>ID</th>
                                            <th>URL</th>
                                            <th>Quantity</th>
                                            <th>Post</th>
                                            <th>Delay</th>
                                            <th>Service Name</th>
                                            <th>Status</th>
                                            <th>Created Date</th>
                                            <th>Updated Date</th>
                                            <th>Expiry Date</th>
                                        </tr>
                                    </thead>
                                    <tbody class="text-gray-800 fw-semibold">
                                        @foreach ($data as $item)
                                            <tr>
                                                <td>{{ $item->order_id }}</td>
                                                <td><a href="javascript:void(0)" class="link">{{ $item->order_url }}</a></td>
                                                <td>{{ $item->subscriptions_min . '-' . $item->subscriptions_max }}</td>
                                                <td><?php echo "<a href='#'>" . $item->subscriptions_delivery . '</a>/' . $item->subscriptions_posts; ?></td>
                                                <td>{{ round($item->subscriptions_delay / 60, 4) }}</td>
                                                <td style="min-width: 150px;">{{ $item->service_name }}</td>
                                                <td>{{ $item->subscriptions_status }}</td>
                                                <td>{{ date('d.m.Y H:i:s', strtotime($item->order_create)) }}</td>
                                                <td>{{ date('d.m.Y H:i:s', strtotime($item->last_check)) }}</td>
                                                <td>{{ date('d.m.Y', strtotime($item->subscriptions_expiry)) }}</td>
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
    <!-- Modal -->
    <div class="modal fade" id="descriptionBox" tabindex="-1" role="dialog" aria-labelledby="descriptionBox"
        aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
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
        // var table = $('#kt_table_orders').DataTable({
        //     "lengthMenu": [200, 500, 1000],
        //     ajax: {
        //         url: "{{ route('subscriptions') }}",
        //         data: function(d) {
        //             d.filter_status = $('#filter_status option:selected').val()
        //         }
        //     },
        //     columns: [{
        //             data: 'ID',
        //             name: 'ID',
        //             orderable: true
        //         },
        //         {
        //             data: 'url',
        //             name: 'url',
        //             orderable: true
        //         },
        //         {
        //             data: 'quantity',
        //             name: 'quantity',
        //             orderable: true
        //         },
        //         {
        //             data: 'post',
        //             name: 'post',
        //             orderable: true
        //         },
        //         {
        //             data: 'delay',
        //             name: 'delay',
        //             orderable: true
        //         },
        //         {
        //             data: 'service_name',
        //             name: 'service_name',
        //             orderable: true
        //         },
        //         {
        //             data: 'status',
        //             name: 'status',
        //             orderable: true
        //         },
        //         {
        //             data: 'created_date',
        //             name: 'created_date',
        //             orderable: true
        //         },
        //         {
        //             data: 'updated_date',
        //             name: 'updated_date',
        //             orderable: true
        //         },
        //         {
        //             data: 'expiry_date',
        //             name: 'expiry_date',
        //             orderable: true
        //         },
        //     ],
        //     order: [
        //         [0, 'desc']
        //     ]
        // });
        var currentRequest = null;
        $(document).on('change', '#filter_status', function() {
            table.ajax.reload();
        });
    </script>
@endsection
