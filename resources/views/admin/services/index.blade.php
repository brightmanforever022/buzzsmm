@extends('admin.layouts.app')
@section('style')
    <link rel="stylesheet" href="{{asset('public/assets/admin/css/services-custom.css')}}">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css"> 
    <style>
        /* rotate caret on hover */
        /* .dropdown-menu>li>a:hover:after {
            text-decoration: underline !important;
            transform: rotate(-90deg) !important;
        } */
        .toggleServicce:hover {
            cursor: pointer;
        }
        .has-search .service-search-icon {

            position: absolute;

            z-index: 2;

            display: block;

            width: 3.375rem;

            height: 3.375rem;

            line-height: 3.375rem;

            text-align: center;

            pointer-events: none;

            color: #aaa;

            font-size: large;

        }
        .highlight-row {

            -webkit-animation: target-fade 5s;

            -moz-animation: target-fade 5s;

            -o-animation: target-fade 5s;

            animation: target-fade 5s;

        }
        @-webkit-keyframes target-fade {

            from {

                background-color: #ffff0077;

            }
            to {

                background-color: transparent;

            }

        }
        @-moz-keyframes target-fade {

            from {

                background-color: #ffff0077;

            }
            to {

                background-color: transparent;

            }

        }
        @-o-keyframes target-fade {

            from {

                background-color: #ffff0077;

            }
            to {

                background-color: transparent;

            }

        }
        @keyframes target-fade {

            from {

                background-color: #ffff0077;

            }
            to {

                background-color: transparent;

            }

        }

        .dragService {
            display: flex;
            align-items: center;
        }

        .dragService .handle:hover, .dragCategory .category_head .handle:hover {
            cursor: move;
        }

        .form-control, .form-select{
            padding-top: 7px;
            padding-bottom: 7px;
        }
        
        .service-mode__wrapper{
            background: #efefef;
        }

        form label{
            margin-bottom: 5px;
            font-size: 14px;
        }

        .form-control, .form-select, .form-control:focus{
            color: #000000ab;
        }
       
        span.font-green {
            color: green;
            font-weight: 600;
            cursor: pointer;
        }
        span.font-red {
            color: red;
            font-weight: 600;
            cursor: pointer;
        }
        [data-bs-theme=dark] .table > thead, tr.group{
            background: transparent !important;
        }   
    
        .h2text-dark.groupText, .h2text-gray-900.groupText {
            font-weight: 600;
            color: #000;
            font-size: 16px;
        }
        .h2text-dark.groupText:hover, .h2text-gray-900:hover {
            color:#565656;
            cursor: pointer;
        }

        table.dataTable > tbody > tr {
            background-color: transparent;
        }
        
        [data-bs-theme=dark] .h2text-dark.groupText{
            color: #fff;
        }
        [data-bs-theme=dark] tr.group {
            background: #b0aeae36 !important;
        }
        .table:not(.table-bordered).table-rounded{
            display: inline-table;
        }
        .full-width{
            width: 100% !important;
            display: flex;
            align-items: center;
        }
        [data-bs-theme=dark] .menu-state-bg-light-primary .menu-item:not(.here) .menu-link:hover:not(.disabled):not(.active):not(.here){
            color: #fff;
            background-color: #000000;
        }
        [data-bs-theme=dark] .menu-gray-600 .menu-item .menu-link{
            color: #cfcfcf;
        }
        form label {
            font-weight: 500;
            margin-bottom: 10px;
        }
        .btn.btn-secondary{
            color: #fff;
        }
        .card .card-header{
            min-height: 50px;
            margin-top: -5px;
        }
        .card .card-header .card-title{
            margin-top: 0px;
        }
        .form-control-sm{
            margin-top: -0.5rem;
        }
        .modal-body{
            padding: 15px;
        }

        .checkAll-holder{
            margin-left: 18px;
        }
        .table.gy-5 th {
            padding-top: 5px;
            padding-bottom: 5px;
            vertical-align: middle;
        }
        .card-header{
            padding: var(--bs-card-cap-padding-y) var(--bs-card-cap-padding-x) !important;
        }
        .mr--15{
            margin-right: -15px;
        }
        .table > thead, tr.group{
            background: #f8f8f8 !important;
        }      
        .font_size_sm{
            font-size: 12px !important;
            font-weight: 400;
            line-height: 10px;
            padding: 5px 10px !important;
            border: 1px solid #cfcfcf !important;
            background: transparent;
        }
        #kt_table_services td p {
            margin-bottom: 0;
        }
        #kt_table_services tbody tr.odd td:first-child, #kt_table_services tbody tr.even td:first-child{
            padding-left: 10px;
        }
        #kt_table_services tbody tr.odd td:last-child, #kt_table_services tbody tr.even td:last-child{
            text-align: center;
        }
        
        #kt_table_services tbody tr.odd, #kt_table_services tbody tr.even{
            vertical-align: middle;
        }
        #kt_table_services tbody tr.odd:hover, #kt_table_services tbody tr.even:hover{
            background: #f8f8f8 !important;
        }
        small, .small{
            margin-right: 12px;
        }
        .service-sortable tbody tr {
            -webkit-user-select: none; /* Prevent text selection */
            -ms-user-select: none;
            user-select: none;
        }
        .menu-gray-600 .menu-item .menu-link{
            text-align: left;
        }
        table.dataTable.no-footer {
            border-bottom: 1px solid #ddd;
        }
        span.order_count {
            margin-left: 15px;
            color: var(--bs-text-gray-500) !important;
            font-size: 12px;
        }
        .services_icon {
            font-size: 13px;
        }
        .settings__active-icons-circle{
            width: 14px;
            height: 14px;
        }
        .groupText{
            font-size: 14px !important;
        }

        @media (max-width: 1287px) {
            .card-title a {
                /*width: 48%;*/
                /*float: left;*/
                margin-bottom: 10px;
            }
            .card .card-header .card-title{
                width: 100%;
                display: block !important;
                float: left;
                margin-bottom: 0px;
            }
        }
        
        @media (max-width: 1167px) {
            .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon).btn-sm{
                padding: calc(0.55rem + 1px) calc(1rem + 1px);
            }
        }
        
        @media (max-width: 1115px) {
            .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon).btn-sm{
                padding: 10px;
            }
        }
        
        @media (max-width: 1051px) {
            .card-title a {
                width: 48%;
                float: left;
            }
        }

        @media (max-width: 768px) {
            .form-control-sm{
                max-width: 100%;
            }
            .card-title a {
                width: 49%;
            }
        }

        @media (max-width: 767px) {
            .mr--15{
                margin-right: 0px !important;
            }
            .card .card-body{
                padding: 0 !important;
            }
        }

        @media (max-width: 671px) {
            .card .card-header .card-title{
                width: 100%;
                float: left;
                display: flex;
                justify-content: space-around;
                margin-bottom: 10px;
                margin-right: 0;
            }

            .card-title a {
                width: 48%;
            }
            .w-125px{
                width: 110px !important;
            }
        }

        @media (max-width: 580px) {
            .btn_align{
                flex-direction: column;
            }
            .btn_align label, .btn_align .has-search{
                width: 100%;
                text-align: left;
            }
            label.btn.btn-light.border-1 {
                padding-left: 10px !important;
                display: flex;
            }
            label.btn.btn-light.border-1 input{
                margin-right: 10px;
            }
            #kt_modal_import_services .modal-body{
                padding: 15px 10px;
            }
            #kt_modal_import_services textarea.form-control.textarea-autosize {
                width: 275px;
                height: auto;
                min-height: 50px;
                overflow-y: auto;
                resize: none;
            }
            #kt_modal_import_services span.btn.btn-secondary.border-1 {
                padding: 8px 10px;
            }
            #kt_modal_import_services button#dropdown-size-extra-small-1 {
                padding: 5px 10px !important;
            }
            .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon) {
                padding: 5px calc(1.5rem + 1px);
            }
            span.btn.badge.badge-secondary, button#dropdown-size-extra-small-1 {
                font-size: 12px;
            }
            /* .input-group > :not(:first-child):not(.dropdown-menu):not(.valid-tooltip):not(.valid-feedback):not(.invalid-tooltip):not(.invalid-feedback){
                width: 50px;
                padding: 5px 5px;
            } */
            /* ul.dropdown-menu.category_dropdown_list.show {
                max-width: 270px !important;
            } */
            .modal-import__panel-header-actions button.dropdown-toggle {
                width: 100%;
                max-width: 200px;
                min-width: 134px;
                text-wrap: auto;
            }
            /* ul.dropdown-menu.category_dropdown_list{
                max-width: 85%;
                width: 100%;
            } */
        }

        @media (max-width: 371px) {
            .card-title a {
                width: 47%;
            }
            .card .card-header .card-title{
                margin-bottom: 0px;
            }

        }

        .btn:not(.btn-outline):not(.btn-dashed):not(.border-hover):not(.border-active):not(.btn-flush):not(.btn-icon), .sweet-alert button {
            padding: 5px calc(1.5rem + 1px);
        }
        .form-group__service-name{
            margin-bottom: 0;
        }

        .modal-import__services-body-title input[type="checkbox"]{
            margin-top: 3px;
        }
        .modal-import__services-body .modal-import__services-body-row{
            display: flex;
        }
        span.cross_span i {
            font-size: 18px;
        }

        #providerCategory-1 th:nth-child(1) {
            padding: 0px;
            padding-left: 5px !important;
            padding-top: 1.75rem;
            padding-bottom: 1.75rem;
        }

        [data-bs-theme=dark] #kt_table_services tbody tr.odd:hover, [data-bs-theme=dark] #kt_table_services tbody tr.even:hover, [data-bs-theme=dark] .modal-import__services-body-row:hover{
            background: #5a5a5f !important;
        }

        [data-bs-theme=dark] .form-control, [data-bs-theme=dark] .form-select, [data-bs-theme=dark] .form-control:focus, [data-bs-theme=dark] ul.dropdown-menu.show li a, [data-bs-theme=dark] .menu-gray-600 .menu-item .menu-link{
            color: #fff !important;
        }
        [data-bs-theme=dark] .modal-import__panel, [data-bs-theme=dark] .modal-import__services-head, [data-bs-theme=dark] .modal-body__import-settings-top, [data-bs-theme=dark] .service-mode__wrapper, [data-bs-theme=dark] .synchronization-block__right,[data-bs-theme=dark] .synchronization-block__right-switch, [data-bs-theme=dark] .form-group__provider-block .input-group-addon:last-child{
            background: transparent;
        }
        .ui-sortable-placeholder{
            height: 35px !important;
        }
        .sorting-active-row {
            height: 35px !important;
        }
        
        #service_select2 {
            max-width: 100%;
            min-width: 250px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .select2-selection__rendered {
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        /* custome dropdown css */
        .dropdown_for_service .custom-dropdown {
            position: relative;
            width: 100%;
            font-family: Arial, sans-serif;
        }

        .dropdown_for_service .dropdown-toggle {
            background: #fff url("data:image/svg+xml,%3csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 16 16'%3e%3cpath fill='none' stroke='%237E8299' stroke-linecap='round' stroke-linejoin='round' stroke-width='2' d='m2 5 6 6 6-6'/%3e%3c/svg%3e") no-repeat right 1rem center;
            background-size: 16px 12px;
            padding: 0.775rem 3rem 0.775rem 1rem;
            background-color: var(--bs-body-bg);
            border: 1px solid var(--bs-gray-300);
            border-radius: 0.475rem;
            box-shadow: var(--bs-box-shadow-inset);
            transition: border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
            appearance: none;
            cursor: pointer;
            font-size: 1.1rem;
            color: #4e4e4e;
            font-weight: 500 !important;
            font-family: 'Inter';
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
            display: block;
        }

        .dropdown_for_service .dropdown-toggle::after{
            display: none;
        }
        
        /* .dropdown_for_service .dropdown-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            width: 100%;
            max-height: 200px;
            overflow-y: auto;
            background: #fff;
            border: 1px solid #ccc;
            border-top: none;
            z-index: 10;
            border-radius: 0 0 4px 4px;
            z-index: 99;
        } */

        /* .dropdown_for_service .dropdown-menu li {
            padding: 10px;
            cursor: pointer;
        }

        .dropdown_for_service .dropdown-menu li:hover {
            background-color: #f0f0f0;
        }

        .dropdown_for_service .service_label{
            color: #000 !important;
            font-weight: 600 !important;
        } */

        .modal-import__panel-body{
            display: none;
        }
        
        .textarea_fix_size, .smallbox_number {
            min-width: 60px;
            display: inline-block;
            width: auto;
            padding: 6px;
        }
        /* ul.dropdown-menu.category_dropdown_list.show {
            height: 300px;
            overflow: auto;
            background: #fff;
            width: 100%;
            max-width: 300px;
        } */
                
        .tooltip-inner {
            background-color: #000 !important;
            color: #fff !important;
            font-weight: normal;
        }

        /* Tooltip arrow fix for Bootstrap 5 */
        .tooltip .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=right] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=left] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=top] .tooltip-arrow::before, .bs-tooltip-auto[data-popper-placement^=bottom] .tooltip-arrow::before {
            border-top-color: black !important;
        }

        .custom-tooltip {
            position: relative;
            cursor: pointer;
        }

        .custom-tooltip::after {
            content: attr(data-tooltip);
            position: absolute;
            bottom: 125%;
            left: 50%;
            transform: translateX(-50%);
            background-color: #000;
            color: #fff;
            padding: 6px 10px;
            border-radius: 4px;
            font-size: 13px;
            white-space: nowrap;
            opacity: 0;
            pointer-events: none;
            transition: opacity 0.2s ease-in-out;
            z-index: 999;
        }

        .custom-tooltip::before {
            content: '';
            position: absolute;
            bottom: 115%;
            left: 50%;
            transform: translateX(-50%);
            border: 6px solid transparent;
            border-top-color: #000 !important;
            opacity: 0;
            transition: opacity 0.2s ease-in-out;
            z-index: 999;
        }

        .custom-tooltip:hover::after,
        .custom-tooltip:hover::before {
            opacity: 1;
        }

        .service-table__td-sync-icon {
            width: 6px;
            height: 6px;
            background: #337ab7;
            -webkit-border-radius: 50%;
            -moz-border-radius: 50%;
            border-radius: 50%;
            position: absolute;
            top: 7px;
            left: -10px;
            cursor: help;
        }

        .service-table__td-sync-icon_dot {
            width: 6px;
            height: 6px;
            background: #337ab7;
            -webkit-border-radius: 50%;
            -moz-border-radius: 50%;
            border-radius: 50%;
            /* position: absolute;
            top: 7px;
            left: -10px;
            cursor: help; */
        }
        .set_position_relative {
            position: relative;
        }

        .select2-container .select2-selection--single {
            height: 40px !important;
            border: 1px solid #ccc;
            border-radius: 6px;
            padding: 6px 12px;
        }
        .modal-import__panel-header-actions.category_dropdown_list_second {
            margin-left: 0;
            width: 500px;
            max-width: 500px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-top: 10px;
        }

        .modal-import__panel-header-actions.category_dropdown_list_second .form-group.custom_dropdown_div {
            width: 340px;
        }
        .modal-import__panel-header-title.import_category_model {
            display: flex;
            align-items: center;
            justify-content: flex-start;
        }
        .devider {
            margin: 0px 7px;
        }
       
        #kt_table_services tbody tr.in_active td,
        #kt_table_services tbody tr.in_active td * {
            color: rgba(0, 0, 0, .25) !important;
        }
        
        [data-bs-theme=dark] #kt_table_services tbody tr.in_active td,
        [data-bs-theme=dark] #kt_table_services tbody tr.in_active td * {
            color: rgba(255, 255, 255, .25) !important;
        }
        #kt_table_services tbody tr.in_active td .service-table__td-sync-icon{
            background: #dd6c56;
        }
        .dropdown-menu {
            background: #fff;
        }
        /* ul.dropdown-menu.category_dropdown_list {
            transform: none !important;
            margin: unset !important;
            inset: unset !important;
            height: 300px;
            overflow: scroll;
            background: #fff;
        }
        .dropdown-item{
            white-space: normal;
        }

        .table tr th .action-list .dropdown-menu{
            transform: none !important;
            margin-top: 25px !important;
        }    */

        /* .dropdown-menu {
            position: absolute;
            top: 100%;  
            left: 0;    
            transform: none;
            margin-top: 0.25rem;    
        } */

        /* Submenu positioning */
        /* .dropdown-submenu {
            position: relative;
        } */

        /* .dropdown-submenu > .dropdown-menu {
            top: 0;
            left: 100%;  
            margin-top: -1px;
        }
        .table tr th .action-list .dropdown-submenu .dropdown-menu {
            right: unset;
        } */

        /* Force dropdown to open right below the button */
        /* .category_dropdown_list {
            position: absolute;
            top: 100%;  
            left: 0;    
            margin-top: 4px;
            min-width: 200px;
            max-height: 300px;
            overflow-y: auto;
            white-space: normal;
            word-break: break-word;
            z-index: 1055;
        }

        .category_dropdown_list .dropdown-item {
            white-space: normal;      
            word-break: break-word;   
            padding: 6px 12px;
            font-size: 0.875rem;
            line-height: 1.2rem;
        }

        .category_dropdown_list .dropdown-item:hover {
            background-color: #f5f5f5;
            color: #000;
        } */
        
        .toggleServicce {
    font-size: 12px !important;     /* make text small */
    color: #337ab7 !important;      /* apply custom blue */
    font-weight: 500;               /* keep readable */
    cursor: pointer;                /* pointer on hover */
}

        
        
