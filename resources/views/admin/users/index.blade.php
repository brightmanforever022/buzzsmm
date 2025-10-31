@extends('admin.layouts.app')
@section('style')
<meta name="csrf-token" content="{{ csrf_token() }}">
<link rel="stylesheet" href="{{asset('public/assets/admin/css/page-datatable-custom-css.css')}}">
<style>

    .bg-alpha {

        background-color: #fff;

    }



    .thead {

        height: 50px !important;

        border-bottom: 1px solid #cbcdd1 !important;

        margin-bottom: 10px !important;

    }



    td {

        padding-top: 20px !important;

        padding-bottom: 5px !important;

    }



    tr.border_bottom td {

        border-bottom: 1px solid #cbcdd1 !important;

    }



    .textCol {

        max-width: 200px !important;

    }



    .show-actions-block .action-block {

        opacity: 1;

        z-index: 1;

    }



    .dropdown-submenu {

        position: relative !important;

    }



    .dropdown-submenu>.dropdown-menu {

        top: 0 !important;

        left: 0 !important;

        right: 0 !important;

        margin-top: -6px !important;

        width: fit-content;

    }



    .dropdown-submenu>a:after {

        right: 20px !important;

        left: auto !important;

        transform: rotate(0) !important;

    }



    /* rotate caret on hover */

    .dropdown-menu>li>a:hover:after {

        text-decoration: underline !important;

        transform: rotate(-90deg) !important;

    }

    .table.gs-7 th:first-child{

        padding-left: 0.75rem !important;

    }

    .inline-text label.checkbox-inline {

        display: block;

        margin: 5px 0px;

    }

    .inline-text label.checkbox-inline input.access {

        margin-right: 8px;

    }

    [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
        background-color: #141418;
        color: #fff;
    }

    button.btn.btn-default {
        border: 1px solid var(--bs-gray-300) !important;
        border-radius: 0px 5px 5px 0px;
    }

    .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon){
        padding: 5px calc(1.5rem + 1px);
    }

    .form-group__service-name{
        font-size: 14px;
    }

    .btn.btn-primary:hover:not(.btn-active) {
        background-color: #00000066 !important;
        color: #fff !important;
    }
    .dropdown {
        position: relative;
        display: inline-block;
    }

    #status-dropdown-menu {
        display: none;
        position: absolute;
        top: 100%; 
        left: 0;
        right: 0;
        background-color: white;
        border: 1px solid #ccc;
        z-index: 100;
        width: 100%;
        padding: 0;
    }

    #status-dropdown-menu .dropdown-item {
        padding: 5px 10px;
        cursor: pointer;
    }

    #status-dropdown-menu .dropdown-item:hover {
        background-color: #f0f0f0;
    }

    .dropdown-toggle::after{
        display: none;
    }

    .table.gs-7 td:first-child{
        padding-left: 10px;
    }
    tr.background-gray {
        background-color: #cfcfcf2e !important;
    }
    .action-block{
        top: 10px;
    }

    .card .card-header{
        min-height: 50px;
    }

    #kt_table_users_wrapper .row:first-child {
        display: none;
    }

    #kt_table_users_wrapper .row:last-child {
        display: none;
    }

    button#dropdown-status {
        border: 1px solid #cfcfcf !important;
        background: #cfcfcf24;
        border-radius: 0.475rem;
    }

    a.social_icons {
        margin: 0px 4px;
    }

    a.social_icons i {
        font-size: 13px;
        color: #000;
    }

    .all_social_link {
        display: flex;
    }

    a.social_icons.disabled i {
        color: #919090;
    }

    .tooltip-inner {
        background-color: #000 !important;
        color: #fff !important;
        font-weight: normal;
    }

    .tooltip .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=right] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=left] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=bottom] .tooltip-arrow::before {
        border-top-color: black !important;
        /* background-color: #000 !important; */
    }
    a.add-payment-btn {
        color: #000;
    }
    /*Dark mode fix for action-list */
    [data-bs-theme=dark] .action-list,
    [data-bs-theme=dark] .action-list li {
        color: #f1f1f1 !important;                /* readable text */
        border-color: #444 !important;            /* softer dark borders */
    }
    
    /* Dropdown menu inside action-list in dark mode */
    [data-bs-theme=dark] .action-list .dropdown-menu {
        background-color: #2a2a3c !important;  /* dark dropdown */
        border: 1px solid #444 !important;
    }
    
    [data-bs-theme=dark] .action-list .dropdown-menu .dropdown-item {
        color: #e0e0e0 !important;
    }
    
    [data-bs-theme=dark] .action-list .dropdown-menu .dropdown-item:hover {
        background-color: #3a3a4c !important;
        color: #fff !important;
    }
       /*Dark Mode: Fix "checkAll-th" action header cell */
    [data-bs-theme=dark] #kt_table_users th.checkAll-th,
    [data-bs-theme=dark] #kt_table_orders th.checkAll-th {
        background-color: #2a2a3c !important;  /* keep dark bg */
        color: #f1f1f1 !important;             /* light text */
        border-bottom: 1px solid #444 !important;
    }
    
    /* also make sure dropdown/action menu inside it matches */
    [data-bs-theme=dark] .action-list,
    [data-bs-theme=dark] .action-list li,
    [data-bs-theme=dark] .action-list .dropdown-menu {
        background-color: #2a2a3c !important;
        color: #f1f1f1 !important;
        border: 1px solid #444 !important;
    }
    
    /* Dark Mode: Dropdown menus */
    [data-bs-theme=dark] .dropdown-menu {
        background-color: #2a2a3c !important;  /* dark background */
        color: #f1f1f1 !important;             /* light text */
        border: 1px solid #444 !important;
    }
    
    /* Dark Mode: Dropdown items */
    [data-bs-theme=dark] .dropdown-menu .dropdown-item {
        color: #f1f1f1 !important;  
    }
    
    /*Dark Mode: Hover/active state */
    [data-bs-theme=dark] .dropdown-menu .dropdown-item:hover,
    [data-bs-theme=dark] .dropdown-menu .dropdown-item:focus,
    [data-bs-theme=dark] .dropdown-menu .dropdown-item.active {
        background-color: #3a3a4c !important;  /* slightly lighter dark */
        color: #fff !important;
    }
        /*Apply modern font & styling to entire DataTable */
    #kt_table_users.dataTable,
    #kt_table_users.dataTable th,
    #kt_table_users.dataTable td {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
        font-size: 14px !important;
        line-height: 1.5 !important;
        color: #333 !important; /* default text for light mode */
        padding: 6px 4px !important;
        padding-top: 6px !important; 
        padding-bottom: 6px !important; /* tightened spacing */
        vertical-align: middle !important; /* align to top */
    }
    
    /* Header style (light mode) */
    #kt_table_users.dataTable th {
        font-weight: 500 !important;   /* semi-bold but softer */
        font-size: 14.5px !important;
        color: #000 !important;
        border-bottom: 2px solid #ddd !important;
        background-color: #f8f8f8 !important;
    }
    
    /* Body cell style (light mode) */
    #kt_table_users.dataTable td {
        font-weight: 400 !important;
        border-color: 1px #ccc !important;
        background-color: #fff !important;  /* Light mode only */
        color: #333 !important;
    }
    
    /* Dark Mode Overrides */
    [data-bs-theme=dark] #kt_table_users.dataTable,
    [data-bs-theme=dark] #kt_table_users.dataTable th,
    [data-bs-theme=dark] #kt_table_users.dataTable td {
        color: #f1f1f1 !important;  /* light text */
    }
    
    /*Fix dark mode bubble issue */
    [data-bs-theme=dark] #kt_table_users.dataTable td {
        border-color: #333 !important;
        background-color: #1e1e2d !important;  /* dark background instead of white */
    }
    [data-bs-theme=dark] #kt_table_users.dataTable th {
        background-color: #2a2a3c !important; /* dark header */
        color: #ffffff !important;
        border-bottom: 1px solid #444 !important;
    }
    


