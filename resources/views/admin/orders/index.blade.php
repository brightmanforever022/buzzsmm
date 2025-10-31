@extends('admin.layouts.app')
@section('style')
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/order-datatable-custom.css')}}">
    <style>
        .dropdown-menu:hover {
            display: block;
        }
        .overwrite__DropdownMenuStyle {
            right: -55% !important;
        }
        .item-id {

            border: 1px solid #ddd;

            background: 0 0;

            min-width: 30px;

            padding: 0.2em 0.6em 0.3em;

            font-size: 75%;

            font-weight: 700;

            line-height: 1;

            text-align: center;

            vertical-align: 1px;

            border-radius: 0.25em;

        }

        .form-control{

            padding: 0.55rem 0.75rem;

            font-size: 0.95rem;

        }

        .dataTables_wrapper .sorting:before,

        .dataTables_wrapper .sorting:after,

        .dataTables_wrapper .sorting_asc:before,

        .dataTables_wrapper .sorting_asc:after,

        .dataTables_wrapper .sorting_desc:before,

        .dataTables_wrapper .sorting_desc:after {

            content: none !important;

        }

        .column-three {
            display: flex;
            justify-content: space-between;
            width: 100%;
            align-items: center;
            margin-bottom: 10px;
        }

        @media (max-width: 769px) {

            .column-three{

                align-items: flex-end;

                margin-bottom: 20px;

            }

            div.dataTables_filter_custom {

                margin-bottom: 0px !important;

            }

            a#refill-orders-btn {

                margin-bottom: 0;

                padding: 0.55rem 0.75rem !important;

            }

        }

        @media (max-width: 439px) {

            .column-three .part:nth-child(1), .column-three .part:nth-child(2){

                width: 48.5%;

            }

            a#refill-orders-btn {

                width: 100%;

            }

            .column-three{

                display: ruby;

            }

            .form-control-sm{

                max-width: 100% !important;

            }

            .column-three .part:nth-child(3) {

                width: 100% !important;

            }

            .column-three .part {

                margin: 5px 0px;

            }

            .select2-container--bootstrap5 .select2-dropdown .select2-results__option{
                width: auto !important;
            }

            ul.action-list {
                left: 100%;
                bottom: 60%;
            }

        }

        .app-container{

            padding-left: 0px !important;

            padding-right: 0px !important;

        }

        [data-bs-theme=dark] select#service_list, [data-bs-theme=dark] select#filter_mode {
            color: #fff;
            font-weight: 700;
        }


        table.dataTable > thead .sorting_asc:after{
            content: none !important;
        }

        .card .card-header{
            min-height: 50px;
        }

        .select2-container--bootstrap5 .select2-dropdown .select2-results__options{
            overflow: unset;
        }

        .select2-container--bootstrap5 .select2-dropdown .select2-results__option{
            width: 150px;
        }

        .badge{
            float: right;
        }

        .header_dropdown{
            width: 150px !important;
            text-align: center;
            margin-left: 15px;
        }

        .display-ruby {
            display: ruby;
        }

        /* CSS */
        .filter-container {
            background: transparent;
            /* padding: 1rem; */
            border-radius: 8px;
        }

        .filter-wrapper {
            display: flex;
            gap: 1rem;
            flex-wrap: wrap;
        }

        .refill-btn {
            display: inline-block;
            padding: 0.5rem 1rem;
            color: #2563eb;
            background: #fff;
            text-decoration: none;
            font-size: 0.875rem;
            transition: all 0.2s;
            font-size: 0.95rem;
        }

        .refill-btn:hover {
            background: #eff6ff;
            color: #1d4ed8;
        }

        .search-section {
            flex: 3;
        }

        .search-group {
            display: flex;
            gap: 0.5rem;
            flex-wrap: wrap;
        }

        .search-input-wrapper {
            flex: 1;
            min-width: 150px;
        }

        .search-input {
            width: 100%;
            padding: 0.5rem 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            font-size: 0.95rem;
            background: transparent;
        }

        .search-select {
            min-width: 150px;
            padding: 0.5rem 2rem 0.5rem 0.75rem;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            background-color: transparent;
            background-image: url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' fill='none' viewBox='0 0 20 20'%3e%3cpath stroke='%236b7280' stroke-linecap='round' stroke-linejoin='round' stroke-width='1.5' d='M6 8l4 4 4-4'/%3e%3c/svg%3e");
            background-position: right 0.5rem center;
            background-repeat: no-repeat;
            background-size: 1.5em 1.5em;
            appearance: none;
            font-size: 0.95rem;
        }

        .go-btn {
            padding: 0.5rem 1.5rem;
            color: #000;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 0.875rem;
            transition: background-color 0.2s;
        }

        /* Responsive adjustments */
        @media (max-width: 640px) {
            .filter-wrapper {
                flex-direction: column;
            }
            
            .search-group {
                flex-direction: column;
            }
        }
        
        .select2-container--bootstrap5 .select2-dropdown .select2-results__option{
            width: 100%;
        }

        .select2-container .select2-selection--single{
            height: 34px !important;
        }

        .select2-container .select2-selection--single{
            font-size: inherit;
            color: #000;
            font-weight: 700;
        }

        span.size-22 {
            font-size: 12px;
        }

        .material-select-wrapper .select2-container .select2-selection--single, .material-select-wrapper select{
            border: 1px solid #cfcfcf !important;
            background: #cfcfcf24;
        }

        .select2-container .select2-selection--single .select2-selection__rendered{
            padding-left: 0;
            padding-right: 0;
            text-align: center;
        }

        select#filter_mode{
            text-align: center;
        }
        span.select2-selection.select2-selection--multiple.form-control.padding-top-bottom-0.material-select.border-0 {
            border: 1px solid #cfcfcf !important;
            background: #cfcfcf24;
            padding-left: 20px;
            color: #000;
            font-weight: 700;
            font-size: inherit;
            padding-top: 7px;
            padding-bottom: 0px;
            min-height: 34px;
            padding-left: 0px;
            padding-right: 0px;
        }

        .select2-container .select2-selection--multiple .select2-selection__rendered{
            padding-left: 0px !important;
        }

        .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg) .select2-selection__choice{
            margin-top: 0;
            margin-bottom: 0;
        }

        div#service_count {
            margin-left: 20px;
        }
        /* .select2-container--bootstrap5 .select2-selection--multiple:not(.form-select-sm):not(.form-select-lg){
            padding-top: 7px;
            padding-bottom: 0px;
            min-height: 34px;
            padding-left: 0px;
            padding-right: 0px;
        } */

        th:nth-child(13), th:nth-child(8) {
            vertical-align: middle;
        }

        .select2-container--bootstrap5 .select2-dropdown .select2-results__option{
            padding: 0.75rem 2.25rem !important;
        }
        .select2-container--bootstrap5 .select2-dropdown .select2-results__option.select2-results__option--selected:after{
            height: 1rem !important;
            width: 1rem !important;
            top: 60% !important;
            right: 3% !important;
        }

        textarea.select2-search__field{
            margin-left: 20px !important;
            font-size: inherit !important;
            font-weight: 700 !important;
            padding-top: 3px !important;
        }
        textarea.select2-search__field::placeholder{
            color: #000 !important;
        }

        #kt_table_orders th:nth-child(8) {
            width: 200px;
            table-layout: fixed;
            padding-bottom: 0;
            padding-top: 0;
        }

        #service_list{
            max-height: 34px;
        }
        
        span.select2-selection.select2-selection--multiple.form-control.padding-top-bottom-0.material-select.border-0{
            max-height: 34px;
        }

        #kt_table_orders th:nth-child(5),  #kt_table_orders tbody tr td:nth-child(5) {
            width: 346px !important;
            table-layout: fixed;
        }

        #kt_table_orders th:nth-child(8),  #kt_table_orders tbody tr td:nth-child(8) {
            width: 346px !important;
            table-layout: fixed;
        }

        .form-group__service-name {
            font-size: 14px;
        }

        /* spiner */
        /* Loader Styles */
        /* #loader {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: #fff; 
            display: flex;
            justify-content: center;
            align-items: center;
            z-index: 9999;  
        } */

        /* #loader img {
            border: 4px solid transparent;
            border-top: 4px solid #000;
            border-radius: 50%;
            width: 50px;
            height: 50px;
            animation: spin 2s linear infinite;
        } */

        /* Keyframes for spinner animation */
        /* @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        } */

        /* dropdown menu */
        .dropdown {
            position: relative;
            display: inline-block;
        }

        /* Dropdown button */
        .dropdown .dropbtn {
            background-color: #fff;
            color: #000;
            padding: 2px 10px;
            font-size: 12px;
            cursor: pointer;
            border: 1px solid #cfcfcf;
            border-radius: 4px;
        }

        /* Dropdown content (hidden by default) */
        .dropdown-content {
            display: none;
            position: absolute;
            background-color: #fff;
            min-width: 160px;
            z-index: 1;
        }

        /* Style the links inside the dropdown */
        .dropdown-content a {
            color: #000;
            padding: 7px 14px;
            display: block;
        }

        /* Hover effect for dropdown links */
        .dropdown-content a:hover {
            background-color: var(--bs-primary-light);;
            color: black;
        }

        /* Show the dropdown content when hovering over the dropdown */
        .dropdown:hover .dropdown-content {
            display: block;
        }

        /* Sub-dropdown styling */
        .sub-dropdown {
            position: relative;
            display: block;
        }

        .sub-dropdown-content {
            display: none;
            position: absolute;
            top: 0;
            right: 100%;
            background-color: #fff;
            width: 150px;
        }

        .sub-dropdown-content a {
            padding: 7px 14px;
        }

        .sub-dropdown:hover .sub-dropdown-content {
            display: block;
        }

        .select2-results{
            height: 400px;
            overflow: auto;
        }

        .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
            padding: 5px calc(1.5rem + 1px);
        }

        .btn-dark {
            background: #337ab7 !important;
        }

        
        #kt_table_orders_wrapper .row:first-child {
            display: none;
        }

        #kt_table_orders_wrapper .row:last-child {
            display: none;
        }
        #service_list {
            visibility: hidden;
        } 

        [data-bs-theme=dark] .refill-btn{
            color: #fff;
            background: transparent;
            border: 1px solid #373744;
        }
        [data-bs-theme=dark] .select2-container--bootstrap5 .select2-search.select2-search--inline .select2-search__field,[data-bs-theme=dark] .text-black, [data-bs-theme=dark] .select2-search__field::placeholder, [data-bs-theme=dark] .dropdown-content a{
            color: #fff !important;
        }
        
        [data-bs-theme=dark] .filter_status:focus, [data-bs-theme=dark] .search-select:focus, [data-bs-theme=dark] .menu.menu-sub.menu-sub-dropdown, [data-bs-theme=dark] .sub-dropdown-content{
            background-color: #1e1e2d;
        }
        
        .modal-footer {
            padding: 0.75rem 1rem !important;
        }
        
        .modal-header {
            padding: 0.75rem 1rem !important;
        }
        
        /* Base inputs + selects ONLY inside modals */
        .modal .form-control,
        .modal .form-select,
        .modal .form-control.text-gray-800,
        .modal .form-control.form-control-solid,
        .modal .form-select.form-select-solid {
            display: block;
            width: 100%;
            padding: 0.5rem 0.75rem !important;
            font-size: 1rem;
            font-weight: 500;
            line-height: 1.5;
            background-color: var(--bs-body-bg) !important;   /* auto adapt dark/light */
            color: var(--bs-body-color) !important;           
            border: 1px solid var(--bs-border-color) !important;
            transition: all 0.25s ease-in-out;
            border-radius: 4px;
        }
        
        /* ✅ Light mode override */
        [data-bs-theme="light"] .modal .form-control,
        [data-bs-theme="light"] .modal .form-select,
        [data-bs-theme="light"] .modal .form-control.text-gray-800,
        [data-bs-theme="light"] .modal .form-control.form-control-solid,
        [data-bs-theme="light"] .modal .form-select.form-select-solid {
            border-color: #ccc !important;
        }
        
        /* Options inside modal selects */
        .modal .form-select option {
            background-color: var(--bs-body-bg) !important;
            color: var(--bs-body-color) !important;
        }
        
        /* Focus state */
        .modal .form-control:focus,
        .modal .form-select:focus,
        .modal .form-control.form-control-solid:focus,
        .modal .form-select.form-select-solid:focus {
            border-color: #03a0e0 !important;
            box-shadow: 0 4px 12px rgba(13, 110, 253, 0.15) !important;
            outline: none;
        }
        
        
     /* ✅ Base styling for Orders DataTable */
