@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    table.dataTable{
        display: inline-table;
    }
    .card .card-header {
        min-height: 35px;
    }
    .card .card-header .card-title{
        align-items: flex-start;
    }
    .card .card-body{
        padding-top: 0 !important;
        padding-left: 20px !important;
        padding-right: 20px !important;
    }
</style>
@endsection
@section('content')
    <!--begin::Content container-->
    <!--<div id="kt_app_content_containe" class="app-container container-fluid" data-bs-backdrop='static'>-->
        <!--begin::Card-->
        <!--end::Card-->
    <!--</div>-->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0">
            <!--begin::Card title-->
            <div class="card-title m-0">
                Pages
            </div>
            <!--begin::Card title-->
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body">
            <div class="table-responsive custom-row">
                <!--begin::Table-->
                <table class="table align-middle table-row-dashed fs-6 gy-5" id="kt_table_pages">
                    <!--begin::Table head-->
                    <thead>
                        <!--begin::Table row-->
                        <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                            <th class="min-w-100px text-dark fw-bold">Page Name</th>
                            <th></th>
                        </tr>
                        <!--end::Table row-->
                    </thead>
                    <!--end::Table head-->
                    <!--begin::Table body-->
                    <tbody class="text-dark fw-semibold">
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
        const table = $('#kt_table_pages').DataTable({
            "lengthMenu": [ 200, 500, 1000],
            serverSide: true,
            paging: true,
            info: false, 
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            ajax: {
                url: "{{ route('admin.pages.index') }}",
                data: function(d) {}
            },
            columns: [{
                    data: 'page_name',
                    name: 'page_name',
                    className: 'ps-2',
                    orderable: true
                },
                {
                    data: 'action',
                    name: 'action',
                    className: 'text-end pe-5',
                    orderable: false
                },
            ]
        });
        
        let typingTimer;
        $('#searchFilter').on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                table1.ajax.reload(null, false);
            }, 300);
        })

        $('.dataTables_length').appendTo('.custom-row > .pagination_display');
        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');
        
    </script>
@endsection
