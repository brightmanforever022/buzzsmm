<!DOCTYPE html>
<html id="theme_21" lang="en">

<head>
    @php
        $website_settings = website_settings();
        if (empty($website_settings)) {
            $website_settings = new stdClass();
            $website_settings->site_seo = '';
            $website_settings->site_keywords = '';
            $website_settings->site_description = '';
            $website_settings->favicon = '';
        }
        $integrationData = integrationData();
        $themeColor = '#777777';
        $fontColor = '#777777';
        $dropdownColor = '#777777';
        $theme_light_Color = '#777777';
        if($website_settings->site_theme_alt == "orange"){
            $themeColor = '#c9b550';
            $fontColor = '#c9b550';
            $dropdownColor = '#dbd1a5';
            $theme_light_Color = '#fcfbf5';
            $font_dark_color = '#5a5123';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "red"){
            $themeColor = '#f73c5e';
            $fontColor = '#f73c5e';
            $dropdownColor = '#f899aa';
            $theme_light_Color = '#faf5f6';
            $font_dark_color = '#7a444c';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "green"){
            $themeColor = '#46b649';
            $fontColor = '#46b649';
            $dropdownColor = '#9ad79b';
            $theme_light_Color = '#edf8ed';
            $font_dark_color = '#1f5921';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "purple"){
            $themeColor = '#8b56be';
            $fontColor = '#8b56be';
            $dropdownColor = '#ebe3f4';
            $theme_light_Color = '#f6f2fa';
            $font_dark_color = '#492e64';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "pink"){
            $themeColor = '#f9a5b4';
            $fontColor = '#f9a5b4';
            $dropdownColor = '#ffe4e7';
            $theme_light_Color = '#fdf4f5';
            $font_dark_color = '#7a3542';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "skyblue"){
            $themeColor = '#30c0c7';
            $fontColor = '#30c0c7';
            $dropdownColor = '#8fe0e4';
            $theme_light_Color = '#ebf9fa';
            $font_dark_color = '#145052';
            $font_light_color = '#429497';
        }

    @endphp
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $website_settings->site_title }}</title>
    <meta name="keywords" content="{{ $website_settings->site_keywords }}">
    <meta name="description" content="{{ $website_settings->site_description }}">
    @if ($website_settings->favicon)
        <link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />
    @endif
    <meta property="og:site_name" content="{{ $website_settings->site_seo }}" />


    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
    <link rel="canonical" href="{{ url('/') }}/services" />
    <style>
        :root {
            --theme-color: {{ $themeColor }};
            --font-color: {{ $fontColor }};
            --dropdown-background-color: {{ $dropdownColor }};
            --theme-light-background-color: {{ $theme_light_Color }};
            --theme-dark-font-color: {{ $font_dark_color }};
            --theme-light-font-color: {{ $font_light_color }};
        }
    </style>
    <link href="{{ asset('assets/classic/css/style_theme.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_theme.css') }}" rel="stylesheet" type="text/css" />
    <style>
        a#dropdown-category-filter-87 {
            height: 48px;
            display: flex;
            align-items: center;
        }
        tr td img {
            margin-right: 10px;
        }
    </style>
    <!-- <link href="{{ asset('assets/classic/css/style_' . $settings->site_theme_alt . '.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_' . $settings->site_theme_alt . '.css') }}" rel="stylesheet"
        type="text/css" /> -->
