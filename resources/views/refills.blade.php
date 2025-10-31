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

            <div class="card-body py-4">

                <div class="form-group ">
                    <label>Order status</label>
                    <select class="form-control filter_status" name="filter_status" aria-invalid="false" id="filter_status">
                        <option value="">All</option>
                        <option value="pending">Pending</option>
                        <option value="inprocess">In Progress</option>
                        <option value="completed">Completed</option>
                        <option value="processing">Processing</option>
                        <option value="rejected">Rejected</option>
                        <option value="canceled">Canceled</option>
                        <option value="fail">Fail</option>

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
                                <th class="text-dark fw-bold">Order Id</th>
                                <th class="text-dark fw-bold">Start Count</th>
                                <th class="text-dark fw-bold">Quantity</th>
                                <th class="text-dark fw-bold">Remains</th>
                                <th class="text-dark fw-bold">Link</th>
                                <th class="  min-w-300px text-dark fw-bold">Service</th>
                                <th class="text-dark fw-bold">Status</th>
                                <th class="text-dark fw-bold">Created</th>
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
            "lengthMenu": [200, 500, 1000],
            ajax: {
                url: "{{ route('refills') }}",
                data: function(d) {
                    d.filter_status = $('#filter_status option:selected').val()
                }
            },
            columns: [{
                    data: 'ID',
                    name: 'ID',
                    orderable: true
                },
                {
                    data: 'order_id',
                    name: 'order_id',
                    orderable: true
                },
                {
                    data: 'start_count',
                    name: 'start_count',
                    orderable: true
                },
                {
                    data: 'Quantity',
                    name: 'Quantity',
                    orderable: true
                },
                {
                    data: 'Remains',
                    name: 'Remains',
                    orderable: true
                },
                {
                    data: 'link',
                    name: 'link',
                    orderable: true
                },
                {
                    data: 'service',
                    name: 'service',
                    orderable: true
                },
                {
                    data: 'status',
                    name: 'status',
                    orderable: true
                },
				{
                    data: 'created',
                    name: 'created',
                    orderable: true
                },
            ],
            order: [
                [0, 'desc']
            ]
        });
        var currentRequest = null;
        $(document).on('change', '#filter_status', function() {
            table.ajax.reload();
        });
    </script>
@endsection