</style>
<link href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.css" rel="stylesheet"/>
@endsection
@section('content')
<?php
    $access = Session::get('access');
    $access = json_decode($access);
    $usertype = Session::get('type');
?>

<div class="card">

    <!--begin::Card header-->

    <div class="card-header border-0">

        <!--begin::Card title-->

        <div class="row w-100 full-width">

                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">

                    <div class="d-flex">

                        @if((isset($access->users_add_user) && $access->users_add_user) || $usertype == 'admin')

                        <div class="ms-1"><a href="javascript:void(0)" class="btn btn-sm btn-sky" data-bs-toggle="modal" data-bs-target="#kt_modal_create_user">Add User</a></div>

                        @endif

                        @if((isset($access->users_export_user) && $access->users_export_user) || $usertype == 'admin')

                        <div class="ms-1"><a href="javascript:void(0)" class="btn btn-sm btn-sky" data-bs-toggle="modal" data-bs-target="#kt_modal_export_user">Export User</a></div>

                        @endif

                        @if((isset($access->users_send_broadcast) && $access->users_send_broadcast) || $usertype == 'admin')

                        <!-- <div class="ms-1"><a href="javascript:void(0)" class="btn btn-sm fw-semibold btn-sky kt_modal_broadcast_message_btn">Send Broadcast</a></div> -->

                        @endif
                    </div>

                </div>

                <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                    <div id="kt_table_users_filter_top" class="dataTables_filter_custom">
                        <input type="search" class="form-control form-control-sm" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users">
                    </div>
                </div>

            </div>

        <div id="alertMessages"></div>
    </div>

    <div class="card-body padding-top-0" style="padding-top: 0px !important;">

        <div class="table-responsive custom-row">

            <table class="table table-rounded table-row-bordered table-row-gray-300 gy-7 gs-7 display_in_mobile kt_table_users row_6" id="kt_table_users">
                <thead>
                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">

                        <th class="checkAll-th">

                            <div class="checkAll-holder">
                                <input type="checkbox" id="checkAll-users">
                            </div>
                            <div class="action-block">
                                <ul class="action-list">
                                    <li><span class="countUsers"></span> Users Selected</li>
                                    <li>

                                        <div class="dropdown">

                                            <button class="btn btn-default border dropdown-toggle px-2 py-0" type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown" aria-expanded="false">

                                                Actions

                                            </button>

                                            <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">

                                                <li><a class="dropdown-item text-capitalize bulkorder" data-type="suspend" href="javascript:void(0)">Suspend all</a></li>

                                                <li><a class="dropdown-item text-capitalize bulkorder" data-type="activate" href="javascript:void(0)">Activate all</a></li>

                                                <li><a class="dropdown-item text-capitalize bulkorder" data-type="delete_rates" href="javascript:void(0)">Delete custom rates</a></li>

                                                <li><a class="dropdown-item text-capitalize copy_rates_li" id="copyRates" data-type="copy_rates" href="javascript:void(0)">Copy rates from user</a></li>

                                                <li class="dropdown-submenu"><a class="dropdown-item text-capitalize dropdown-toggle" href="javascript:void(0)">Details</a>

                                                    <ul class="dropdown-menu">

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Total Users:

                                                                <b><span id="details_t_users"></span></b>

                                                            </p>

                                                        </li>

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Total Disabled

                                                                Users: <b><span id="details_d_users"></span></b>

                                                            </p>

                                                        </li>

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Total Available

                                                                Funds: <b><span id="details_t_funds"></span></b></p>

                                                        </li>

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Total Negative

                                                                Balance:

                                                                <b><span id="details_n_funds"></span></b>

                                                            </p>

                                                        </li>

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Users With

                                                                Negative Balance:

                                                                <b><span id="details_n_users"></span></b>

                                                            </p>

                                                        </li>

                                                        <li>

                                                            <p class="dropdown-item text-capitalize">Users With 0

                                                                Balance:: <b><span id="details_zero_users"></span></b></p>

                                                        </li>

                                                    </ul>

                                                </li>

                                            </ul>

                                        </div>

                                    </li>
                                </ul>
                            </div>

                        </th>

                        <th class="text-dark fw-bold">ID</th>

                        <th class="text-dark fw-bold">Username</th>

                        <th class="text-dark fw-bold">Email</th>

                        <th class="text-dark fw-bold"></th>

                        <!-- <th class="text-dark fw-bold">Phone</th> -->

                        <th class="text-dark fw-bold">
                            <div class="dropdown btn-group btn-group-default">
                                <button id="dropdown-status" class="custom__filter-dropdown--button request__button dropdown-toggle btn btn-default" type="button">
                                    Statuses
                                </button>
                                <ul class="dropdown-menu" id="status-dropdown-menu" role="menu">
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" value="Active" class="status-checkbox"> Active <span>({{$active}})</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" value="Suspended" class="status-checkbox"> Suspended <span>({{$suspended}})</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" value="Unconfirmed" class="status-checkbox"> Unconfirmed <span>({{$unconfirmed}})</span>
                                        </label>
                                    </li>
                                    <li>
                                        <label class="dropdown-item">
                                            <input type="checkbox" value="Malicious" class="status-checkbox"> Malicious <span>({{$malicious}})</span>
                                        </label>
                                    </li>
                                </ul>
                            </div>
                        </th>

                        <th class=" text-dark fw-bold">Balance</th>

                        <th class=" text-dark fw-bold">Spent</th>

                        <!--<th class="text-dark fw-bold">Debit Limit</th>-->

                        <th class=" min-w-150px text-dark fw-bold">Created</th>

                        <th class="min-w-150px text-dark fw-bold">Last login</th>

                        <th class="min-w-100px text-dark fw-bold">Rates</th>

                        <th class="min-w-70px text-dark fw-bold"></th>
                        
                    </tr>
                </thead>
                <tbody class="text-dark">

                </tbody>
            </table>

            <div class="pagination_display"></div>

            <!-- <div class="row">

                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">

                </div>

            </div> -->

        </div>

        <!--end::Table-->

    </div>
