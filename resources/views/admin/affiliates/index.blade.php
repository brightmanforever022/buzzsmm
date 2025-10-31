@extends('admin.layouts.app')

@section('style')

<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">

<style>
    @media (max-width: 767px) {
        .d-flex {
            justify-content: space-between;
        }

        .form-control-sm {
            max-width: 100%;
        }
    }
    [data-bs-theme=dark] .active-btn {
        background: #323248 !important;
        border: none !important;
    }
    .card .card-header{
        min-height: 50px;
    }
</style>

@endsection

@section('content')
<div class="card">
    <div class="card-header border-0">
        <div class="row w-100 full-width">
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div class="d-flex">
                    <a href="{{ route('admin.affiliates') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-service-modal-btn @if ($action == 'affiliates') active-btn @endif">Affiliates</a>
                    <a href="{{ route('admin.referrals') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-subscriptions-modal-btn @if ($action == 'referrals') active-btn @endif">Referrals</a>
                    <a href="{{ route('admin.payouts') }}" class="btn btn-sm fw-semibold btn-sky mx-1 create-category-modal-btn @if ($action == 'payouts') active-btn @endif">Payouts</a>
                </div>
            </div>
            <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12">
                <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
            </div>
        </div>
    </div>
    <div class="card-body py-4">
        <div class="table-responsive custom-row">
            <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7" id="kt_table_services">
                <thead>
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                        <th class="text-dark fw-bold">User ID</th>

                        <th class="text-dark fw-bold">Affiliate</th>

                        <th class="text-dark fw-bold">Affiliate status</th>

                        <th class="text-dark fw-bold">Total visits</th>

                        <th class="text-dark fw-bold">Pending referrals</th>

                        <th class="text-dark fw-bold">Successful referrals</th>

                        <th class="text-dark fw-bold">Conversion rate</th>

                        <th class="text-dark fw-bold">Total earnings</th>

                        <th class="text-dark fw-bold">Available earnings</th>

                        <th class="min-w-100px text-dark fw-bold">Status</th>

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

@endsection



@section('script')

<script>
    var table = $('#kt_table_services').DataTable({

        "lengthMenu": [100, 200, 500],

        serverSide: true,

        paging: true,

        info: false,

        language: {

            lengthMenu: "Display_MENU_",

        },

        responsive: true,

        ajax: {

            url: "{{ route('admin.affiliates') }}",

        },

        columns: [{

                data: 'client_id',

                name: 'client_id',

                orderable: true

            },

            {

                data: 'username',

                name: 'username',

                orderable: true

            },

            {

                data: 'affiliate_status',

                name: 'affiliate_status',

                orderable: false

            },

            {

                data: 'total_visits',

                name: 'total_visits',

                orderable: false

            },

            {

                data: 'pending_referrals',

                name: 'pending_referrals',

                orderable: false

            },

            {

                data: 'successful_referrals',

                name: 'successful_referrals',

                orderable: false

            },

            {

                data: 'conversion_rate',

                name: 'conversion_rate',

                orderable: false

            },

            {

                data: 'total_earnings',

                name: 'total_earnings',

                orderable: false

            },

            {

                data: 'available_earnings',

                name: 'available_earnings',

                orderable: false

            },

            {

                data: 'status',

                name: 'status',

                orderable: false

            },

        ],

        order: [

            [0, 'desc']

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
</script>

@endsection