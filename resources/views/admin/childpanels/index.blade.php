@extends('admin.layouts.app')

@section('style')

<link rel="stylesheet" href="{{asset('public/assets/admin/css/order-datatable-custom.css')}}">

<style>

    .app-container {

        padding-left: 0px !important;

        padding-right: 0px !important;

    }

</style>

@endsection

@section('content')

    <!--begin::Content container-->

    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>

        <!--begin::Card-->

        <div class="card">



            <div class="card-body py-4">



                <div class="table-responsive custom-row">

                    <!--begin::Table-->

                    <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_orders">

                        <!--begin::Table head-->

                        <thead>

                            <!--begin::Table row-->

                            <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">

                                <th class="text-dark fw-bold">Panel ID</th>

                                <th class="text-dark fw-bold">User</th>

                                <th class="text-dark fw-bold">Domain</th>

                                <th class="text-dark fw-bold">Username</th>

                                <th class="text-dark fw-bold">Password</th>

                                <th class="min-w-100px text-dark fw-bold">Date</th>

                                <th class=" text-dark fw-bold">Status</th>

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

        <!--end::Card-->

    </div>

    <!--end::Content container-->

@endsection



@section('script')

    <script>

        var table = $('#kt_table_orders').DataTable({

            "lengthMenu": [100, 500, 1000],

            paging: true,

            info: false, 

            language: {

                lengthMenu: "Display_MENU_",

            },

            responsive: true,

            ajax: {

                url: "{{ route('admin.childpanels') }}",

            },

            columns: [{

                    data: 'ID',

                    name: 'ID',

                    orderable: true

                },

                {

                    data: 'user',

                    name: 'user',

                    orderable: true

                },

                {

                    data: 'domain',

                    name: 'domain',

                    orderable: true

                },

                {

                    data: 'username',

                    name: 'username',

                    orderable: true

                },

                {

                    data: 'password',

                    name: 'password',

                    orderable: true

                },

                {

                    data: 'created',

                    name: 'created',

                    orderable: true

                },

                {

                    data: 'status',

                    name: 'status',

                    orderable: true

                },

            ],

            order: [

                [0, 'desc']

            ]

        });



        $('.dataTables_length').appendTo('.custom-row > .pagination_display');

        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

    </script>

@endsection