</div>

<!-- Modal -->

<div class="modal fade" id="editUser" tabindex="-1" role="dialog" aria-labelledby="editUserTitle" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <form action="{{ route('admin.users.update') }}" method="POST" id="editUserForm">

                <div class="modal-header">

                    <h2>Edit User</h2>

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-dismiss="modal" aria-label="Close">

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                        <span class="svg-icon svg-icon-1">

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />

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

<div class="modal fade" id="addPayment" tabindex="-1" role="dialog" aria-labelledby="addPaymentTitle" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <form action="javascript:void(0)" method="POST" id="addPaymentForm">

                <div class="modal-header">

                    <h2></h2>

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                        <span class="svg-icon svg-icon-1">

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />

                            </svg>

                        </span>

                        <!--end::Svg Icon-->

                    </div>

                </div>

                <div class="modal-body">

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary">Update</button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade" id="updateDebitLimitModal" tabindex="-1" role="dialog" aria-labelledby="updateDebitLimitModalTitle" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog" role="document">

        <div class="modal-content">

            <form action="{{ route('admin.users.update_debit_limit') }}" method="POST" id="updateDebitLimitModalForm">

                <div class="modal-header">

                    <h2></h2>

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">

                        <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                        <span class="svg-icon svg-icon-1">

                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />

                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />

                            </svg>

                        </span>

                        <!--end::Svg Icon-->

                    </div>

                </div>

                <div class="modal-body">

                    <div class="update_debit_limit_errors"></div>

                    <div class="update_debit_limit_success"></div>

                    @csrf

                    @method('POST')

                    <div class="service-mode__block">

                        <div class="form-group">

                            <label>Debit status</label>

                            <select class="form-control balance_type" id="debit_update" name="balance_type">

                                <option value="2">Can not make a debt</option>

                                <option value="1">Can make a debt</option>

                            </select>

                        </div>

                    </div>

                    <div class="form-group" id="debit_limit_update">

                        <label>Debit Limit</label>

                        <input type="text" name="debit_limit" class="form-control debit_limit" value="0.0000">

                    </div>

                    <input type="hidden" name="id" class="user_id" value="" />

                </div>

                <div class="modal-footer">

                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                    <button type="submit" class="btn btn-primary">Update</button>

                </div>

            </form>

        </div>

    </div>