#kt_table_orders.dataTable,
#kt_table_orders.dataTable th,
#kt_table_orders.dataTable td,
.filter-container,
.search-select,
.search-input,
.dropdown-menu,
.menu-sub-dropdown,
.dropdown-menu a {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 14px !important;
    line-height: 1.2 !important;
    color: #333 !important; /* default text for light mode */
    padding: 6px 7px !important;
    padding-top: 4px !important; 
    padding-bottom: 2px !important; /* tightened spacing */
    vertical-align: top !important; /* align to top */
}

/* ✅ Header style (Light Mode) */
#kt_table_orders.dataTable th {
    font-weight: 500 !important;   /* semi-bold but softer */
    font-size: 14.5px !important;
    color: #000 !important;
    background-color: #f8f8f8 !important;
    border-bottom: 2px solid #ddd; !important;
    vertical-align: middle !important;
}

/* ✅ Body cell style (Light Mode) */
/* ✅ Body cell style (Light Mode) */
#kt_table_orders.dataTable td {
    font-weight: 400 !important;
    border-color: 1px #ccc !important;
    background-color: #fff !important;  /* Light mode only */
    color: #222 !important;
}

/* 🌙 Dark Mode: override cell background */
[data-bs-theme=dark] #kt_table_orders.dataTable td {
    border-color: #222 !important;
    background-color: #1e1e2d !important; /* dark gray bubble */
    color: #e0e0e0 !important;
    font-weight: 400 !important;
}

