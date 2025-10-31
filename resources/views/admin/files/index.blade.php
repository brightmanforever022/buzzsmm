@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .card .card-header{
        min-height: auto;
    }
</style>
@endsection
@section('content')
<!--begin::Content container-->
<!--<div id="kt_app_content_containe" class="app-container container-xxl" data-bs-backdrop='static'>-->
<!--end::Card-->
<!--</div>-->
<!--begin::Card-->
@if (session('success'))
<div class="alert alert-success alert-dismissible fade show mt-2">
    {{ session('success') }}
    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
</div>
@endif
<div class="card">
    <!--begin::Card header-->
    <div class="card-header border-bottom-0">
        <div class="row w-100">
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <form id="files_form" name="files_form" action="{{ route('admin.' . $route . '.store') }}"
                    method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('POST')
                    <label class="btn btn-sm btn-sky" for="upload">
                        <input type="file" id="upload" name="fileToUpload" multiple="" hidden="hidden" accept=".png, .jpg, .jpeg, .svg">
                        Upload Files
                    </label>
                    @error('fileToUpload')
                    <span class="error text-danger" aria-hidden="true">{{ $message }}</span>
                    @enderror
                </form>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
            </div>
        </div>

    </div>
    <!--end::Card header-->
    <!--begin::Card body-->
    <div class="card-body py-4">
        <div class="table-responsive mt-5 custom-row">
            <!--begin::Table-->
            <table class="table table-rounded table-striped table-row-bordered table-row-gray-400 gy-7 gs-7" id="kt_table_files">
                <!--begin::Table head-->
                <thead>
                    <!--begin::Table row-->
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                        <th class="min-w-100px text-dark fw-bold">File</th>
                        <th class="min-w-200px text-dark fw-bold">URL</th>
                        <th class="min-w-100px text-dark fw-bold">Size</th>
                        <th class="min-w-100px text-dark fw-bold">Action</th>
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
<script src="https://cdnjs.cloudflare.com/ajax/libs/clipboard.js/2.0.8/clipboard.min.js"></script>

<script>
    $(document).ready(function() {
        let table = $('#kt_table_files').DataTable({
            "lengthMenu": [200, 500, 1000],
            order: false,
            serverSide: true,
            paging: true,
            info: false,
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            ajax: {
                url: "{{ route('admin.' . $route . '.index') }}",
                data: function(d) {
                    d.search = $('#searchFilter').val();
                }
            },
            columns: [{
                    data: 'file_name',
                    name: 'file_name',
                    className: 'kt_table_files_col',
                    orderable: false,
                },
                {
                    data: 'url',
                    name: 'url',
                    className: 'kt_table_files_col',
                    orderable: true,
                },
                {
                    data: 'file_size',
                    name: 'file_size',
                    className: 'kt_table_files_col',
                    orderable: true,
                },
                {
                    data: 'action',
                    name: 'action',
                    className: 'kt_table_files_col',
                    orderable: false
                },
            ]
        });

        let typingTimer;
        $('#searchFilter').on('keyup', function() {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function() {
                table.ajax.reload(null, false);
            }, 300);
        })

        $('.dataTables_length').appendTo('.custom-row > .pagination_display');
        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

        $('#upload').on('change', function() {
            $('#files_form').submit();
        });

        const clipboard = new ClipboardJS('#copy_pre');

        clipboard.on('success', function(e) {
            console.log('Text copied:', e.text);
        });

        clipboard.on('error', function(e) {
            console.error('Unable to copy text');
        });
    });
</script>
@endsection