/* 🌙 Dark Mode Dropdown Styling */
[data-bs-theme=dark] .dropdown-menu {
    background-color: #2a2a3c !important;  /* dark background */
    border: 1px solid #444 !important;     /* subtle dark border */
    color: #f1f1f1 !important;
}

/* Dark dropdown items */
[data-bs-theme=dark] .dropdown-menu .dropdown-item {
    color: #f1f1f1 !important;
    font-weight: 400 !important;
}

/* Hover & Active states */
[data-bs-theme=dark] .dropdown-menu .dropdown-item:hover,
[data-bs-theme=dark] .dropdown-menu .dropdown-item:focus,
[data-bs-theme=dark] .dropdown-menu .dropdown-item.active {
    background-color: #3a3a4c !important;  /* slightly lighter shade */
    color: #ffffff !important;
}

/* Submenu dropdowns (nested) */
[data-bs-theme=dark] .dropdown-submenu .dropdown-menu {
    background-color: #2f2f40 !important;
    border: 1px solid #444 !important;
}

/* Dropdown toggle button in dark */
[data-bs-theme=dark] .btn-default.border.dropdown-toggle {
    background-color: #1e1e2d !important;
    color: #f1f1f1 !important;
    border: 1px solid #444 !important;
}
[data-bs-theme=dark] .btn-default.border.dropdown-toggle:hover {
    background-color: #2a2a3c !important;
}


        
        

/*Apply modern font & styling to entire DataTable */
    #kt_table_services.dataTable,
    #kt_table_services.dataTable th,
    #kt_table_services.dataTable td {
        font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
        font-size: 14px !important;
        line-height: 1.42 !important;
        color: #333 !important; /* default text for light mode */
        padding: 6px 4px !important;
        padding-top: 4px !important; 
        padding-bottom: 4px !important; /* tightened spacing */
        vertical-align: middle !important; /* align to top */
        
    }
    
    /* Header style (light mode) */
    #kt_table_services.dataTable th {
        font-weight: 500 !important;   /* semi-bold but softer */
        font-size: 14.5px !important;
        color: #000 !important;
        border-bottom: 2px solid #ddd !important;
        background-color: #f8f8f8 !important;
      
    }
    
    /* Body cell style (light mode) */
    #kt_table_services.dataTable td {
        font-weight: 400 !important;
        border-color: 1px #ccc !important;
        background-color: #fff !important;  /* Light mode only */
        color: #333 !important;
    }
    
   /* 🌞 Light mode row hover */
#kt_table_services.dataTable tbody tr:hover td {
    background-color: #f8f8f8 !important;
}

/* 🌙 Dark mode row hover */
[data-bs-theme=dark] #kt_table_services.dataTable tbody tr:hover td {
    background-color: #2f2f44 !important;  /* slightly lighter than dark bg */
    color: #ffffff !important;             /* ensure text stays readable */
}

    /* Dark Mode Overrides */
    [data-bs-theme=dark] #kt_table_services.dataTable,
    [data-bs-theme=dark] #kt_table_services.dataTable th,
    [data-bs-theme=dark] #kt_table_services.dataTable td {
        color: #f1f1f1 !important;  /* light text */
        background-color: #2a2a3c !important; /* dark header background */
    }
    
    /* 🌙 Dark Mode: Headers only */
[data-bs-theme=dark] #kt_table_services.dataTable th {
    color: #f1f1f1 !important;
    background-color: #2a2a3c !important; /* darker header bg */
   border-bottom: 2px solid var(--bs-primary) !important;  /* same accent color */
}
    
    
    /*Fix dark mode bubble issue */
    [data-bs-theme=dark] #kt_table_services.dataTable td {
        border-color: #333 !important;
        background-color: #1e1e2d !important;  /* dark background instead of white */
    }
    
    /* ================================
   Category Row Styling
   ================================ */
#kt_table_services tr.group td[colspan] {
    font-family: "Helvetica Neue", Helvetica, Arial, sans-serif !important;
    font-size: 15px !important;
    font-weight: 500 !important;      /* semi-bold to stand out */
    line-height: 1.7 !important;
    color: #333 !important;
    padding: 6px 1px !important;
    background-color: #f8f8f8 !important;  /* light mode category bg */
    
}

/* 🌙 Dark mode category row */
[data-bs-theme=dark] #kt_table_services tr.group td[colspan] {
    background-color: #2a2a3c !important;
    color: #f1f1f1 !important;
    border-top: 1px solid var(--bs-border-color) !important;
    border-bottom: 1px solid var(--bs-border-color) !important;
}

/* ================================
   Drag Handle Hover
   ================================ */
.dragService .handle:hover,
.dragCategory .category_head .handle:hover {
    cursor: move;
    color: #009ef7 !important;   /* highlight handle on hover */
}

/* Optional: make handle icon stand out */
.dragCategory .category_head .handle i {
    font-size: 14px;
    color: #666;
}

[data-bs-theme=dark] .dragCategory .category_head .handle i {
    color: #bbb;
}

    </style>
@endsection
@section('content')

<?php
    $access = Session::get('access');
    $access = json_decode($access);
    $usertype = Session::get('type');
