@extends('bootstrap.layouts.app')
<style>
    th td:nth-child(7) {
        width: 200px;
    }
    tr td:nth-child(7) {
        background-color: #000;
    }
    tr td:nth-child(8) {
        text-transform: capitalize;
    }
    th:nth-child(5), th:nth-child(10) {
        width: 100px;
    }
    .table tbody tr td{
        line-height: 14px;
    }
    .tooltip {
        position: relative;
        display: inline-block;
        border-bottom: 1px dotted black;
    }
    .tooltip .tooltiptext {
        visibility: hidden;
        width: 120px;
        background-color: black;
        color: #fff;
        text-align: center;
        border-radius: 6px;
        padding: 5px 0;

        /* Position the tooltip */
        position: absolute;
        z-index: 1;
    }
    .tooltip:hover .tooltiptext {
        visibility: visible;
    }
    a#dropdown-category-filter-74 {
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
    }
</style>
@section('content')
    <?php
        use Carbon\Carbon;
        use App\Models\Refill;
    ?>

    <div class="wrapper-content">
        <div class="wrapper-content__header">
        </div>
        <div class="wrapper-content__body">
            <div id="block_76">
            @php
                $url = explode("/",url()->current());
                $all = '';
                $cronpending = '';
                $pending = '';
                $processing = '';
                $inprogress = '';
                $completed = '';
                $partial = '';
                $canceled = '';
                $fail = '';
                $api = '';
                if(isset($url[4])){
                    if($url[4] == 'cronpending'){
                        $cronpending = 'active';
                    }
                    if($url[4] == 'pending'){
                        $pending = 'active';
                    }
                    if($url[4] == 'processing'){
                        $processing = 'active';
                    }
                    if($url[4] == 'inprogress'){
                        $inprogress = 'active';
                    }
                    if($url[4] == 'completed'){
                        $completed = 'active';
                    }
                    if($url[4] == 'partial'){
                        $partial = 'active';
                    }
                    if($url[4] == 'canceled'){
                        $canceled = 'active';
                    }
                    if($url[4] == 'fail'){
                        $fail = 'active';
                    }
                    if($url[4] == 'api'){
                        $api = 'active';
                    }
                }else{
                    $all = 'active';
                }
            @endphp
            <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
                @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                    <div class="card mb-3 notification_block">
                        {!! $pageContent->page_content_top !!}
                    </div>
                @endif
                <div class="row">
                    <div class="col-12">
                        <div class="services-filters component_filter_form_group component_filter_card mb-3">
                            <div class="card">
                                <div class="row">
                                    <div class="col">
                                        <div class="input-group">
                                            <input type="text" class="form-control" placeholder="Search" data-search-service="#service-table-74" id="searchService">
                                            <span class="input-group-append component_button_search">
                                                <button class="btn btn-big-primary" type="button"
                                                    data-filter-serch-btn="true">
                                                    <i class="fas fa-search"></i>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col">
                        <div class="orders-history__margin-tab">
                            <div class="component_status_tabs">
                                <div class="">
                                    <ul class="nav nav-pills tab">
                                        <li class="nav-item">
                                            <a class="nav-link {{$all}}" href="/orders">All</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a class="nav-link {{$cronpending}}" href="/orders/cronpending">Cron Pending</a>
                                        </li> --}}
                                        <li class="nav-item">
                                            <a class="nav-link {{$pending}}" href="/orders/pending">Pending</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{$processing}}" href="/orders/processing">Processing</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{$inprogress}}" href="/orders/inprogress">In progress</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{$completed}}" href="/orders/completed">Completed</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{$partial}}" href="/orders/partial">Partial</a>
                                        </li>
                                        <li class="nav-item">
                                            <a class="nav-link {{$canceled}}" href="/orders/canceled">Canceled</a>
                                        </li>
                                        {{-- <li class="nav-item">
                                            <a class="nav-link {{$fail}}" href="/orders/fail">Fail</a>
                                        </li> --}}
                                        {{-- <li class="nav-item">
                                            <a class="nav-link {{$api}}" href="/orders/api">Api</a>
                                        </li> --}}
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                @if (Session::has('success'))
                    @if (Session::get('success'))
                        <div class="alert alert-success">
                            {{ Session::get('success') }}
                        </div>
                    @endif
                @endif
                @if (Session::has('error'))
                    @if (Session::get('error'))
                        <div class="alert alert-danger">
                            {{ Session::get('error') }}
                        </div>
                    @endif
                @endif
                <div class="table-responsive mt-3">
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_orders">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>ID</th>
                                <th>Date</th>
                                <th>Link</th>
                                <th>Charge</th>
                                <th>Start Count</th>
                                <th>Quantity</th>
                                <th style="width: 350px;">Service</th>
                                <th>Status</th>
                                <th>Remains</th>
                                <th>Live Count</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-800 fw-semibold" id="orderData">
                            @if (isset($data))
                                @foreach ($data as $item)
                                @php
                                    $html = '';
                                    $error = '';
                                    $remainingHours = 0;
                                    $remainingMinutes = 0;
                                    $order_extra = null;
                                        if ($item->service_refill == 1) {
                                            if ($item->order_status == 'completed' || $item->order_status == 'partial' || $item->order_status == 'refill pending') {
                                                $refill_24h = true;
                                                $refill_count = 0;

                                                $to = Carbon::createFromFormat(
                                                    'Y-m-d H:s:i',
                                                    date('Y-m-d H:i:s'),
                                                );

                                                $from = Carbon::createFromFormat(
                                                    'Y-m-d H:s:i',
                                                    $item->order_create,
                                                );

                                                $diff_in_hours = $to->diffInHours($from);

                                                if ($diff_in_hours >= 24) {
                                                    $refill_24h = true;
                                                    $refill_count = 0;

                                                    $refill_count = Refill::where(
                                                        'refill_order_id',
                                                        $item->order_id,
                                                    )
                                                        ->where('website_id', WEBSITE_ID)
                                                        ->whereIn('refill_status', [
                                                            'pending',
                                                            'awaiting',
                                                            'in progress',
                                                        ])
                                                        ->get()
                                                        ->count();
                                                } else {
                                                    $refill_count = 0;
                                                    $refill_24h = false;
                                                }
                                                
                                                if ($refill_24h == true) {
                                                    if ($refill_count == 0) {
                                                        $error .= 'true all';
                                                        $html =
                                                            '<form method="POST" action="' .
                                                            route('orders.refillBtn') .
                                                            '"><input name="order_id" type="hidden" value="' .
                                                            $item->order_id .
                                                            '"><input name="type" type="hidden" value="refill"><button class="btn btn-success btn-sm" type="submit">Refill</button></form>';
                                                    } else {
                                                        $error = 'refill false';

                                                        $refill_last_order = App\Models\Refill::where('refill_order_id', $item->order_id)->where('refill_status', '!=', 'completed')->first();

                                                        if($refill_last_order){
                                                            $lastUpdated = \Carbon\Carbon::parse($refill_last_order->refill_created);
                                                            $now = \Carbon\Carbon::now();
                                                            $endTime = $lastUpdated->copy()->addHours(24);
                                                            $remaining = $now->diff($endTime);

                                                            $remainingHours = $remaining->h;
                                                            $remainingMinutes = $remaining->i;

                                                            $isPast = $now->greaterThan($endTime);

                                                            if($remainingHours != 0 || $remainingMinutes != 0){
                                                                if (\Carbon\Carbon::parse($refill_last_order->refill_created)->diffInHours(now()) < 24) {
                                                                    $html = '<button title="' . $error . '" class="btn btn-success btn-sm tooltip" disabled style="position: relative;">Refill <span class="tooltiptext" style="position: absolute;bottom: 0%;right: 100%;margin-right: 10px;">Refill will be avaiable in '.$remainingHours.' hours '.$remainingMinutes.' minutes</span></button>';
                                                                }else{
                                                                    $html = '<button title="' . $error . '" class="btn btn-success btn-sm tooltip" disabled style="position: relative;">Refill <span class="tooltiptext" style="position: absolute;bottom: 0%;right: 100%;margin-right: 10px;">Old order is already pending</span></button>';
                                                                }
                                                            }else{
                                                                $html = '';
                                                            }
                                                        }else{
                                                            $html = '';
                                                        }

                                                    }
                                                } else {
                                                    $error = 'time false';
                                                    $html = '';
                                                }
                                            } else {
                                                $error = 'status false';
                                                $html = '';
                                            }
                                        }

                                        $cancel = '';
                                        if ($item->service_cancel == 1) {
                                            if ($item->order_status == 'pending' || $item->order_status == 'processing' || $item->order_status == 'inprogress') {
                                                $order_extras = isset($item->order_extras) && $item->order_extras != null && $item->order_extras != "" ? json_decode($item->order_extras) : null;
                                                if(isset($order_extras->cancelled) && $order_extras->cancelled == 1 && ($item->order_status == 'pending' || $item->order_status == 'processing' || $item->order_status == 'inprogress')){
                                                    $cancel = '<b>Cancel requested</b>';
                                                }else{
                                                    $cancel =
                                                        '<form method="POST" action="' .
                                                        route('orders.cancelBtn') .
                                                        '"><input name="order_id" type="hidden" value="' .
                                                        $item->order_id .
                                                        '"><input name="type" type="hidden" value="cancel"><button class="btn btn-info btn-sm" type="submit">Cancel</button></form>';
                                                }
                                            } elseif ($item->order_status == 'canceled') {
                                                $cancel = '';
                                            } else {
                                                $cancel = '';
                                            }
                                        } else {
                                            $cancel = '';
                                        }
                                    @endphp
                                    <tr>
                                        <td>{{ $item['order_id'] }}</td>
                                        <td style="min-width: 100px">{{ $item['order_create'] }}</td>
                                        <td><a href="javascript:void(0)" class="link">{{ $item['order_url'] }} </a></td>
                                        <td>{{ $item->order_charge }}
                                        </td>
                                        <td>{{ $item['order_start'] }}</td>
                                        <td>{{ $item['order_quantity'] }}</td>
                                        <td style="white-space: normal; word-break: break-word; min-width: 310px; max-width: 650px;">{{ $item['service_name'] }}</td>
                                        <td>{{ $item['order_status'] }}</td>
                                        <td>{{ $item['order_remains'] }}</td>
                                        <td><span id="count_{{ $item['order_id'] }}"></span>
                                            <a href="javascript:void(0);" data-id="{{ $item['order_id'] }}" data-name="{{ $item['service_name'] }}" data-url="{{ $item['order_url'] }}" class="sync_count">
                                                <span id="sync_icon_{{ $item['order_id'] }}" data-toggle="tooltip" title="Sync" class="fas fa-sync-alt animate__animated animate__bounceIn"></span>
                                            </a>
                                        </td>
                                        <td style="min-width: 130px;"><?php echo isset($html) && $html != "" ? $html : ''; ?><?php echo isset($cancel) && $cancel != "" ? $cancel : ''; ?></td>
                                    </tr>
                                @endforeach
                            @endif
                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
                    <div class="card mt-3 notification_block">
                        {!! $pageContent->page_content_bottom !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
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
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="{{ asset('assets/admin/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts.bundle.js') }}"></script>

    <script src="{{ asset('assets/admin/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/map.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>

    <script src="{{ asset('assets/admin/js/widgets.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/widgets.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/apps/chat/chat.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/create-app.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/new-target.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/users-search.js') }}"></script>
    <script src="{{ asset('assets/js/sweetalert.min.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js">
    </script>
    <script>
        $.LoadingOverlaySetup({
            size: '30',
            maxSize: '30',
            minSize: '30'
        });
    </script>
    <script>
        var currencyValue = '{{ $currency_detail->currency_value }}';
        function getConvertedCharge(orderCharge) {
            return (parseFloat(orderCharge) * currencyValue).toFixed(2);
        }

        function getDiffHours(orderCreateTime) {
            let now = new Date();
            let created = new Date(orderCreateTime);
            let diffMs = now - created; // milliseconds
            let diffHours = diffMs / (1000 * 60 * 60);
            return Math.floor(diffHours);
        }

        $('#searchService').on('keyup', function() {
                var search_query = $(this).val();
                $.ajax({
                    url: "{{url('/')}}/orders",
                    data:{"search_query":search_query},
                    success: function(response) {
                        $("#orderData").html('');
                        let html = '';

                        console.log("====>>>>",response.data)
                        $.each(response.data, function(index, item) {
                            let refillButton = '';
                            let cancelButton = '';
                            var currencySymbol = '{{ $currency_detail->currency_symbol }}';

                            if (item.service_refill == 1) {
                                if (['completed', 'partial', 'refill pending'].includes(item.order_status)) {
                                    let diffHours = getDiffHours(item.order_create);

                                    if (diffHours >= 24) {
                                        if (item.refill_pending_count == 0) { // assume you return `refill_pending_count` from API
                                            refillButton = `
                                                <form method="POST" action="{{ route('orders.refillBtn') }}">
                                                    <input name="order_id" type="hidden" value="${item.order_id}">
                                                    <input name="type" type="hidden" value="refill">
                                                    <button class="btn btn-success btn-sm" type="submit">Refill</button>
                                                </form>
                                            `;
                                        } else {
                                            refillButton = `
                                                <button class="btn btn-success btn-sm" disabled title="Refill already pending">
                                                    Refill
                                                </button>
                                            `;
                                        }
                                    }
                                }
                            }

                            if (item.service_cancel == 1) {
                                if (['pending', 'processing', 'inprogress'].includes(item.order_status)) {
                                    if (item.order_extras && item.order_extras.cancelled == 1) {
                                        cancelButton = '<b>Cancel requested</b>';
                                    } else {
                                        cancelButton = `
                                            <form method="POST" action="{{ route('orders.cancelBtn') }}">
                                                <input name="order_id" type="hidden" value="${item.order_id}">
                                                <input name="type" type="hidden" value="cancel">
                                                <button class="btn btn-info btn-sm" type="submit">Cancel</button>
                                            </form>
                                        `;
                                    }
                                }
                            }

                            html += `
                                <tr>
                                    <td>${item.order_id}</td>
                                    <td style="min-width: 100px">${item.order_create}</td>
                                    <td><a href="javascript:void(0)" class="link">${item.order_url}</a></td>
                                    <td>${item.order_charge}</td>
                                    <td>${item.order_start}</td>
                                    <td>${item.order_quantity}</td>
                                    <td style="white-space: normal; word-break: break-word; min-width: 310px; max-width: 650px;">${item.service_name}</td>
                                    <td>${item.order_status}</td>
                                    <td>${item.order_remains}</td>
                                    <td>
                                        <span id="count_${item.order_id}"></span>
                                        <a href="javascript:void(0);" data-id="${item.order_id}" data-name="${item.service_name}" data-url="${item.order_url}" class="sync_count">
                                            <span id="sync_icon_${item.order_id}" class="fas fa-sync-alt animate__animated animate__bounceIn"></span>
                                        </a>
                                    </td>
                                    <td style="min-width: 130px;">
                                        ${refillButton} ${cancelButton}
                                    </td>
                                </tr>
                            `;
                        });

                        $("#orderData").empty();
                        $("#orderData").html(html);
                    }
                });
        })

        // function searchData(){
        //     var search_query = $('#searchService').val();
        //     $.ajax({
        //         url: "{{url('/')}}/orders",
        //         data:{"search_query":search_query},
        //         success: function(response) {
        //             $("#orderData").html('');
        //             let html = '';

        //             console.log("====>>>>",response.data)
        //             $.each(response.data, function(index, item) {
        //                 let refillButton = '';
        //                 let cancelButton = '';
        //                 var currencySymbol = '{{ $currency_detail->currency_symbol }}';

        //                 if (item.service_refill == 1) {
        //                     if (['completed', 'partial', 'refill pending'].includes(item.order_status)) {
        //                         let diffHours = getDiffHours(item.order_create);

        //                         if (diffHours >= 24) {
        //                             if (item.refill_pending_count == 0) { // assume you return `refill_pending_count` from API
        //                                 refillButton = `
        //                                     <form method="POST" action="{{ route('orders.refillBtn') }}">
        //                                         <input name="order_id" type="hidden" value="${item.order_id}">
        //                                         <input name="type" type="hidden" value="refill">
        //                                         <button class="btn btn-success btn-sm" type="submit">Refill</button>
        //                                     </form>
        //                                 `;
        //                             } else {
        //                                 refillButton = `
        //                                     <button class="btn btn-success btn-sm" disabled title="Refill already pending">
        //                                         Refill
        //                                     </button>
        //                                 `;
        //                             }
        //                         }
        //                     }
        //                 }

        //                 if (item.service_cancel == 1) {
        //                     if (['pending', 'processing', 'inprogress'].includes(item.order_status)) {
        //                         if (item.order_extras && item.order_extras.cancelled == 1) {
        //                             cancelButton = '<b>Cancel requested</b>';
        //                         } else {
        //                             cancelButton = `
        //                                 <form method="POST" action="{{ route('orders.cancelBtn') }}">
        //                                     <input name="order_id" type="hidden" value="${item.order_id}">
        //                                     <input name="type" type="hidden" value="cancel">
        //                                     <button class="btn btn-info btn-sm" type="submit">Cancel</button>
        //                                 </form>
        //                             `;
        //                         }
        //                     }
        //                 }

        //                 html += `
        //                     <tr>
        //                         <td>${item.order_id}</td>
        //                         <td style="min-width: 100px">${item.order_create}</td>
        //                         <td><a href="javascript:void(0)" class="link">${item.order_url}</a></td>
        //                         <td>${item.order_charge}</td>
        //                         <td>${item.order_start}</td>
        //                         <td>${item.order_quantity}</td>
        //                         <td style="white-space: normal; word-break: break-word; min-width: 310px; max-width: 650px;">${item.service_name}</td>
        //                         <td>${item.order_status}</td>
        //                         <td>${item.order_remains}</td>
        //                         <td>
        //                             <span id="count_${item.order_id}"></span>
        //                             <a href="javascript:void(0);" data-id="${item.order_id}" data-name="${item.service_name}" data-url="${item.order_url}" class="sync_count">
        //                                 <span id="sync_icon_${item.order_id}" class="fas fa-sync-alt animate__animated animate__bounceIn"></span>
        //                             </a>
        //                         </td>
        //                         <td style="min-width: 130px;">
        //                             ${refillButton} ${cancelButton}
        //                         </td>
        //                     </tr>
        //                 `;
        //             });

        //             $("#orderData").html(html);
        //         }
        //     });
        // }
        var currentRequest = null;
       
        $(document).on('click', '.sync_count', function() {
            var id = $(this).data("id");
            console.log(id);
            var name = $(this).data("name");
            var url = $(this).data("url");
            get_social_details(url, name, id);
        });

        function get_social_details(url, name, id) {
            var order_url = url;
            var cat = "";
            var service_name = name;
            var type = "";
            if (service_name.includes("Instagram") || service_name.includes("instagram")) {
                if (service_name.includes("followers") || service_name.includes("Followers") || service_name.includes(
                        "follower") || service_name.includes("Follower")) {
                    type = 2;
                } else if (service_name.includes("likes") || service_name.includes("like") || service_name.includes(
                        "view") || service_name.includes("views") || service_name.includes("Likes") || service_name
                    .includes(
                        "Like") || service_name.includes("View") || service_name.includes("Views")) {
                    type = 1;
                }
            } else if (service_name.includes("Youtube") || service_name.includes("youtube")) {
                if (service_name.includes("subscribers") || service_name.includes("subscriber") || service_name.includes(
                        "Subscribers") || service_name.includes("subscribe") || service_name.includes("Subscribe")) {
                    type = 5;
                } else if (service_name.includes("views") || service_name.includes("view") || service_name.includes(
                        "View") || service_name.includes("Views")) {
                    type = 9;
                } else if (service_name.includes("likes") || service_name.includes("like") || service_name.includes(
                        "Like") || service_name.includes("Likes")) {
                    type = 6;
                }
            } else if (service_name.includes("Twitter") || service_name.includes("twitter")) {
                if (service_name.includes("status") || service_name.includes("Status") || service_name.includes("story") ||
                    service_name.includes("Story")) {
                    type = 4;
                } else {
                    type = 3;
                }
            } else if (service_name.includes("Telegram") || service_name.includes("telegram")) {
                type = 7;
            } else {
                type = 8;
            }
            console.log(type);
            var allow_social_query = false;
            switch (type) {
                case 1:
                    if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -1) && (
                            order_url.indexOf("/p/") !== -1 || order_url.indexOf("/tv/") !== -1 || order_url.indexOf(
                                "/reel/") !== -1)) {
                        cat = 18;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 2:
                    if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -1) && order_url
                        .indexOf("/p/") === -1 && order_url.indexOf("/tv/") === -1 && order_url.indexOf("/reel/") === -1) {
                        cat = 19;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 3:
                    if (order_url.indexOf("twitter.com/") !== -1 && order_url.indexOf("/status/") === -1) {
                        cat = 5;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 4:
                    if (order_url.indexOf("twitter.com/") !== -1 && order_url.indexOf("/status/") !== -1) {
                        cat = 13;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 5:
                    if ((order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 || order_url
                            .indexOf("m.youtube.com/") !== -1) && (order_url.indexOf("/channel/") !== -1 || order_url
                            .indexOf("/user/") !== -1 || order_url.indexOf("/c/") !== -1)) {
                        cat = 4;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 6:
                    if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 || order_url
                        .indexOf("m.youtube.com/") !== -1) {
                        cat = 23;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 7:
                    if (order_url.indexOf("t.me/") !== -1 || order_url.indexOf("@") !== -1 || order_url.indexOf(
                            "telegram.me") !== -1 || order_url.indexOf("telegram.org") !== -1) {
                        cat = 43;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break;
                case 8:
                    if (order_url.indexOf("ipweb.ru") === -1 || order_url.indexOf("ipweb.ru") === -1) {
                        cat = 32;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break
                case 9:
                    if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 || order_url
                        .indexOf("m.youtube.com/") !== -1) {
                        cat = 24;
                        allow_social_query = true
                    } else {
                        allow_social_query = false
                    }
                    break
            }

            if (allow_social_query) {
                $("#sync_icon_" + id).addClass("fa-spin");
                var base = "https://panel.aularental.com";
                var settings = {
                    "url": '{{ route('orders.getInstaFeed') }}',
                    "data": {
                        "_token": "{{ csrf_token() }}",
                        'order_url': url,
                        "cate": cat
                    },
                    "method": "POST",
                    "timeout": 0,
                };

                $.ajax(settings).done(function(response) {
                    $("#sync_icon_" + id).removeClass("fa-spin");
                    json_resp = JSON.parse(response);
                    if (json_resp['error'] == "") {
                        $("#count_" + id).html(json_resp['order_initial_social_counter']);
                    }
                });
            }
        }

        $('#refill-orders-btn').click(function() {
            $.LoadingOverlay("show");
            currentRequest = jQuery.ajax({
                type: 'GET',
                url: "{{ route('orders.refillAllOrders') }}",
                dataType: 'JSON',
                beforeSend: function() {
                    if (currentRequest != null) {
                        currentRequest.abort();
                    }
                },
                success: function(data) {
                    $.LoadingOverlay("hide");
                    if (data.errors) {
                        var errors = data.errors;
                        $.each(errors, function(i, val) {
                            $('.broadcast_message_errors').append(
                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                val[0] + '</div>');
                        })
                    } else if (data.status == 0) {
                        $('.broadcast_message_errors').html(
                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                            data.message + '</div>');
                    } else {
                        $('.broadcast_message_success').html(
                            '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                            data.message + '</div>');
                        $('#broadcastMessageForm')[0].reset();
                        setTimeout(function() {
                            $('#kt_modal_broadcast_message').modal('hide')
                        }, 3000)
                    }

                    $.LoadingOverlay("hide");
                    $('.modal').animate({
                        scrollTop: 0
                    }, 1000);
                    setTimeout(() => {
                        $('.broadcast_message_errors').html('');
                        $('.broadcast_message_success').html('');
                    }, 3000);

                },
                error: function(e) {
                    // Error
                    $.LoadingOverlay("hide");
                    return false;
                }
            });
            return false;
        });

        document.addEventListener("DOMContentLoaded", function () {
            var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'));
            tooltipTriggerList.map(function (tooltipTriggerEl) {
                return new bootstrap.Tooltip(tooltipTriggerEl);
            });
        });

        // $(document).ready(function() {
        //     var table = $('#kt_table_orders').DataTable({
        //         processing: true,
        //         serverSide: true,
        //         ajax: {
        //             url: '{{ route("orders.getUsersOrders") }}',
        //             type: 'POST'
        //         },
        //         headers: {
        //             'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
        //         },
        //         columns: [
        //             { data: 'order_id', name: 'order_id' },
        //             { data: 'order_create', name: 'order_create' },
        //             { 
        //                 data: 'order_url', 
        //                 name: 'order_url',
        //                 render: function(data, type, row) {
        //                     return `<a href="javascript:void(0)" class="link">${data}</a>`;
        //                 }
        //             },
        //             { 
        //                 data: 'order_charge', 
        //                 name: 'order_charge',
        //                 render: function(data, type, row) {
        //                     return '{{ $currency_detail->currency_symbol ?? "$" }}' + ' ' + data; // Handle currency
        //                 }
        //             },
        //             { data: 'order_start', name: 'order_start' },
        //             { data: 'order_quantity', name: 'order_quantity' },
        //             { 
        //                 data: 'service_name', 
        //                 name: 'service_name',
        //                 render: function(data, type, row) {
        //                     return `<div style="white-space: normal; word-break: break-word; min-width: 310px; max-width: 650px;">${data}</div>`;
        //                 }
        //             },
        //             { data: 'order_status', name: 'order_status' },
        //             { data: 'order_remains', name: 'order_remains' },
        //             { 
        //                 data: 'order_id',
        //                 name: 'live_count',
        //                 render: function(data, type, row) {
        //                     return `<span id="count_${data}"></span>
        //                             <a href="javascript:void(0);" data-id="${data}" data-name="${row.service_name}" data-url="${row.order_url}" class="sync_count">
        //                                 <span id="sync_icon_${data}" class="fas fa-sync-alt animate__animated animate__bounceIn"></span>
        //                             </a>`;
        //                 }
        //             },
        //             { 
        //                 data: 'action_buttons', 
        //                 name: 'action_buttons',
        //                 orderable: false,
        //                 searchable: false
        //             }
        //         ]
        //     });
        // });

    </script>
@endsection
