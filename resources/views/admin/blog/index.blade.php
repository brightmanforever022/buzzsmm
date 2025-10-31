@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    div#kt_app_toolbar {
        display: none;
    }
    .card .card-header {
        min-height: auto;
    }
</style>
@endsection
@section('content')
   
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show mt-2">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif
    <div class="card">
        <!--begin::Card header-->
        <div class="card-header border-0">
            <div class="row w-100 full-width">
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <a href="{{ route('admin.' . $route . '.create') }}" class="btn btn-sm fw-bold btn-sky mx-1">New Post</a>
                </div>
                <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                    <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                </div>
            </div>
           
        </div>
        <!--end::Card header-->
        <!--begin::Card body-->
        <div class="card-body py-4">
            <div class="table-responsive mt-5 custom-row">
                <!--begin::Table-->
                <table class="table table-rounded table-striped table-row-bordered table-row-gray-400 gy-7 gs-7" id="kt_table_blog_posts">
                    <!--begin::Table head-->
                    <thead>
                        <!--begin::Table row-->
                        <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                            <th class="min-w-100px text-dark fw-bold">Post Title</th>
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
    <script>
        const table = $('#kt_table_blog_posts').DataTable({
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
                    data: 'post_title',
                    name: 'post_title',
                    className: 'ps-2',
                    orderable: false
                },
                {
                    data: 'action',
                    name: 'action',
                    orderable: false
                },
            ]
        });
        
        let typingTimer;
        $('#searchFilter').on('keyup', function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                table.ajax.reload(null, false);
            }, 300);
        })

        $('.dataTables_length').appendTo('.custom-row > .pagination_display');
        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');
    </script>
@endsection