</head>
<?php
use App\Models\ClientPrice;
use App\Models\SocialIcons;
?>
<body class="body  body-public">
    <div class="wrapper  wrapper-navbar ">
        <div id="block_93">
            <div class="block-wrapper">
                <div class="component_navbar ">
                    <div class="component-navbar__wrapper">
                        <div
                            class="sidebar-block__top component-navbar component-navbar__navbar-public editor__component-wrapper">
                            <div>
                                <nav class="navbar navbar-expand-lg navbar-light container-lg ">
                                    <div class="navbar-public__header">
                                        <div class="sidebar-block__top-brand">
                                            <div class="component-navbar-brand component-navbar-public-brand">
                                                <p><span style="text-transform: uppercase"><span
                                                            style="letter-spacing: 1.7px"><span
                                                                style="font-size: 24px"><strong
                                                                    style="font-weight: bold">{{ $settings->site_name }}</strong></span></span></span>
                                                </p>
                                            </div>
                                        </div>
                                        <button class="navbar-toggler" type="button" data-toggle="collapse"
                                            data-target="#navbar-collapse-93" aria-controls="navbar-collapse-93"
                                            aria-expanded="false" aria-label="Toggle navigation">
                                            <span class="navbar-burger">
                                                <span class="navbar-burger-line"></span>
                                            </span>
                                        </button>
                                    </div>
                                    <div class="collapse navbar-collapse" id="navbar-collapse-93">
                                        <div class="component-navbar-collapse-divider"></div>
                                        <div class="d-flex component-navbar-collapse">
                                            @php
                                                $menus = get_public_menu();
                                            @endphp
                                            <ul class="navbar-nav">
                                                <!-- component-navbar-nav-link-active__navbar-public -->
                                                @foreach ($menus as $menu)
                                                    @if ($menu->menu_url != 'signup' && $menu->menu_url != 'api'  && $menu->menu_url != 'login')
                                                        <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public {{ $menu->menu_url == 'services' ? 'component-navbar-nav-link-active__navbar-public' : '' }}" href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'signup' && $generalSettings->register_page == 2)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                href="{{ $menu->menu_url }}"> {{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                href="{{ $menu->menu_url }}"> {{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif($menu->menu_url == 'login')
                                                            <li
                                                                class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                                <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                    href="login"> {{ $menu->menu_name }}</a>
                                                            </li>
                                                    @endif
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </nav>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="component_navbar"></div>
        </div>
        <div class="wrapper-content">
            <div class="wrapper-content__header">
            </div>
            <div class="wrapper-content__body">
                <!-- Main variables *content* -->
                <div id="block_87">
                    <div class="block-bg"></div>
                    <div class="container-fluid">
                        <div class="services-list ">
                            <div class="row">
                                <div class="col ">
                                    <div
                                        class="services-filters component_filter_form_group component_filter_card mb-3">
                                        <div class="card">
                                            <div class="row">
                                                <div class="col-md-auto mb-3 mb-md-0">
                                                    <div class="component_filter_button">
                                                        <div class="dropdown">
                                                            <a class="btn btn-big-primary w-sm-auto w-100 dropdown-toggle"
                                                                href="#" role="button"
                                                                id="dropdown-category-filter-87" data-toggle="dropdown"
                                                                aria-haspopup="true" aria-expanded="false">
                                                                <span class="fal fa-filter"></span>
                                                                <span class="services-filter__active-category"
                                                                    data-filter-active-category="true"></span>
                                                            </a>
                                                            <div class="dropdown-menu" name="filter_category">
                                                                <a class="dropdown-item" href="#"
                                                                    data-filter-category-id="All">All</a>
                                                                @foreach ($categoriesRows as $c)
                                                                    <a data-id="{{ $c->category_id }}"
                                                                        class="dropdown-item d-flex align-items-center text-decoration-none"
                                                                        href="#"
                                                                        onclick="filterData({{ $c->category_id }})"
                                                                    id="changeCategory">
                                                                        <div>{{ $c->category_name }}</div>
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="col">
                                                    <div class="input-group">
                                                        <input type="text" class="form-control" placeholder="Search"
                                                            data-search-service="#service-table-87"  id="searchService" onkeyup="searchData()">
                                                        <span class="input-group-append component_button_search">
                                                            <button class="btn btn-big-secondary" type="button"
                                                                data-filter-serch-btn="true">
                                                                <i class="fas fa-search"></i>
                                                            </button>
                                                        </span>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col">
                                    <div class="services-list__table">
                                        <div class="table-bg component_table ">
                                            <div class="table-wr table-responsive editor__component-wrapper">
                                                <table
                                                    class="table align-middle table-row-dashed fs-6 gy-5 user-service-sortable"
                                                    id="kt_table_orders">
                                                    <!--begin::Table head-->
                                                    <thead>
                                                        <!--begin::Table row-->
                                                        <tr
                                                            class="text-start text-muted fw-bold fs-7 text-uppercase gs-0">
                                                            <th>ID</th>
                                                            <th>Service Name</th>
                                                            <th>Price</th>
                                                            <th>Min</th>
                                                            <th>Max</th>
                                                            <th>Average Time</th>
                                                            <th>Description</th>
                                                        </tr>
                                                        <!--end::Table row-->
                                                    </thead>
                                                    <!--end::Table head-->
                                                    <!--begin::Table body-->
                                                    <tbody id="serviceData" class="text-gray-800 fw-semibold">
                                                        @foreach ($categoriesRows as $c)
                                                        {{-- {{dd($categoriesRows)}} --}}
                                                        @php
                                                        $iconUrl = $c->category_icon == -1 ? $c->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $c->category_icon)->pluck('icon_code')->first() . '.svg';
                                                        @endphp
                                                            <tr style="font-weight: 700;color: null !important;    background: null !important;    padding-top: 12px !important;    padding-left: 12px !important;    padding-right: 24px !important;    padding-bottom: 12px !important;">
                                                                <td colspan="7"><img src="{{ $iconUrl }}">{{ $c->category_name }}</td>
                                                            </tr>
                                                            @foreach ($services as $service)
                                                                @php
    
                                                                    $current_curr = current_currency();
                                                                    
                                                                        $price = $service['service_price'];
                                                                    
                                                                    $average_time = '';
                                                                    if ($service['average_time'] != '') {
                                                                        $average_time = explode(
                                                                            ' ',
                                                                            $service['average_time'],
                                                                        );
                                                                        $time = '';
                                                                        if ($average_time[0] != '00') {
                                                                            $time =
                                                                                $average_time[0] . ' ' . $average_time[1];
                                                                        }
                                                                        if ($average_time[3] != '00') {
                                                                            $time .=
                                                                                ' ' .
                                                                                $average_time[2] .
                                                                                ' ' .
                                                                                $average_time[3];
                                                                        }
                                                                        $average_time = $time;
                                                                    } else {
                                                                        $average_time = 'Not available';
                                                                    }
    
                                                                    $description =
                                                                        '<a href="javascript:void(0);" data-id=' .
                                                                        $service['service_id'] .
                                                                        ' data-description="' .
                                                                        $service['service_description'] .
                                                                        '" class="show_description"><span class="fa fa-eye"></span></a>';
    
                                                                @endphp
                                                                {{-- {{dd($service);}} --}}
    
                                                                @if ($c->category_id == $service['category_id'])
                                                                    <tr>
                                                                        <td>{{ $service['service_id'] }}</td>
                                                                        <td>{{ $service['service_name'] }}</td>
                                                                        <td>{{ $price }}</td>
                                                                        <td>{{ $service['service_min'] }}</td>
                                                                        <td>{{ $service['service_max'] }}</td>
                                                                        <td>{{ $average_time }}</td>
                                                                        <td><?php echo $description; ?></td>
                                                                    </tr>
                                                                @endif
                                                            @endforeach
                                                        @endforeach
                                                    </tbody>
                                                    <!--end::Table body-->
                                                </table>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="modal fade " tabindex="-1" role="dialog" id="service-description-87">
                            <div class="modal-dialog" role="document">
                                <div class="modal-content">
                                    <div class="modal-body">
                                        <button class="close" type="button" data-dismiss="modal"
                                            aria-label="Close">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        <div class="service-description-content"></div>
                                        <button class="btn btn-block btn-big-primary" id="createQuickOrder"
                                            style="margin-top: 24px;">
                                            Create order
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
           <div id="block_122"><div class="footer ">
            <div class="component_footer_single_line">
                <div class="component-footer">
                    <div class="component-footer__public">
                        <div class="container-fluid">
                            <div class="row">
                                <div class="col-md-12">
                                    <div class="component-footer__public-copyright">
                                                                            <p class="text-center"><span style="text-align: CENTER">© Copyright. All Rights Reserved.</span></p>
                                                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        </div>
    <!-- Notifications wrapper -->
    <div class="modal" id="descriptionBox" tabindex="-1" role="dialog" aria-labelledby="descriptionBox"
    aria-hidden="true" data-bs-backdrop='static'>
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-body">
                <pre class="description-content"></pre>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-big-primary" data-dismiss="modal">Cancel</button>
            </div>
        </div>
    </div>