[data-bs-theme=dark] #kt_table_orders.dataTable th {
    background-color: #2a2a3c !important;
    color: #fff !important;
    border-bottom: 1px solid #444 !important;
    font-weight: 450 !important; /* match light mode softness */
}

[data-bs-theme=dark] #kt_table_orders.dataTable td {
    border-color: #222 !important;
    font-weight: 400 !important;
}

/* ☀️ Light mode links */
[data-bs-theme=light] #kt_table_orders.dataTable a {
    color: #222 !important;
    font-weight: 400 !important;
    text-decoration: none;
}
[data-bs-theme=light] #kt_table_orders.dataTable a:hover {
    color: #111 !important;
    text-decoration: underline;
}

/* 🌙 Dark mode links */
[data-bs-theme=dark] #kt_table_orders.dataTable a {
    color: #9ecbff !important;  /* softer blue */
    font-weight: 400 !important;
    text-decoration: none;
}
[data-bs-theme=dark] #kt_table_orders.dataTable a:hover {
    color: #fff !important;
    text-decoration: underline;
}


    </style>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/css/select2.min.css" rel="stylesheet" />
@endsection

@section('content')

<div class="main_section">

    <div class="card">
        <div id="alerMessages"></div>

        <!-- @if (session('success'))

            <div class="alert alert-success alert-dismissible fade show mt-2">

                {{ session('success') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            </div>

        @endif

        @if (session('error'))

            <div class="alert alert-danger alert-dismissible fade show mt-2">

                {{ session('error') }}

                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>

            </div>

        @endif -->

        <div class="card-header border-0 full-width">
            <div class="column-three">

                <div class="part display-ruby">
                    <label>Order status</label>
                    <div class="form-group header_dropdown">
                        <select class="form-control filter_status" name="filter_status" aria-invalid="false" id="filter_status">

                            <option value="" selected>All</option>

                            <option value="pending" data-badge="">Pending</option>

                            <option value="processing" data-badge="">Processing</option>

                            <option value="inprogress" data-badge="">In Progress</option>

                            <option value="completed" data-badge="">Completed</option>

                            <option value="partial" data-badge="">Partial</option>

                            <option value="canceled" data-badge="">Canceled</option>

                            <option value="fail" data-badge="">Fail</option>

                            <option value="cronpending" data-badge="">Cronpending</option>

                            <option value="avaiting" data-badge="">Avaiting</option>

                            <!--<option value="api" data-badge="">API</option> -->

                        </select>
                    </div>
                </div>

                <div class="filter-container">
                    <div class="filter-wrapper">
                        <div class="refill-section">
                            <a href="javascript:void(0);" class="refill-btn" id="refill-orders-btn">Refill All Orders</a>
                        </div>
                        <div class="search-section">
                            <div class="search-group">
                                <select class="search-select" name="search_type" id="search_type">
                                    <option value="all">All</option>
                                    <option value="order_id">Order ID</option>
                                    <option value="link">Link</option>
                                    <option value="username">Username</option>
                                    <option value="service_id">Service ID</option>
                                    <option value="external_id">External ID</option>
                                    <option value="provider">Provider</option>
                                    <option value="ip_address">IP address</option>
                                </select>
                                <div class="search-input-wrapper">
                                    <input type="search" class="search-input" placeholder="Search..." id="searchFilter">
                                </div>
                                <!-- <button class="go-btn" type="button">Go</button> -->
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </div>

        <div class="card-body padding-top-0" style="padding-top: 0px !important;">
            <div class="table-responsive custom-row order-all-div">
                <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7 display_in_mobile kt_table_users" id="kt_table_orders">
                    <thead>
                        <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                            <th class="checkAll-th">
                                <div class="checkAll-holder">
                                    <input type="checkbox" id="checkAll-orders">
                                    <input type="hidden" id="checkAllText" value="order">
                                </div>
                                <div class="action-block">
                                    <ul class="action-list">
                                        <li>
                                            <span class="countOrders"></span> Orders Selected
                                        </li>

                                        <li>
                                            <div class="dropdown">
                                                <button class="btn btn-secondary border dropdown-toggle px-2 py-0" 
                                                    type="button" 
                                                    id="dropdownMenuButton1" 
                                                    data-bs-toggle="dropdown" 
                                                    aria-expanded="false">
                                                    Actions
                                                </button>
                                                
                                                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                    <li>
                                                        <a class="dropdown-item text-capitalize bulkorder" 
                                                            data-type="resend" 
                                                            href="javascript:void(0)" 
                                                            id="resend_selected">
                                                            Resend selected orders
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-capitalize bulkorder" 
                                                            data-type="resend_all" 
                                                            href="javascript:void(0)" 
                                                            id="resend_all">
                                                            Resend All Failed orders
                                                        </a>
                                                    </li>

                                                    <li class="dropdown-submenu">
                                                        <a class="dropdown-item text-capitalize dropdown-toggle" href="javascript:void(0)">
                                                            Change status
                                                        </a>
                                                        <ul class="dropdown-menu overwrite__DropdownMenuStyle">
                                                            <li>
                                                                <a class="dropdown-item text-capitalize bulkorder" 
                                                                    data-type="pending" 
                                                                    href="javascript:void(0)">
                                                                    Pending
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a class="dropdown-item text-capitalize bulkorder" 
                                                                    data-type="inprogress" 
                                                                    href="javascript:void(0)">
                                                                    In progress
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a class="dropdown-item text-capitalize bulkorder" 
                                                                    data-type="processing" 
                                                                    href="javascript:void(0)">
                                                                    Processing
                                                                </a>
                                                            </li>

                                                            <li>
                                                                <a class="dropdown-item text-capitalize bulkorder" 
                                                                    data-type="completed" 
                                                                    href="javascript:void(0)">
                                                                    Completed
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-capitalize bulkorder" 
                                                            data-type="canceled" 
                                                            href="javascript:void(0)">
                                                            Cancel and refund
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-capitalize" id="copy_id" href="javascript:void(0)">
                                                            Copy Order Ids
                                                        </a>
                                                    </li>

                                                    <li>
                                                        <a class="dropdown-item text-capitalize" id="copy_api" href="javascript:void(0)">
                                                            Copy API Order Ids
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </li>
                                    </ul>
                                </div>
                            </th>
                            <th class="text-dark fw-bold">ID</th>

                            <th class="text-dark fw-bold">User</th>

                            <th class="text-dark fw-bold">Charge</th>

                            <th class="min-w-50px text-dark fw-bold">Link</th>

                            <th class="text-dark fw-bold">Start Count</th>

                            <th class="text-dark fw-bold">Quantity</th>

                            <th class="text-dark fw-bold">
                                <div class="form-group min-w-150px material-select-wrapper">
                                    <select class="form-control padding-top-bottom-0 material-select mb-1 mt-1 border-0" name="service_list[]" id="service_list" multiple>
                                        <option value="">All Orders {{ array_sum($orderCounts) }}</option>
                                        @foreach ($services as $service)
                                            <option value="{{ $service->service_id }}" data-badge="" @if ($service->service_type == 1) style="color: #c1c1c1;" @endif>
                                                {{ trim($service->service_name) }} ({{ trim($serviceOrderCounts[$service->service_id] ?? 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <!-- <select name="cars" id="cars">
                                        <option value="volvo">Volvo</option>
                                        <option value="saab">Saab</option>
                                        <option value="mercedes">Mercedes</option>
                                        <option value="audi">Audi</option>
                                    </select> -->
                                    <!-- <select id="service_select2" style="width: 100%">
                                        <option value="">Select a service</option>
                                        @foreach($services as $service)
                                            <option value="{{ $service->service_id }}" data-badge="" @if ($service->service_type == 1) style="color: #c1c1c1;" @endif>
                                                {{ trim($service->service_name) }} ({{ trim($serviceOrderCounts[$service->service_id] ?? 0) }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div>
                                        <label for="sort_order">Sort Order:</label>
                                        <select id="sort_order">
                                            <option value="asc">Ascending</option>
                                            <option value="desc">Descending</option>
                                        </select>
                                    </div> -->

                                </div>
                            </th>

                            <th class="text-dark fw-bold">Status</th>

                            <th class="text-dark fw-bold">Remains</th>

                            <th class="text-dark fw-bold">Live Count</th>

                            <th class="min-w-80px text-dark fw-bold">Created</th>

                            <th class="p-0">
                                <div class="form-group min-w-60px material-select-wrapper">
                                    <select class="form-control border-0" name="filter_mode" aria-invalid="false" id="filter_mode">
                                        <option value="">Mode</option>
                                        <option value="manual" data-badge="">Manual</option>
                                        <option value="auto" data-badge="">Auto</option>
                                    </select>
                                </div>
                            </th>

                            <th class="min-w-80px text-dark fw-bold"></th>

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

        </div>
    </div>

    <div class="modal fade" id="orderDetails" tabindex="-1" role="dialog" aria-labelledby="orderDetailsTitle"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-body">

                </div>

            </div>

        </div>

    </div>

    <div class="modal fade" id="updatOrderStatus" tabindex="-1" role="dialog" aria-labelledby="updatOrderStatus"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <div class="modal-header">

                    <h2>Update Order Status</h2>

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal" aria-label="Close">

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                        <span class="svg-icon svg-icon-1">

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                xmlns="http://www.w3.org/2000/svg">

                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                    transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                    transform="rotate(45 7.41422 6)" fill="currentColor" />

                            </svg>

                        </span>

                        <!--end::Svg Icon-->

                    </div>

                </div>

                <div class="modal-body">

                </div>



            </div>

        </div>

    </div>

    <div class="modal fade" id="orderPartial" tabindex="-1" role="dialog" aria-labelledby="editUserTitle" aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('admin.orders.updateOrderRemains') }}" method="POST" id="orderPartialForm">

                    <div class="modal-header">

                        <h2>Mark Partial</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal" aria-label="Close">

                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                            <span class="svg-icon svg-icon-1">

                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                    xmlns="http://www.w3.org/2000/svg">

                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                        transform="rotate(45 7.41422 6)" fill="currentColor" />

                                </svg>

                            </span>

                            <!--end::Svg Icon-->

                        </div>

                    </div>

                    <div class="modal-body">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="orderRemains" tabindex="-1" role="dialog" aria-labelledby="editUserTitle" aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <!-- <form action="{{ route('admin.orders.updateOrderRemainCount') }}" method="POST"  id="orderRemainCountForm"> -->
                <form action="javascript:void(0)" method="POST"  id="orderRemainForm">

                    <div class="modal-header">

                        <h2>Order Remains</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal"

                            aria-label="Close">

                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                            <span class="svg-icon svg-icon-1">

                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                    xmlns="http://www.w3.org/2000/svg">

                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                        transform="rotate(45 7.41422 6)" fill="currentColor" />

                                </svg>

                            </span>

                            <!--end::Svg Icon-->

                        </div>

                    </div>

                    <div class="modal-body">

                        <input type="text" name="order_remains" class="form-control" id="order_remains" required>

                        <input type="hidden" id="remain_order_id" name="remain_order_id">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="orderStartCount" tabindex="-1" role="dialog" aria-labelledby="editUserTitle"

        aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('admin.orders.updateOrderStartCount') }}" method="POST"

                    id="orderRemainCountForm">

                    @csrf

                    @method('post')

                    <div class="modal-header">

                        <h2>Order Start Count</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal"

                            aria-label="Close">

                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                            <span class="svg-icon svg-icon-1">

                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                    xmlns="http://www.w3.org/2000/svg">

                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                        transform="rotate(45 7.41422 6)" fill="currentColor" />

                                </svg>

                            </span>

                            <!--end::Svg Icon-->

                        </div>

                    </div>

                    <div class="modal-body">

                        <input type="text" name="order_start" class="form-control" id="order_start" required>

                        <input type="hidden" id="remain_start_id" name="remain_order_id">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="button" class="btn btn-primary" id="orderStartCountFormSubmit">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="orderUrl" tabindex="-1" role="dialog" aria-labelledby="orderUrl" aria-hidden="true"

        data-bs-backdrop='static'>

        <div class="modal-dialog" role="document">

            <div class="modal-content">

                <form action="{{ route('admin.orders.updateorderUrl') }}" method="POST" id="updateorderUrl">

                    <div class="modal-header">

                        <h2>Order URL</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal"

                            aria-label="Close">

                            <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                            <span class="svg-icon svg-icon-1">

                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none"

                                    xmlns="http://www.w3.org/2000/svg">

                                    <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1"

                                        transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                    <rect x="7.41422" y="6" width="16" height="2" rx="1"

                                        transform="rotate(45 7.41422 6)" fill="currentColor" />

                                </svg>

                            </span>

                            <!--end::Svg Icon-->

                        </div>

                    </div>

                    <div class="modal-body">

                        <input type="text" name="order_url" class="form-control" id="order_url" required>

                        <input type="hidden" id="url_order_id" name="order_id">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="confirmChange" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

        <!--begin::Modal dialog-->

        <div class="modal-dialog modal-dialog-centered">

            <!--begin::Modal content-->

            <div class="modal-content">

                <!--begin::Modal header-->

                <div class="modal-header">

                    <!--begin::Modal title-->

                    <h2>Do you confirm that you wish to continue?</h2>

                    <!--end::Modal title-->

                </div>

                <!--end::Modal header-->

                <!--begin::Modal body-->

                <div class="modal-body">

                    <input type="hidden" id="bulkStatus" name="bulkStatus" value="">

                    <div class="mx-auto">

                        <a class="btn btn-primary" href="javascript:void(0)" id="confirmYes">Yes</a>

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>

                    </div>

                </div>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

    <div class="modal fade" tabindex="-1" id="showOrderCommentsModal">

        <div class="modal-dialog">

            <div class="modal-content" id="showOrderCommentsModalContent">

            </div>

        </div>

    </div>
</div>

    <!-- <div id="loader" class="loader">
        <div class="spinner"></div>
    </div> -->

@endsection
@section('script')
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script>
        var table = '';
        var tableId = '#kt_table_orders';

        $(document).ready(function() {
            const params = new URLSearchParams(window.location.search);
            const id = params.get('id');

            $('#filter_status').select2({

                minimumResultsForSearch: -1,

                templateResult: function(data, container) {

                    if (!data.id) {
                        return data.text;
                    }

                    var badge = $(data.element).data('badge');

                    return $('<span>' + data.text +

                        '</span><span class="badge rounded-pill bg-secondary p-1 ms-2">' + badge +

                        '</span>');

                }
            });

            fetchData();

            $('#service_list').select2({
                placeholder: 'Select Services',
                allowClear: true,
                closeOnSelect: false,
                templateSelection: function (data, container) {
                    let count = $('#service_list').val() ? $('#service_list').val().length : 0;
                }
            }).on("change", function() {
                fetchData(null, $(this).val());
                let count = $(this).val() ? $(this).val().length : 0;
                $("#select2-service_list-container").html(count === 0 ? "" : count + " selected");
            });

            $('.dataTables_length').appendTo('.custom-row > .pagination_display');
            $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

            setTimeout(() => {
                $("#service_list").css("visibility", "visible");
            }, 100);
        });

        function fetchData(OrderStatus = null, searchType = null, uniqueArr = null, searchFilter = null) {
            const params = new URLSearchParams(window.location.search);
            const id = params.get('id');
            
            if ($.fn.dataTable.isDataTable(tableId)) {
                $(tableId).DataTable().destroy();
            }

            table = $(tableId).DataTable({
    
                "lengthMenu": [100, 500, 1000],
    
                "deferRender": true,
    
                "processing": true,
    
                "serverSide": true,
    
                serverSide: true,
    
                paging: true,
    
                info: false, 
    
                language: {
    
                    lengthMenu: "Display_MENU_",
    
                },
    
                responsive: true,
    
                ajax: {
    
                    url: "{{ route('admin.orders') }}",
    
                    data: function(d) {
    
                        d.filter_status = OrderStatus,
    
                        d.filter_mode = $('#filter_mode option:selected').val(),
    
                        d.service_list = uniqueArr,
    
                        d.search_type = searchType,
    
                        d.search = searchFilter,

                        d.candidate_id = id
                    },
    
                },
    
                columns: [{
    
                        data: 'selectOrder',
    
                        name: 'selectOrder',
    
                        orderable: false
    
                    }, 
    
                    {
    
                        data: 'ID',
    
                        name: 'ID',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'User',
    
                        name: 'User',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'Charge',
    
                        name: 'Charge',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'Link',
    
                        name: 'Link',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'StartCount',
    
                        name: 'StartCount',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'order_quantity',
    
                        name: 'order_quantity',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'Service',
    
                        name: 'Service',
    
                        orderable: false
    
                    },
    
                    {
    
                        data: 'Status',
    
                        name: 'Status',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'Remains',
    
                        name: 'Remains',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'LiveCount',
    
                        name: 'LiveCount',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'Created',
    
                        name: 'Created',
    
                        orderable: true
    
                    },
    
                    {
    
                        data: 'mode',
    
                        name: 'mode',
    
                        orderable: false
    
                    },
    
                    {
    
                        data: 'action',
    
                        name: 'action',
    
                        orderable: true
    
                    },
    
                ],
    
                initComplete: function(settings, json) {
    
                    const orderCounts = json.orderCounts;
                 
                    $('#filter_status option').each(function() {
    
                        const status = $(this).val();
    
                        const count = orderCounts[status] || 0;
    
                        $(this).attr('data-badge', count);
    
                    });
    
                },
    
                createdRow: function(row, data, index) {
    
    
    
                    if (data['Status'] == 'Failed') {
    
                        $(row).attr('style', 'background-color:var(--bs-danger-light)');
    
                    }
    
                }
    
            });
        }

        $('#search_type').change(function() {
            var selectedType = $(this).val();
            fetchData(null, selectedType, null, null);
        });

        let typingTimer;

        $('#searchFilter').on('keyup', function () {
            var searchFilter = $(this).val();
            var searchType = $('#search_type').val();

            fetchData(null, searchType, uniqueArr = null, searchFilter);
        })

        var currentRequest = null;

        $(document).on('change', '#filter_status', function() {
            var OrderStatus = $(this).val();
            fetchData(OrderStatus, searchType = null, uniqueArr = null, searchFilter = null);

            // table.ajax.reload();

        });

        $(document).on('change', '#filter_mode', function() {

            table.ajax.reload();

        });

        $(document).on('change', '#service_list', function() {

            table.ajax.reload();

        });

        $('#refill-orders-btn').click(function() {

            //$.LoadingOverlay("show");

            currentRequest = jQuery.ajax({

                type: 'GET',

                url: "{{ route('admin.orders.refillAllOrders') }}",

                dataType: 'JSON',

                beforeSend: function() {

                    if (currentRequest != null) {

                        currentRequest.abort();

                    }

                },

                success: function(data) {

                    //$.LoadingOverlay("hide");

                    if (data.errors) {

                        var errors = data.errors;

                        $.each(errors, function(i, val) {

                            $('.broadcast_message_errors').append(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                val[0] + '</div>');

                        })

                    } else if (data.status == 0) {
                        toastr.error(data.message, 'Error');
                        // $('.broadcast_message_errors').html(

                        //     '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //     data.message + '</div>');

                    } else {
                        toastr.success(data.message, 'Success');
                        // $('.broadcast_message_success').html(

                        //     '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                        //     data.message + '</div>');

                        $('#broadcastMessageForm')[0].reset();

                        setTimeout(function() {

                            $('#kt_modal_broadcast_message').modal('hide')

                        }, 3000)

                    }

                    $('.modal').animate({

                        scrollTop: 0

                    }, 1000);

                    setTimeout(() => {
                        toastr.error('', 'Error');
                        toastr.success('', 'Success');
                        // $('.broadcast_message_errors').html('');

                        // $('.broadcast_message_success').html('');

                    }, 3000);

                },

                error: function(e) {

                    // Error

                    //$.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        });

        $(document).on('click', '.order-details-btn', function() {

            //$.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: {

                    'id': id

                },

                url: "{{ route('admin.orders.orderDetails') }}",

                beforeSend: function() {

                    if (currentRequest != null) {

                        currentRequest.abort();

                    }

                },

                success: function(data) {

                    //$.LoadingOverlay("hide");

                    $('#orderDetails .modal-body').html(data.html);
                    // $('#orderDetails .modal-body').html(data);

                    $('#orderDetails').modal('show')

                },

                error: function(e) {

                    // Error

                    //$.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        });

        $(document).on('click', '.order-partial-btn', function() {

            var id = $(this).attr('data-id');

            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.orders.orderPartial') }}",

                dataType: 'JSON',

                processData: false,

                contentType: false,

                beforeSend: function() {
                    if (currentRequest != null) {
                        currentRequest.abort();
                    }
                },

                success: function(data) {
                    $('#orderPartial .modal-body').html(data.htmls)
                    $('#orderPartial').modal('show')
                },

                error: function(e) {

                    // Error

                    //$.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        });

        $(document).on('click', '.edit-remaincount-btn', function() {

            $('#order_remains').val($(this).text());

            $('#remain_order_id').val($(this).data("id"));

            $('#orderRemains').modal('show');

        });

        $(document).on('click', '.edit-orderurl-btn', function() {

            //$.LoadingOverlay("show");

            $('#order_url').val($(this).data("url"));

            $('#url_order_id').val($(this).data("id"));

            //$.LoadingOverlay("hide");

            $('#orderUrl').modal('show');

        });

        $(document).on('click', '.edit-startcount-btn', function() {

            //$.LoadingOverlay("show");

            $('#order_start').val($(this).data('startcount'));

            $('#remain_start_id').val($(this).data("id"));

            //$.LoadingOverlay("hide");

            $('#orderStartCount').modal('show');

        });

        $(document).on('click', '#orderStartCountFormSubmit', function(e) {

            e.preventDefault();

            //$.LoadingOverlay("show");

            var formData = $(this).closest('form').serialize();

            $.ajax({

                url: "{{ route('admin.orders.updateOrderStartCount') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    table.ajax.reload();

                    //$.LoadingOverlay("hide");

                    if (response.success) {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                    }
                },

                error: function(error) {

                    //$.LoadingOverlay("hide");

                    console.log(error);

                }

            });

            $('#orderStartCount').modal('hide');

        });

        $(document).on('submit', '#orderRemainForm', function(e) {

            e.preventDefault();

            //$.LoadingOverlay("show");

            var formData = $(this).closest('form').serialize();

            $.ajax({

                url: "{{ route('admin.orders.updateOrderRemainCount') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    //$.LoadingOverlay("hide");
                    
                    if (response.success == "true") {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload();
                        $('#orderRemains').modal('hide');
                    } else {
                        toastr.error(response.message, 'Error');
                        $('#orderRemains').modal('show');
                    }
                },

                error: function(error) {

                    //$.LoadingOverlay("hide");

                    console.log(error);

                }

            });

            $('#orderStartCount').modal('hide');

        });

        $(document).on('click', '.update-orderstatus-btn', function() {
            //$.LoadingOverlay("show");

            currentRequest = jQuery.ajax({

                type: 'GET',

                url: "{{ url('admin/orders/getOrderStatusForUpdate/') }}" + "/" + $(this).data("id"),

                beforeSend: function() {

                    if (currentRequest != null) {

                        currentRequest.abort();

                    }

                },

                success: function(data) {

                    //$.LoadingOverlay("hide");

                    $('#updatOrderStatus .modal-body').html(data);

                    $('#updatOrderStatus').modal('show');

                },

                error: function(e) {

                    // Error

                    //$.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        });

        $(document).on('click', '#updateOrderStatusFormSubmit', function(e) {

            e.preventDefault();

            //$.LoadingOverlay("show");

            var formData = $(this).closest('form').serialize();

            $.ajax({

                url: "{{ route('admin.orders.updateOrderStatus') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    if(response.success == "true"){
                        toastr.success(response.message, 'Success');
                        fetchData(null)
                        // table.ajax.reload();
                    }else{
                        toastr.error(response.message, 'Error');
                    }
                   

                    //$.LoadingOverlay("hide");
                },

                error: function(error) {

                    //$.LoadingOverlay("hide");

                    console.log(error);

                }

            });
            $('#updatOrderStatus').modal('hide');

        });

        $(document).on('click', '.sync_count', function() {

            var id = $(this).data("id");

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

                    "url": '{{ route("admin.getInstaFeed") }}',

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

        $("#checkAll-orders").click(function() {

            if ($(this).prop('checked') == true) {

                $('.selectOrder').not(this).prop('checked', true);

            } else {

                $('.selectOrder').not(this).prop('checked', false);

            }

            var count = $('.selectOrder').filter(':checked').length;

            $('.countOrders').html(count);

            $("#resend_selected").hide();

            $("#resend_all").hide();

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

                var status = $('#filter_status option:selected').val()

                if (status == "fail") {

                    $("#resend_selected").show();

                }

                if (status == "") {

                    $("#resend_all").show();

                }

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

                $("#resend_selected").hide();

                $("#resend_all").hide();

            }

        });

        $(document).on('click', '.selectOrder', function() {

            var count = $('.selectOrder').filter(':checked').length;

            $('.countOrders').html(count);

            $("#resend_selected").hide();

            $("#resend_all").hide();

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

                var status = $('#filter_status option:selected').val();

                $("#resend_selected").show();

                if (status == "fail") {

                    $("#resend_selected").show();

                }

                if (status == "") {

                    $("#resend_all").show();

                }

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

                $("#resend_selected").hide();

                $("#resend_all").hide();

            }

        });

        $('.bulkorder').click(function() {

            var status = $(this).attr("data-type");

            $("#bulkStatus").val(status);

            $("#confirmYes").removeAttr('href');

            $("#confirmChange").modal('show');

        });

        $("#confirmYes").on("click", function() {

            var checkedCheckboxes = $("input.selectOrder:checked");
            var selectedOrderIds = [];
            checkedCheckboxes.each(function() {

                var orderId = $(this).data("id");

                var apiId = $(this).data('api-id');

                selectedOrderIds.push(orderId);

            });

            var bulkStatus = $("#bulkStatus").val();

            $.ajax({

                method: "POST",

                url: "{{ route('admin.orders.update_orders_multi_action') }}",

                data: {

                    order_ids: selectedOrderIds,

                    status: bulkStatus

                },

                success: function(response) {
                    if (response.success) {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                    }

                    table.ajax.reload();

                    $('#checkAll-orders').prop('checked', false);

                    $('.checkAll-th').removeClass("show-action-menu");

                },

                error: function(xhr, status, error) {

                    console.error(xhr.responseText);

                },

                complete: function() {

                    $("#confirmChange").modal("hide");

                }

            });

        });

        $('#copy_id').click(function() {
            var checkedCheckboxes = $("input.selectOrder:checked");
            let ids = "";
            checkedCheckboxes.each(function() {
                ids += " " + $(this).data('id') + ",";
            });
            toastr.success('Ids copy', 'Success');
            navigator.clipboard.writeText(ids);
        });

        $('#copy_api').click(function() {
            var checkedCheckboxes = $("input.selectOrder:checked");
            let ids = "";
            checkedCheckboxes.each(function() {
                ids += " " + $(this).data('api-id') + ",";
            });
            toastr.success('Ids copy', 'Success');
            navigator.clipboard.writeText(ids);
        });

        $(document).on('click', '.order-comments-modal', function() {

            //$.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);



            $.ajax({

                method: "POST",

                url: "{{ route('admin.orders.show_order_comments_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#showOrderCommentsModalContent').html(response.content);

                    //$.LoadingOverlay("hide");

                    $('#showOrderCommentsModal').modal('show');

                },

                error: function(error) {

                    //$.LoadingOverlay("hide");

                }

            });

        });

        $("#orderPartialForm").validate({
            rules: {
                order_remains: {
                    required: true
                }
            },
            messages: {},

            submitHandler: function(form) {

                //$.LoadingOverlay("show");

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.orders.updateOrderRemains') }}",

                    dataType: 'JSON',

                    processData: false,

                    contentType: false,

                    beforeSend: function() {

                        if (currentRequest != null) {

                            currentRequest.abort();

                        }

                    },

                    success: function(data) {

                        //$.LoadingOverlay("hide");

                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#orderPartial').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                        }

                        table.ajax.reload()

                    },

                    error: function(e) {
                        //$.LoadingOverlay("hide");
                        return false;
                    }

                });

                return false;

            }
        });

        function changeStatusSwal(orderId, status){
            Swal.fire({
                title: 'Are you sure?',
                text: 'Do you want to change the status of order ' + orderId + ' to ' + status + '?',
                icon: 'warning',
                showCancelButton: true,
                confirmButtonText: 'Yes, change it!',
                cancelButtonText: 'No, cancel!',
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajax({
                        url: "{{route('admin.orders.updateOrderStatus')}}",
                        type: 'POST',
                        data: {
                            order_id: orderId,
                            status: status,
                            _token: '{{ csrf_token() }}'  // Include CSRF token if you're using Laravel
                        },
                        success: function(response) {
                            // Handle success response
                            if (response.success) {
                                Swal.fire('Success', 'Order status updated successfully!', 'success');
                                fetchData(null)
                            } else {
                                Swal.fire('Error', 'Failed to update the order status.', 'error');
                            }
                        },
                        error: function(xhr, status, error) {
                            // Handle AJAX error
                            Swal.fire('Error', 'An error occurred. Please try again.', 'error');
                        }
                    });
                    // Proceed with the action, e.g., send an AJAX request to update the order status
                    // Example: updateOrderStatus(orderId, status);
                }
            });
        }

        $(document).on('click', '.sub-dropdown > a', function(e) {
            e.preventDefault(); 
            $(this).next(".sub-dropdown-content").css('display','block');
            $(this).parent().parent().addClass('show');
        });

    </script>

@endsection

