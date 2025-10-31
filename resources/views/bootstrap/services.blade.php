@extends('bootstrap.layouts.app')

@section('style')
    <style>
        .dragService {
            display: flex;
            align-items: center;
        }

        .dragService .handle:hover {
            cursor: move;
        }
        
        
    </style>
@endsection
<?php
use App\Models\ClientPrice;
use App\Models\SocialIcons;
?>
@section('content')
<style>
    a#dropdown-category-filter-74{
        height: 48px;
        border-radius: 8px;
        display: flex;
        align-items: center;
    }
    .card{
        border-radius: 8px;
    }
</style>
    <div class="wrapper-content">
        <div class="wrapper-content__header">
        </div>
        <div class="wrapper-content__body">
            <!-- Main variables *content* -->
            <div id="block_74">
                <div class="block-bg"></div>
                <div class="container-fluid">
                    @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                        <div class="card mb-3 notification_block">
                            {!! $pageContent->page_content_top !!}
                        </div>
                    @endif
                    <div class="services-list ">
                        <div class="row">
                            <div class="col-12">
                                <div class="services-filters component_filter_form_group component_filter_card mb-3">
                                    <div class="card">
                                        <div class="row">
                                            <div class="col-md-auto mb-3 mb-md-0">
                                                <div class="component_filter_button">
                                                    <div class="dropdown">
                                                        <a class="btn btn-big-primary w-sm-auto w-100 dropdown-toggle"
                                                            href="javascript:void(0)" role="button" id="dropdown-category-filter-74"
                                                            data-toggle="dropdown" aria-haspopup="true"
                                                            aria-expanded="false">
                                                            <span class="fal fa-filter"></span>
                                                            <span class="services-filter__active-category"
                                                                data-filter-active-category="true"></span>
                                                        </a>
                                                        <div class="dropdown-menu">
                                                            <a class="dropdown-item" href="#"
                                                                data-filter-category-id="All">All</a>
                                                            @foreach ($categoriesRows as $c)
                                                                <a data-id="{{ $c->category_id }}"
                                                                    class="dropdown-item d-flex align-items-center text-decoration-none"
                                                                    href="#"
                                                                    onclick="filterData({{ $c->category_id }})"
                                                                    id="changeCategory">
                                                                    <div>{{ $c->category_name }}</div>
                                                                </a>
                                                            @endforeach
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <div class="input-group">
                                                    <input type="text" class="form-control" placeholder="Search"
                                                        data-search-service="#service-table-74" id="searchService" onkeyup="searchData()">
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
                                <div class="services-list__table">
                                    <div class="table-bg component_table ">
                                        <div class="table-wr table-responsive editor__component-wrapper">
                                            <table class="table user-service-sortable" id="kt_table_orders">
                                                <thead>
                                                    <tr>
                                                        <th>ID</th>
                                                        <th>Service Name</th>
                                                        <th>Price</th>
                                                        <th>Min</th>
                                                        <th>Max</th>
                                                        <th>Average Time</th>
                                                        <th>Description</th>
                                                    </tr>
                                                </thead>
                                                <tbody id="serviceData">
                                                    @foreach ($categoriesRows as $c)
                                                        @php
                                                        $iconUrl = $c->category_icon == -1 ? $c->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $c->category_icon)->pluck('icon_code')->first() . '.svg';
                                                        @endphp
                                                        <tr
                                                            style="font-weight: 700;color: null !important;    background: null !important;    padding-top: 12px !important;    padding-left: 12px !important;    padding-right: 24px !important;    padding-bottom: 12px !important;">
                                                            <td colspan="7"><img src="{{ $iconUrl }}" alt="" class="pe-2" /> <span style="font-weight:bold"> {{ $c->category_name}}</span>
                                                            </td>
                                                        </tr>
                                                        @foreach ($services as $service)
                                                            @php
                                                                $clientId = Auth::user()->client_id ?? null;
                                                                $clientPrice = ClientPrice::where(
                                                                    'service_id',
                                                                    $service['service_id'],
                                                                );
                                                                if ($clientId) {
                                                                    $clientPrice->where('client_id', $clientId);
                                                                }
                                                                $current_curr = current_currency();
                                                                $custom_rates = $clientPrice->first();
                                                                if (!empty($custom_rates) && Auth::user()) {
                                                                    $price = change_currency_user($custom_rates->service_price);
                                                                } else {
                                                                    $price = $service['service_price'];
                                                                }
                                                                $average_time = '';
                                                                if ($service['average_time'] != '') {
                                                                    $average_time = explode(
                                                                        ' ',
                                                                        $service['average_time'],
                                                                    );
                                                                    $time = '';
                                                                    if ($average_time[0] != '00') {
                                                                        $time =
                                                                            $average_time[0] . ' ' . $average_time[1];
                                                                    }
                                                                    if ($average_time[3] != '00') {
                                                                        $time .=
                                                                            ' ' .
                                                                            $average_time[2] .
                                                                            ' ' .
                                                                            $average_time[3];
                                                                    }
                                                                    $average_time = $time;
                                                                } else {
                                                                    $average_time = 'Not available';
                                                                }

                                                                $description =
                                                                    '<a href="javascript:void(0);" data-id=' .
                                                                    $service['service_id'] .
                                                                    ' data-description="' .
                                                                    $service['service_description'] .
                                                                    '" class="show_description"><span class="fa fa-eye"></span></a>';

                                                            @endphp

                                                            @if ($c->category_id == $service['category_id'])
                                                                <tr>
                                                                    <td>{{ $service['service_id'] }}</td>
                                                                    <td>{{ $service['service_name'] }}</td>
                                                                    <td>{{ $price }}</td>
                                                                    <td>{{ $service['service_min'] }}</td>
                                                                    <td>{{ $service['service_max'] }}</td>
                                                                    <td>{{ $average_time }}</td>
                                                                    <td><?php echo $description; ?></td>
                                                                </tr>
                                                            @endif
                                                        @endforeach
                                                    @endforeach
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="modal fade " tabindex="-1" role="dialog" id="service-description-74">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-body">
                                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                        <i class="fas fa-times"></i>
                                    </button>
                                    <div class="service-description-content"></div>
                                    <button class="btn btn-block btn-big-primary" id="createQuickOrder"
                                        style="margin-top: 24px;">
                                        Create order
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                    @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
                        <div class="card mt-3 notification_block">
                            {!! $pageContent->page_content_bottom !!}
                        </div>
                    @endif
                </div>
            </div>
        </div>
        <div class="wrapper-content__footer">
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="descriptionBox" tabindex="-1" role="dialog" aria-labelledby="descriptionBox"
        aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-body">
                    <pre class="description-content"></pre>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-big-primary" data-dismiss="modal">Cancel</button>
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
        function searchData(){
        var search_query = $('#searchService').val();
            $.ajax({
                url: "{{url('/')}}/services",
                data:{"search_query":search_query},
                success: function(result) {
                    $("#serviceData").html('');
                    var html = '';
                    html += '<tr><td colspan="7"><b>'+result.data[0].category_name+'</b></tr>';
                    $.each(result.data, function(k, v) {
                        html += '<tr><td>'+v.service_id+'</td><td>'+v.service_name+'</td><td>'+v.service_price+'</td><td>'+v.min+'</td><td>'+v.max+'</td><td>'+v.average+'</td><td>'+v.Description+'</td></tr>';
                    });
                    $("#serviceData").html(html);
                }
            });
        }
        function filterData(id) {
            $.ajax({
                url: "{{url('/')}}/services",
                data:{"filter_status":id},
                success: function(result) {
                    $("#serviceData").html('');
                    // console.log(result.data);
                    var html = '';
                    html += '<tr><td colspan="7"><b>'+result.data[0].category_name+'</b></tr>';
                    $.each(result.data, function(k, v) {
                        html += '<tr><td>'+v.service_id+'</td><td>'+v.service_name+'</td><td>'+v.service_price+'</td><td>'+v.min+'</td><td>'+v.max+'</td><td>'+v.average+'</td><td>'+v.Description+'</td></tr>';
                    });
                    $("#serviceData").html(html);
                }
            });
        }

        $(document).ready(function() {
            var groupColumn = 1;

            var currentRequest = null;
            $(document).on('change', '#filter_category', function() {
                table.ajax.reload();
            });

            $(document).on('click', '.show_description', function() {
                $.LoadingOverlay("show");
                var description = $(this).attr('data-description');
                $('#descriptionBox .modal-body pre').text(description);
                $('#descriptionBox').modal('show');
                $.LoadingOverlay("hide");
            });

            $(document).on('click', '.order-partial-btn', function() {
                $.LoadingOverlay("show");
                var id = $(this).attr('data-id');
                var formData = new FormData();
                formData.append('id', id);
                currentRequest = jQuery.ajax({
                    type: 'POST',
                    data: formData,
                    url: "{{ route('admin.orders.orderPartial') }}",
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
                        $('#orderPartial .modal-body').html(data.htmls)
                        $('#orderPartial').modal('show')
                    },
                    error: function(e) {
                        // Error
                        $.LoadingOverlay("hide");
                        return false;
                    }
                });
                return false;
            });

            $("#orderPartialForm").validate({
                rules: {
                    order_remains: {
                        required: true
                    }
                },
                messages: {},
                submitHandler: function(form) {
                    $.LoadingOverlay("show");
                    $('.edit_order_errors').html('');
                    $('.edit_order_success').html('');
                    var formData = new FormData(form);
                    currentRequest = jQuery.ajax({
                        type: 'POST',
                        data: formData,
                        url: "{{ route('admin.orders.updateOrderRemains') }}",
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
                            if (data.errors) {
                                var errors = data.errors;
                                $.each(errors, function(i, val) {
                                    $('.edit_order_errors').append(
                                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                        val[0] + '</div>');
                                })
                            } else if (data.status == 0) {
                                $('.edit_order_errors').html(
                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                    data.message + '</div>');
                            } else {
                                $('.edit_order_success').html(
                                    '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                                    data.message + '</div>');
                                $('#orderPartialForm')[0].reset();
                                setTimeout(function() {
                                    $('#orderPartial').modal('hide')
                                }, 3000)
                            }
                            $('.modal').animate({
                                scrollTop: 0
                            }, 1000);
                            setTimeout(() => {
                                $('.edit_order_errors').html('');
                                $('.edit_order_success').html('');
                            }, 3000);
                        },
                        error: function(e) {
                            // Error
                            $.LoadingOverlay("hide");
                            return false;
                        }
                    });
                    return false;
                }
            });

            $('.edit-startcount-btn').click(function() {
                alert('yes');
            });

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
                    if (service_name.includes("followers") || service_name.includes("Followers") || service_name
                        .includes(
                            "follower") || service_name.includes("Follower")) {
                        type = 2;
                    } else if (service_name.includes("likes") || service_name.includes("like") || service_name
                        .includes(
                            "view") || service_name.includes("views") || service_name.includes("Likes") ||
                        service_name
                        .includes(
                            "Like") || service_name.includes("View") || service_name.includes("Views")) {
                        type = 1;
                    }
                } else if (service_name.includes("Youtube") || service_name.includes("youtube")) {
                    if (service_name.includes("subscribers") || service_name.includes("subscriber") || service_name
                        .includes(
                            "Subscribers") || service_name.includes("subscribe") || service_name.includes(
                            "Subscribe")) {
                        type = 5;
                    } else if (service_name.includes("views") || service_name.includes("view") || service_name
                        .includes(
                            "View") || service_name.includes("Views")) {
                        type = 9;
                    } else if (service_name.includes("likes") || service_name.includes("like") || service_name
                        .includes(
                            "Like") || service_name.includes("Likes")) {
                        type = 6;
                    }
                } else if (service_name.includes("Twitter") || service_name.includes("twitter")) {
                    if (service_name.includes("status") || service_name.includes("Status") || service_name.includes(
                            "story") ||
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
                        if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -
                                1) && (
                                order_url.indexOf("/p/") !== -1 || order_url.indexOf("/tv/") !== -1 || order_url
                                .indexOf(
                                    "/reel/") !== -1)) {
                            cat = 18;
                            allow_social_query = true
                        } else {
                            allow_social_query = false
                        }
                        break;
                    case 2:
                        if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -
                                1) && order_url
                            .indexOf("/p/") === -1 && order_url.indexOf("/tv/") === -1 && order_url.indexOf(
                                "/reel/") === -1) {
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
                        if ((order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                                order_url
                                .indexOf("m.youtube.com/") !== -1) && (order_url.indexOf("/channel/") !== -1 ||
                                order_url
                                .indexOf("/user/") !== -1 || order_url.indexOf("/c/") !== -1)) {
                            cat = 4;
                            allow_social_query = true
                        } else {
                            allow_social_query = false
                        }
                        break;
                    case 6:
                        if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                            order_url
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
                        if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                            order_url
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
                        "url": '{{ route('admin.getInstaFeed') }}',
                        "data": {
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
        });
    </script>
@endsection