</div>

<div class="modal fade" id="kt_modal_export_user" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog modal-dialog-centered mw-500px">

        <div class="modal-content">

            <div class="modal-header">

                <h2>Export User</h2>

                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                    <span class="svg-icon svg-icon-1">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />

                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />

                        </svg>

                    </span>

                </div>

            </div>

            <div class="modal-body">

                <div class="export_user_errors"></div>

                <div class="export_user_success"></div>

                <form class="form" action="{{ route('admin.users.export') }}" method="post" id="exportUserForm" data-xhr="true">

                    <div class="service-mode__block">

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Debt status</b></label>

                            <select class="form-control" id="debit" name="balance_type">

                                <option value="">All Clients</option>

                                <option value="1">Inactive</option>

                                <option value="2">Active</option>

                            </select>

                        </div>

                    </div>

                    <div class="service-mode__block">

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>E-mail Verification</b></label>

                            <select class="form-control" name="email_type">

                                <option value="">All Clients</option>

                                <option value="1">Unverified</option>

                                <option value="2">Verified</option>

                            </select>

                        </div>

                    </div>

                    <div class="service-mode__block">

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Type</b></label>

                            <select class="form-control" name="export_type">

                                <option value="JSON">Json</option>

                            </select>

                        </div>

                    </div>

                    <div class="service-mode__block">

                        <div class="form-group mb-4 inline-text">

                            <label class="form-group__service-name"><b>Payment Methods</b></label>

                            <div class="form-group mb-4">

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="ID" checked>ID

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="EMAIL" checked>Email

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="NAME_SURNAME" checked>Name surname

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="USERNAME" checked>Username

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="PHONE" checked>Phone

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="BALANCE" checked>Balance

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="SPENT" checked>Spent

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="REGISTER_DATE" checked>Register date

                                </label>

                                <label class="checkbox-inline">

                                    <input type="checkbox" class="access" name="export_columns[]" value="LAST_LOGIN_DATE" checked>Last login date

                                </label>

                            </div>

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Export</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" id="kt_modal_broadcast_message" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog modal-dialog-centered mw-500px">

        <div class="modal-content">

            <div class="modal-header">

                <h2>Broadcast Message</h2>

                <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

                    <!--begin::Svg Icon | path: icons/duotune/arrows/arr061.svg-->

                    <span class="svg-icon svg-icon-1">

                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">

                            <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />

                            <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />

                        </svg>

                    </span>

                </div>

            </div>

            <div class="modal-body">

                <div class="broadcast_message_errors"></div>

                <div class="broadcast_message_success"></div>

                <form class="form" action="{{ route('admin.users.export') }}" method="post" id="broadcastMessageForm" data-xhr="true">

                    <div class="form-group mb-4">

                        <label class="form-label form-group__service-name"><b>User</b></label>

                        <select class="form-select" id="broadcast_users" name="broadcast_users" data-control="select2" data-placeholder="Select an User" data-hide-search="true">

                            <option value="ALL_USERS">All</option>

                            @foreach ($users as $user)

                            <option value="{{ $user->client_id }}">{{ $user->name }}</option>

                            @endforeach

                        </select>

                    </div>

                    <div class="form-group mb-4">

                        <label class="form-label form-group__service-name"><b>Broadcast Message</b></label>

                        <textarea name="broadcast_message" class="form-control"></textarea>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

</div>

@include('admin.users.create_user_modal')

@include('admin.users.edit_password_modal')

<div class="modal fade" id="confirmChange" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

    <div class="modal-dialog modal-dialog-centered">

        <div class="modal-content">

            <div class="modal-header">

                <h2>Do you confirm that you wish to continue?</h2>

            </div>

            <div class="modal-body">

                <input type="hidden" id="bulkStatus" name="bulkStatus" value="">

                <div class="mx-auto">

                    <a class="btn btn-primary" href="javascript:void(0)" id="confirmYes">Yes</a>

                    <button type="button" class="btn btn-secondary" data-dismiss="modal">No</button>

                </div>

            </div>

        </div>

    </div>

</div>

