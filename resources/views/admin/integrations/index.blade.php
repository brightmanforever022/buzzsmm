@extends('admin.layouts.app')
@section('style')
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>
    @media (max-width: 600px){
        div.dataTables_filter_custom{
            margin-top: 0;
        }
    }
    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
        padding: 5px calc(1.5rem + 1px);
    }
    input#searchFilter, .pagination_display {
        display: none;
    }
    .files__table-preview > img {
        max-width: 60px;
        min-width: 60px;
    }
    .files__table-preview{
        display: flex;
        justify-content: center;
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
<div class="container">
    <div class="row">
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
        <div class="col-lg-8 col-md-8 col-sm-12 col-xs-12">
            <div class="card mx-5 border border-secondary">
                <div class="card-header border-0 bg-light">
                    <div class="card-title">
                        Active {{ $title }}
                    </div>
                </div>
                <div class="row w-100 full-width">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12"></div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm mt-3 mb-3" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                    </div>
                </div>
                <div class="card-body py-4">
                    <div class="table-responsive custom-row">
                        <table class="table align-middle table-row-dashed fs-6 gy-5 table-head-none" id="kt_table_integrations_active">
                            <tbody>
                            </tbody>
                        </table>
                        <div class="pagination_display"></div>
                    </div>
                </div>
            </div>
            <div class="card mx-5 mt-5 border border-secondary">
                <div class="card-header border-0 bg-light">
                    <div class="card-title">
                    Other {{ $title }}
                    </div>
                </div>
                <div class="card-body py-4">
                    <div class="table-responsive custom-row">
                        <table class="table align-middle table-row-dashed fs-6 gy-5 table-head-none" id="kt_table_integrations">
                            <tbody>
                            </tbody>
                        </table>
                        <div class="pagination_display"></div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-12 col-xs-12"></div>
    </div>
</div>
 <div class="modal fade" id="kt_modal_create_service" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog modal-dialog-centered mw-600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Edit Integration</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"
                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1"
                                    transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div class="create_service_errors"></div>
                <div class="create_service_success"></div>
                <div class="modal-body">

                </div>
            </div>
        </div>
    </div>
@endsection

@section('script')
    <script>
        $(document).ready(function() {
            const table = $('#kt_table_integrations_active').DataTable({
                serverSide: true,
                paging: false,       
                info: false,         
                searching: false,    
                lengthChange: false, 
                responsive: true,
                ordering: false,  
                ajax: {
                    url: "{{ route('admin.' . $route . '.index') }}",
                    data: {type: 'active'}
                },
                columns: [{
                        data: 'int_image',
                        name: 'int_image',
                        orderable: false,
                    },
                    {
                        data: 'int_name',
                        name: 'int_name',
                        orderable: true,
                    },
                    {
                        data: 'action',
                        name: 'action',
                        orderable: false
                    },
                ]
            });
            const table1 = $('#kt_table_integrations').DataTable({
                serverSide: true,
                paging: false,           // Disable pagination
                info: false,             // Disable "Showing x of y entries"
                searching: false,        // Disable global search box
                lengthChange: false,     // Hide length dropdown
                responsive: true,
                ordering: false,  
                ajax: {
                    url: "{{ route('admin.' . $route . '.index') }}",
                    data: {type: 'other'}
                },
                columns: [{
                        data: 'int_image',
                        name: 'int_image',
                        orderable: false,
                    },
                    {
                        data: 'int_name',
                        name: 'int_name',
                        orderable: true,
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
                    table1.ajax.reload(null, false);
                }, 300);
            });
            $('.dataTables_length').appendTo('.custom-row > .pagination_display');
            $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');
        });

        $(document).on('click', '.edit-service-modal-btn', function() {
           
            var id = $(this).attr('data-id');
            var formData = new FormData();
            formData.append('id', id);

            jQuery.ajax({
                type: 'POST',
                data: formData,
                url: "{{ route('admin.integrations.edit_modal') }}",
                dataType: 'JSON',
                processData: false,
                contentType: false,
                beforeSend: function() {
                },
                success: function(data) {
                    if(data?.message == "Success"){
                        $("#kt_modal_create_service").modal('show');
                        $('#kt_modal_create_service .modal-body').html('')
                        $('#kt_modal_create_service .modal-body').html(data.data.htmls);
                    }
                }
            })
        });
    </script>
@endsection
