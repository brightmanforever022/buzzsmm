@extends('layouts.app')

@section('content')
    <!--begin::Content container-->
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <div class="p-2"></div>
        @if (isset($pageContent) &&
                !is_null($pageContent) &&
                ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_top !!}
            </div>
        @endif
        <!--begin::Card-->
        <div class="card">

            <div class="card-header border-0 pt-6">
                <div class="broadcast_message_errors"></div>
                <div class="broadcast_message_success"></div>
                <!--begin::Card title-->
                <div class="card-title">
                    <a href="javascript:void(0);" class="btn btn-sm fw-bold btn-primary" id="refill-orders-btn">Refill All
                        Orders</a>
                </div>
                <!--begin::Card title-->
            </div>

            <div class="card-body py-4">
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
                <div class="form-group ">
                    <label>Order status</label>
                    <select class="form-control filter_status" name="filter_status" aria-invalid="false" id="filter_status">
                        <option value="">All</option>
                        <option value="cronpending">Cron Pending</option>
                        <option value="pending">Pending</option>
                        <option value="processing">Processing</option>
                        <option value="inprocess">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="partial">Partial</option>
                        <option value="canceled">Canceled</option>
                        <option value="fail">Fail</option>
                        <option value="api">API</option>
                    </select>
                </div>

                <div class="table-responsive mt-5">
                    <!--begin::Table-->
                    <table class="table table-rounded table-row-bordered table-row-gray-400 gy-7 gs-7" id="kt_table_orders">
                        <!--begin::Table head-->
                        <thead>
                            <!--begin::Table row-->
                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                <th class="text-dark fw-bold">ID</th>
                                <th class="text-dark fw-bold">Date</th>
                                <th class="text-dark fw-bold">Link</th>
                                <th class="text-dark fw-bold">Charge</th>
                                <th class="text-dark fw-bold">Start Count</th>
                                <th class="text-dark fw-bold">Quantity</th>
                                <th class="min-w-300px text-dark fw-bold">Service</th>
                                <th class="text-dark fw-bold">Status</th>
                                <th class="text-dark fw-bold">Remains</th>
                                <th class="text-dark fw-bold">Live Count</th>
                                <th class="text-dark fw-bold">Refill</th>
                                <th class="text-dark fw-bold">Cancel</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-dark">
                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                <!--end::Table-->
            </div>
            <!--end::Card body-->
        </div>
        <!--end::Card-->
        @if (isset($pageContent) &&
                !is_null($pageContent) &&
                ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_bottom !!}
            </div>
        @endif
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
        var table = $('#kt_table_orders').DataTable({
            "lengthMenu": [100, 200, 500],
            "deferRender": true,
            "processing": true,
            "serverSide": true,
            ajax: {
                url: "{{ route('orders') }}",
                data: function(d) {
                    d.filter_status = $('#filter_status option:selected').val()
                },
                beforeSend: function() {
                    $.LoadingOverlay("show");
                },
                complete: function() {
                    $.LoadingOverlay("hide");
                }
            },
            columns: [{
                    data: 'ID',
                    name: 'ID',
                    orderable: true
                },
                {
                    data: 'created_at',
                    name: 'created_at',
                    orderable: true
                },
                {
                    data: 'url',
                    name: 'url',
                    orderable: true
                },
                {
                    data: 'charge',
                    name: 'charge',
                    orderable: true
                },
                {
                    data: 'start_count',
                    name: 'start_count',
                    orderable: true
                },
                {
                    data: 'quantity',
                    name: 'quantity',
                    orderable: true
                },
                {
                    data: 'service_name',
                    name: 'service_name',
                    orderable: true
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: true
                },
                {
                    data: 'remains',
                    name: 'remains',
                    orderable: true
                },
                {
                    data: 'LiveCount',
                    name: 'LiveCount',
                    orderable: true
                },
                {
                    data: 'refill',
                    name: 'refill',
                    orderable: true
                },
                {
                    data: 'cancel',
                    name: 'cancel',
                    orderable: true
                },
            ],
            createdRow: function(row, data, index) {

                if (data['Status'] == 'Canceled') {
                    $(row).attr('style', 'background-color:var(--bs-danger-light)');
                }
            },
            order: [
                [0, 'desc']
            ]
        });
        var currentRequest = null;
        $(document).on('change', '#filter_status', function() {
            table.ajax.reload();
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
    </script>
@endsection