<div class="modal fade" tabindex="-1" id="copyRatesModal" data-bs-backdrop='static'>

    <div class="modal-dialog">

        <div class="modal-content" id="copyRatesModalContent">

        </div>

    </div>

</div>

@endsection

@section('script')
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.min.js" integrity="sha384-Fy6S3B9q64WdZWQUiU+q4/2Lc9npb8tCaSX9FK7E8HnRr0Jz8D6OP9dO5Vg3Q9ct" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/4.6.2/js/bootstrap.bundle.js" integrity="sha384-pzjw8f+ua7Kw1TIq0gFqFjcJ6p3p0p/We5h5aD1t5Z5e5z5z5z5z5z5z5z5z5z5z" crossorigin="anonymous"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.1/umd/popper.min.js" integrity="sha384-9/reFTGAW83EW2RDu2S0VKaIzap3H66lZH81PoYlFhbGU+6BZp6G7niu735Sk7lN" crossorigin="anonymous"></script> -->
<script>

    setTimeout(function () {
        $('[data-toggle="tooltip"]').tooltip();
    }, 3000);


    // $(function () {
    //     $('[data-toggle="tooltip"]').tooltip();

    //     $('[data-toggle="tooltip"]').on('shown.bs.tooltip', function () {
    //         var tooltipId = $(this).attr('aria-describedby');
    //         $('#' + tooltipId)
    //             .attr('style', 'background-color: black; color: white;')
    //             .find('.arrow::before')
    //             .attr('style', 'border-top-color: black;');
    //     });
    // });

    $(document).ready(function() {

        var search = $('#searchFilter').val(); 
        callingDataTable(search, null);

        let typingTimer;

        $('#searchFilter').on('keyup', function () {

            clearTimeout(typingTimer);

            typingTimer = setTimeout(function () {
                callingDataTable($('#searchFilter').val(), null);
            }, 300);

        })


        $('.dataTables_length').appendTo('.custom-row > .pagination_display');
        $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

        function user_statistics() {

            var count = 0;

            var disabled = 0;

            var funds = 0;

            var negative_funds_users = 0;

            var total_negative_funds = 0;

            var zero_funds_users = 0;

            $.each($("input.selectUser:checked"), function() {
                if ($(this).data('disabled') == "1") {
                    disabled++;
                }
                funds = funds + parseFloat($(this).data('funds'));
                if ($(this).data('funds') < 0) {
                    negative_funds_users++;
                    total_negative_funds = total_negative_funds + parseFloat($(this).data('funds'))
                }
                if ($(this).data('funds') == 0) {
                    zero_funds_users++;
                }
                count++;
            });

            $('#details_t_users').html(count);
            $('#details_d_users').html(disabled);
            $('#details_n_users').html(negative_funds_users);
            $('#details_n_funds').html(parseFloat(total_negative_funds).toFixed(4));
            $('#details_t_funds').html(parseFloat(funds).toFixed(4));
            $('#details_zero_users').html(zero_funds_users);
        }

        $("#checkAll-users").click(function() {

            if ($(this).prop('checked') == true) {
                $('#kt_table_users tbody tr').addClass('background-gray');
                $('.selectUser').not(this).prop('checked', true);

            } else {
                $('#kt_table_users tbody tr').removeClass('background-gray');
                $('.selectUser').not(this).prop('checked', false);
            }

            var count = $('.selectUser').filter(':checked').length;

            $('.countUsers').html(count);

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

                if (count == 1) {

                    $('.copy_rates_li').show();

                } else {

                    $('.copy_rates_li').hide();

                }

                user_statistics();

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

            }

        });



        $(document).on('click', '.selectUser', function() {
            if($(this).prop('checked')){
                $(this).parent().parent().addClass('background-gray');
            }else{
                $(this).parent().parent().removeClass('background-gray');
            }
            var count = $('.selectUser').filter(':checked').length;

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

                if (count == 1) {

                    $('.copy_rates_li').show();

                } else {

                    $('.copy_rates_li').hide();

                }

                user_statistics();

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

            }

            $('.countUsers').html(count);

        });



        $('.bulkorder').click(function() {

            var status = $(this).attr("data-type");

            $("#bulkStatus").val(status);

            $("#confirmYes").removeAttr('href');

            $("#confirmChange").modal('show');

        });



        $("#confirmYes").on("click", function() {

            var checkedCheckboxes = $("input.selectUser:checked");



            var selectedUserIds = [];



            checkedCheckboxes.each(function() {

                var clientId = $(this).attr("id");

                selectedUserIds.push(clientId);

            });



            var bulkStatus = $("#bulkStatus").val();



            $.ajax({

                method: "POST",

                url: "{{ route('admin.users.update_users_multi_action') }}",

                data: {

                    user_ids: selectedUserIds,

                    status: bulkStatus

                },

                success: function(response) {
                    console.log();
                    if(response.status == 1){
                        toastr.success(response.message, 'Success');
                        $("#confirmChange").modal("hide");
                        $('#confirmChange').attr('aria-hidden', 'true');
                        callingDataTable(null, null)
                    }else{
                        toastr.error("Something want wrong", 'Error');
                    }
                   
                    $('#checkAll-users').prop('checked', false);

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



        var currentRequest = null;

        $(document).on('click', '.edit-user-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.edit_user_modal') }}",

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

                    $('#editUser .modal-body').html(data.htmls)

                    $('#editUser').modal('show')

                    if ($("#debit_edit_user").val() == 1) {

                        $('#debit_limit_edit_user').show();

                    } else {

                        $('#debit_limit_edit_user').hide();

                    }

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $(document).on('click', '.add-payment-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.users.add_user_payment_modal') }}",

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

                    $('#addPayment .modal-body').html(data.htmls)

                    $('#addPayment').modal('show')

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })



        $("#editUserForm").validate({

            rules: {

                name: {

                    required: true

                },

                email: {

                    required: true,

                    email: true

                },

            },

            messages: {

                password: {

                    required: "Please provide a password",

                    minlength: "Your password must be at least 6 characters long"

                },

                email: {

                    required: "Please enter a email address",

                    email: "Please enter a valid email address"

                }

            },

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.edit_user_errors').html('');

                $('.edit_user_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.update') }}",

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

                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#editUser').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                            $('#editUser').modal('show');
                        }
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.edit_user_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.edit_user_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     toastr.success(data.message, 'Success');

                        //     // $('#alertMessages').addClass('alert alert-success');

                        //     // $('#alertMessages').text(data.message);

                        //     table.ajax.reload();

                        //     $('#editUser').modal('hide')

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.edit_user_errors').html('');

                        //     $('.edit_user_success').html('');

                        // }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });

        $("#createUserForm").validate({

            rules: {

                name: {

                    required: true

                },

                email: {

                    required: true,

                    email: true

                },

            },

            messages: {

                password: {

                    required: "Please provide a password",

                    minlength: "Your password must be at least 6 characters long"

                },

                email: {

                    required: "Please enter a email address",

                    email: "Please enter a valid email address"

                }

            },

            submitHandler: function(form) {

                // $.LoadingOverlay("show");

                // $('.create_user_errors').html('');

                // $('.create_user_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.create') }}",

                    dataType: 'JSON',

                    processData: false,

                    contentType: false,

                    beforeSend: function() {

                        if (currentRequest != null) {

                            currentRequest.abort();

                        }

                    },

                    success: function(data) {
                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#kt_modal_create_user').modal('hide');
                            // table.ajax.reload();
                            callingDataTable(null, null);
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        // $.LoadingOverlay("hide");

                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.create_user_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.create_user_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     // table.ajax.reload();

                        //     $('#kt_modal_create_user').modal('hide')

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.create_user_errors').html('');

                        //     $('.create_user_success').html('');

                        // }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });



        $("#addPaymentForm").validate({

            rules: {

                username: {

                    required: true

                },

                amount: {

                    required: true

                },

                payment_type: {

                    required: true

                },

                method: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                // $('.add_user_payment_errors').html('');

                // $('.add_user_payment_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.add_user_payment_store') }}",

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

                        if(data.status == "1"){
                            $('#kt_table_users').DataTable().ajax.reload();
                            toastr.success(data.message, 'Success');
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        $('#addPayment').modal('hide')

                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.add_user_payment_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.add_user_payment_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     window.location.href = "{{ route('admin.payments') }}";

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.add_user_payment_errors').html('');

                        //     $('.add_user_payment_success').html('');

                        // }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });



        $("#exportUserForm").validate({

            rules: {

                exportcolumn: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.export_user_errors').html('');

                $('.export_user_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.export') }}",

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

                        if (data.errors) {

                            var errors = data.errors;

                            $.each(errors, function(i, val) {

                                $('.export_user_errors').append(

                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                    val[0] + '</div>');

                            })

                        } else if (data.status == 0) {

                            $('.export_user_errors').html(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                        } else {

                            $("<a />", {

                                    "download": "data.json",

                                    "href": "data:application/json," +

                                        encodeURIComponent(JSON

                                            .stringify(data.data.users))

                                }).appendTo("body")

                                .click(function() {

                                    $(this).remove()

                                })[0].click()

                            $('.export_user_success').html(

                                '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                            setTimeout(function() {

                                $('#kt_modal_export_user').modal('hide')

                            }, 3000)

                        }

                        $('.modal').animate({

                            scrollTop: 0

                        }, 1000);

                        setTimeout(() => {

                            $('.export_user_errors').html('');

                            $('.export_user_success').html('');

                        }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });



        $(document).on('click', '.update-debit-limit-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).attr('data-id')



            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.users.get_user_detail') }}",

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

                    if (data.status == 1) {

                        var balance_type = data.user.balance_type;

                        var debit_limit = data.user.debit_limit;

                        $('#debit_update').val(balance_type).change();

                        $('.debit_limit').val(debit_limit);

                        $('#updateDebitLimitModalForm .user_id').val(id)

                        if (balance_type == 1) {

                            $('#debit_limit_update').show();

                        } else {

                            $('#debit_limit_update').hide();

                        }

                    } else {

                        $('.update_debit_limit_errors').html(

                            '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                            data.message + '</div>');

                    }

                    $('#updateDebitLimitModal').modal('show')

                    setTimeout(function() {

                        $('.update_debit_limit_errors').html('')

                        $('.update_debit_limit_success').html('')

                        if (data.status != 1) {

                            $('#updateDebitLimitModal').modal('hide')

                        }

                    }, 3000);

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $(document).on('change', '#debit_create_user', function() {

            if ($(this).val() == 1) {

                $('#debit_limit_create_user').show();

            } else {

                $('#debit_limit_create_user').hide();

            }

        })

        $(document).on('change', '#debit_edit_user', function() {

            if ($(this).val() == 1) {

                $('#debit_limit_edit_user').show();

            } else {

                $('#debit_limit_edit_user').hide();

            }

        })

        $(document).on('change', '#debit_update', function() {

            if ($(this).val() == 1) {

                $('#debit_limit_update').show();

            } else {

                $('#debit_limit_update').hide();

            }

        })

        $("#updateDebitLimitModalForm").validate({

            rules: {

                balance_type: {

                    required: true

                },

                debit_limit: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.update_debit_limit_errors').html('');

                $('.update_debit_limit_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.update_debit_limit') }}",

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

                        if (data.errors) {

                            var errors = data.errors;

                            $.each(errors, function(i, val) {

                                $('.update_debit_limit_errors').append(

                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                    val[0] + '</div>');

                            })

                        } else if (data.status == 0) {

                            $('.update_debit_limit_errors').html(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                        } else {

                            window.location.href = "{{ route('admin.users') }}";

                        }

                        $('.modal').animate({

                            scrollTop: 0

                        }, 1000);

                        setTimeout(() => {

                            $('.update_debit_limit_errors').html('');

                            $('.update_debit_limit_success').html('');

                        }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });

        $(document).on('click', '.kt_modal_broadcast_message_btn', function() {

            $('#kt_modal_broadcast_message').modal('show')

        })


        $("#broadcastMessageForm").validate({

            rules: {

                broadcast_users: {

                    required: true

                },

                broadcast_message: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.broadcast_message_errors').html('');

                $('.broadcast_message_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.send_broadcast_message') }}",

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

                        if (data.errors) {

                            var errors = data.errors;

                            $.each(errors, function(i, val) {

                                $('.broadcast_message_errors').append(

                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                    val[0] + '</div>');

                            })

                        } else if (data.status == 0) {

                            $('.broadcast_message_errors').html(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                        } else {

                            $('.broadcast_message_success').html(

                                '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                            $('#broadcastMessageForm')[0].reset();

                            setTimeout(function() {

                                $('#kt_modal_broadcast_message').modal('hide')

                            }, 3000)

                        }

                        $('.modal').animate({

                            scrollTop: 0

                        }, 1000);

                        setTimeout(() => {

                            $('.broadcast_message_errors').html('');

                            $('.broadcast_message_success').html('');

                        }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });


        $(document).on('click', '.edit-password-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).attr('data-id');

            $('.editUserPasswordId').val(id)

            $.LoadingOverlay("hide");

            $('#kt_modal_edit_password').modal('show')

        })


        $("#editUserPasswordForm").validate({

            rules: {

                broadcast_users: {

                    required: true

                },

                broadcast_message: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                // $('.edit_password_errors').html('');

                // $('.edit_password_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.users.edit_user_password') }}",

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

                        if(data.status == 0){
                            if(data?.errors){
                                toastr.error(data?.errors?.password?.[0], 'Error');
                            }else{
                                toastr.error("something want wrong", 'Error');
                            }
                        }else if(data.status == 1){
                            toastr.success(data.message, 'Success');
                            $('#kt_modal_edit_password').modal('hide');
                        }
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.edit_password_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.edit_password_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     $('.edit_password_success').html(

                        //         '<div class="alert alert-success alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        //     $('#editUserPasswordForm')[0].reset();

                        //     setTimeout(function() {

                        //         $('#kt_modal_edit_password').modal('hide')

                        //     }, 3000)

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.edit_password_errors').html('');

                        //     $('.edit_password_success').html('');

                        // }, 3000);

                    },

                    error: function(e) {

                        // Error

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });

        function activeInactiveStatus(identifier) {

            var id = $(identifier).attr('data-id');

            var activeStatus = $(identifier).attr('data-status');



            var activeText = 'Enable';

            if (activeStatus == 'active') {

                activeText = 'Disable'

            }

            swal({

                title: 'Are you sure?',

                text: "You want to " + activeText,

                type: "warning",

                showCancelButton: true,

                confirmButtonColor: "#DD6B55",

                confirmButtonText: "Yes",

                cancelButtonText: "Cancel",

                closeOnConfirm: true,

                closeOnCancel: true

            }, function(isConfirm) {

                if (isConfirm) {

                    var formData = new FormData();

                    formData.append('id', id);

                    formData.append('status', activeStatus);



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.users.change_user_status') }}",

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

                            
                            toastr.success(data.message, 'Success');
                            // $('#alertMessages').addClass('alert alert-success');

                            // $('#alertMessages').text(data.message);

                        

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

            });

        }

        $(document).on('click', '.toggleUserStatus', function() {
            activeInactiveStatus($(this));
        })

        function deleteDiscounts(identifier) {

            var id = $(identifier).attr('data-id');

            swal({

                title: 'Are you sure?',

                text: "You want to delete discount!",

                type: "warning",

                showCancelButton: true,

                confirmButtonColor: "#DD6B55",

                confirmButtonText: "Yes",

                cancelButtonText: "Cancel",

                closeOnConfirm: true,

                closeOnCancel: true

            }, function(isConfirm) {

                if (isConfirm) {

                    var formData = new FormData();

                    formData.append('id', id);



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.users.delete_user_discounts') }}",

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
                        toastr.success(data.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(data.messages);

                        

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

            });

        }

        $(document).on('click', '.delUserDis', function() {
            deleteDiscounts($(this));
        })

        $(document).on("click", "#copyRates", function() {
            $.LoadingOverlay("show");
            var id = $("input.selectUser:checked").attr("id");
            if(id == null || id == undefined){
                id = $(this).attr('data-id');
            }
            $.ajax({
                method: "GET",
                url: "{{ route('admin.users.show_copy_rates_form') }}",
                data: {
                    selectedUserId: id
                },
                success: function(response) {
                    $.LoadingOverlay("hide");
                    $('#copyRatesModalContent').html(response.content);
                    $('#copyRatesModal').modal('show');
                },
                error: function(error) {
                    $.LoadingOverlay("hide");
                    console.log(error);
                }
            });
        });

        $(document).on('click', '#copyRatesSubmit', function(e) {
            e.preventDefault();
            var formData = $(this).closest('form').serialize();
            $.ajax({
                url: "{{ route('admin.users.copy_rates') }}",
                type: 'POST',
                data: formData,
                dataType: 'json',
                success: function(response) {
                    if(response.success == "true"){
                        toastr.success(response.message, 'Success');
                        $('#copyRatesModal').modal('hide');
                    }else{
                        toastr.error(response.message, 'Error');
                        $('#copyRatesModal').modal('hide');
                    }
                },
                error: function(error) {
                    console.log(error);
                }
            });
            $('#copyRatesModal').modal('hide');
        });

    });

    $(document).ready(function() {
        $('#dropdown-status').click(function() {
            $('#status-dropdown-menu').toggle(); // Toggle visibility of the dropdown
        });

        $(document).click(function(event) {
            if (!$(event.target).closest('.dropdown').length) {
                $('#status-dropdown-menu').hide(); // Hide the dropdown if click is outside
            }
        });

        $('#status-dropdown-menu .dropdown-item').hover(function() {
            $(this).css('background-color', '#f0f0f0');
        }, function() {
            $(this).css('background-color', 'transparent');
        });

        $('.status-checkbox').change(function() {
            var selectedStatuses = [];
            $('.status-checkbox:checked').each(function() {
                selectedStatuses.push($(this).val()); // Push selected status value into the array
            });

            if (selectedStatuses.length == 4) {
                $('#dropdown-status').html('<span class="caret">All Statuses</span>');
            }

            callingDataTable(null, selectedStatuses);  // Call the DataTable with the selected statuses
        });
    });

    var table1;
    function callingDataTable(search, selectedStatuses) {

        var csrfToken = $('meta[name="csrf-token"]').attr('content');
        
        const searchData = search;
        const selectData = selectedStatuses;

        if ($.fn.dataTable.isDataTable('#kt_table_users')) {
            $('#kt_table_users').DataTable().destroy();
        }
        
        $('#kt_table_users').DataTable({
            "lengthMenu": [100, 200, 500],
            serverSide: true,
            paging: true,
            info: false,
            language: {
                lengthMenu: "Display_MENU_",
            },
            responsive: true,
            ajax: {
                url: "{{ route('userList') }}",
                method: "POST",
                data: function(d) {
                    d.search = search;  // Add search term
                    d.status = selectedStatuses;  // Add selected statuses
                },
                headers: {
                    'X-CSRF-TOKEN': csrfToken
                },
                "dataSrc": function(json) {
                    return json.data; // Assuming your server returns data in this format
                }
            },
            columns: [
                { data: 'selectUser', name: 'selectUser', orderable: false, searchable: false },
                { data: 'primary_client_id', name: 'primary_client_id', orderable: true },
                { data: 'username', name: 'username', orderable: true },
                { data: 'email', name: 'email', orderable: true },
                { data: 'social_plaform', name: 'social_plaform', orderable: true },
                // { data: 'telephone', name: 'telephone', orderable: true },
                { data: 'status', name: 'status', orderable: false },
                { data: 'balance', name: 'balance', orderable: true },
                { data: 'spent', name: 'spent', orderable: true },
                { data: 'register_date', name: 'register_date', orderable: true },
                { data: 'login_date', name: 'login_date', orderable: true },
                { data: 'custom_rates', name: 'custom_rates', orderable: true },
                { data: 'action', name: 'action', orderable: true },
            ],
            order: [[1, "desc"]],
            rowCallback: function(row, data) {
                if (data.client_type == 1) {
                    $(row).addClass('inactive-user');
                }
            },
        });
    }


</script>

@endsection