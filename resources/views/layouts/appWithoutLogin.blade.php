<?php
$currency_detail = current_currency();
$notifications = notification_updates();
$website_settings = website_settings();
$integrationData = integrationData();
?>
<!DOCTYPE html>
<html lang="en">
<!--begin::Head-->
	<head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <!-- CSRF Token -->
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $website_settings->site_title }}</title>
		<meta charset="utf-8" />
		<meta name="keywords" content="{{ $website_settings->site_keywords }}">
		<meta name="description" content="{{ $website_settings->site_description }}">
		@if($website_settings->favicon)<link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />@endif

		<meta name="viewport" content="width=device-width, initial-scale=1" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />

		<meta property="og:site_name" content="{{ $website_settings->site_seo }}" />
		<meta property="og:locale" content="en_US" />
		<meta property="og:type" content="article" />
    <!--begin::Fonts(mandatory for all pages)-->
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Vendor Stylesheets(used for this page only)-->
    <link href="{{ asset('assets/admin/plugins/custom/fullcalendar/fullcalendar.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/admin//plugins/custom/datatables/datatables.bundle.css') }}" rel="stylesheet"
        type="text/css" />
    <!--end::Vendor Stylesheets-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('assets/admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">

    {{-- <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" /> --}}
    <!--end::Global Stylesheets Bundle-->
    <style>
        .text-grey {
            color: #c1c1c1;
        }

        .well {
            min-height: 20px;
            padding: 19px;
            margin-bottom: 20px;
            background-color: #f5f5f5;
            border: 1px solid #e3e3e3;
            border-radius: 4px;
            -webkit-box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
            box-shadow: inset 0 1px 1px rgba(0, 0, 0, .05);
        }
    </style>
    @yield('style')
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_app_body" data-kt-app-layout="dark-sidebar" data-kt-app-header-fixed="true"
    data-kt-app-sidebar-enabled="true" data-kt-app-sidebar-fixed="true" data-kt-app-sidebar-hoverable="true"
    data-kt-app-sidebar-push-header="true" data-kt-app-sidebar-push-toolbar="true"
    data-kt-app-sidebar-push-footer="true" data-kt-app-toolbar-enabled="true" class="app-default">
    <!--begin::Theme mode setup on page load-->
    <script>
        var defaultThemeMode = "light";
        var themeMode;
        if (document.documentElement) {
            if (document.documentElement.hasAttribute("data-bs-theme-mode")) {
                themeMode = document.documentElement.getAttribute("data-bs-theme-mode");
            } else {
                if (localStorage.getItem("data-bs-theme") !== null) {
                    themeMode = localStorage.getItem("data-bs-theme");
                } else {
                    themeMode = defaultThemeMode;
                }
            }
            if (themeMode === "system") {
                themeMode = window.matchMedia("(prefers-color-scheme: dark)").matches ? "dark" : "light";
            }
            document.documentElement.setAttribute("data-bs-theme", themeMode);
        }
    </script>
    <!--end::Theme mode setup on page load-->

    <nav class="navbar navbar-default" style="min-height:auto;">
        <div class="container-fluid">
            @php
                $menus = get_public_menu();
            @endphp
            <ul class="nav navbar-nav" style="flex-direction:row !important;">
                @foreach ($menus as $menu)
                    @if($menu->menu_url != "signup" && $menu->menu_url != "login")
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @elseif ($menu->menu_url == "signup" && $generalSettings->register_page == 2)
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @elseif($menu->menu_url == "login")    
                        <li><a href="logins">{{ $menu->menu_name }}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>

    <!--begin::App-->
    <div class="d-flex flex-column flex-root app-root" id="kt_app_root">
        <!--begin::Page-->
        <img alt="Logo" src="{{ $website_settings->site_logo ? asset('images/'. $website_settings->site_logo) : asset('assets/admin/media/logos/default-small.svg') }}" class="h-auto mx-auto img-fluid" />
        <div class="app-page flex-column flex-column-fluid" id="kt_app_page">
            <!--begin::Wrapper-->
            <div class="app-main flex-column flex-row-fluid" id="kt_app_main">
                @yield('content')
            </div>
            <!--end::Wrapper-->
        </div>
        <!--end::Page-->
    </div>
    <!--end::App-->

    <!--begin::Modals-->
    <div class="modal fade" id="currency" tabindex="-1" aria-labelledby="exampleModalLabel16" aria-modal="true"
        role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content tx-14">
                <div class="modal-header">
                    <h6 class="modal-title" id="exampleModalLabel6">Change Currency</h6>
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
                </div>
                <div id="lang_list_viewport" style="overflow-y: auto;max-height: 200px;">
                    <?php
                        $currencies = get_all_currencies();
                        foreach($currencies as $currency) {
                        ?>
                    <div class="p-4">
                        <a
                            href="{{ route('change_currency') }}?action=currencys&id=<?php echo $currency->currency_id; ?>"><?php echo $currency->currency_get; ?>&nbsp;-&nbsp;<?php echo $currency->currency_symbol; ?>&nbsp;-&nbsp;<?php echo $currency->currency_name; ?></a>
                    </div>
                    <?php }  ?>
                </div>
                <div class="modal-footer" style="background: var(--bg1);">
                    <button type="button" class="btn btn-light tx-13" data-dismiss="modal"
                        style="text-transform: uppercase;">Close</button>
                </div>
            </div>
        </div>
    </div>

    <script src="{{ asset('assets/admin/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts.bundle.js') }}"></script>

    <script src="{{ asset('assets/admin/plugins/custom/fullcalendar/fullcalendar.bundle.js') }}"></script>
    <script src="https://cdn.amcharts.com/lib/5/index.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/xy.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/percent.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/radar.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/themes/Animated.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/map.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/continentsLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/usaLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZonesLow.js"></script>
    <script src="https://cdn.amcharts.com/lib/5/geodata/worldTimeZoneAreasLow.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>

    <script src="{{ asset('assets/admin/js/widgets.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/widgets.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/apps/chat/chat.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/upgrade-plan.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/create-app.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/new-target.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/utilities/modals/users-search.js') }}"></script>

    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>

    <!-- Snow effect -->
    {{-- <script src="https://aularental.com/assets/js/snowstorm.js"></script> --}}

    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js">
    </script>
    <script>
        $.LoadingOverlaySetup({
            size: '30',
            maxSize: '30',
            minSize: '30'
        });
    </script>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>

    @php
        if ($integrationData['tawkto']->status == 1) {
            if($integrationData['tawkto']->status == 1){
                echo "<script>";
                echo $integrationData['tawkto']->code;
                echo "</script>";
            }
            if($integrationData['analytics']->status == 1){
                echo "<script>";
                echo $integrationData['analytics']->code;
                echo "</script>";
            }
        }
    @endphp

    <script>
        $('document').ready(function() {
            var integrationData = {!! str_replace("'", "\'", json_encode($integrationData)) !!};
            console.log(integrationData);

            if (integrationData['whatsapp']['status'] == 1) {

                var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?50426';
                var s = document.createElement('script');
                s.type = 'text/javascript';
                s.async = true;
                s.src = url;
                var options = {
                    "enabled": true,
                    "chatButtonSetting": {
                        "backgroundColor": "#4dc247",
                        "ctaText": "",
                        "borderRadius": "25",
                        "marginLeft": "20",
                        "marginBottom": "20",
                        "marginRight": "20",
                        "position": integrationData['whatsapp']['position']
                    },
                    "brandSetting": {
                        "brandName": integrationData['whatsapp']['name'],
                        "brandSubTitle": "Typically replies within a minute",
                        "brandImg": integrationData['whatsapp']['logo'],
                        "welcomeText": "Hi there!\nHow can I help you?",
                        "messageText": integrationData['whatsapp']['prefilled'],
                        "backgroundColor": "#0a5f54",
                        "ctaText": "Start Chat",
                        "borderRadius": "25",
                        "autoShow": false,
                        "phoneNumber": integrationData['whatsapp']['whatsapp_number']
                    }
                };
                s.onload = function() {
                    CreateWhatsappChatWidget(options);
                };
                var x = document.getElementsByTagName('script')[0];
                x.parentNode.insertBefore(s, x);
            }

            if (integrationData['snowfall']['status'] == 1) {
                snowStorm.snowColor = integrationData['snowfall']['color']; // blue-ish snow!?
                snowStorm.flakesMaxActive = integrationData['snowfall']['max']; // show more snow on screen at once
                snowStorm.followMouse = integrationData['snowfall']['follow'];
                snowStorm.snowCharacter = integrationData['snowfall']['character']
            }
        });
        $.ajaxSetup({
            headers: {
                'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
            }
        });
        $(document).on("click", "[data-dismiss='modal']", function() {
            $(this).parents('.modal').modal('hide');
        })
        $(document).on('click', '.action-btn', function() {
            $('.menu-sub-dropdown').removeClass('show')
            $(this).next('.menu-sub-dropdown').addClass('show')
        })
        $("body").on('click', function(e) {
            if (e.target.className !== "menu-sub-dropdown") {
                $(".menu-sub-dropdown").removeClass('show');
            }
        });
    </script>

    @yield('script')
</body>

</html>
