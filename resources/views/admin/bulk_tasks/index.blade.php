@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    div#kt_table_users_filter_top {
        display: flex;
        align-items: center;
        justify-content: flex-end;
    }
    .card .card-header{
        min-height: auto;
        padding: 0;
    }
</style>
@endsection
@section('content')
<div class="card">
    <div class="card-header border-0">
        <div class="row w-100 full-width">
            <div id="kt_table_users_filter_top" class="dataTables_filter_custom">
                <input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users">
            </div>
        </div>
    </div>
    <div class="card-body padding-top-0" style="padding-top: 0px !important;">
        <div class="table-responsive mt-5 custom-row">
            <!--begin::Table-->
            <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7 display_in_mobile kt_table_users" id="kt_table_bulk_tasks">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                        <th class="text-dark fw-bold">ID</th>
                        <th class="text-dark fw-bold">Type</th>
                        <th class="text-dark fw-bold">Executed</th>
                        <th class="min-w-125px text-dark fw-bold">Result</th>
                        <th class="text-dark fw-bold">Executed On</th>
                        <th class="min-w-100px text-dark fw-bold">Created</th>
                    </tr>
                    <!--end::Table row-->
                </thead>
                <!--end::Table head-->
                <!--begin::Table body-->
                <tbody class="text-dark">
                </tbody>
                <!--end::Table body-->
            </table>
            <div class="pagination_display"></div>
        </div>
        <!--end::Table-->
    </div>
    <!--end::Card body-->
</div>
<!--end::Content container-->
@endsection

@section('script')
<script>
    var table = $('#kt_table_bulk_tasks').DataTable({
        "lengthMenu": [200, 500, 1000],
        // serverSide: true,
        paging: true,
        info: false, 
        language: {
            lengthMenu: "Display_MENU_",
        },
        responsive: true,
        ajax: {
            url: "{{ route('admin.bulk-tasks') }}",
            data: function (d) {
                d.search = $('#searchFilter').val();
            }
        },
        columns: [{
                data: 'ID',
                name: 'ID',
                orderable: true
            },
            {
                data: 'Type',
                name: 'Type',
                orderable: true
            },
            {
                data: 'Executed',
                name: 'Executed',
                orderable: true
            },
            {
                data: 'Result',
                name: 'Result',
                orderable: true
            },
            {
                data: 'ExecutedOn',
                name: 'ExecutedOn',
                orderable: true
            },
            {
                data: 'Created',
                name: 'Created',
                orderable: true
            }
        ],
        order: [
            [0, 'desc']
        ]
    });

    $('.dataTables_length').appendTo('.custom-row > .pagination_display');
    $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

    let typingTimer;
    $('#searchFilter').on('keyup', function () {
        clearTimeout(typingTimer);
        typingTimer = setTimeout(function () {
            table.ajax.reload(null, false);
        }, 300);
    })
    var currentRequest = null;
</script>
@endsection