?>
    <div id="kt_app_content_container" class="app-container container-fluid" data-bs-backdrop='static'>
        <div class="card border-0">
            <div class="card-header border-0">
                <div class="row w-100 full-width">
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div class="card-title button-container">
                            @if((isset($access->services_add_service) && $access->services_add_service == 1) || $usertype == 'admin')
                                <a href="javascript:void(0)" class="btn btn-sm fw-semibold btn-sky mx-1 create-service-modal-btn">Add Service</a>
                            @endif
                            @if((isset($access->services_add_subscription) && $access->services_add_subscription == 1) || $usertype == 'admin')
                                <a href="javascript:void(0)" class="btn btn-sm fw-semibold btn-sky mx-1 create-subscriptions-modal-btn">Add Subscription</a>
                            @endif
                            @if((isset($access->services_add_category) && $access->services_add_category == 1) || $usertype == 'admin')
                                <a href="javascript:void(0)" class="btn btn-sm fw-semibold btn-sky mx-1 create-category-modal-btn">Add Category</a>
                            @endif
                            @if((isset($access->services_import_services) && $access->services_import_services ==1) || $usertype == 'admin')
                                <a href="javascript:void(0)" class="btn btn-sm fw-semibold btn-sky mx-1 import-services-btn">Import Services</a>
                            @endif
                        </div>
                    </div>
                    <div class="col-lg-6 col-md-6 col-sm-12 col-xs-12">
                        <div id="kt_table_users_filter_top" class="dataTables_filter_custom"><input type="search" class="form-control form-control-sm mr--15" placeholder="Search..." id="searchFilter" aria-controls="kt_table_users"></div>
                    </div>
                </div>
            </div>

            <div class="card-body padding-top-0 p-4" style="padding-top: 0px !important;">
                <div class="table-responsive custom-row border-ddd">
                    <table class="table table-rounded table-row-bordered table-row-gray-300 fs-6 gy-5 service-sortable display_in_mobile kt_table_users" id="kt_table_services">
                        <thead class="text-dark fw-semibold">
                            <tr class="fw-semibold fs-6 text-gray-800 border-ddd-700">
                                <th class=""></th>
                                <th class="checkAll-th">
                                    <div class="checkAll-holder">
                                        <input type="checkbox" id="checkAll-services">
                                        <input type="hidden" id="checkAllText" value="order" />
                                    </div>
                                    <div class="action-block">
                                        <ul class="action-list">
                                            <li><span class="countServices"></span> Services Selected</li>
                                            <li>
                                                <div class="dropdown">
                                                    <button class="btn btn-default border dropdown-toggle px-2 py-0"
                                                        type="button" id="dropdownMenuButton1" data-bs-toggle="dropdown"
                                                        aria-expanded="false">
                                                        Actions
                                                    </button>
                                                    <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                                                        <li>
                                                            <a class="dropdown-item text-capitalize bulkorder"
                                                                data-type="active" href="javascript:void(0)">
                                                                Activate All Serices
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-capitalize bulkorder"
                                                                data-type="deactive" href="javascript:void(0)">
                                                                Deactivate All Services
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-capitalize bulkorder"
                                                                data-type="del_price" href="javascript:void(0)">
                                                                Delete All Custom Rates
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-capitalize bulkorder"
                                                                data-type="del_service" href="javascript:void(0)">
                                                                Delete All Services
                                                            </a>
                                                        </li>
                                                        <li>
                                                            <a class="dropdown-item text-capitalize bulkorder"
                                                                data-type="del_categories" href="javascript:void(0)">
                                                                Delete All Categories
                                                            </a>
                                                        </li>
                                                        <li class="dropdown-submenu">
                                                            <a class="dropdown-item text-capitalize dropdown-toggle" href="javascript:void(0)">
                                                                Add to category
                                                            </a>
                                                            <ul class="dropdown-menu">
                                                                @foreach ($categoriesRows as $category)
                                                                    <li>
                                                                        <a class="dropdown-item bulkorder"
                                                                            data-type="assign_cat"
                                                                            data-id="{{ $category['category_id'] }}"
                                                                            href="javascript:void(0)">
                                                                            {{ $category['category_name'] }}
                                                                        </a>
                                                                    </li>
                                                                @endforeach
                                                            </ul>
                                                        </li>
                                                    </ul>
                                                </div>
                                            </li>
                                        </ul>
                                    </div>
                                </th>
                                <th class="min-w-50px text-dark fw-bold">ID</th>
                                <th class="min-w-450px text-dark fw-bold">Service</th>
                                <th class="min-w-150px text-dark fw-bold">Service Type</th>
                                <th class="min-w-100px text-dark fw-bold">Provider</th>
                                <th class="min-w-100px text-dark fw-bold">Rate</th>
                                <th class="min-w-100px text-dark fw-bold">Min</th>
                                <th class="min-w-100px text-dark fw-bold">Max</th>
                                <th class="min-w-70px text-dark fw-bold">Status</th>
                                <th class="min-w-70px text-dark fw-bold">
                                    Action

                                    <button id="hideAllServicesButton" class="btn btn-sm fw-bold mx-1"><i

                                            class="fa-solid fa-eye-slash text-dark fs-4"></i></button>

                                </th>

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
        </div>
    </div>

    <div class="modal fade" id="editServiceModal" tabindex="-1" role="dialog" aria-labelledby="editServiceModalTitle" aria-hidden="true" data-bs-backdrop='static'>

        <div class="modal-dialog modal-dialog-centered mw-600px" role="document">

            <div class="modal-content">

                <div class="edit_service_errors"></div>

                <div class="edit_service_success"></div>

                <form action="{{ route('admin.services.update') }}" method="POST" id="editServiceForm">

                    <div class="modal-header">

                        <h2>Edit Service</h2>

                        <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">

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

                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Update</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" id="kt_modal_create_service" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

        <!--begin::Modal dialog-->

        <div class="modal-dialog modal-dialog-centered mw-600px">

            <!--begin::Modal content-->

            <div class="modal-content">

                <!--begin::Modal header-->

                <div class="modal-header">

                    <!--begin::Modal title-->

                    <h2>Add Service</h2>

                    <!--end::Modal title-->

                    <!--begin::Close-->

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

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

                    <!--end::Close-->

                </div>

                <!--end::Modal header-->

                <!--begin::Modal body-->

                <div class="create_service_errors"></div>

                <div class="create_service_success"></div>

                <form class="form" action="{{ route('admin.services.store') }}" method="post" id="createServiceForm"

                    data-xhr="true">

                    @csrf

                    @method('POST')

                    <div class="modal-body">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Create</button>

                    </div>

                </form>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

    <div class="modal fade" id="kt_modal_create_subscriptions" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

        <!--begin::Modal dialog-->

        <div class="modal-dialog modal-dialog-centered mw-600px">

            <!--begin::Modal content-->

            <div class="modal-content">

                <!--begin::Modal header-->

                <div class="modal-header">

                    <!--begin::Modal title-->

                    <h2>Add Subscription</h2>

                    <!--end::Modal title-->

                    <!--begin::Close-->

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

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

                    <!--end::Close-->

                </div>

                <!--end::Modal header-->

                <!--begin::Modal body-->

                <div class="create_subscriptions_errors"></div>

                <div class="create_subscriptions_success"></div>

                <form class="form" action="{{ route('admin.services.subscription_store') }}" method="post"

                    id="createSubscriptionsForm" data-xhr="true">

                    @csrf

                    @method('POST')

                    <div class="modal-body">

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Create</button>

                    </div>

                </form>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

    <div class="modal fade" id="kt_modal_create_category" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>
        <div class="modal-dialog modal-dialog-centered mw-600px">
            <div class="modal-content">
                <div class="modal-header">
                    <h2>Add Category</h2>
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
                <!-- <div class="create_category_errors"></div>
                
                <div class="create_category_success"></div> -->
                
                <form class="form" action="{{ route('admin.services.category_store') }}" method="post"
                
                id="createCategoryForm" data-xhr="true">
                
                @csrf
                
                @method('POST')
                
                <div class="modal-body">
                    
                        <!-- <div id="emoji-selector">
                            <span class="emoji" data-emoji="😀">😀</span>
                            <span class="emoji" data-emoji="😂">😂</span>
                            <span class="emoji" data-emoji="😍">😍</span>
                            <span class="emoji" data-emoji="😎">😎</span>
                            <span class="emoji" data-emoji="😢">😢</span>
                        </div> -->
                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Category name</b></label>

                            <input type="text" class="form-control" name="name" value="">

                        </div>

                        <div class="form-group mb-4">

                            <label class="form-group__service-name"><b>Category icon</b></label>

                            <div>

                                <select class="form-control select-image-chosen" id="select_icons" name="icon"

                                    style="width: 100%" title="Category icon">

                                    <option value="-1">Custom Icon</option>

                                    @if ($social_icons->count() > 0)

                                        @foreach ($social_icons as $icon)

                                            <option value="{{ $icon->icon_id }}"

                                                data-img-src="https://everve.net/assets-v2/img/{{ $icon->icon_code }}.svg">

                                                &nbsp; {{ $icon->icon_name }}</option>

                                        @endforeach

                                    @endif

                                </select>

                            </div>

                        </div>

                        <div id="custom_icon" class="form-group mb-4">

                            <label class="form-group__service-name"><b>Custom Icon Link</b><br><span

                                    class="tx-color-03 tx-12">Paste the link of icon

                                    (SVG Icons recommended)</span></label>

                            <input type="text" class="form-control" name="custom_icon" />

                        </div>

                    </div>

                    <div class="modal-footer">

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                        <button type="submit" class="btn btn-primary">Create</button>

                    </div>

                </form>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

    <div class="modal fade" id="kt_modal_import_services" tabindex="-1" aria-hidden="true" data-bs-backdrop='static'>

        <!--begin::Modal dialog-->

        <div class="modal-dialog modal-dialog-centered modal-xl">

            <!--begin::Modal content-->

            <div class="modal-content">

                <!--begin::Modal header-->

                <div class="modal-header">

                    <!--begin::Modal title-->

                    <h2>Import Services</h2>

                    <!--end::Modal title-->

                    <!--begin::Close-->

                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">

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

                    <!--end::Close-->

                </div>

                <!--end::Modal header-->

                <!--begin::Modal body-->

                <div class="import_services_errors"></div>

                <div class="import_services_success"></div>

                <form class="form" action="#" method="post" id="importServicesForm" data-xhr="true">

                    @csrf
                    <input type="hidden" name="sync_service" id="sync_service" value="1" />

                    <div class="modal-body">



                    </div>

                    <div class="modal-footer justify-content-between">
                        <div>
                            <button type="button" class="btn btn-primary backStep" style="display: none;">Back</button>
                        </div>
                        <div>
                            <input type="hidden" value="" name="provider_id" class="provider_id" />

                            <input type="hidden" value="one" class="importStep" />

                            <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                            <button type="button" class="btn btn-primary importNextStep" style="display: none;">Next Step</button>

                            <button type="submit" class="btn btn-primary importLastStep" style="display: none;">Create</button>
                        </div>
                        <!-- <div class="d-flex">
                        </div> -->
                    </div>
                </form>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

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

                    <input type="hidden" name="bulkid" id="bulkid" value="0">

                    <div class="mx-auto">

                        <a class="btn btn-primary" href="javascript:void(0)" id="confirmYes">Yes</a>

                        <button type="button" class="btn btn-default" data-dismiss="modal">No</button>

                    </div>

                </div>

                <!--end::Modal body-->

            </div>

            <!--end::Modal content-->

        </div>

        <!--end::Modal dialog-->

    </div>

    <div class="modal fade" tabindex="-1" id="editCategoryActionModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editCategoryActionModalContent">

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editServiceNameModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editServiceNameModalContent">

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editServiceMinModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editServiceMinModalContent">

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editServiceMaxModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editServiceMaxModalContent">

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editServicePriceModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editServicePriceModalContent">

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editServiceDescriptionModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editServiceDescriptionModalContent">

                <div class="modal-header">
                    <h2 class="modal-title">Edit Service Description</h2>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal" aria-label="Close">
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>



                <form class="form" action="{{ route('admin.services.update_service_description') }}" method="post"

                    data-xhr="true" id="serviceDescriptionSubmit">

                    @csrf

                    @method('post')

                    <div class="modal-body">



                    </div>



                    <div class="modal-footer">

                        <button type="submit" class="btn btn-primary">Update</button>

                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>

                    </div>

                </form>

            </div>

        </div>

    </div>

    <div class="modal fade" tabindex="-1" id="editCategoryLineModal">

        <div class="modal-dialog modal-dialog-centered">

            <div class="modal-content" id="editCategoryLineModalContent">

            </div>

        </div>

    </div>

