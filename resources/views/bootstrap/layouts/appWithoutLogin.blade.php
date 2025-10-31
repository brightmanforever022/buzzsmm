<!DOCTYPE html>
<html lang="en">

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
    @if($website_settings->favicon)<link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />@endif

    <meta property="og:site_name" content="{{ $website_settings->site_seo }}" />


    <!-- HTML5 shim and Respond.js for IE8 support of HTML5 elements and media queries -->
    <!--[if lt IE 9]>
  <script src="https://oss.maxcdn.com/html5shiv/3.7.3/html5shiv.min.js"></script>
  <script src="https://oss.maxcdn.com/respond/1.4.2/respond.min.js"></script>
  <![endif]-->
    <link rel="canonical" href="{{ url('/') }}" />
    
    <!-- <link href="{{ asset('assets/classic/css/style_' . $website_settings->site_theme_alt . '.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_' . $website_settings->site_theme_alt . '.css') }}" rel="stylesheet"
        type="text/css" /> -->
    <style>
        :root {
            --theme-color: {{ $themeColor }};
            --font-color: {{ $fontColor }};
            --dropdown-background-color: {{ $dropdownColor }};
            --theme-light-background-color: {{ $theme_light_Color }};
            --theme-dark-font-color: {{ $font_dark_color }};
            --theme-light-font-color: {{ $font_light_color }};
        }
        input[type="checkbox"] {
            width: 18px !important;
            height: 18px !important;
            /* cursor: pointer; */
        }

    </style>
    <link href="{{ asset('assets/classic/css/style_theme.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_theme.css') }}" rel="stylesheet" type="text/css" />
</head>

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
                                                                    style="font-weight: bold">{{ $generalSettings->site_name }}</strong></span></span></span>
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
                                                @foreach ($menus as $menu)
                                                    @if ($menu->menu_url != 'signup' && $menu->menu_url != 'api' )
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public {{ $menu->menu_url == 'blog' ? 'component-navbar-nav-link-active__navbar-public' : '' }}"
                                                                href="{{url($menu->menu_url)}}">{{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'signup' && $generalSettings->register_page == 2)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                href="{{url($menu->menu_url)}}"> {{ $menu->menu_name }}</a>
                                                        </li>
                                                        @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                href="{{url($menu->menu_url)}}"> {{ $menu->menu_name }}</a>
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

                    @yield('content')
                </div>
            </div>
        </div>
        <div class="wrapper-content__footer">
            <div id="block_78">
                <div class="footer ">
                    <div class="component_footer_single_line">
                        <div class="component-footer">
                            <div class="component-footer__public">
                                <div class="container-fluid">
                                    <div class="row">
                                        <div class="col-md-12">
                                            <div class="component-footer__public-copyright">
                                                <p class="text-center"><span style="text-align: CENTER">©
                                                        Copyright. All Rights Reserved.</span></p>
                                            </div>
                                        </div>
                                    </div>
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
    <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>
    <script src="{{ asset('assets/classic/js/custom.js') }}" ></script>
    <script src="{{ asset('assets/classic/js/custom2.js') }}" ></script>


</body>

</html>