</div>
    <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://code.jquery.com/ui/1.12.1/jquery-ui.min.js"></script>
    <script src="{{ asset('assets/classic/js/custom.js') }}"></script>
    <script src="{{ asset('assets/classic/js/custom2.js') }}"></script>

    <script>
        function searchData(){
var search_query = $('#searchService').val();
            $.ajax({
                url: "{{url('/')}}/services",
                data:{"search_query":search_query},
                success: function(result) {
                    $("#serviceData").html('');
                    console.log(result.data);
                    var html = '';
                    html += '<tr><td colspan="7"><b>'+result.data[0].category_name+'</b></tr>';
                    $.each(result.data, function(k, v) {
                        html += '<tr><td>'+v.service_id+'</td><td>'+v.service_name+'</td><td>'+v.service_price+'</td><td>'+v.min+'</td><td>'+v.max+'</td><td>'+v.average+'</td><td>'+v.Description+'</td></tr>';
                    });
                    $("#serviceData").html(html);
                }
            });
        }
        function filterData(id) {
            $.ajax({
                url: "{{url('/')}}/services",
                data:{"filter_status":id},
                success: function(result) {
                    $("#serviceData").html('');
                    console.log(result.data);
                    var html = '';
                    html += '<tr><td colspan="7"><b>'+result.data[0].category_name+'</b></tr>';
                    $.each(result.data, function(k, v) {
                        html += '<tr><td>'+v.service_id+'</td><td>'+v.service_name+'</td><td>'+v.service_price+'</td><td>'+v.min+'</td><td>'+v.max+'</td><td>'+v.average+'</td><td>'+v.Description+'</td></tr>';
                    });
                    $("#serviceData").html(html);
                }
            });
        }

        $(document).ready(function() {
            var groupColumn = 1;

            // $.ajax({
            //     type: 'GET',
            //     processData: false, // important
            //     contentType: false, // important
            //     data: function(d) {
            //         d.filter_status = $('#filter_category option:selected').val()
            //     },
            //     url: "{{ route('services') }}",
            //     dataType: 'json',
            //     success: function(response) {
            //          var html = "";
            //         $.each(response.data,function(k,v){
            //             html += "<tr><td>"+v.service_id+"</td><td>"+v.service_name+"</td><td>"+v.service_price+"</td><td>"+v.service_min+"</td><td>"+v.service_max+"</td><td>"+v.average+"</td><td>"+v.Description+"</td></tr>";
            //         })
            //         $('#serviceData').html(html);
                        
            //     },
            // });
            // var table = $('#kt_table_orders').DataTable({
            //     "lengthMenu": [1000, 5000, 10000],
            //     paging: true,
            //     searching: true,
            //     processing: true,
            //     ajax: {
            //         url: "{{ route('services') }}",
            //         data: function(d) {
            //             d.filter_status = $('#filter_category option:selected').val()
            //         }
            //     },
            //     columns: [{
            //             data: 'ID',
            //             name: 'ID',
            //             orderable: true
            //         },
            //         {
            //             data: 'category_name',
            //             name: 'category_name',
            //             orderable: true
            //         },
            //         {
            //             data: 'service_name',
            //             name: 'service_name',
            //             orderable: true
            //         },
            //         {
            //             data: 'service_price',
            //             name: 'price',
            //             orderable: true
            //         },
            //         {
            //             data: 'min',
            //             name: 'min',
            //             orderable: true
            //         },
            //         {
            //             data: 'max',
            //             name: 'max',
            //             orderable: true
            //         },
            //         {
            //             data: 'average',
            //             name: 'average',
            //             orderable: true
            //         },
            //         {
            //             data: 'Description',
            //             name: 'Description',
            //             orderable: true
            //         },
            //     ],
            //     columnDefs: [{
            //         visible: false,
            //         targets: groupColumn
            //     }],
            //     order: false,
            //     drawCallback: function(settings) {
            //         var api = this.api();
            //         var rows = api.rows({
            //             page: 'current'
            //         }).nodes();
            //         var last = null;

            //         api.column(groupColumn, {
            //                 page: 'current'
            //             })
            //             .data()
            //             .each(function(group, i) {
            //                 if (last !== group) {
            //                     $(rows)
            //                         .eq(i)
            //                         .before(
            //                             '<tr class="group"><td colspan="7" style="font-weight:bold">' +
            //                             group +
            //                             '</td></tr>'
            //                         );

            //                     last = group;
            //                 }
            //             });
            //     }
            // });

            // user side commented as not required
            // $(".user-service-sortable tbody").sortable({
            //     handle: '.handle',
            //     items: 'tr',
            //     update: function(event, ui) {
            //         var draggedRow = ui.item.find('.handle'); // Get the handle within the dragged row
            //         var destinationRow = ui.item.prev('tr'); // Get the previous row (destination)
            //         var destination = null;

            //         if (destinationRow.length > 0) {
            //             destination = destinationRow.find(
            //                 '.handle'); // Get the handle within the destination row
            //         }

            //         // Get the data-catid of the destination row's handle
            //         var destinationCatId = destination ? destination.data('catid') : null;

            //         // Get the data-catid of the dragged row's handle
            //         var draggedCatId = draggedRow.data('catid');

            //         if (destinationCatId !== draggedCatId) {
            //             // Throw an error
            //             Swal.fire({
            //                 text: "Error: Cannot drag row to a different category.",
            //                 icon: "error",
            //                 buttonsStyling: false,
            //                 confirmButtonText: "Ok, got it!",
            //                 customClass: {
            //                     confirmButton: "btn btn-success"
            //                 }
            //             })
            //             // Revert the dragged row to its original position
            //             $(this).sortable('cancel');
            //             return;
            //         }

            //         var array = [];
            //         $(this).find('tr:not(.group)').each(function(i) {
            //             $(this).attr('data-line', i + 1);
            //             var params = {
            //                 catId: $(this).find('.handle').data('catid'),
            //                 serviceId: $(this).find('.handle').data('serviceid'),
            //                 line: $(this).attr('data-line')
            //             };
            //             array.push(params);
            //         });

            //         // Perform AJAX request to update the service lines
            //         $.ajax({
            //             url: "{{ route('services.update_service_lines') }}",
            //             method: 'POST',
            //             data: {
            //                 services: array
            //             },
            //             success: function(response) {
            //                 Swal.fire({
            //                     text: response.message,
            //                     icon: response.success == true ? "success" :
            //                         "error",
            //                     buttonsStyling: false,
            //                     confirmButtonText: "Ok, got it!",
            //                     customClass: {
            //                         confirmButton: "btn btn-success"
            //                     }
            //                 })
            //                 table.ajax.reload();
            //                 return;
            //             },
            //             error: function(xhr, status, error) {
            //                 console.error(error);
            //             }
            //         });
            //     }
            // });


            var currentRequest = null;
            $(document).on('change', '#filter_category', function() {
                table.ajax.reload();
            });

            $(document).on('click', '.show_description', function() {
                var description = $(this).attr('data-description');
                $('#descriptionBox .modal-body pre').text(description);
                $('#descriptionBox').modal('show');
            });

            $(document).on('click', '.order-partial-btn', function() {
                $.LoadingOverlay("show");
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
                        $.LoadingOverlay("hide");
                        $('#orderPartial .modal-body').html(data.htmls)
                        $('#orderPartial').modal('show')
                    },
                    error: function(e) {
                        // Error
                        $.LoadingOverlay("hide");
                        return false;
                    }
                });
                return false;
            });

            $("#orderPartialForm").validate({
                rules: {
                    order_remains: {
                        required: true
                    }
                },
                messages: {},
                submitHandler: function(form) {
                    $.LoadingOverlay("show");
                    $('.edit_order_errors').html('');
                    $('.edit_order_success').html('');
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
                            $.LoadingOverlay("hide");
                            if (data.errors) {
                                var errors = data.errors;
                                $.each(errors, function(i, val) {
                                    $('.edit_order_errors').append(
                                        '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                        val[0] + '</div>');
                                })
                            } else if (data.status == 0) {
                                $('.edit_order_errors').html(
                                    '<div class="alert alert-danger alert-dismissible fade show" role="alert">' +
                                    data.message + '</div>');
                            } else {
                                $('.edit_order_success').html(
                                    '<div class="alert alert-success alert-dismissible fade show" role="alert">' +
                                    data.message + '</div>');
                                $('#orderPartialForm')[0].reset();
                                setTimeout(function() {
                                    $('#orderPartial').modal('hide')
                                }, 3000)
                            }
                            $('.modal').animate({
                                scrollTop: 0
                            }, 1000);
                            setTimeout(() => {
                                $('.edit_order_errors').html('');
                                $('.edit_order_success').html('');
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

            $('.edit-startcount-btn').click(function() {
                alert('yes');
            });

            $(document).on('click', '.sync_count', function() {
                var id = $(this).data("id");
                console.log(id);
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
                    if (service_name.includes("followers") || service_name.includes("Followers") || service_name
                        .includes(
                            "follower") || service_name.includes("Follower")) {
                        type = 2;
                    } else if (service_name.includes("likes") || service_name.includes("like") || service_name
                        .includes(
                            "view") || service_name.includes("views") || service_name.includes("Likes") ||
                        service_name
                        .includes(
                            "Like") || service_name.includes("View") || service_name.includes("Views")) {
                        type = 1;
                    }
                } else if (service_name.includes("Youtube") || service_name.includes("youtube")) {
                    if (service_name.includes("subscribers") || service_name.includes("subscriber") || service_name
                        .includes(
                            "Subscribers") || service_name.includes("subscribe") || service_name.includes(
                            "Subscribe")) {
                        type = 5;
                    } else if (service_name.includes("views") || service_name.includes("view") || service_name
                        .includes(
                            "View") || service_name.includes("Views")) {
                        type = 9;
                    } else if (service_name.includes("likes") || service_name.includes("like") || service_name
                        .includes(
                            "Like") || service_name.includes("Likes")) {
                        type = 6;
                    }
                } else if (service_name.includes("Twitter") || service_name.includes("twitter")) {
                    if (service_name.includes("status") || service_name.includes("Status") || service_name.includes(
                            "story") ||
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
                        if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -
                                1) && (
                                order_url.indexOf("/p/") !== -1 || order_url.indexOf("/tv/") !== -1 || order_url
                                .indexOf(
                                    "/reel/") !== -1)) {
                            cat = 18;
                            allow_social_query = true
                        } else {
                            allow_social_query = false
                        }
                        break;
                    case 2:
                        if ((order_url.indexOf("instagram.com/") !== -1 || order_url.indexOf("instagr.am/") !== -
                                1) && order_url
                            .indexOf("/p/") === -1 && order_url.indexOf("/tv/") === -1 && order_url.indexOf(
                                "/reel/") === -1) {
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
                        if ((order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                                order_url
                                .indexOf("m.youtube.com/") !== -1) && (order_url.indexOf("/channel/") !== -1 ||
                                order_url
                                .indexOf("/user/") !== -1 || order_url.indexOf("/c/") !== -1)) {
                            cat = 4;
                            allow_social_query = true
                        } else {
                            allow_social_query = false
                        }
                        break;
                    case 6:
                        if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                            order_url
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
                        if (order_url.indexOf("youtube.com/") !== -1 || order_url.indexOf("youtu.be/") !== -1 ||
                            order_url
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
                        "url": '{{ route('admin.getInstaFeed') }}',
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
        });
    </script>

    <script type="text/javascript">
        window.modules.siteServices = {
            "quickOrderAction": "\/quick-order",
            "quickOrderUrl": "\/"
        };
    </script>
    <script type="text/javascript"></script>
</body>

</html>
