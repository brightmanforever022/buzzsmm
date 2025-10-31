@extends('layouts.app')
@section('style')
<style>
    .card .card-header, .card .card-body{
        padding: 10px;
    }
    .card-title {
        margin-right: 0px !important;
    }
    div#kt_app_content_container {
        padding-left: 15px !important;
        padding-right: 15px !important;
    }
</style>
@endsection
@section('content')
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop="static">
        @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_top !!}
            </div>
        @endif
        <div class="card mt-5">
            <div class="card-body">
                <div class="form-group">
                    <select name="filter_status" class="filter_status form-control" id="filter_status">
                        <option value="">All</option>
                        <option value="active">Active</option>
                        <option value="completed">Completed</option>
                        <option value="canceled">Cancelled</option>
                    </select>
                </div>
                <div class="table-responsive">
                    <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_dripfeeds">
                        <thead>
                            <tr class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                <th>Order Id</th>
                                <th>Charges</th>
                                <th>Link</th>
                                <th>Quantity</th>
                                <th>Service</th>
                                <th>Runs</th>
                                <th>Interval</th>
                                <th>Total Quantity</th>
                                <th>Created</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                            <!--end::Table row-->
                        </thead>
                        <!--end::Table head-->
                        <!--begin::Table body-->
                        <tbody class="text-gray-800 fw-semibold">
                        </tbody>
                        <!--end::Table body-->
                    </table>
                </div>
                <!--end::Table-->
            </div>
        </div>
        @if (isset($pageContent) &&
                !is_null($pageContent) &&
                ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
            <div class="mx-auto my-4 well">
                {!! $pageContent->page_content_bottom !!}
            </div>
        @endif
    </div>
@endsection

@section('script')
    <script>
        var table = $('#kt_table_dripfeeds').DataTable({
            "lengthMenu": [200, 500, 1000],
            ajax: {
                url: "{{ route('dripfeeds') }}",
                data: function(d) {
                    d.filter_status = $('#filter_status option:selected').val()
                }
            },
            columns: [{
                    data: 'order_id',
                    name: 'order_id',
                    orderable: true
                },
                {
                    data: 'charges',
                    name: 'charges',
                    orderable: false
                },
                {
                    data: 'order_url',
                    name: 'order_url',
                    orderable: false
                },
                {
                    data: 'order_quantity',
                    name: 'order_quantity',
                    orderable: false
                },
                {
                    data: 'service_name',
                    name: 'service_name',
                    orderable: false
                },
                {
                    data: 'dripfeed_delivery',
                    name: 'dripfeed_delivery',
                    orderable: false
                },
                {
                    data: 'dripfeed_interval',
                    name: 'dripfeed_interval',
                    orderable: false
                },
                {
                    data: 'dripfeed_totalquantity',
                    name: 'dripfeed_totalquantity',
                    orderable: false
                },
                {
                    data: 'order_create',
                    name: 'order_create',
                    orderable: false
                },
                {
                    data: 'dripfeed_status',
                    name: 'dripfeed_status',
                    orderable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                },
            ],
            order: [
                [0, 'desc']
            ]
        });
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