@endsection
@section('script')
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/twemoji/14.0.2/twemoji.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui-touch-punch/0.2.3/jquery.ui.touch-punch.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.13/js/select2.min.js"></script>
    <script src="https://cdn.datatables.net/rowreorder/1.2.8/js/dataTables.rowReorder.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>

        $(document).ready(function() {

            function secret_note_display() {

                $("#admin_note_div").toggle();

            }

            var groupColumn = 0;

            var table = $('#kt_table_services').DataTable({

                "lengthMenu": [10000, 50000],

                serverSide: true,

                paging: true,

                info: false, 

                language: {

                    lengthMenu: "Display_MENU_",

                },

                responsive: true,

                ajax: {

                    url: "{{ route('admin.services') }}",

                    data: function(d) {

                        d.filter_status = $('#filter_status option:selected').val();

                        d.search = $('#searchFilter').val();

                    }

                },

                columns: [{

                        data: 'category_name',

                        name: 'category_name',

                        orderable: false

                    }, {

                        data: 'selectService',

                        name: 'selectService',

                        orderable: false,

                        searchable: false,

                    }, {

                        data: 'service_id',

                        name: 'service_id',

                        orderable: false

                    },

                    {

                        data: 'service_name',

                        name: 'service_name',

                        orderable: false

                    },

                    {

                        data: 'service_package',

                        name: 'service_package',

                        orderable: false

                    },

                    {

                        data: 'api_name',

                        name: 'api_name',

                        orderable: false

                    },

                    {

                        data: 'service_price',

                        name: 'service_price',

                        orderable: false

                    },

                    {

                        data: 'service_min',

                        name: 'service_min',

                        orderable: false

                    },

                    {

                        data: 'service_max',

                        name: 'service_max',

                        orderable: false

                    },

                    {

                        data: 'service_status',

                        name: 'service_status',

                        orderable: false

                    },

                    {

                        data: 'action',

                        name: 'action',

                        orderable: false

                    },

                ],

                columnDefs: [{

                    visible: false,

                    targets: groupColumn

                }],

                order: false,

                /*rowReorder: {

                    selector: "td:nth-child(2)"

                },*/

                drawCallback: function(settings) {
                    table.rows().every(function(rowIdx, tableLoop, rowLoop) {
                        var rowData = this.data();
                        var service_status = rowData?.service_type == 1 ? 'in_active' : ''; 
                        var rowNode = this.node();
                        $(rowNode).attr('data-category-id', rowData.category_id); 
                        $(rowNode).attr('data-service-id', rowData.service_id); 
                        $(rowNode).addClass(service_status); 

                        if (rowData.category_id === null || rowData.category_id === "null") {
                           $(rowNode).hide();  // Hide the entire row
                        } else {
                            $(rowNode).show(); // Show it if not null
                        }

                    });
                    var api = this.api();
                    
                    var rows = api.rows({
                        
                        page: 'current'
                        
                    }).nodes();

                    var last = null;

                    api.column(groupColumn, {
                            page: 'current'
                        })
                        .data()
                        .each(function(group, i) {
                            if (last !== group) {
                                $(rows).eq(i).before(
                                    '<tr class="group" data-category-id="' + rows[i].getAttribute('data-category-id') + '"><td colspan="10" style="padding-bottom: 10px;">' +group +'</td></tr>'
                                );
                                last = group;
                            }
                        });

                    categoryIdSet();
                },

                createdRow: function(row, data) {

                    if (data.service_status === 'In-active') {
                        $(row).addClass('opacity-50');
                    }

                }

            });
            

            let typingTimer;

            $('#searchFilter').on('keyup', function () {

                clearTimeout(typingTimer);

                typingTimer = setTimeout(function () {

                    table.ajax.reload(null, false);

                }, 300);

            });

            $('.dataTables_length').appendTo('.custom-row > .pagination_display');

            $('.dataTables_paginate').appendTo('.custom-row > .pagination_display');

            table.on('row-reorder', function(e, diff, edit) {

                var serviceID = edit.triggerRow.data().service_id;

                var service_line = edit.triggerRow.data().service_line;

                var result = 'Reorder started on row: ' + edit.triggerRow.data()[1] + '<br>';

                var newserviceID = newservice_line = '';

                for (var i = 0, ien = diff.length; i < ien; i++) {

                    var rowData = table.row(diff[i].node).data();



                    result += rowData[1] + ' updated to be in position ' +

                        diff[i].newData + ' (was ' + diff[i].oldData + ')<br>';



                    newserviceID = table.row(diff[i].node).data().service_id;

                    newservice_line = table.row(diff[i].node).data().service_line;

                }



                $('#result').html('Event result:<br>' + result);

            });

            var rowIndex = 0;

            $('#kt_table_services tbody').on('click', 'tr.group .toggleServicce', function() {

                var $groupRow = $(this).closest('tr.group');

                var currentGroup = $groupRow.find('.groupText').data('group');

                var isVisible = false;

                $groupRow.nextUntil('tr.group').each(function() {

                    if ($(this).is(':visible')) {

                        isVisible = true;

                        return false;

                    }

                });

                $groupRow.nextUntil('tr.group').each(function() {

                    if (isVisible) {

                        $(this).hide();

                    } else {

                        var groupText = $(this).find('td').eq(groupColumn).find('.selectService')

                            .data('group');

                        if (groupText === currentGroup) {

                            $(this).show();

                        }

                    }

                });

                if (isVisible) {

                    $(this).html('Show Service<i class="fa fa-caret-down ps-3" aria-hidden="true"></i>');

                } else {

                    $(this).html('Hide Service<i class="fa fa-caret-up ps-3" aria-hidden="true"></i>');

                }

            });

            $('#hideAllServicesButton').click(function() {

                $('.group').each(function() {

                    var $groupRow = $(this);

                    $groupRow.nextUntil('tr.group').hide();

                    $groupRow.find('.toggleServicce').html(

                        'Show Service<i class="fa fa-caret-down ps-3" aria-hidden="true"></i>'

                    );

                });

            });

            $(document).on('click', '.groupedCategorySort', function() {

                var sortBy = $(this).data('sort');

                var groupName = $(this).data('groupname');

                var sortOrder = 'asc';

                var sortColumn = 0;

                if (sortBy === 'rate-high' || sortBy === 'id-high') {
                    sortOrder = 'desc';
                }

                if (sortBy === 'rate-high' || sortBy === 'rate-low') {
                    sortColumn = 5;
                } else if (sortBy === 'id-high' || sortBy === 'id-low') {
                    sortColumn = 1;
                }

                var groupRows = $('#kt_table_services').find('tr.group').filter(function() {
                    return $(this).find('div.groupText').data('group') === groupName;
                });

                var groupRowsNextUntil = groupRows.nextUntil('tr.group');
                var groupRowsArray = groupRowsNextUntil.get();
                groupRowsArray.sort(function(a, b) {
                    var aValue = $(a).find('td:eq(' + sortColumn + ')').text().trim();
                    var bValue = $(b).find('td:eq(' + sortColumn + ')').text().trim();

                    if (aValue > bValue) return sortOrder === 'asc' ? 1 : -1;
                    if (aValue < bValue) return sortOrder === 'asc' ? -1 : 1;
                    return 0;
                });

                groupRowsNextUntil.remove();
                groupRows.first().after(groupRowsArray);

            });

            var currentlyScrolling = false;
            // var SCROLL_AREA_HEIGHT = 40;
            var currentlyScrolling = false;
            var SCROLL_THRESHOLD = 0;
            var SCROLL_SPEED = 1000;
            var SCROLL_DEBOUNCE_TIME = 0;

            var lastScrollTime = 0;

           $(".service-sortable tbody").sortable({
            handle: '.handle',
            items: 'tr',
            opacity: '1',
            cursor: 'move',
            axis: 'y',
            helper: function(e, ui) {
                var clone = ui.clone();
                clone.addClass('sortable-clone');
                clone.css({
                    height: '35px',
                    background: '#fff',
                    border: 'none'
                });

                clone.children().each(function(index) {
                    $(this).width(ui.children().eq(index).width());
                    $(this).css('border', 'none'); // remove border from each td
                    $(this).css('box-shadow', 'none');
                });
                clone.children().each(function(index) {
                    $(this).width(ui.children().eq(index).width());
                });
                return clone;
            },
            start: function(event, ui) {
                ui.item.addClass('sorting-active-row');

                if (ui.item.hasClass('group')) {
                    CloseAllTr(); 
                    $('tbody tr').each(function() {
                        if ($(this).data('category-id') === ui.item.data('category-id') && ($(this).hasClass('odd') || $(this).hasClass('even'))) {
                            $(this).hide();
                        }
                    });

                    ui.item.find('.toggleServicce').replaceWith('<div class="toggleServicce border-primary border-0 border-bottom-1 text-dark" style="margin:0px 4px">Show Service<i class="fa fa-caret-up ps-3" aria-hidden="true"></i></div>');
                }
            },
            stop: function(event, ui) {
                ui.item.removeClass('sorting-active-row');
                currentlyScrolling = false;
            },
            update: function(event, ui) {
                const array = [];
                const groupArray = [];
                let group_count = 1;

                $(this).find('tr').each(function(i) {
                    if ($(this).hasClass('group')) {
                        $(this).attr('data-category-line', group_count);
                        groupArray.push({
                            catId: $(this).find('.dragCategory').data('catid'),
                            line: group_count++
                        });
                    } else {
                        $(this).attr('data-line', i + 1);
                        array.push({
                            catId: $(this).find('.handle').data('catid'),
                            serviceId: $(this).find('.handle').data('serviceid'),
                            line: i + 1
                        });
                    }
                });

                $.ajax({
                    url: "{{ route('admin.services.update_service_lines') }}",
                    method: 'POST',
                    data: {
                        services: array,
                        categories: groupArray,
                        service_id: ui.item.data('service-id'),
                        category_id: ui.item.data('category-id')
                    },
                    success: function(response) {
                        if (response.success) {
                            toastr.success(response.message, 'Success');
                            table.ajax.reload();
                        } else {
                            toastr.error(response.message, 'Error');
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error(error);
                    }
                });
            }
        });

        $(document).on('change', '#auto_rate_checkbox', function(e) {
            var service_price = $('#selected_price').val();
            // var service_provider_price = $('#selected_price').val();
            var service_provider_price  = $("#selected_api_price").val();
            // var service_price = $("#provider_service").find(':selected').data('price');
            // var service_provider_price = $("#provider_service").find(':selected').data('price');
            if ($(this).is(":checked")) {

                $('#rate_type').html(

                    '<label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"><input type="hidden" name="price" id="rate" value="' +

                    service_price +

                    '"/><div class="synchronization-block__right-price"><div class="synchronization-block__right-price-total">' +

                    service_price +

                    '</div><div class="synchronization-block__right-price-provider"><span>' +

                    service_provider_price +

                    '</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" checked="" value="1"><span class="slider round"></span></label></div></div></div>'

                );

            } else if ($(this).is(":not(:checked)")) {

                $('#rate_type').html(

                    '<label>Rate per 1000</label><div class="form-group__provider-value"><span>' +

                    service_provider_price +

                    '</span></div><div class="form-group"><div class="input-group"><input type="number" class="form-control" min="0" step="0.001" name="price" value="' +

                    service_price +

                    '"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="0"><span class="slider round"></span></label></div></div></div>'

                );

            }
        });

        // $(document).on('keyup', '#auto_rate_fixed', function (e) {
        //     if($('#auto_rate_fixed').val() === ""){
        //         $('#auto_rate_fixed').val(0);
        //     }
        //     // var service_price  = $("#provider_service").find(':selected').data('price');
        //     var service_price  = $('#selected_price').val();

        //     var percentage = $('#auto_rate_percent').val();

        //     var per_to_add = (service_price/100)*percentage;

        //     var to_add = $('#auto_rate_fixed').val();
        //     var total = service_price + parseInt(to_add) + per_to_add;
        //     total = formatCurrency(total);
        //     $('#rate').val(total);
        //     $('.synchronization-block__right-price-total').html(total);
        // });

        // $(document).on('keyup', '#auto_rate_fixed', function (e) {

        //     if($('#auto_rate_fixed').val() === ""){
        //         $('#auto_rate_fixed').val(0);
        //     }
        //     var current_price = $('#selected_price').val();
        //     var service_price  = $('#selected_price').val();
        //     console.log("service_price---", service_price)
        //     var percentage = $('#auto_rate_fixed').val();
        //     console.log("percentage---", percentage)
        //     var per_to_add = (service_price/100)*percentage;
        //     console.log("per_to_add---", per_to_add)
        //     var to_add = $('#auto_rate_fixed').val();
        //     var total = service_price + parseInt(to_add) + per_to_add;
        //     total = formatCurrency(total);
            
        //     if($(this).val() > 0){
        //         $('#rate').val(total);
        //         $('.synchronization-block__right-price-total').html(total);
        //     }else{
        //         $('#rate').val(current_price);
        //         $('.synchronization-block__right-price-total').html(current_price);
        //     }
        // });

        // $(document).on('keyup', '#auto_rate_percent', function (e) {

        //     if($('#auto_rate_percent').val() === ""){
        //         $('#auto_rate_percent').val(0);
        //     }
        //     var current_price = $('#selected_price').val();
        //     var service_price  = $('#selected_price').val();
        //     var percentage = $('#auto_rate_percent').val();
        //     var per_to_add = (service_price/100)*percentage;
        //     var to_add = $('#auto_rate_fixed').val();
        //     var total = service_price + parseInt(to_add) + per_to_add;
        //     total = formatCurrency(total);
        //     if($(this).val() > 0){
        //         $('#rate').val(total);
        //         $('.synchronization-block__right-price-total').html(total);
        //     }else{
        //         $('#rate').val(current_price);
        //         $('.synchronization-block__right-price-total').html(current_price);
        //     }
        // });

        // $(document).on('keyup', '#auto_rate_fixed', function (e) {
        //     if($('#auto_rate_fixed').val() === ""){
        //         $('#auto_rate_fixed').val(0);
        //     }
        //     var service_price  = $('#selected_price').val();
        //     var percentage = $('#auto_rate_percent').val();
        //     var per_to_add = 0;
        //     if (percentage != 0) {
        //         per_to_add = (service_price / 100) * percentage;
        //     }
        //     var to_add = $('#auto_rate_fixed').val();
        //     var total = parseFloat(service_price) + parseFloat(to_add) + parseFloat(per_to_add);
        //     total = formatCurrency(total);
        //     $('#rate').val(total);
        //     $('.synchronization-block__right-price-total').html(total);
        // });

        // $(document).on('keyup', '#auto_rate_percent', function (e) {

        //     if($('#auto_rate_percent').val() === ""){
        //         $('#auto_rate_percent').val(0);
        //     }
        //     var service_price  = $('#selected_price').val();

        //     var percentage = $('#auto_rate_percent').val();

        //     var per_to_add = 0;
        //     if (percentage != 0) {
        //         per_to_add = (service_price / 100) * percentage;
        //     }
            
        //     var to_add = $('#auto_rate_fixed').val();

        //     var total = parseFloat(service_price) + parseFloat(to_add) + parseFloat(per_to_add);

        //     total = formatCurrency(total);
        //     $('#rate').val(total);
        //     $('.synchronization-block__right-price-total').html(total);
        // });


        // $("#autoMode").show();
        $("#service_provider").hide();
        $("#provider_option").hide();
        $("#paid_order_option").hide();
           
        $(document).on("change", "#serviceMode", function() {
            // var service_mode = $('#serviceMode').find(":selected").val();
            var service_mode = $(this).val();
            // console.log("service_mode---", service_mode)
            // $("#autoMode").hide();
            $("#service_provider").hide();
            // $("#service_type").hide();
            // $("#subscription_package").hide();

            if (service_mode == '2') {
                $("#autoMode").hide();
                $("#service_provider").show();
                $("#manual_mode").hide();
                // $("#service_type").hide();
                $(".percent_increase").show();
                $(".fixed_increase").show();
                
                $("#provider_option").show();
                $("#paid_order_option").show();
            } else {
                // $("#service_type").hide();
                $("#service_provider").hide();
                $("#autoMode").show();
                $(".percent_increase").hide();
                $(".fixed_increase").hide();
                $("#manual_mode").hide();
                $("#auto_price").prop('readonly', false);
                $("#auto_min").prop('readonly', false);
                $("#auto_max").prop('readonly', false);
                // $(".select-chosen").select2("destroy");
                
                $("#provider_option").hide();
                $("#paid_order_option").hide();
            }
        });

        $(document).ready(function() {
            $('#service_select2').select2();
        });

        // new code list get from api & select2 dropdown set already by html
        // $(document).on("change", "#provider", function() {
        //     // Initialize Select2 once
        //     console.log("{{ url('admin/service-api-import') }}")
        //     console.log("--------", $('#provider').find(":selected").val())
        //     $('#service_select2').select2({
        //         ajax: {
        //             url: "{{ url('admin/service-api-import') }}",
        //             type: 'POST',
        //             dataType: 'json',
        //             delay: 250,
        //             data: function(params) {
        //                 let provider = $('#provider').find(":selected").val();
        //                 console.log('Provider:', provider); // Debug the provider value
        //                 return {
        //                     provider: provider, // Get the provider value dynamically
        //                     search: params.term // Include search term if needed
        //                 };
        //             },
        //             processResults: function(data) {
        //                 console.log("API response data:", data); // Log API response
        //                 return {
        //                     results: data.map(function(item) {
        //                         return {
        //                             id: item.id, // The value to be sent to the server
        //                             text: item.name // The text to be displayed in the dropdown
        //                         };
        //                     })
        //                 };
        //             },
        //             cache: false // Disable caching temporarily for debugging
        //         },
        //         minimumInputLength: 1, // Minimum characters to start searching
        //         placeholder: 'Select an item',
        //         allowClear: true
        //     });

        // });
        
        // // Change event for provider
        // $(document).on("change", "#provider", function() {
        //     console.log("Provider changed"); // Debug change event
        //     $('#service_select2').val(null).trigger('change'); // Clear selection and fetch new data
        // });
            

        // already working code without searching work
        $(document).on("change", "#provider", function() {
            $("#loader_input").show();
            $('#provider').prop('disabled', true);
            var site_url = $('head base').attr('href');
            var provider_val = $('#provider').find(":selected").val();
            $.post("{{ route('admin.services.new_service_api_import') }}", {
                provider: provider_val,
                _method: 'POST'
            }, function(data) {
                $("#provider_service").html(data.data.htmls);

                $('#service_select2').select2({
                    placeholder: 'Select a service', // Placeholder text
                    allowClear: true
                });

                $("#loader_input").hide();
                $('#provider').prop('disabled', false);

            }, 'json');
        });

        $(document).on("change", "#refill_provider", function() {
            $("#loader_input").show();
            $("#refill_provider_service").hide();
            $('#refill_provider').prop('disabled', true);
            var site_url = $('head base').attr('href');
            var provider_val = $('#refill_provider').find(":selected").val();
            $.post("{{ route('admin.services.new_service_api_import_refill') }}", {
                provider: provider_val,
                _method: 'POST'
            }, function(data) {
                $("#refill_provider_service").show();
                $("#refill_provider_service").html(data.data.htmls);

                $('#service_select2_refill').select2({
                    placeholder: 'Select a service', // Placeholder text
                    allowClear: true
                });

                $("#loader_input").hide();
                $('#refill_provider').prop('disabled', false);

            }, 'json');
        });

        var currentRequest = null;

        $("#createServiceForm").validate({

            rules: {

                name: {

                    required: true

                },

                category: {

                    required: true

                },

                mode: {

                    required: true

                },

                start_count: {

                    required: true

                },

                // description: {

                //     required: true

                // },

                min: {

                    required: true

                },

                max: {

                    required: true

                },

                want_username: {

                    required: true

                },

                secret: {

                    required: true

                },

                // overflow: {

                //     required: true

                // },

                // downflow: {

                //     required: true

                // },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.add_service_errors').html('');

                $('.add_service_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.services.store') }}",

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

                        if(data.status == "0"){
                            toastr.error(data.message, 'Error');
                        }else{
                            toastr.success(data.message, 'Success');
                            $('#kt_modal_create_service').modal('hide');
                        }
                        table.ajax.reload();
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.add_service_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.add_service_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     table.ajax.reload();

                        //     $('#kt_modal_create_service').modal('hide');

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.add_service_errors').html('');

                        //     $('.add_service_success').html('');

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

        $(document).on('click', '.edit-service-modal-btn', function() {

            $.LoadingOverlay("show");

            $('#kt_modal_create_service .modal-body').html('')

            var id = $(this).attr('data-id');

            var formData = new FormData();

            formData.append('id', id);

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.services.edit_modal') }}",

                dataType: 'JSON',

                processData: false,

                contentType: false,

                beforeSend: function() {
                    if (currentRequest != null) {
                        currentRequest.abort();
                    }
                },

                success: function(data) {
                    let service = data?.data?.service;
                    var jsonObject = service?.refill_detail ? JSON.parse(service?.refill_detail): null;
                    var refill_type = jsonObject?.refill_type ? jsonObject?.refill_type : null;
                    $('.paid_order').hide();
                    $('.refill_comman').hide();

                    $.LoadingOverlay("hide");

                    $('#editServiceModal').find('.modal-header').find('h2').text('Edit '+data.type+' (ID: '+id+')');

                    $('#editServiceModal .modal-body').html(data.data.htmls);

                    var service_price  = service?.service_price;
                    // var service_provider_price  = service?.service_price;
                    var service_min = service?.service_min;
                    var service_max = service?.service_max;
                    var api_details = service?.api_detail;
                    let dataObject;
                    var sync_status;
                    var sync_rate;
                    var sync_min;
                    var sync_max;
                    var service_provider_price = 00;

                    if(api_details){    
                        dataObject = JSON.parse(api_details);
                        sync_status = dataObject?.sync_status;
                        service_provider_price = dataObject?.rate;
                        sync_rate = dataObject?.sync_rate;
                        sync_min = dataObject?.sync_min;
                        sync_max = dataObject?.sync_max;
                    }

                    var sync_min_check = sync_min == 1 ? true : false;
                    var sync_max_check = sync_max == 1 ? true : false;

                    $("#auto_sync_details").html('<div id="rate_type" class="form-group form-group__provider-block"><label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"><div class="synchronization-block__right-price"><input type="hidden" name="price" value="'+service_price+'" id="rate"/> <div class="synchronization-block__right-price-total">'+service_price+'</div><div class="synchronization-block__right-price-provider"><span>'+service_provider_price+'</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="'+sync_rate+'" ' + (sync_rate == 1 ? 'checked' : '') + '><span class="slider round"></span></label></div></div></div></div><label id="price-error" class="error" for="price"></label><div class="row"><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Min order</label><div class="form-group__provider-value">'+service_min+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="min" name="min" readonly="" value="'+service_min+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_min" name="sync_min" ' + (sync_min == 1 ? 'checked' : '') + ' value="'+sync_min+'"><span class="slider round"></span></label></div></div></div></div><label id="min-error" class="error" for="min"></label></div><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Max order</label><div class="form-group__provider-value">'+service_max+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="max" name="max" readonly="" value="'+service_max+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_max" name="sync_max" ' + (sync_max == 1 ? 'checked' : '') + ' value="'+sync_max+'"><span class="slider round"></span></label></div></div></div></div></div></div><div class="switch-form__group" style="margin-bottom: 10px;"><label class="switch-form"><input type="checkbox" name="sync_status" id="sync-status-switch" value="'+sync_status+'"' + (sync_status == 1 ? 'checked' : '') + '><span class="slider-form round"></span></label><label for="sync-status-switch" class="switch-form-label">Sync service status with provider</label></div>');

                    if(sync_status == 1){
                        $('#rate_type').html('<label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"> <input type="hidden" name="price" value="'+service_price+'" id="rate"/> <div class="synchronization-block__right-price"><div class="synchronization-block__right-price-total">'+service_price+'</div><div class="synchronization-block__right-price-provider"><span>'+service_provider_price+'</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="'+sync_rate+'" ' + (sync_rate == 1 ? 'checked' : '') + '><span class="slider round"></span></label></div></div></div>');
                    } 

                    if(sync_status == 0){
                        $('#rate_type').html('<label>Rate per 1000</label><div class="form-group__provider-value"><span>'+service_provider_price+'</span></div><div class="form-group"><div class="input-group"><input type="number" class="form-control" min="0" step="0.001" name="price" value="'+service_price+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" value="'+sync_rate+'" ' + (sync_rate == 1 ? 'checked' : '') + '><span class="slider round"></span></label></div></div></div>');
                    }

                    var refill = $("#refill").val();
                    
                    if(service.service_refill == 1){
                        if(refill_type != null && refill_type == "paid_order"){
                            $('.paid_order').show();
                        }else{
                            $('.paid_order').hide();
                        }
                        $('.refill_comman').show();
                    }else{
                        $('.paid_order').hide();
                        $('.refill_comman').hide();
                    }

                    $(document).on('change', '#refill-new', function (e) {
                        if($(this).is(":checked")){
                            if(refill_type != null && refill_type == "paid_order"){
                                $('.paid_order').show();
                            }else{
                                $('.paid_order').hide();
                            }
                            $('.refill_comman').show();
                        }else{
                            $('.paid_order').hide();
                            $('.refill_comman').hide();
                        }
                    });

                    var refill_minimal_quantity;
                    var refill_days;

                    if (refill == "1") {
                        refill_minimal_quantity = $("#refill_minimal_quantity").val();
                        refill_minimal_quantity = refill_minimal_quantity != undefined ? refill_minimal_quantity : 1;
                        
                        refill_days = $("#refill_days").val();
                        refill_days = refill_days != undefined ? refill_days : 30;
                    }

                    var service_mode = service?.service_api == 0 ? '1' : '2';
                    if(service_mode == "1" || service_mode == 1){
                        $('#autoMode').hide();
                        $('#package_block').show();
                        $('#dripfeed_block').show();
                    }else if(service_mode == "2" || service_mode == 2){
                        $('#autoMode').show();
                        $('#package_block').hide();
                        $('#dripfeed_block').hide();

                        var provider_val = service?.service_api ? service?.service_api : 0;
                        if(provider_val != 0){
                            $.post("{{ route('admin.services.new_service_api_import') }}", {
                                provider: provider_val,
                                api_service: service?.api_service,
                                _method: 'POST'
                            }, function(data) {
                                $("#provider_service").html(data.data.htmls);

                                $('#selected_service').val(service?.api_service);
                                $('#selected_price').val(service?.service_price);
                                $('#selected_min').val(service?.service_min);
                                $('#selected_max').val(service?.service_max);
                                $('#selected_api_price').val(service_provider_price);

                                // $('#service_select2').select2({
                                //     placeholder: 'Select a service',
                                //     allowClear: true
                                // });

                                // $("#loader_input").hide();
                                // $('#provider').prop('disabled', false);

                            }, 'json');
                        }
                    }

                    $(document).on("change", "#serviceMode", function() {
                        var service_mode = $(this).val();
                        if(service_mode == "1" || service_mode == 1){
                            $('#autoMode').hide();
                            $('#package_block').show();
                            $('#dripfeed_block').show();
                        }else if(service_mode == "2" || service_mode == 2){
                            $('#autoMode').show();
                            $('#package_block').hide();
                            $('#dripfeed_block').hide();
                        }
                    })

                    // refill_minimal_quantity = refill_minimal_quantity != undefined ? refill_minimal_quantity : 1;
                    if (refill == "1") {
                        var refill_detail = service?.refill_detail;
                        var jsonObject = JSON.parse(refill_detail);
                        var objectCount = jsonObject && jsonObject != null ? Object.keys(jsonObject).length : 0;

                        var refill_type = jsonObject?.refill_type ? jsonObject?.refill_type : "manual";
                        var refill_minimal_quantity = jsonObject?.refill_minimal_quantity ? jsonObject?.refill_minimal_quantity : 0;
                        var refill_days = jsonObject?.refill_days ? jsonObject?.refill_days : 30;
                    }

                    $(document).on('change', '#package', function () {
                        if($(this).val() == 2){
                            $('#min_max_order_div').hide();
                        }else{
                            $('#min_max_order_div').show();
                        }
                    })

                    if(service?.service_package == "2" || service?.service_package == "4"){
                        $('#min_max_order_div').hide();
                    }else{
                        $('#min_max_order_div').show();
                    }

                    $('#editServiceModal').modal('show')

                },

                error: function(e) {
                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $("#autoMode").show();

        $(document).on('click', '.create-service-modal-btn', function() {

            $('#editServiceModal .modal-body').html('')
            $("#autoMode").show();

            var formData = new FormData();

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.services.create_modal') }}",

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
                        
                        $('#kt_modal_create_service .modal-body').html(data.data.htmls)
                        
                        $('#kt_modal_create_service').modal('show')
                        $("#service_provider").hide();
                        $("#autoMode").show();

                        $('.refill_comman').hide();
                        $('.service_provider_div').hide();

                        $("#service_provider_div").hide();
                        $("#count_div").hide();
                        $("#refill_provider_service").hide();

                        $(document).on('change', '#package', function () {
                            if($(this).val() == 2 || $(this).val() == 4){
                                $('#min_max_order_div').hide();
                            }else{
                                $('#min_max_order_div').show();
                            }
                        })

                        $("#provider_option").hide();
                        $("#paid_order_option").hide();

                        $(document).on("change", "#serviceMode", function() {
                            var service_mode = $(this).val();
                            if (service_mode == '2') {
                                $("#provider_option").show();
                                $("#paid_order_option").show();
                            }else{
                                $("#provider_option").hide();
                                $("#paid_order_option").hide();
                            }
                        })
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

        $("#editServiceForm").validate({

            rules: {

                name: {

                    required: true

                },

                category: {

                    required: true

                },

                mode: {

                    required: true

                },

                start_count: {

                    required: true

                },

                description: {

                    required: true

                },

                min: {

                    required: true

                },

                max: {

                    required: true

                },

                want_username: {

                    required: true

                },

                secret: {

                    required: true

                },

                overflow: {

                    required: true

                },

                downflow: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                // $('.edit_service_errors').html('');

                // $('.edit_service_success').html('');

                var formData = new FormData(form);
                
                currentRequest = jQuery.ajax({

                    method: 'POST',

                    data: formData,

                    url: "{{ route('admin.services.update') }}",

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
                            $('#editServiceModal').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.edit_service_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.edit_service_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                            

                        //     $('#editServiceModal').modal('hide');

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.edit_service_errors').html('');

                        //     $('.edit_service_success').html('');

                        // }, 3000);

                        table.ajax.reload();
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

        $(document).on('click', '.create-subscriptions-modal-btn', function() {

            $('#kt_modal_create_service .modal-body').html('')

            $('#editServiceModal .modal-body').html('')

            var formData = new FormData();

            currentRequest = jQuery.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.services.create_subscriptions_modal') }}",

                dataType: 'JSON',

                processData: false,

                contentType: false,

                beforeSend: function() {

                    if (currentRequest != null) {

                        currentRequest.abort();

                    }

                },

                success: function(data) {

                    
                    $('#kt_modal_create_subscriptions .modal-body').html(data.data.htmls)
                    
                    $('#kt_modal_create_subscriptions').modal('show')
                    // $('#service_type').hide();

                },

                error: function(e) {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        })

        $("#createSubscriptionsForm").validate({

            rules: {

                name: {

                    required: true

                },

                category: {

                    required: true

                },

                mode: {

                    required: true

                },

                start_count: {

                    required: true

                },

                description: {

                    required: true

                },

                min: {

                    required: true

                },

                max: {

                    required: true

                },

                want_username: {

                    required: true

                },

                secret: {

                    required: true

                },

                overflow: {

                    required: true

                },

                downflow: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.create_subscriptions_errors').html('');

                $('.create_subscriptions_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.services.subscription_store') }}",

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
                            $('#kt_modal_create_subscriptions').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                        }
                        table.ajax.reload();
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.create_subscriptions_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.create_subscriptions_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     table.ajax.reload();

                        //     $('#kt_modal_create_subscriptions').modal('hide');

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.create_subscriptions_errors').html('');

                        //     $('.create_subscriptions_success').html('');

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

        $(document).on('click', '.change-status-service-modal-btn', function() {

            var id = $(this).attr('data-id');

            var service_type = $(this).attr('data-service_type');

            statusText = "Enable Service";

            if (service_type == 1) {

                var statusText = "Disable Service";

            }

            swal({

                title: 'Are you sure?',

                text: "You want to " + statusText,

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

                    formData.append('service_type', service_type);



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.services.change_service_status') }}",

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
                                table.ajax.reload();
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(data.message);

                    

                            // swal({

                            //     'title': data.message,

                            //     'type': 'success'

                            // });

                            // table.ajax.reload();

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.delete-custom-rates-modal-btn', function() {

            var id = $(this).attr('data-id');

            swal({

                title: 'Are you sure?',

                text: "You want to delete Custom Rates",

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

                        url: "{{ route('admin.services.delete_custom_rates') }}",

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
                                table.ajax.reload();
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                            // if (data.status == 1) {
                            //     $('#alertMessages').addClass('alert alert-success');

                            //     $('#alertMessages').text(data.message);

                            //     table.ajax.reload();

                            // } else {

                            //     $('#alertMessages').addClass('alert alert-danger');

                            //     $('#alertMessages').text(data.message);

                    

                            //     //     swal({

                            //     //         'title': data.message,

                            //     //         'type': 'success'

                            //     //     });

                            //     //     table.ajax.reload();

                            //     // } else {

                            //     //     swal({

                            //     //         'title': data.message,

                            //     //         'type': 'error'

                            //     //     });

                            // }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.delete-service-modal-btn', function() {

            var id = $(this).attr('data-id');

            swal({

                title: 'Are you sure?',

                text: "You want to delete Service",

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

                        url: "{{ route('admin.services.delete') }}",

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
                                table.ajax.reload();
                            }else{
                                toastr.error(data.message, 'Error');
                            }


                    //         if (data.status == 1) {

                                

                    //     $('#alertMessages').addClass('alert alert-success');

                    //     $('#alertMessages').text(data.message);

                    //     table.ajax.reload();

                    // } else {

                    //     $('#alertMessages').addClass('alert alert-danger');

                    //     $('#alertMessages').text(data.message);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.duplicate-service-modal-btn', function() {

            var id = $(this).attr('data-id');

            swal({

                title: 'Are you sure?',

                text: "You want to Duplicate this Service",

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

                        url: "{{ route('admin.services.duplicate') }}",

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
                                table.ajax.reload();
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                    //         if (data.status == 1) {

                                

                    //     $('#alertMessages').addClass('alert alert-success');

                    //     $('#alertMessages').text(data.message);

                    //     table.ajax.reload();

                    // } else {

                    //     $('#alertMessages').addClass('alert alert-danger');

                    //     $('#alertMessages').text(data.message);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.change-refill-status-btn', function() {
            // $.LoadingOverlay("show");
            var id = $(this).attr('data-id');
            var current_element = $(this);

            swal({

                title: 'Are you sure?',

                text: "You want to change refill status",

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

                        url: "{{ route('admin.services.change_refill_status') }}",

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
                                current_element.removeAttr('style');
                                current_element.addClass('grey'); 
                                // table.ajax.reload();
                                // $.LoadingOverlay("hide");
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                    //         if (data.status == 1) {

                                

                    //     $('#alertMessages').addClass('alert alert-success');

                    //     $('#alertMessages').text(data.message);

                    //     table.ajax.reload();

                    // } else {

                    //     $('#alertMessages').addClass('alert alert-danger');

                    //     $('#alertMessages').text(data.message);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.change-dripfeed-status-btn', function() {
            var id = $(this).attr('data-id');
            var current_element = $(this);

            swal({

                title: 'Are you sure?',

                text: "You want to change dripfeed status",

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

                    // $.LoadingOverlay("show");

                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.services.change_dripfeed_status') }}",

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
                                current_element.removeAttr('style');
                                current_element.addClass('grey'); 
                                // $.LoadingOverlay("hide");
                                // table.ajax.reload();
                                // table.ajax.reload(null, false);
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                    //         if (data.status == 1) {

                                

                    //     $('#alertMessages').addClass('alert alert-success');

                    //     $('#alertMessages').text(data.data);

                    //     table.ajax.reload();

                    // } else {

                    //     $('#alertMessages').addClass('alert alert-danger');

                    //     $('#alertMessages').text(data.data);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })
        
        $(document).on('click', '.change-cancel-status-btn', function() {
            // $.LoadingOverlay("show");
            var id = $(this).attr('data-id');
            var current_element = $(this);

            swal({

                title: 'Are you sure?',

                text: "You want to change cancel status",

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

                        url: "{{ route('admin.services.change_service_cancel_status') }}",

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
                                current_element.removeAttr('style');
                                current_element.addClass('grey'); 
                                // table.ajax.reload();
                                // $.LoadingOverlay("hide");
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                    //         if (data.status == 1) {

                                

                    //     // $('#alertMessages').addClass('alert alert-success');

                    //     // $('#alertMessages').text(data.message);

                    //     table.ajax.reload();

                    // } else {

                    //     // $('#alertMessages').addClass('alert alert-danger');

                    //     // $('#alertMessages').text(data.message);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        $(document).on('click', '.create-category-modal-btn', function() {

            $('.select-image-chosen').select2({

                templateResult: formatState,

                templateSelection: formatState

            })

            $('#kt_modal_create_category').modal('show')

        })

        $(document).on("change", "#select_icons", function() {

            if ($(this).val() == "-1") {

                $("#custom_icon").show();

            } else {

                $("#custom_icon").hide();

            }

        });

        $("#createCategoryForm").validate({

            rules: {

                name: {

                    required: true

                },

                icon: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                // $('.create_category_errors').html('');

                // $('.create_category_success').html('');

                var formData = new FormData(form);

                currentRequest = jQuery.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.services.category_store') }}",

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

                        // console.log("data---", data)

                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#kt_modal_create_category').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                        }

                        table.ajax.reload();
                        // if (data.errors) {

                        //     var errors = data.errors;

                        //     $.each(errors, function(i, val) {

                        //         $('.create_category_errors').append(

                        //             '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //             val[0] + '</div>');

                        //     })

                        // } else if (data.status == 0) {

                        //     $('.create_category_errors').html(

                        //         '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                        //         data.message + '</div>');

                        // } else {

                        //     table.ajax.reload();

                        //     $('#createCategoryForm')[0].reset();

                        //     $('#kt_modal_create_category').modal('hide');

                        // }

                        // $('.modal').animate({

                        //     scrollTop: 0

                        // }, 1000);

                        // setTimeout(() => {

                        //     $('.create_category_errors').html('');

                        //     $('.create_category_success').html('');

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

        $(document).on('click', '.delete-all-category-btn', function() {

            swal({

                title: 'Are you sure?',

                text: "You want to Delete All Categories",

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



                    currentRequest = jQuery.ajax({

                        type: 'POST',

                        data: formData,

                        url: "{{ route('admin.services.delete_all_categories') }}",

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
                                table.ajax.reload();
                            }else{
                                toastr.error(data.message, 'Error');
                            }

                    //         if (data.status == 1) {

                                

                    //     // $('#alertMessages').addClass('alert alert-success');

                    //     // $('#alertMessages').text(data.message);

                    //      table.ajax.reload();

                    // } else {

                    //     // $('#alertMessages').addClass('alert alert-danger');

                    //     // $('#alertMessages').text(data.message);

                    

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'success'

                    //         //     });

                    //         //     table.ajax.reload();

                    //         // } else {

                    //         //     swal({

                    //         //         'title': data.message,

                    //         //         'type': 'error'

                    //         //     });

                    //         }

                        },

                        error: function(e) {

                            // Error

                            $.LoadingOverlay("hide");

                            return false;

                        }

                    });

                }

            });

        })

        // $(document).on('click', '.import-services-btn', function() {
            // var html = '';
            // html += '<div class="form-group__import-provider form-group">'+
            //         '<label for="provider_id" class="control-label">Provider</label>'+
            //         '<div class=" css-2b097c-container">'+
            //         '<span aria-live="polite" aria-atomic="false" aria-relevant="additions text" class="css-7pg0cj-a11yText"></span>'+
            //         '<div class="select-virtualized__control css-1nnf9dg-control">'+
            //         '<div class="select-virtualized__value-container css-aur34v">'+
            //         '<div class="select-virtualized__placeholder css-d9v4so-placeholder">Choose provider</div>'+
            //         '<div class="css-11v1dni">'+
            //         '<div class="select-virtualized__input" style="display: inline-block;">'+
            //         '<input autocapitalize="none" autocomplete="off" autocorrect="off" id="react-select-6-input" spellcheck="false" tabindex="0" type="text" aria-autocomplete="list" value="" style="box-sizing: content-box; width: 2px; background: 0px center; border: 0px; font-size: inherit; opacity: 1; outline: 0px; padding: 0px; color: inherit;">'+
            //         '<div style="position: absolute; top: 0px; left: 0px; visibility: hidden; height: 0px; overflow: scroll; white-space: pre; font-size: 14px; font-family: &quot;Helvetica Neue&quot;, Helvetica, Arial, sans-serif; font-weight: 400; font-style: normal; letter-spacing: normal; text-transform: none;"></div>'+
            //         '</div>'+
            //         '</div>'+
            //         '</div>'+
            //         '<div class="select-virtualized__indicators css-1wy0on6">'+
            //         '<div class="select-virtualized__indicator select-virtualized__dropdown-indicator css-tlfecz-indicatorContainer" aria-hidden="true">'+
            //         '<svg height="20" width="20" viewBox="0 0 20 20" aria-hidden="true" focusable="false" class="css-8mmkcg"><path d="M4.516 7.548c0.436-0.446 1.043-0.481 1.576 0l3.908 3.747 3.908-3.747c0.533-0.481 1.141-0.446 1.574 0 0.436 0.445 0.408 1.197 0 1.615-0.406 0.418-4.695 4.502-4.695 4.502-0.217 0.223-0.502 0.335-0.787 0.335s-0.57-0.112-0.789-0.335c0 0-4.287-4.084-4.695-4.502s-0.436-1.17 0-1.615z"></path></svg>'+
            //         '</div>'+
            //         '</div>'+
            //         '</div>'+
            //         '<input name="provider_id" type="hidden" value="">'+
            //         '</div>'+
            //         '</div>';
            // $('#kt_modal_import_services .modal-body').html(html)
            // $('#kt_modal_import_services').modal('show')
          
        // });

        $(document).on('click', '.import-services-btn', function() {

            $.LoadingOverlay("show");

            var htmls = `<div class="form-group">

            <label class="form-group__service-name"><b>Service Provider</b></label>

                <div>

                    <select class="form-control select-chosen" id="import_providers" name="icon" style="width: 100%" title="Service Provider">

                        <option value="0">Please select a service provider..</option>

                        @if ($providers->count() > 0)

                            @foreach ($providers as $provider)

                                <option value="{{ $provider->id }}">{{ $provider->api_name }}</option>

                            @endforeach

                        @endif

                    </select>

                </div>

            </div>`;

            $('.importStep').val('one')

            $('.importNextStep').hide()

            $('.importLastStep').hide()

            $('#kt_modal_import_services .modal-body').html(htmls)

            $.LoadingOverlay("hide");

            $('#kt_modal_import_services').modal('show')

            setTimeout(function () {
                $('[data-toggle="tooltip"]').tooltip();
            }, 300);

            document.addEventListener("DOMContentLoaded", function () {
                const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
                tooltipTriggerList.forEach(function (el) {
                    new bootstrap.Tooltip(el);
                });
            });

        })

        $(document).on('change', '#import_providers', function() {

            var $modalImportService = $('#kt_modal_import_services .modal-body');

            $modalImportService.LoadingOverlay("show");

            var provider_id = $(this).val();

            var formData = new FormData();

            formData.append('provider_id', provider_id);

            $('.provider_id').val(provider_id)

            $.ajax({

                type: 'POST',

                url: "{{ route('admin.services.import_services_list') }}",
                // url: "{{ route('admin.services.import_services_list_new') }}",

                data: formData,

                dataType: 'JSON',

                processData: false,

                contentType: false,

                success: function(data) {
                    $modalImportService.LoadingOverlay("hide");

                    if (data.status === "0") {
                        toastr.error(data.message, 'Error');
                        $modalImportService.append('<p class="mt-2">' + data.message + '</p>')
                    } else {
                        toastr.success(data.message, 'Success');
                        $('.importStep').val('second')

                        $('.importNextStep').show()

                        // $('.backStep').show()

                        $('.importLastStep').hide()

                        $modalImportService.html(data.data.htmls)

                        // $('#import_providers').select2({
                        //     theme: 'default',
                        //     allowClear: true,
                        // });
                        // $('.custom-dropdown').select2({
                        //     theme: 'default',
                        //     allowClear: true,
                        //     width: '100%',
                        //     dropdownParent: $('#kt_modal_import_services')
                        // });

                        // setTimeout(() => {
                        //     $('#kt_modal_import_services').find('#importServicesForm').find('.category_dropdown_list_second').find('.custom_dropdown_div').hide();
                        // }, 1000);


                        // $(document).on('change', 'select[name="category_dropdown_list_name"]', function () {
                        //         let changedDropdown = $(this); 
                        //         let selectedValue = changedDropdown.val(); 
                        //         let selectedText = changedDropdown.find('option:selected').text(); 

                        //         $(this).parent().parent().parent().parent().next().find('.search_target').find('input').attr('data-tocate', selectedValue);

                        //         $(this).parent().parent().prev().find('div').text(selectedText);

                        // });
                        initPanelToggle();
                    }
                },

                error: function(e) {

                    // Error

                    return false;

                }

            });

            return false;

        })

        $(document).on('click', '.importNextStep', () => {

            $.LoadingOverlay("show");

            const provider_id = $('#kt_modal_import_services .provider_id').val();

            const array = [];

            $('[class^="selectServices-"]').each(function() {

                const id = $(this).val();

                const check = $(this).prop("checked");

                if (check === true) {

                    const params = {

                        id,
                        to_cate: $(this).attr("data-tocate"),
                        category: $(this).attr("data-category"),
                        sync_status: $(this).attr("data-sync_status"),
                        sync_rate: $(this).attr("data-sync_rate"),
                        sync_min: $(this).attr("data-sync_min"),
                        sync_max: $(this).attr("data-sync_max"),

                    };

                    array.push(params);

                }

            });

            const formData = new FormData();
            var sync_enabled = $('#sync_service').val() ? $('#sync_service').val() : 1;

            formData.append('provider', provider_id);
            formData.append('services', JSON.stringify(array));
            formData.append('sync_service_enable', sync_enabled);
            formData.append('selected_category_id', $("#category_dropdown_list_name").val());

            $.ajax({

                type: 'POST',

                data: formData,

                url: "{{ route('admin.services.import_services_last') }}",

                dataType: 'JSON',

                processData: false,

                contentType: false,

                success: (data) => {

                    $.LoadingOverlay("hide");

                    $('.importStep').val('second');

                    $('.importNextStep').hide();

                    $('.importLastStep').show();

                    // $('.backStep').show()   //hide

                    $('#kt_modal_import_services .modal-body').html(data.data.htmls);

                    $('.textarea_fix_size').each(function () {
                        resizeInput(this);
                    });

                    $('.modal-import__panel-header-actions').hide();

                },

                error: (e) => {

                    // Error

                    $.LoadingOverlay("hide");

                    return false;

                }

            });

            return false;

        });

        $("#importServicesForm").validate({

            rules: {

                name: {

                    required: true

                },

                icon: {

                    required: true

                },

            },

            messages: {},

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                $('.import_services_errors').html('');

                $('.import_services_success').html('');



                var formData = new FormData(form);



                $.ajax({

                    type: 'POST',

                    data: formData,

                    url: "{{ route('admin.services.import_services_store') }}",

                    dataType: 'JSON',

                    processData: false,

                    contentType: false,

                    success: function(data) {

                        $.LoadingOverlay("hide");

                        if(data.status == "1"){
                            toastr.success(data.message, 'Success');
                            $('#kt_modal_import_services').modal('hide');
                        }else{
                            toastr.error(data.message, 'Error');
                        }

                        table.ajax.reload();
                        if (data.errors) {

                            var errors = data.errors;

                            $.each(errors, function(i, val) {

                                $('.import_services_errors').append(

                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                    val[0] + '</div>');

                            });

                        } else if (data.status == 0) {

                            $('.import_services_errors').html(

                                '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +

                                data.message + '</div>');

                        } else {

                            table.ajax.reload();

                            $('#createCategoryForm')[0].reset();

                            $('#kt_modal_import_services').modal('hide');

                        }



                        $('.modal').animate({

                            scrollTop: 0

                        }, 1000);



                        setTimeout(() => {

                            $('.import_services_errors').html('');

                            $('.import_services_success').html('');

                        }, 3000);

                    },

                    error: function(e) {

                        $.LoadingOverlay("hide");

                        return false;

                    }

                });

                return false;

            }

        });

        $(document).on('keyup', '#raise-fixed', function() {

            chargeService();

        });

        $(document).on('keyup', '#raise-percent', function() {

            chargeService();

        });

        function delay(callback, ms) {

            var timer = 0;

            return function() {

                clearTimeout(timer);

                timer = setTimeout(function() {

                    // $(".modal-import__panels").LoadingOverlay("show");

                    filter = $("#service-search-input").val().toUpperCase();

                    $("div.search_target").show();

                    $("div.search_target_parent").show();

                    $('div.search_target_parent').each(function(index, elem) {

                        if ($(elem).text().toUpperCase().includes(filter)) { //Not hidden



                            $('div.search_target').each(function(index, elemm) {

                                if ($(elemm).text().toUpperCase().includes(

                                        filter)) { //Not hidden





                                } else {

                                    $(elemm).hide();



                                }

                            });



                        } else {

                            $(elem).hide();

                        }

                    });

                    // $(".modal-import__panels").LoadingOverlay("hide");



                }, ms || 0);

            };

        }

        $(document).on('keyup', '#service-search-input', delay(function(e) {}, 1000));

        $("#api_service_import_provider").on("change", function() {

            $("#nextStep").hide();

            $("#nextStep").attr("data-step", "first");

            var now_step = $(this).attr("data-step");

            var provider = $("#api_service_import_provider").val();



            if (provider === 0) {

                $.toast({

                    heading: "Fail",

                    text: "Please select service provider..",

                    icon: "error",

                    loader: true,

                    loaderBg: "#9EC600"

                });

            } else {

                // $("#firstStep").hide();

                $("#secondStep").show();

                $("#import_modal").LoadingOverlay("show");

                $.post("admin/ajax_data", {

                    provider: provider,

                    action: "import_services_list"

                }, function(data) {

                    $("#firstStep").removeClass("height-500");

                    $("#secondStep").html(data);

                    $("#import_modal").LoadingOverlay("hide");

                    $("#secondStep").addClass("in");

                    $("#nextStep").show();

                    $("#nextStep").attr("data-step", "second");

                });

            }

        });

        $("#nextStep").on("click", function() {

            var now_step = $(this).attr("data-step");

            var provider = $("#api_service_import_provider").val();



            if (now_step == "first") {

                if (provider === 0) {

                    $.toast({

                        heading: "Fail",

                        text: "Please select service provider..",

                        icon: "error",

                        loader: true,

                        loaderBg: "#9EC600"

                    });

                } else {

                    $("#firstStep").hide();

                    $("#secondStep").show();

                    $.post("admin/ajax_data", {

                        provider: provider,

                        action: "import_services_list"

                    }, function(data) {

                        $("#secondStep").html(data);

                        $("#secondStep").addClass("in");

                    });

                    $("#nextStep").attr("data-step", "second");

                }

            } else if (now_step == "second") {

                $("#import_modal").LoadingOverlay("show");

                var array = [];

                $('[class^="selectServices-"]').each(function() {

                    var id = $(this).val();

                    var check = $(this).prop("checked");

                    var provider = $(this).attr("data-provider");

                    if (check === true) {

                        var params = {};

                        params["id"] = id;

                        params["to_cate"] = $(this).attr("data-tocate");

                        params["category"] = $(this).attr("data-category");

                        array.push(params);

                    }

                });

                var count = array.length;

                if (count) {

                    $.post("admin/ajax_data", {

                        provider: provider,

                        action: "import_services_last",

                        services: array

                    }, function(data) {

                        $("#secondStep").hide();

                        $("#thirdStep").html(data);

                        $("#firstStep").hide();

                        $("#nextStep").hide();

                        $("#submitStep").show();

                        $("#thirdStep").addClass("in");

                        $("#import_modal").LoadingOverlay("hide");

                    });



                } else {

                    $("#nextStep").attr("data-step", "second");

                    $("#firstStep").show();

                    $("#secondStep").show();

                    $("#nextStep").show();

                    $("#submitStep").hide();

                    $("#import_modal").LoadingOverlay("hide");

                    $.toast({

                        heading: "Fail",

                        text: "Please select at least 1 service you want to add.",

                        icon: "error",

                        loader: true,

                        loaderBg: "#9EC600"

                    });

                }
            }

        });

        $(document).on('click', '#checkk', function() {
            $(".modal-import__panels :checkbox").not(':disabled').not(this).prop("checked", this.checked);
        });

        $(document).on('click', '[id^="checkAll-"]', function() {

            var id = $(this).attr("data-id");

            if ($(this).prop("checked") === true) {

                $(".selectServices-" + id).not(':disabled').not(this).prop("checked", true);

            } else {

                $(".selectServices-" + id).not(':disabled').not(this).prop("checked", false);

            }

        });

        $(document).on('click', '.set_cate', function() {

            var category_id = $(this).data("id");

            var name = $(this).data("name");

            var value = $(this).data("value");

            $("#dropdown_name_" + category_id).html(name);

            $(".selectServices-" + category_id).each(function() {
                $(this).attr("data-tocate", value);
            });

            // $('.dropdown-menu.show').removeClass('show');
            // $('.dropdown-menu.show').hide();
            
            $('#category_dropdown_list_name').val($(this).attr('data-value'));

        });

        $(document).on('click', '.set_cate2', function() {

            var category_id = $(this).data("id");

            var name = $(this).data("name");

            var value = $(this).data("value");

            $("#dropdownname_" + category_id).html(name);

            // $(".selectServices" + category_id).data('tocate',id);

            $(".servicesCate-" + category_id).each(function() {

                $(this).val(value);

            });

        });

        function chargeService() {

            var add_fixed = $("#raise-fixed").val();

            var add_percent = $("#raise-percent").val();

            if (add_fixed === "") {

                add_fixed = 0;

            }

            if (add_percent === "") {

                add_percent = 0;

            }

            $(".services-import__price").each(function() {

                if ($(this).attr("disabled") != "disabled") {

                    var rate = $(this).data("rate");

                    var service = $(this).data("service");

                    var per_to_add = (rate / 100) * add_percent;

                    var total = parseFloat(rate) + parseFloat(add_fixed) + parseFloat(per_to_add);

                    total = formatCurrency(total);



                    $("#servicePriceCal" + service).val(total);



                }

            });

        }

        function formatCurrency(total) {
            var neg = false;
            if (total < 0) {
                neg = true;
                total = Math.abs(total);
            }
            return parseFloat(total, 10).toFixed(3).replace(/(\d)(?=(\d{3})+\.)/g, "$1,").toString();
        }

        function formatState(state) {

            var imgUrl = $(state.element).attr('data-img-src')

            if (!imgUrl) {

                return state.text;

            }

            var $state = $(

                '<span><img src="' + imgUrl + '" class="img-flag" /> ' + state.text + '</span>'

            );

            return $state;

        }

        $("#checkAll-services").click(function() {

            if ($(this).prop('checked') == true) {

                $('.selectService').not(this).prop('checked', true);

            } else {

                $('.selectService').not(this).prop('checked', false);

            }

            var count = $('.selectService').filter(':checked').length;

            $('.countServices').html(count);

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

            }

        });

        $(document).on('click', '.selectService', function() {

            var count = $('.selectService').filter(':checked').length;

            if (count > 0) {

                $('.checkAll-th').addClass("show-action-menu");

            } else {

                $('.checkAll-th').removeClass("show-action-menu");

            }

            $('.countServices').html(count);

        });

        $('.bulkorder').click(function() {

            var status = $(this).attr("data-type");

            var id = $(this).attr("data-id");

            $("#bulkStatus").val(status);

            $("#bulkid").val(id);

            $("#confirmYes").removeAttr('href');

            $("#confirmChange").modal('show');

        });

        $("#confirmYes").on("click", function() {

            var checkedCheckboxes = $("input.selectService:checked");



            var selectedServicesIds = [];



            checkedCheckboxes.each(function() {

                var serviceId = $(this).data("id");

                selectedServicesIds.push(serviceId);

            });



            var bulkStatus = $("#bulkStatus").val();

            var bulkid = $("#bulkid").val();



            var categoryIds = "{{ json_encode($categoriesRows->pluck('category_id')->toArray()) }}";



            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.update_services_multi_action') }}",

                data: {

                    service_ids: selectedServicesIds,

                    status: bulkStatus,

                    category_id: bulkid,

                    all_category_ids: categoryIds

                },

                success: function(response) {

                    table.ajax.reload();

                    $('#checkAll-services').prop('checked', false);

                    $('.checkAll-th').removeClass("show-action-menu");

                    Swal.fire({

                        icon: 'success',

                        title: 'Success!',

                        text: response.message,

                        timer: 3000,

                        timerProgressBar: true,

                        showConfirmButton: false

                    });



                },

                error: function(xhr, status, error) {

                    console.error(xhr.responseText);

                },

                complete: function() {

                    $("#confirmChange").modal("hide");

                }

            });

        });

        $(document).on('click', '.editCategoryAction', function() {

            $.LoadingOverlay("show");



            var id = $(this).data("id");



            $.ajax({

                method: "GET",

                url: "{{ route('admin.services.show_edit_category_action_form') }}",

                data: {

                    catId: id

                },

                success: function(response) {

                    $('#editCategoryActionModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editCategoryActionModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#updateCategorySubmit', function(e) {

            e.preventDefault();



            var formData = $(this).closest('form').serialize();



            $.LoadingOverlay("show");



            $.ajax({

                url: "{{ route('admin.services.update_category') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                    if (response.success == "true") {
                        toastr.success(response.message, 'Success');
                        $('#editCategoryActionModal').modal('hide');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                    } else {
                        toastr.error(response.message, 'Error');
                        // $('#alertMessages').addClass('alert alert-danger');
                        
                        // $('#alertMessages').text(response.message);
                        
                    }
                    
                    table.ajax.reload();
                    // Swal.fire({

                    //     text: response.message,

                    //     icon: response.success == "true" ? "success" : "error",

                    //     buttonsStyling: false,

                    //     confirmButtonText: "Ok, got it!",

                    //     customClass: {

                    //         confirmButton: "btn btn-success"

                    //     }

                    // }).then((result) => {

                    //     if (result.isConfirmed) {

                    //         table.ajax.reload();

                    //     }

                    // }).finally(() => {

                    //     table.ajax.reload();

                    // });

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });



            $('#editCategoryActionModal').modal('hide');

        });
        
        $(document).on('click', '.editCategoryStatus', function(e) {

            $.LoadingOverlay("show");
            var id = $(this).data("id");
            $.ajax({

                url: "{{ route('admin.services.update_category_status') }}",

                method: "POST",

                data: {

                    catId: id

                },

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                    if (response.success == "true") {
                        toastr.success(response.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');

                        // $('#alertMessages').addClass('alert alert-danger');

                        // $('#alertMessages').text(response.message);

                    }

                    // Swal.fire({

                    //     text: response.message,

                    //     icon: response.success == "true" ? "success" : "error",

                    //     buttonsStyling: false,

                    //     confirmButtonText: "Ok, got it!",

                    //     customClass: {

                    //         confirmButton: "btn btn-success"

                    //     }

                    // }).then((result) => {

                    //     if (result.isConfirmed) {

                    //         table.ajax.reload();

                    //     }

                    // }).finally(() => {

                    //     table.ajax.reload();

                    // });

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '.deleteCategoryAction', function(e) {

            $.LoadingOverlay("show");



            var id = $(this).data("id");



            $.ajax({

                url: "{{ route('admin.services.delete_category') }}",

                method: "POST",

                data: {

                    catId: id

                },

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                    

                if (response.success == true) {
                        toastr.success(response.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                        // $('#alertMessages').addClass('alert alert-danger');

                        // $('#alertMessages').text(response.message);

                    }

                    // Swal.fire({

                    //     text: response.message,

                    //     icon: response.success == "true" ? "success" : "error",

                    //     buttonsStyling: false,

                    //     confirmButtonText: "Ok, got it!",

                    //     customClass: {

                    //         confirmButton: response.success == "true" ?

                    //             "btn btn-success" : "btn btn-danger",

                    //     }

                    // }).then((result) => {

                    //     if (result.isConfirmed) {

                    //         table.ajax.reload();

                    //     }

                    // }).finally(() => {

                    //     table.ajax.reload();

                    // });

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });
        
        $(document).on('click', '.edit-service-name', function() {

            $.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);



            rowIndex = table.row($(this).closest('tr')).index();



            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.add_service_name_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#editServiceNameModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editServiceNameModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#serviceNameSubmit', function(e) {

            e.preventDefault();



            $.LoadingOverlay("show");



            var formData = $(this).closest('form').serialize();



            $.ajax({

                url: "{{ route('admin.services.update_service_name') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                    

                if (response.success) {
                    toastr.success(response.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                        // $('#alertMessages').addClass('alert alert-danger');

                        // $('#alertMessages').text(response.message);

                    }

                    // Swal.fire({

                    //     text: response.message,

                    //     icon: response.success == "true" ? "success" : "error",

                    //     buttonsStyling: false,

                    //     confirmButtonText: "Ok, got it!",

                    //     customClass: {

                    //         confirmButton: "btn btn-success"

                    //     }

                    // }).then((result) => {

                    //     if (result.isConfirmed) {

                    //         table.ajax.reload();

                    //     }

                    // }).finally(() => {

                    //     table.ajax.reload();

                    // });

                    table.row(rowIndex).node().classList.remove('highlight-row');

                    table.row(rowIndex).node().classList.add('highlight-row');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });



            $('#editServiceNameModal').modal('hide');

        });

        $(document).on('click', '.edit-service-min', function() {

            $.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);



            rowIndex = table.row($(this).closest('tr')).index();



            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.add_service_min_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#editServiceMinModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editServiceMinModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#serviceMinSubmit', function(e) {

            e.preventDefault();



            $.LoadingOverlay("show");



            var formData = $(this).closest('form').serialize();



            $.ajax({

                url: "{{ route('admin.services.update_service_min') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                    

                if (response.success) {
                    toastr.success(response.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                        // $('#alertMessages').addClass('alert alert-danger');

                        // $('#alertMessages').text(response.message);

                    }

                    // Swal.fire({

                    //     text: response.message,

                    //     icon: response.success == "true" ? "success" : "error",

                    //     buttonsStyling: false,

                    //     confirmButtonText: "Ok, got it!",

                    //     customClass: {

                    //         confirmButton: "btn btn-success"

                    //     }

                    // }).then((result) => {

                    //     if (result.isConfirmed) {

                    //         table.ajax.reload();

                    //     }

                    // }).finally(() => {

                    //     table.ajax.reload();

                    // });

                    table.row(rowIndex).node().classList.remove('highlight-row');

                    table.row(rowIndex).node().classList.add('highlight-row');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });



            $('#editServiceMinModal').modal('hide');

        });

        $(document).on('click', '.edit-service-max', function() {

            $.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);

            rowIndex = table.row($(this).closest('tr')).index();

            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.add_service_max_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#editServiceMaxModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editServiceMaxModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#serviceMaxSubmit', function(e) {

            e.preventDefault();

            $.LoadingOverlay("show");

            var formData = $(this).closest('form').serialize();

            $.ajax({

                url: "{{ route('admin.services.update_service_max') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                if (response.success) {
                        toastr.success(response.message, 'Success');
                        table.ajax.reload();
                    } else {
                        toastr.error(response.message, 'Error');
                    }

                    table.row(rowIndex).node().classList.remove('highlight-row');

                    table.row(rowIndex).node().classList.add('highlight-row');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

            $('#editServiceMaxModal').modal('hide');

        });

        $(document).on('click', '.edit-service-price', function() {

            $.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);

            rowIndex = table.row($(this).closest('tr')).index();

            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.add_service_price_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#editServicePriceModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editServicePriceModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#servicePriceSubmit', function(e) {

            e.preventDefault();

            $.LoadingOverlay("show");

            var formData = $(this).closest('form').serialize();

            $.ajax({

                url: "{{ route('admin.services.update_service_price') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    $.LoadingOverlay("hide");

                if (response.success) {
                    toastr.success(response.message, 'Success');
                        // $('#alertMessages').addClass('alert alert-success');

                        // $('#alertMessages').text(response.message);

                        table.ajax.reload();

                    } else {
                        toastr.error(response.message, 'Error');
                        // $('#alertMessages').addClass('alert alert-danger');

                        // $('#alertMessages').text(response.message);

                    }

                    table.row(rowIndex).node().classList.remove('highlight-row');

                    table.row(rowIndex).node().classList.add('highlight-row');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });
            $('#editServicePriceModal').modal('hide');

        });

        $(document).on('click', '.edit-service-description-modal-btn', function() {

            $.LoadingOverlay("show");

            var id = $(this).data("id");

            var formData = new FormData();

            formData.append('id', id);

            $.ajax({

                method: "POST",

                url: "{{ route('admin.services.add_service_description_modal') }}",

                data: formData,

                processData: false,

                contentType: false,

                success: function(response) {

                    $('#editServiceDescriptionModalContent .modal-body').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editServiceDescriptionModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $("#serviceDescriptionSubmit").validate({

            rules: {

                description: {

                    required: true

                },

            },

            messages: {

                description: {

                    required: "Please enter a service description."

                }

            },

            submitHandler: function(form) {

                $.LoadingOverlay("show");

                var formData = $(form).serialize();

                $.ajax({

                    url: "{{ route('admin.services.update_service_description') }}",

                    method: "POST",

                    data: formData,

                    dataType: 'json',

                    success: function(response) {
                        $.LoadingOverlay("hide");

                        if(response.success == "true"){
                            toastr.success(response.message, 'Success');
                            $('#editServiceDescriptionModal').modal('hide');
                        }else{
                            toastr.error(response.message, 'Error');
                        }
                        return false;
                    }
                });
            }
        });

        $(document).on('click', '.editCategoryLine', function() {

            $.LoadingOverlay("show");



            var id = $(this).data("id");



            $.ajax({

                method: "GET",

                url: "{{ route('admin.services.show_edit_category_line_form') }}",

                data: {

                    catId: id

                },

                success: function(response) {

                    $('#editCategoryLineModalContent').html(response.content);

                    $.LoadingOverlay("hide");

                    $('#editCategoryLineModal').modal('show');

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

        });

        $(document).on('click', '#updateCategoryLineSubmit', function(e) {

            e.preventDefault();

            var formData = $(this).closest('form').serialize();

            $.LoadingOverlay("show");

            $.ajax({

                url: "{{ route('admin.services.update_category_line') }}",

                method: "POST",

                data: formData,

                dataType: 'json',

                success: function(response) {

                    if(response.success == "true"){
                        toastr.success(response.message, 'Success');
                    }else{
                        toastr.error(response.message, 'Error');
                    }

                    table.ajax.reload();

                    $.LoadingOverlay("hide");

                },

                error: function(error) {

                    $.LoadingOverlay("hide");

                    console.log(error);

                }

            });

            $('#editCategoryLineModal').modal('hide');

        });

        });

        function categoryIdSet(){
            setTimeout(function() {
                $('tr.group').each(function() {
                    $(this).attr('data-category-id', $(this).children().children().attr('data-category'));
                });
            }, 1000);
        }

        $(window).on('load', function() {
            categoryIdSet();
        });

        $(document).on('click', '.add_category_dropdown', function (e) {
            $(this).parent().addClass('show');
            $(this).find('.category_dropdown_list').addClass('show');
        });

        function CloseAllTr(){
            var groupColumn = 1;
            $('tr.group .toggleServicce').each(function() {
                var $groupRow = $(this).closest('tr.group');
                var currentGroup = $groupRow.find('.groupText').data('group');
                var isVisible = false;

                $groupRow.nextUntil('tr.group').each(function() {
                    if ($(this).is(':visible')) {
                        isVisible = true;
                        return false;
                    }
                });
                $groupRow.nextUntil('tr.group').each(function() {
                    if (isVisible) {
                        $(this).hide();
                    } else {
                        var groupText = $(this).find('td').eq(groupColumn).find('.selectService').data('group');
                        if (groupText === currentGroup) {
                            $(this).show();
                        }
                    }
                });
                if (isVisible) {
                    $(this).html('Show Service<i class="fa fa-caret-down ps-3" aria-hidden="true"></i>');
                } else {
                    $(this).html('Hide Service<i class="fa fa-caret-up ps-3" aria-hidden="true"></i>');
                }
               
            })
        }

        function initPanelToggle() {
            $(".modal-import__panel-header").on('click', '.modal-import__panel-hide-show-actions', function() {
                var panelBody = $(this).parent().next();
                panelBody.toggle();

                if (panelBody.is(":visible")) {
                    $(this).children().replaceWith('<span class="font-red">Hide Services</span>');
                }else{
                    $(this).children().replaceWith('<span class="font-green">Show Services</span>');
                }
            })
        }

        $(document).on('change', '#refill_type', function() {
            $("#service_provider_div").hide();
            $("#refill_provider_service").hide();
            $("#count_div").hide();
            var selectedValue = $(this).val(); 
            if(selectedValue == "paid_order"){
                $("#service_provider_div").show();
                // $("#refill_provider_service").show();
                $("#count_div").show();
            }
        })

        $(document).on('change', '#refill-new', function (e) {
            if($(this).is(":checked")){
                $(this).parent().parent().next().find('.refill_comman').show();
            }else{
                $(this).parent().parent().next().find('.refill_comman').hide();
            }
        })

        $(document).on('click', '.delete_service', function() {
            $(this).parent().parent().hide();
            $(this).parent().parent().remove();
        })

        
        $(document).ready(function () {
            // $(document).on('click', '.modal-import__panel-header-actions .dropdown-toggle', function() {
            //     $(this).next('.dropdown-menu').toggle();
            // });
            
            // $(document).on('click', '.custom-dropdown .dropdown-toggle', function() {
            //     $(this).next('.dropdown-menu').toggle();
            // });

            // $(document).on('click', '.custom-dropdown .dropdown-menu li', function () {
            //     var selectedText = $(this).text();
            //     var selectedId = $(this).data('id');

            //     $(this).closest('.custom-dropdown').find('.dropdown-toggle').text(selectedText);

            //     $('#selected_order_id').val(selectedId);

            //     $(this).parent().hide();
            // });

            // $(document).on('click', function (e) {
            //     if (!$(e.target).closest('.custom-dropdown').length) {
            //         $('.custom-dropdown .dropdown-menu').hide();
            //     }
            // });
        });

        $(document).on('change', '#auto_rate_checkbox', function () {
            if ($(this).is(':checked')) {
                $('#service_sync_status').val(1);
            } else {
                $('#service_sync_status').val(0);
            }
        });

        $(document).on('change', '#sync-status-switch', function () {
            if ($(this).is(':checked')) {
                $('#service_sync_status').val(1);
            } else {
                $('#service_sync_status').val(0);
            }
        });

        // $(document).on('click', '.custom-dropdown #service_selected li', function () {
        //     var $selectedItem = $(this);

        //     var value = $selectedItem.attr('value');
        //     var price = $selectedItem.data('price');
        //     var min = $selectedItem.data('min');
        //     var max = $selectedItem.data('max');
        //     var text = $selectedItem.text();

        //     var service_price = price;
        //     var service_provider_price = price;
        //     var service_min = min;
        //     var service_max = max;

        //     $("#auto_sync_details").html('<div id="rate_type" class="form-group form-group__provider-block"><label>Rate per 1000</label><div class="synchronization-block"><div class="synchronization-block__left"><div class="synchronization-block__left-percent"><div class="synchronization-block__left-title">Fixed, 1.00</div><input type="number" class="synchronization-block__left-input" id="auto_rate_fixed" name="auto_rate_fixed" placeholder="0" value="0"></div><div class="synchronization-block__left-fixed"><div class="synchronization-block__left-title">Percent, %</div><input type="number" class="synchronization-block__left-input" id="auto_rate_percent" name="auto_rate_percent" placeholder="0" value="0"></div></div><div class="synchronization-block__right"><div class="synchronization-block__right-price"><input type="hidden" name="price" value="'+service_price+'" id="rate"/> <div class="synchronization-block__right-price-total">'+service_price+'</div><div class="synchronization-block__right-price-provider"><span>'+service_provider_price+'</span></div></div><div class="synchronization-block__right-switch"><label class="switch"><input type="checkbox" id="auto_rate_checkbox" name="sync_rate" checked="" value="1"><span class="slider round"></span></label></div></div></div></div><div class="row"><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Min order</label><div class="form-group__provider-value">'+service_min+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="min" name="min" readonly="" value="'+service_min+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_min" name="sync_min" checked="" value="1"><span class="slider round"></span></label></div></div></div></div></div><div class="col-md-6"><div class="form-group form-group__provider-block"><label>Max order</label><div class="form-group__provider-value">'+service_max+'</div><div class="form-group"><div class="input-group"><input type="number" class="form-control" id="max" name="max" readonly="" value="'+service_max+'"><div class="input-group-addon"><label class="switch"><input type="checkbox" id="auto_max" name="sync_max" checked="" value="1"><span class="slider round"></span></label></div></div></div></div></div></div><div class="switch-form__group" style="margin-bottom: 10px;"><label class="switch-form"><input type="checkbox" name="sync_status" id="sync-status-switch" value="1" checked=""><span class="slider-form round"></span></label><label for="sync-status-switch" class="switch-form-label">Sync service status with provider</label></div>');

        //     $selectedItem.closest('.custom-dropdown').find('.dropdown-toggle').text(text);

        //     $('#selected_service').val(value);
        //     $('#selected_price').val(price);
        //     $('#selected_min').val(min);
        //     $('#selected_max').val(max);

        //     $selectedItem.closest('.dropdown-menu').hide();
        // });

        function resizeInput(el) {
            el.style.width = ((el.value.length + 1) * 8) + 'px';
        }

        $(document).ready(function () {
            $('.textarea_fix_size').each(function () {
                resizeInput(this);
            });

            $(document).on('input change', '.textarea_fix_size', function () {
                resizeInput(this);
            });
        });

        setTimeout(function () {
          $('[data-toggle="tooltip"]').tooltip();
        }, 3000);

        // document.addEventListener("DOMContentLoaded", function() {
        //     const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
        //     tooltipTriggerList.forEach(function (tooltipTriggerEl) {
        //         new bootstrap.Tooltip(tooltipTriggerEl);
        //     });
        // });
        // $(document).on('shown.bs.modal', function (e) {
        //     var $modal = $(e.target);
        //     $modal.find('select.custom-dropdown').each(function () {
        //         var $sel = $(this);
        //         if (!$sel.hasClass('select2-hidden-accessible')) {
        //             $sel.select2({
        //                 theme: 'default',
        //                 allowClear: true,
        //                 dropdownParent: $modal,
        //                 width: '100%'
        //             });
        //         }
        //     });
        // });

        // $(document).on('click', '.save_btn', function () {
        //     $(this).text('change');
        //     $(this).removeClass('save_btn');
        //     $(this).addClass('change_catrgory');

        //     $(this).parent().prev().show();
        //     $(this).next().hide();
        // })

        // $(document).on('click', '.change_catrgory', function () {
        //     $(this).parent().prev().hide();
        //     $(this).next().show();

        //     $(this).text('save');
        //     $(this).addClass('save_btn');
        //     $(this).removeClass('change_catrgory');

        //     $(this).next().find('.custom-dropdown').select2({
        //         theme: 'default',
        //         allowClear: true,
        //         width: '100%',
        //         dropdownParent: $('#kt_modal_import_services')
        //     });

        // });

        $(document).on('change', '#auto_min', function (e) {
            e.preventDefault();
            // var service_min = $("#provider_service").find(':selected').data('min');
            var service_min = $("#selected_min").val();
            if($(this).is(":checked")){
                $("#min").val(service_min);
                $("#min").prop('readonly', true);
                $('#auto_min').val(1);
            }
            else if($(this).is(":not(:checked)")){
                $("#min").prop('readonly', false);
                $('#auto_min').val(0);
            }
        })

        $(document).on('change', '#sync_service_btn', function (e) {
            console.log($(this).is(':checked'))
            if ($(this).is(':checked')) {
                $('#sync_service').val(1);
            }else{
                $('#sync_service').val(0);
            }
        })

        $(document).on('change', '#auto_max', function (e) {
            // var service_max = $("#provider_service").find(':selected').data('max');
            var service_max = $("#selected_max").val();
            if($(this).is(":checked")){
                $("#max").val(service_max);
                $("#max").prop('readonly', true);
                $('#auto_max').val(1);
            }
            else if($(this).is(":not(:checked)")){
                $("#max").prop('readonly', false);
                $('#auto_max').val(0);
            }
        });

        // $(document).on("click", "#dropdownMenuButton1", function (e) {
        //     e.preventDefault();

        //     let $menu = $(this).next(".dropdown-menu");

        //     // Toggle show/hide
        //     if ($menu.is(":visible")) {
        //         $menu.hide().removeClass("show");
        //     } else {
        //         $(".dropdown-menu").hide().removeClass("show"); // close any other open menus
        //         $menu.show().addClass("show");
        //     }
        // });

        // Optional: Close dropdown if clicked outside
        // $(document).on("click", function (e) {
        //     if (!$(e.target).closest(".dropdown-toggle, .dropdown-menu").length) {
        //         $(".dropdown-menu").hide().removeClass("show");
        //     }
        // });

        // $(document).on("click", ".dropdown-submenu > a", function (e) {
        //     e.preventDefault();
        //     e.stopPropagation();
        //     $(this).next(".dropdown-menu").toggle();
        // });

        //$(document).on('show.bs.dropdown', function (e) {
        // let $dropdown = $(e.target).find('.dropdown-menu');
        // $dropdown.css({
        //     'top': '100%',
        //     'left': '0',
        //     'transform': 'none',
        //     'inset': 'unset',
        //     'position': 'absolute'
        // });
        //});


    </script>

@endsection

