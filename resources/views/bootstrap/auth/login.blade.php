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

        $integrationData = integrationDataNew();

        $authUser = "{{Auth::user()}}";
        $tawkto = isset($integrationData['tawkto']->visibility) ? $integrationData['tawkto']->visibility : null;
        $analytics = isset($integrationData['ggl_analytics']->visibility) ? $integrationData['ggl_analytics']->visibility : null;
        $whatsapp = isset($integrationData['whatsapp_chat']) ? $integrationData['whatsapp_chat'] : null;
        $snowfall = isset($integrationData['snowfall']) ? $integrationData['snowfall'] : null;
        $announce_kit = isset($integrationData['announce_kit']) ? $integrationData['announce_kit'] : null;
        $facebook_chat = isset($integrationData['facebook_chat']) ? $integrationData['facebook_chat'] : null;
        $beamer = isset($integrationData['beamer']) ? $integrationData['beamer'] : null;
        $crisp = isset($integrationData['crisp']) ? $integrationData['crisp'] : null;
        $getbutton = isset($integrationData['getbutton']) ? $integrationData['getbutton'] : null;
        $getsitecontrol = isset($integrationData['getsitecontrol']) ? $integrationData['getsitecontrol'] : null;
        $google_tag_manager = isset($integrationData['google_tag_manager']) ? $integrationData['google_tag_manager'] : null;
        $jivoChat = isset($integrationData['jivoChat']) ? $integrationData['jivoChat'] : null;
        $onesignal = isset($integrationData['onesignal']) ? $integrationData['onesignal'] : null;
        $push_alert = isset($integrationData['push_alert']) ? $integrationData['push_alert'] : null;
        $smartsupp = isset($integrationData['smartsupp']) ? $integrationData['smartsupp'] : null;
        $telegram_button = isset($integrationData['telegram_button']) ? $integrationData['telegram_button'] : null;
        $tidio = isset($integrationData['tidio']) ? $integrationData['tidio'] : null;
        $zendesk_chat = isset($integrationData['zendesk_chat']) ? $integrationData['zendesk_chat'] : null;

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
    <link rel="canonical" href="{{ url('/') }}" />

    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <!-- <link rel="stylesheet" type="text/css" href="https://cdn.mypanel.link/global/nee8a27p4ozdh0ls.css">
    <link rel="stylesheet" type="text/css" href="https://cdn.mypanel.link/plo1k3/tsxztj6n3qtgznx3.css"> -->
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
    <link href="https://cdn.jsdelivr.net/npm/slick-carousel@1.8.1/slick/slick.css" rel="stylesheet" type="text/css" />
    
    <!-- <link href="{{ asset('assets/classic/css/style_'.$website_settings->site_theme_alt.'.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_'.$website_settings->site_theme_alt.'.css') }}" rel="stylesheet" type="text/css" /> -->
    <style>
        .choose-content-area .choose-text {
            margin-top: 20px;
            position: relative;
            padding-left: 35px;
        }
            .choose-content-area .choose-text h4 {
            font-size: 18px;
            color: #202647;
            font-weight: 500;
            margin: 0 0 8px 0;
        }

        .choose-content-area span {
            font-size: 14px;
            color: #2046f5;
            font-weight: 500;
            text-transform: uppercase;
        }

        .choose-content-area .choose-text p {
            margin: 0 0 0 0;
            font-size: 14px;
            color: #6a6c72;
            font-weight: 400;
        }

        .default-btn-one {
            display: inline-block;
            padding: 13px 30px;
            color: #ffffff;
            text-transform: capitalize;
            -webkit-transition: 0.5s;
            transition: 0.5s;
            border-radius: 30px;
            font-size: 14px;
            font-weight: 500;
        }
        .card-feature-border {
            padding-right: 28px !important;
            border-right: 1px solid #cfcfcf;
        }
        .background-white{
            background-color: #fff !important;
            z-index: 99999999;
        }
        .background-white .card{
            box-shadow: none;
        }
        .slick-slider .element{
            /* height:100px;
            width:100px; */
            /* background-color:#000; */
            /* color:#fff; */
            border-radius:5px;
            display:inline-block;
            margin:0px 10px;
            display:-webkit-box;
            display:-ms-flexbox;
            display:flex;
            -webkit-box-pack:center;
                -ms-flex-pack:center;
                    justify-content:center;
            -webkit-box-align:center;
                -ms-flex-align:center;
                    align-items:center;
            font-size:20px;
        }
        .slick-slider .slick-disabled {
            opacity : 0; 
            pointer-events:none;
        }
        span.feature-block__icon {
            color: var(--theme-dark-font-color) !important;
        }
    </style>
</head>

<body class="body  body-public">
    <div class="wrapper  wrapper-navbar ">
        <div id="block_93">
            <div class="block-wrapper">
                <div class="component_navbar ">
                    <div class="component-navbar__wrapper">
                        <div class="sidebar-block__top component-navbar component-navbar__navbar-public editor__component-wrapper">
                            <div>
                                <nav class="navbar navbar-expand-lg navbar-light container-lg ">
                                    <div class="navbar-public__header">
                                        <div class="sidebar-block__top-brand">
                                            <div class="component-navbar-brand component-navbar-public-brand">
                                                <p>
                                                    <span style="text-transform: uppercase">
                                                        <span style="letter-spacing: 1.7px">
                                                            <span style="font-size: 24px">
                                                                <strong style="font-weight: bold">{{ $settings->site_name }}</strong>
                                                            </span>
                                                        </span>
                                                    </span>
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
                                                    <!-- @dump($menu) -->
                                                    @if ($menu->menu_url != 'signup' && $menu->menu_url != 'api' && $menu->menu_url != 'login' && $menu->menu_url != '/')
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public "
                                                                href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == '/' && $menu->menu_name == "Home")
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public component-navbar-nav-link-active__navbar-public"
                                                                href="{{ $menu->menu_url }}"> {{ $menu->menu_name }}</a>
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
                <div id="block_108">
                    <div class="block-bg"></div>
                         <div class="block-divider-bottom">
                          <svg width="100%" height="100%" viewBox="0 0 1280 140" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill="currentColor" fill-opacity="0.4" 
                                  d="M0,64 C160,120 320,20 480,60 C640,100 800,160 960,100 C1120,40 1280,80 1440,120 L1440,320 L0,320 Z">
                            </path>
                          </svg>
                        </div>
                    <div class="container">
                        <div class="block-signin-text">
                            <div class="row">
                                <div class="col-lg-7">
                                    <div class="block-signin-text__block-text">
                                        <div class="block-signin-text__block-text-title">
                                            <h1>
                                                {{ !empty(optional($settings)->homepage_title) ? $settings->homepage_title : 'The best SMM panel. Super cheap & super fast!' }}
                                            </h1>
                                        </div>
                                        <div class="block-signin-text__block-text-description">
                                            <p>
                                                {{ !empty(optional($settings)->homepage_desc) ? $settings->homepage_desc : 'Step up your social media game using various SMM services that we offer.' }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-5">
                                    <div class="component_card">
                                        <div class="card">                                            
                                            <div class="login_errors"></div>
                                            
                                            @if(session('google_email'))
                                                <div class="alert alert-info">
                                                    No account found for <strong>{{ session('google_email') }}</strong>.
                                                    Please sign up first or click the button below to create an account using this Google email.
                                                </div>
                                            
                                                <a href="{{ route('google.redirect', ['mode' => 'signup']) }}"
                                                           class="btn w-100 d-flex align-items-center justify-content-center"
                                                           style="border:1px solid #333; color:#333; background:#fff; transition:all 0.2s ease;"
                                                           onmouseover="this.style.color='#4285F4'; this.style.borderColor='#4285F4';"
                                                           onmouseout="this.style.color='#333'; this.style.borderColor='#333';">
                                                
                                                           <!-- Google Icon (SVG instead of image for crisp scaling) -->
                                                           
                                                            <span>Login with <class="ms-5"> </class> </span>
                                                            
                                                           <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 488 512" width="20" height="20">
                                                               <path fill="#4285F4" d="M488 261.8c0-17.8-1.6-35-4.6-51.8H249v97.9h134.6c-5.8 31-23 57.3-49 74.9l79.1 61.5c46.3-42.8 74.3-106 74.3-182.5z"/>
                                                               <path fill="#34A853" d="M249 492c66.7 0 122.5-22 163.4-59.7l-79.1-61.5c-21.9 14.8-50 23.6-84.3 23.6-64.9 0-119.8-43.9-139.5-102.9l-81.6 63.1C65.6 435.8 150.6 492 249 492z"/>
                                                               <path fill="#FBBC05" d="M109.5 291.5c-4.7-14-7.4-29-7.4-44.5s2.7-30.5 7.4-44.5l-81.6-63.1C11.2 166.4 0 206 0 247s11.2 80.6 27.9 107.6l81.6-63.1z"/>
                                                               <path fill="#EA4335" d="M249 97.9c36.3 0 68.8 12.5 94.4 37.1l70.7-70.7C371.5 23.2 315.7 0 249 0 150.6 0 65.6 56.2 27.9 139.4l81.6 63.1c19.7-59 74.6-102.9 139.5-102.9z"/>
                                                           </svg>
                                                        </a>
                                                
                                                
                                            
                                                {{-- optional: clear session value so it does not persist --}}
                                                @php session()->forget('google_email'); @endphp
                                            @endif

                                            
                                            <div class="login_success"></div>
                                            <form method="post" action="{{ route('web.login_post') }}"
                                                id="loginForm">
                                                @csrf
                                                @method('POST')
                                                <div>
                                                    <div class="component_form_group">
                                                        @if (isset($pageContent) &&
                                                                !is_null($pageContent) &&
                                                                ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
                                                            <div class="my-4 well">
                                                                {!! $pageContent->page_content_top !!}
                                                            </div>
                                                        @endif
                                                        <div class="">
                                                        <div class="form-group">
                                                                <label>Username</label>
                                                                <input type="text" name="email"
                                                                    class="form-control">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label>Password</label>
                                                                <div class="position-relative">
                                                                    <input type="password" name="password"
                                                                        class="form-control">

                                                                    @if ($website_settings->resetpass_page == 2)
                                                                        <div
                                                                            class="sign-in__forgot h-100 d-flex align-items-center">
                                                                            <a href="{{route('forgot-password')}}">Forgot
                                                                                password?</a>
                                                                        </div>
                                                                    @endif
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    @if ($settings->recaptcha == 2 && !empty($settings->recaptcha_key))
                                                        <div class="fv-row mb-3">
                                                            <div class="g-recaptcha"
                                                                data-sitekey="{{ $settings->recaptcha_key }}"></div>

                                                        </div>
                                                    @endif
                                                    <div class="component_checkbox_remember_me">
                                                        <div class="">
                                                            <div class="sign-in__remember-me">
                                                                <div class="form-group__checkbox">
                                                                    <label class="form-group__checkbox-label">
                                                                        <input type="checkbox"
                                                                            name="LoginForm[remember]"
                                                                            id="block_108_remember_me">
                                                                        <span class="checkmark"></span>
                                                                    </label>
                                                                    <label class="form-group__label-title"
                                                                        for="block_108_remember_me">Remember me</label>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>

                                                    <div class="form-group">
                                                        <div class="component_button_submit">
                                                            <div class="">
                                                                <button class="btn btn-block btn-big-primary"
                                                                    type="submit">
                                                                    Sign in
                                                                </button>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                                {{-- Google Login Option--}}
                                                 {{-- @if(isset($settings) && $settings->google_login_enabled == 1 && $settings->google_client_id && $settings->google_client_secret)
                                                    <div class="form-group mt-3">
                                                        <a href="{{ route('google.redirect', ['mode' => 'login']) }}"
                                                           class="btn btn-block btn-outline-secondary d-flex align-items-center justify-content-center gap-2">
                                                            <img src="/images/google-icon.svg" alt="Google" style="width:18px;height:18px;">
                                                            <span>Sign in with Google</span>
                                                        </a>
                                                    </div>
                                                @endif--}}
                                                
                                                
                                                @if(isset($settings) && $settings->google_login_enabled == 1 && $settings->google_client_id && $settings->google_client_secret)
                                                    <div class="form-group mt-3">
                                                        <a href="{{ route('google.redirect', ['mode' => 'login']) }}"
                                                           class="btn w-100 d-flex align-items-center justify-content-center gap-2"
                                                           style="border:1px solid #333; color:#333; background:#fff; transition:all 0.2s ease;"
                                                           onmouseover="this.style.color='#4285F4'; this.style.borderColor='#4285F4';"
                                                           onmouseout="this.style.color='#333'; this.style.borderColor='#333';">
                                                            
                                                            {{-- Google "G" SVG icon --}}
                                                            
                                                            <span>Login with <class="ms-5"> </class> </span>
                                                            
                                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 488 512" width="18" height="18">
                                                                <path fill="#4285F4" d="M488 261.8c0-17.8-1.6-35-4.6-51.8H249v97.9h134.6c-5.8 31-23 57.3-49 74.9l79.1 61.5c46.3-42.8 74.3-106 74.3-182.5z"/>
                                                                <path fill="#34A853" d="M249 492c66.7 0 122.5-22 163.4-59.7l-79.1-61.5c-21.9 14.8-50 23.6-84.3 23.6-64.9 0-119.8-43.9-139.5-102.9l-81.6 63.1C65.6 435.8 150.6 492 249 492z"/>
                                                                <path fill="#FBBC05" d="M109.5 291.5c-4.7-14-7.4-29-7.4-44.5s2.7-30.5 7.4-44.5l-81.6-63.1C11.2 166.4 0 206 0 247s11.2 80.6 27.9 107.6l81.6-63.1z"/>
                                                                <path fill="#EA4335" d="M249 97.9c36.3 0 68.8 12.5 94.4 37.1l70.7-70.7C371.5 23.2 315.7 0 249 0 150.6 0 65.6 56.2 27.9 139.4l81.6 63.1c19.7-59 74.6-102.9 139.5-102.9z"/>
                                                            </svg>
                                                        </a>
                                                    </div>
                                                @endif

                                                
                                                @csrf
                                                <div class="text-center d-flex justify-content-center">
                                                    <div>Do not have an account?</div>
                                                    <a href="/signup" class="block-signin-text__sign-up-link">Sign
                                                        up</a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                 
                <div id="block_98">
                    <div class="block-bg"></div>
                    <div class="container">
                        <div class="header-with-text">
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__title">
                                        <h2 class="text-center">Why Choose Us</h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__description">
                                        <p class="text-center">Discover why our SMM panel stands out as the best choice for your growth.</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div id="block_103">
                    <div class="block-bg"></div>
                    <div class="block-divider-bottom">
                        <svg width="100%" height="100%" viewBox="0 0 1440 200" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                            <path fill="currentColor" fill-opacity="0.4" 
                                  d="M0,200 L180,80 L360,200 L540,60 L720,200 L900,100 L1080,200 L1260,70 L1440,200 Z"></path>
                        </svg>
                    </div>
                
                    <div class="container">
                        <div class="row align-items-stretch justify-content-center">
                            
                            <!-- Great Services -->
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card features-block__card h-100 p-4 text-center">
                                    <div class="features-block__header-image mb-3">
                                        <img src="https://storage.perfectcdn.com/editor/themes/24/features/feature_1.png" alt="Great Services" class="img-fluid" style="max-height:80px;">
                                    </div>
                                    <h4 class="fw-bold mb-2">Great Services</h4>
                                    <p>You will be amazed at the high quality of our SMM services.</p>
                                </div>
                            </div>
                
                            <!-- Payment Methods -->
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card features-block__card h-100 p-4 text-center">
                                    <div class="features-block__header-image mb-3">
                                        <img src="https://storage.perfectcdn.com/editor/themes/24/features/feature_2.png" alt="Payment Options" class="img-fluid" style="max-height:80px;">
                                    </div>
                                    <h4 class="fw-bold mb-2">Multiple Payment Methods</h4>
                                    <p>Choose the most convenient payment option to add funds easily.</p>
                                </div>
                            </div>
                
                            <!-- Cheap Prices -->
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card features-block__card h-100 p-4 text-center">
                                    <div class="features-block__header-image mb-3">
                                        <img src="https://storage.perfectcdn.com/editor/themes/24/features/feature_3.png" alt="Cheap Prices" class="img-fluid" style="max-height:80px;">
                                    </div>
                                    <h4 class="fw-bold mb-2">Shockingly Cheap</h4>
                                    <p>The prices that we offer on our panel are simply the best.</p>
                                </div>
                            </div>
                
                            <!-- Fast Delivery -->
                            <div class="col-lg-3 col-md-6 mb-4">
                                <div class="card features-block__card h-100 p-4 text-center">
                                    <div class="features-block__header-image mb-3">
                                        <img src="https://storage.perfectcdn.com/editor/themes/24/features/feature_4.png" alt="Fast Delivery" class="img-fluid" style="max-height:80px;">
                                    </div>
                                    <h4 class="fw-bold mb-2">Prompt Delivery</h4>
                                    <p>Your orders are processed and delivered super fast.</p>
                                </div>
                            </div>
                
                        </div>
                    </div>
                </div>

                
                

                <div id="block_106">
                    <div class="block-bg"></div>
                    <div class="container">
                        <div class="header-with-text ">
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__title">
                                        <h2 class="text-center"><span style="text-align: CENTER">Where to
                                                begin?</span></h2>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__description">
                                        <p class="text-center"><span style="text-align: CENTER">Check out the
                                                step-by-step tutorial on how to get started on our SMM panel.</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="block_81">
                    <div class="block-bg"></div>
                  <div style="position:absolute; inset:0; z-index:0; opacity:0.08; pointer-events:none;">
                      <svg width="100%" height="100%" viewBox="0 0 1440 800" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="xMidYMid slice">
                        
                        <!-- Big Question Marks -->
                        <text x="150" y="180" font-size="160" font-weight="bold" fill="currentColor" transform="rotate(-15)">?</text>
                        <text x="1150" y="300" font-size="120" font-weight="bold" fill="currentColor" transform="rotate(25)">?</text>
                        <text x="700" y="150" font-size="100" font-weight="bold" fill="currentColor" transform="rotate(-5)">?</text>
                    
                        <!-- Circles with inner icons (Avatar bubble style) -->
                        <g transform="translate(350,500)">
                          <circle cx="0" cy="0" r="50" stroke="currentColor" stroke-width="6" fill="none"/>
                          <circle cx="0" cy="-15" r="12" fill="currentColor"/> <!-- head -->
                          <path d="M-25 20 Q0 40 25 20" stroke="currentColor" stroke-width="6" fill="none"/> <!-- shoulders -->
                        </g>
                        
                        <g transform="translate(1200,600)">
                          <circle cx="0" cy="0" r="40" stroke="currentColor" stroke-width="6" fill="none"/>
                          <text x="-15" y="10" font-size="30" fill="currentColor">★</text>
                        </g>
                    
                        <!-- Hearts -->
                        <path d="M600 600 
                                 C590 570, 640 570, 640 600 
                                 C640 630, 600 660, 600 660 
                                 C600 660, 560 630, 560 600 
                                 C560 570, 610 570, 600 600Z" 
                              fill="currentColor" />
                        
                        <path d="M900 450 
                                 C890 420, 930 420, 930 450 
                                 C930 470, 900 500, 900 500 
                                 C900 500, 870 470, 870 450 
                                 C870 420, 910 420, 900 450Z" 
                              fill="currentColor" transform="rotate(-20,900,450)"/>
                    
                        <!-- Thumbs up -->
                        <path d="M300 700 h40 v-60 h30 l-20 -60 h-50 v120z" 
                              fill="currentColor" transform="rotate(-15,300,700)"/>
                        
                        <!-- Speech Bubble -->
                        <g transform="translate(1050,200) rotate(12)">
                          <ellipse cx="0" cy="0" rx="60" ry="40" stroke="currentColor" stroke-width="6" fill="none"/>
                          <polygon points="-20,30 0,50 10,25" fill="currentColor"/>
                        </g>
                    
                        <!-- Small scattered shapes for depth -->
                        <circle cx="200" cy="650" r="20" fill="currentColor"/>
                        <circle cx="450" cy="250" r="15" fill="currentColor"/>
                        <circle cx="800" cy="700" r="25" fill="currentColor"/>
                        <text x="1000" y="750" font-size="40" fill="currentColor">❤</text>
                        <text x="1300" y="500" font-size="50" fill="currentColor" transform="rotate(-10)">👍</text>
                    
                      </svg>
                    </div>

                    <div class="container-fluid">
                        <div class="row">
                            <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12"></div>
                            <div class="col-lg-10 col-md-12 col-sm-12 col-xs-12">
                                <div class="how-it-works ">
                                    <div class="row how-it-works-row justify-content-start">
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 how-it-works-col">
                                            <div class="card how-it-works-card"
                                                style="background: none;color: inherit;box-shadow: none;">
                                                <div class="how-it-works-arrow-top style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-942.000000, -1387.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M889.516523,26.5080119 L891.910644,20.9496585 L902,32.9164837 L886.372927,33.807873 L888.723185,28.3469617 C871.347087,21.9210849 854.507984,19.7125409 838.195168,21.7129851 C818.169006,24.1687976 798.907256,32.9719131 780.398868,48.1424468 L779.638673,48.7694781 L778.869195,49.4081513 L777.591849,47.8691952 L778.361327,47.2305219 C797.38492,31.4407805 817.252224,22.2662407 837.951732,19.7278557 C854.622929,17.6834632 871.814783,19.9463129 889.516523,26.5080119 Z"
                                                                        id="Line3"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="how-it-works-arrow-bottom style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-657.000000, -1461.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M493.869195,93.5918487 L494.638673,94.2305219 C513.37968,109.785715 532.894675,118.797561 553.195168,121.287015 C569.507984,123.287459 586.347087,121.078915 603.723185,114.653038 L601.372927,109.192127 L617,110.083516 L606.910644,122.050341 L604.516523,116.491988 C586.814783,123.053687 569.622929,125.316537 552.951732,123.272144 C532.528218,120.767604 512.914862,111.802694 494.12272,96.3975396 L493.361327,95.7694781 L492.591849,95.1308048 L493.869195,93.5918487 Z"
                                                                        id="Line2"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="d-flex justify-content-center how-it-works-preview">
                                                    <div class="how-it-works-number style-box-shadow-default style-bg-light style-border-radius-50 style-card-number">
                                                        1
                                                    </div>
                                                </div>
                                                <div class="how-it-works-title"
                                                    style="margin-bottom: 8px; padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER"><strong
                                                                style="font-weight: bold">1. Register &amp; log
                                                                in</strong></span></p>
                                                </div>
                                                <div class="how-it-works-description"
                                                    style="padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER">Register on our
                                                            panel and log in to your account.</span></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 how-it-works-col">
                                            <div class="card how-it-works-card" style="background: none;color: inherit;box-shadow: none;">
                                                <div class="how-it-works-arrow-top style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-942.000000, -1387.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M889.516523,26.5080119 L891.910644,20.9496585 L902,32.9164837 L886.372927,33.807873 L888.723185,28.3469617 C871.347087,21.9210849 854.507984,19.7125409 838.195168,21.7129851 C818.169006,24.1687976 798.907256,32.9719131 780.398868,48.1424468 L779.638673,48.7694781 L778.869195,49.4081513 L777.591849,47.8691952 L778.361327,47.2305219 C797.38492,31.4407805 817.252224,22.2662407 837.951732,19.7278557 C854.622929,17.6834632 871.814783,19.9463129 889.516523,26.5080119 Z"
                                                                        id="Line3"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="how-it-works-arrow-bottom style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-657.000000, -1461.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M493.869195,93.5918487 L494.638673,94.2305219 C513.37968,109.785715 532.894675,118.797561 553.195168,121.287015 C569.507984,123.287459 586.347087,121.078915 603.723185,114.653038 L601.372927,109.192127 L617,110.083516 L606.910644,122.050341 L604.516523,116.491988 C586.814783,123.053687 569.622929,125.316537 552.951732,123.272144 C532.528218,120.767604 512.914862,111.802694 494.12272,96.3975396 L493.361327,95.7694781 L492.591849,95.1308048 L493.869195,93.5918487 Z"
                                                                        id="Line2"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="d-flex justify-content-center how-it-works-preview">
                                                    <div class="how-it-works-number style-box-shadow-default style-bg-light style-border-radius-50 style-card-number">
                                                        2
                                                    </div>
                                                </div>
                                                <div class="how-it-works-title"
                                                    style="margin-bottom: 8px; padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER"><strong style="font-weight: bold">2. Make a deposit</strong></span></p>
                                                </div>
                                                <div class="how-it-works-description"
                                                    style="padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER">Next, pick a payment method and add funds to your account.</span></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 how-it-works-col">
                                            <div class="card how-it-works-card"
                                                style="background: none; color: inherit;box-shadow: none;">
                                                <div class="how-it-works-arrow-top style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-942.000000, -1387.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M889.516523,26.5080119 L891.910644,20.9496585 L902,32.9164837 L886.372927,33.807873 L888.723185,28.3469617 C871.347087,21.9210849 854.507984,19.7125409 838.195168,21.7129851 C818.169006,24.1687976 798.907256,32.9719131 780.398868,48.1424468 L779.638673,48.7694781 L778.869195,49.4081513 L777.591849,47.8691952 L778.361327,47.2305219 C797.38492,31.4407805 817.252224,22.2662407 837.951732,19.7278557 C854.622929,17.6834632 871.814783,19.9463129 889.516523,26.5080119 Z"
                                                                        id="Line3"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="how-it-works-arrow-bottom style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-657.000000, -1461.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M493.869195,93.5918487 L494.638673,94.2305219 C513.37968,109.785715 532.894675,118.797561 553.195168,121.287015 C569.507984,123.287459 586.347087,121.078915 603.723185,114.653038 L601.372927,109.192127 L617,110.083516 L606.910644,122.050341 L604.516523,116.491988 C586.814783,123.053687 569.622929,125.316537 552.951732,123.272144 C532.528218,120.767604 512.914862,111.802694 494.12272,96.3975396 L493.361327,95.7694781 L492.591849,95.1308048 L493.869195,93.5918487 Z"
                                                                        id="Line2"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="d-flex justify-content-center how-it-works-preview">
                                                    <div class="how-it-works-number style-box-shadow-default style-bg-light style-border-radius-50 style-card-number">
                                                        3
                                                    </div>
                                                </div>
                                                <div class="how-it-works-title"
                                                    style="margin-bottom: 8px; padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER"><strong
                                                                style="font-weight: bold">3. Pick out services</strong></span>
                                                    </p>
                                                </div>
                                                <div class="how-it-works-description"
                                                    style="padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER">Place orders and
                                                            get ready to receive more publicity on social media.</span></p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="col-lg-3 col-md-3 col-sm-6 col-xs-12 how-it-works-col">
                                            <div class="card how-it-works-card"
                                                style="background: none;color: inherit;box-shadow: none;">
                                                <div class="how-it-works-arrow-top style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-942.000000, -1387.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M889.516523,26.5080119 L891.910644,20.9496585 L902,32.9164837 L886.372927,33.807873 L888.723185,28.3469617 C871.347087,21.9210849 854.507984,19.7125409 838.195168,21.7129851 C818.169006,24.1687976 798.907256,32.9719131 780.398868,48.1424468 L779.638673,48.7694781 L778.869195,49.4081513 L777.591849,47.8691952 L778.361327,47.2305219 C797.38492,31.4407805 817.252224,22.2662407 837.951732,19.7278557 C854.622929,17.6834632 871.814783,19.9463129 889.516523,26.5080119 Z"
                                                                        id="Line3"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="how-it-works-arrow-bottom style-svg-g-primary">
                                                    <svg width="125px" height="31px" viewBox="0 0 125 31" version="1.1"
                                                        xmlns="http://www.w3.org/2000/svg">
                                                        <g id="Landing" stroke="none" stroke-width="1" fill="none"
                                                            fill-rule="evenodd">
                                                            <g transform="translate(-657.000000, -1461.000000)" fill="#1E79E4"
                                                                id="Group-10">
                                                                <g transform="translate(165.000000, 1368.000000)">
                                                                    <path
                                                                        d="M493.869195,93.5918487 L494.638673,94.2305219 C513.37968,109.785715 532.894675,118.797561 553.195168,121.287015 C569.507984,123.287459 586.347087,121.078915 603.723185,114.653038 L601.372927,109.192127 L617,110.083516 L606.910644,122.050341 L604.516523,116.491988 C586.814783,123.053687 569.622929,125.316537 552.951732,123.272144 C532.528218,120.767604 512.914862,111.802694 494.12272,96.3975396 L493.361327,95.7694781 L492.591849,95.1308048 L493.869195,93.5918487 Z"
                                                                        id="Line2"></path>
                                                                </g>
                                                            </g>
                                                        </g>
                                                    </svg>
                                                </div>
                                                <div class="d-flex justify-content-center how-it-works-preview">
                                                    <div class="how-it-works-number style-box-shadow-default style-bg-light style-border-radius-50 style-card-number">
                                                        4
                                                    </div>
                                                </div>
                                                <div class="how-it-works-title"
                                                    style="margin-bottom: 8px; padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER"><strong
                                                                style="font-weight: bold">4. Enjoy fast results</strong></span>
                                                    </p>
                                                </div>
                                                <div class="how-it-works-description"
                                                    style="padding-left: 0px; padding-right: 0x;">
                                                    <p class="text-center"><span style="text-align: CENTER">You can enjoy
                                                            incredible results when your order is complete.</span></p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-1 col-md-12 col-sm-12 col-xs-12"></div>
                        </div>
                    </div>
                </div>
                
                <div id="block_85">
                    <div class="block-bg"></div>
                    <div class="block-divider-top">
                      <svg width="100%" height="220" viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    
                        <!-- Bottom row (solid bubbles) -->
                        <circle cx="40" cy="200" r="40" fill="currentColor"/>
                        <circle cx="120" cy="200" r="40" fill="currentColor"/>
                        <circle cx="200" cy="200" r="40" fill="currentColor"/>
                        <circle cx="280" cy="200" r="40" fill="currentColor"/>
                        <circle cx="360" cy="200" r="40" fill="currentColor"/>
                        <circle cx="440" cy="200" r="40" fill="currentColor"/>
                        <circle cx="520" cy="200" r="40" fill="currentColor"/>
                        <circle cx="600" cy="200" r="40" fill="currentColor"/>
                        <circle cx="680" cy="200" r="40" fill="currentColor"/>
                        <circle cx="760" cy="200" r="40" fill="currentColor"/>
                        <circle cx="840" cy="200" r="40" fill="currentColor"/>
                        <circle cx="920" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1000" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1080" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1160" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1240" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1320" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1400" cy="200" r="40" fill="currentColor"/>
                        
                        
                    
                        <!-- Middle staggered row -->
                        <circle cx="80" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="160" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="240" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="320" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="400" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="480" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="560" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="640" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="720" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="800" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="880" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="960" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1040" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="1120" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1200" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="1280" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1360" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                    
                        <!-- Hearts inside some bubbles -->
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(60,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(230,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(390,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(550,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(710,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(870,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(1030,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 A10 10 0 0 1 30 30 
                                 Q30 50 20 60 
                                 Q10 50 10 30 Z" 
                              fill="white" transform="translate(1190,120) scale(0.5)"/>
                      </svg>
                    </div>
                    <br>
                    <br>
                    <div class="container">
                        <div class="header-with-text ">
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__title">
                                        <h1 class="text-center"><span style="text-align: CENTER">What we offer!</span>
                                        </h1>
                                    </div>
                                </div>
                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <div class="text-block__description">
                                        <p class="text-center"><span style="text-align: CENTER">Offerings</span></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div id="block_80">
                    <div class="block-bg"></div>
                  <div class="block-divider-bottom">
                      <svg width="100%" height="220" viewBox="0 0 1440 220" preserveAspectRatio="none" xmlns="http://www.w3.org/2000/svg">
                    
                         <!--Bottom row (solid bubbles) -->
                        <circle cx="40" cy="200" r="40" fill="currentColor"/>
                        <circle cx="120" cy="200" r="40" fill="currentColor"/>
                        <circle cx="200" cy="200" r="40" fill="currentColor"/>
                        <circle cx="280" cy="200" r="40" fill="currentColor"/>
                        <circle cx="360" cy="200" r="40" fill="currentColor"/>
                        <circle cx="440" cy="200" r="40" fill="currentColor"/>
                        <circle cx="520" cy="200" r="40" fill="currentColor"/>
                        <circle cx="600" cy="200" r="40" fill="currentColor"/>
                        <circle cx="680" cy="200" r="40" fill="currentColor"/>
                        <circle cx="760" cy="200" r="40" fill="currentColor"/>
                        <circle cx="840" cy="200" r="40" fill="currentColor"/>
                        <circle cx="920" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1000" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1080" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1160" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1240" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1320" cy="200" r="40" fill="currentColor"/>
                        <circle cx="1400" cy="200" r="40" fill="currentColor"/>
                        
                        
                    
                         <!--Middle staggered row -->
                        <circle cx="80" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="160" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="240" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="320" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="400" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="480" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="560" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="640" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="720" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="800" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="880" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="960" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1040" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="1120" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1200" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        <circle cx="1280" cy="150" r="30" fill="currentColor" fill-opacity="0.6"/>
                        <circle cx="1360" cy="150" r="30" fill="currentColor" fill-opacity="0.3"/>
                        
                         <!-- Hearts Row -->
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(60,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(230,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(390,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(550,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(710,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(870,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(1030,120) scale(0.5)"/>
                        
                        <path d="M10 30 
                                 C10 20, 30 20, 30 30 
                                 C30 40, 20 50, 20 60 
                                 C20 50, 10 40, 10 30 Z" 
                              fill="white" transform="translate(1190,120) scale(0.5)"/>

                        
                    
                      </svg>
                      
                      
    <!--<svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">-->
    <!--<pattern id="divider-block-129-bottom" patternUnits="userSpaceOnUse" width="800" height="350" x="40">-->
    <!--  <g>-->
    <!--    <path fill="currentColor" fill-opacity=".2" fill-rule="evenodd" d="M360 80c22.091 0 40-17.909 40-40S382.091 0 360 0s-40 17.909-40 40 17.909 40 40 40Zm-1.623-26.647-10.588-10.018A8.94 8.94 0 0 1 345 36.833v-.344c0-4.151 2.959-7.69 6.996-8.373a8.307 8.307 0 0 1 7.301 2.37l.703.712.703-.713a8.307 8.307 0 0 1 7.301-2.37c4.037.684 6.996 4.223 6.996 8.374v.344a8.94 8.94 0 0 1-2.789 6.502l-10.588 10.018a2.36 2.36 0 0 1-3.246 0ZM240 120c0 22.091-17.909 40-40 40s-40-17.909-40-40 17.909-40 40-40 40 17.909 40 40Zm-52.211 3.335 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502ZM640 120c0 22.091-17.909 40-40 40s-40-17.909-40-40 17.909-40 40-40 40 17.909 40 40Zm-52.211 3.335 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502ZM840 240c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Zm-1.623-26.647-10.588-10.018a8.94 8.94 0 0 1-2.789-6.502v-.345c0-4.15 2.959-7.689 6.996-8.372a8.305 8.305 0 0 1 7.301 2.369l.703.713.703-.713a8.305 8.305 0 0 1 7.301-2.369c4.037.683 6.996 4.222 6.996 8.372v.345a8.94 8.94 0 0 1-2.789 6.502l-10.588 10.018a2.362 2.362 0 0 1-3.246 0Z" clip-rule="evenodd"/>-->
    <!--    <path fill="currentColor" fill-opacity=".2" d="M680 240c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Z"/>-->
    <!--    <path fill="currentColor" fill-opacity=".2" fill-rule="evenodd" d="M360 240c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Zm-1.623-26.647-10.588-10.018a8.94 8.94 0 0 1-2.789-6.502v-.345c0-4.15 2.959-7.689 6.996-8.372a8.305 8.305 0 0 1 7.301 2.369l.703.713.703-.713a8.305 8.305 0 0 1 7.301-2.369c4.037.683 6.996 4.222 6.996 8.372v.345a8.94 8.94 0 0 1-2.789 6.502l-10.588 10.018a2.362 2.362 0 0 1-3.246 0Z" clip-rule="evenodd"/>-->
    <!--    <path fill="currentColor" fill-opacity=".2" d="M120 240c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Z"/>-->
    <!--    <path fill="currentColor" fill-opacity=".2" fill-rule="evenodd" d="M720 40c0 22.091-17.909 40-40 40s-40-17.909-40-40 17.909-40 40-40 40 17.909 40 40Zm-52.211 3.335 10.588 10.018a2.36 2.36 0 0 0 3.246 0l10.588-10.018A8.94 8.94 0 0 0 695 36.833v-.344c0-4.151-2.959-7.69-6.996-8.373a8.307 8.307 0 0 0-7.301 2.37l-.703.712-.703-.713a8.307 8.307 0 0 0-7.301-2.37C667.959 28.8 665 32.339 665 36.49v.344a8.94 8.94 0 0 0 2.789 6.502Z" clip-rule="evenodd"/>-->
    <!--    <path fill="currentColor" fill-rule="evenodd" d="M800 117c0 22.091-17.909 40-40 40s-40-17.909-40-40 17.909-40 40-40 40 17.909 40 40Zm-52.211 3.335 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502Z" clip-rule="evenodd"/>-->
    <!--    <path fill="currentColor" d="M40 160c22.091 0 40-17.909 40-40 0 22.091 17.909 40 40 40s40-17.909 40-40-17.909-40-40-40-40 17.909-40 40c0-22.091-17.909-40-40-40S0 97.909 0 120s17.909 40 40 40Zm0 80c-22.091 0-40-17.909-40-40s17.909-40 40-40 40 17.909 40 40-17.909 40-40 40Zm40 40c0 22.091-17.909 40-40 40S0 302.091 0 280s17.909-40 40-40 40 17.909 40 40Zm80 0c0-22.091-17.909-40-40-40s-40 17.909-40 40 17.909 40 40 40 40-17.909 40-40Z"/>-->
    <!--    <path fill="currentColor" fill-rule="evenodd" d="M200 240c-22.091 0-40 17.909-40 40s17.909 40 40 40 40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40-17.909-40-40-40-40 17.909-40 40c0-22.091-17.909-40-40-40 22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40c-22.091 0-40 17.909-40 40 0-22.091-17.909-40-40-40s-40 17.909-40 40c0-22.091-17.909-40-40-40 22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40c0-22.091-17.909-40-40-40 22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40c0-22.091-17.909-40-40-40s-40 17.909-40 40c0-22.091-17.909-40-40-40s-40 17.909-40 40 17.909 40 40 40 40-17.909 40-40c0 22.091 17.909 40 40 40s40-17.909 40-40c0 22.091 17.909 40 40 40-22.091 0-40 17.909-40 40s17.909 40 40 40c-22.091 0-40 17.909-40 40 0-22.091-17.909-40-40-40s-40 17.909-40 40c0-22.091-17.909-40-40-40s-40 17.909-40 40c0-22.091-17.909-40-40-40 22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40c0-22.091-17.909-40-40-40s-40 17.909-40 40 17.909 40 40 40Zm0 0c22.091 0 40 17.909 40 40 0-22.091 17.909-40 40-40-22.091 0-40-17.909-40-40 0 22.091-17.909 40-40 40Zm320 0c22.091 0 40-17.909 40-40 0 22.091 17.909 40 40 40-22.091 0-40 17.909-40 40 0-22.091-17.909-40-40-40Zm-332.211-36.665 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502Zm240-80 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502Zm80 80 10.588 10.018a2.362 2.362 0 0 0 3.246 0l10.588-10.018a8.94 8.94 0 0 0 2.789-6.502v-.345c0-4.15-2.959-7.689-6.996-8.372a8.305 8.305 0 0 0-7.301 2.369l-.703.713-.703-.713a8.305 8.305 0 0 0-7.301-2.369c-4.037.683-6.996 4.222-6.996 8.372v.345a8.94 8.94 0 0 0 2.789 6.502Z" clip-rule="evenodd"/>-->
    <!--    <path fill="currentColor" d="M680 160c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Zm280-43c0 22.091-17.909 40-40 40s-40-17.909-40-40 17.909-40 40-40 40 17.909 40 40Zm-40 120c22.091 0 40-17.909 40-40s-17.909-40-40-40-40 17.909-40 40 17.909 40 40 40Zm0 0c-22.091 0-40 17.909-40 40s17.909 40 40 40 40-17.909 40-40-17.909-40-40-40Z"/>-->
    <!--  </g>-->
    <!--</pattern>-->
    <!--<rect width="100%" height="100%" fill="url(#divider-block-129-bottom)" />-->
 </svg></div>
                    <div class="container">
                        <div class="reviews-slider ">
                            <div class="reviews-slider">
                                <div data-slider="1"
                                    data-slider-options="{'dots':true,'speed':500,'autoplay':true,'infinite':true,'responsive':[{'settings':{'slidesToShow':1,'slidesToScroll':1},'breakpoint':991}],'slidesToShow':2,'autoplaySpeed':5000,'slidesToScroll':1,'rtl':false}">
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 16px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 10px;">
                                                <p><strong style="font-weight: bold">Supports</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>Technical support for all our services anytime 24/7 to help you</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 16px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 8px;">
                                                <p><strong style="font-weight: bold">Secure Payments</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>We have a Popular methods such as PayPal and many more can be enabled upon request.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 10px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 8px;">
                                                <p><strong style="font-weight: bold">Updates</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>Services are updated daily In order to be further improved and to provide you with best experience.</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 10px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 8px;">
                                                <p><strong style="font-weight: bold">High quality services</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>Get the best high quality services and in minimal time as possible here</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 10px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 8px;">
                                                <p><strong style="font-weight: bold">Resellers</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>You can resell our services and grow your profit easily, Resellers are important part of p3</p>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="reviews-slider__slide">
                                        <div class="card"
                                            style=" min-height: 220px;
                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                                    ">
                                            <div class="reviews-slider__slide-photo"
                                                style="margin-bottom: 10px; justify-content: flex-start;">
                                                <div class="reviews-slider__slide-avatar"
                                                    style="background-image: url(/assets/classic/img/no_image.png);">
                                                </div>
                                            </div>
                                            <div class="reviews-slider__slide-name"
                                                style="padding-left: 0px; padding-right: 0px; margin-bottom: 8px;">
                                                <p><strong style="font-weight: bold">Api support</strong></p>
                                            </div>
                                            <div class="reviews-slider__slide-description"
                                                style="padding-left: 0px; padding-right: 0px;">
                                                <p>We have API Support For panel owners so you can resell our services easily</p>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            
                <div id="block_95" style="position: relative; overflow: hidden;">
                  <!-- Background with big rotated Question Marks -->
                  <div style="position:absolute; inset:0; z-index:0; opacity:0.08; pointer-events:none;">
                    <svg width="100%" height="100%" viewBox="0 0 1440 800" preserveAspectRatio="xMidYMid slice" xmlns="http://www.w3.org/2000/svg">
                      
                      <!-- large funky question marks -->
                      <text x="200" y="200" font-size="180" fill="currentColor" opacity="0.5" transform="rotate(-15 200,200)">?</text>
                      <text x="900" y="250" font-size="220" fill="currentColor" opacity="0.6" transform="rotate(20 900,250)">?</text>
                      <text x="400" y="500" font-size="160" fill="currentColor" opacity="0.4" transform="rotate(-25 400,500)">?</text>
                      <text x="1150" y="550" font-size="200" fill="currentColor" opacity="0.6" transform="rotate(30 1150,550)">?</text>
                      <text x="700" y="700" font-size="240" fill="currentColor" opacity="0.5" transform="rotate(-10 700,700)">?</text>
                      
                      <!-- smaller supporting question marks -->
                      <text x="300" y="350" font-size="90" fill="currentColor" opacity="0.3" transform="rotate(15 300,350)">?</text>
                      <text x="1050" y="150" font-size="100" fill="currentColor" opacity="0.4" transform="rotate(-20 1050,150)">?</text>
                      <text x="600" y="400" font-size="80" fill="currentColor" opacity="0.3" transform="rotate(25 600,400)">?</text>
                      <text x="1300" y="300" font-size="110" fill="currentColor" opacity="0.4" transform="rotate(-15 1300,300)">?</text>
                
                    </svg>
                  </div>
                
                  <div class="container position-relative" style="z-index:1;">
                    <div class="header-with-text text-center mb-4">
                      <h1><span>Frequently Asked Questions (FAQ)</span></h1>
                      <p>Frequently Asked Questions by our customers.</p>
                    </div>
                
                    <div class="faq mx-auto" style="max-width:800px;">
                      <!-- FAQ items -->
                      <div class="faq-block__card">
                        <div class="card">
                          <div class="faq-block__header collapsed" data-toggle="collapse" data-target="#faq-1">
                            <h4>SMM panels - What are they?</h4>
                          </div>
                          <div class="faq-block__body collapse" id="faq-1">
                            <p>An SMM panel is an online shop that you can visit to purchase SMM services at great prices.</p>
                          </div>
                        </div>
                      </div>
                      <div class="faq-block__card">
                        <div class="card">
                          <div class="faq-block__header collapsed" data-toggle="collapse" data-target="#faq-2">
                            <h4>What SMM services can I find on this panel?</h4>
                          </div>
                          <div class="faq-block__body collapse" id="faq-2">
                            <p>We sell different types of SMM services — likes, followers, views, etc.</p>
                          </div>
                        </div>
                      </div>
                      <div class="faq-block__card">
                        <div class="card">
                          <div class="faq-block__header collapsed" data-toggle="collapse" data-target="#faq-3">
                            <h4>Are SMM services on this panel safe to buy?</h4>
                          </div>
                          <div class="faq-block__body collapse" id="faq-3">
                            <p>Sure! Your accounts won't get banned.</p>
                          </div>
                        </div>
                      </div>
                      <div class="faq-block__card">
                        <div class="card">
                          <div class="faq-block__header collapsed" data-toggle="collapse" data-target="#faq-4">
                            <h4>How does mass order work?</h4>
                          </div>
                          <div class="faq-block__body collapse" id="faq-4">
                            <p>You can place multiple orders with different links at once using the mass order feature.</p>
                          </div>
                        </div>
                      </div>
                      <div class="faq-block__card">
                        <div class="card">
                          <div class="faq-block__header collapsed" data-toggle="collapse" data-target="#faq-5">
                            <h4>What does Drip-feed mean?</h4>
                          </div>
                          <div class="faq-block__body collapse" id="faq-5">
                            <p>With Drip-feed, you can grow accounts gradually. Example: 200 likes/day for 10 days instead of 2000 all at once.</p>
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
    @if (isset($pageContent) && !is_null($pageContent) && ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
        <div class="mx-auto well">
            {!! $pageContent->page_content_bottom !!}
        </div>
        <div class="set_social_platforms">
            @if( isset($integrationData['telegram_button']) &&
                $integrationData['telegram_button']->status == '1' &&
                ($integrationData['telegram_button']->visibility == 'All' || $integrationData['telegram_button']->visibility == 'Public'))
                {!! $integrationData['telegram_button']->code !!}
            @endif
        </div>
    @endif
    <script>
        var hostUrl = "assets/";
    </script>
    
    <script src="{{ asset('assets/classic/js/custom.js') }}" ></script>
    <script src="{{ asset('assets/classic/js/custom2.js') }}" ></script>
    <script src="{{ asset('assets/admin/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/custom/authentication/sign-in/general.js') }}"></script>
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>

    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
    <script src="https://cdn.jsdelivr.net/jquery.slick/1.4.1/slick.min.js"></script>
    <script>
        $.LoadingOverlaySetup({
            size: '30',
            maxSize: '30',
            minSize: '30',
        });
    </script>

   
    @if(isset($integrationData['tawkto']->status) && $integrationData['tawkto']->status == 1 && ($tawkto == 'All' || $tawkto == 'Public'))
        {!! $integrationData['tawkto']->code !!}
    @endif

    @if(isset($integrationData['analytics']->status) && $integrationData['analytics']->status == 1 && ($analytics == 'All' || $analytics == 'Public'))
        {!! $integrationData['analytics']->code !!}
    @endif

    @if(isset($integrationData['announce_kit']->status) && $integrationData['announce_kit']->status == 1 && ($announce_kit == 'All' || $announce_kit == 'Public'))
        {!! $integrationData['announce_kit']->code !!}
    @endif

    @if(isset($integrationData['facebook_chat']->status) && $integrationData['facebook_chat']->status == 1 && ($facebook_chat == 'All' || $facebook_chat == 'Public'))
        {!! $integrationData['facebook_chat']->code !!}
    @endif

    @if(isset($integrationData['beamer']->status) && $integrationData['beamer']->status == 1 && ($beamer == 'All' || $beamer == 'Public'))
        {!! $integrationData['beamer']->code !!}
    @endif

    @if(isset($integrationData['crisp']->status) && $integrationData['crisp']->status == 1 && ($crisp == 'All' || $crisp == 'Public'))
        {!! $integrationData['crisp']->code !!}
    @endif

    @if(isset($integrationData['getbutton']->status) && $integrationData['getbutton']->status == 1 && ($getbutton == 'All' || $getbutton == 'Public'))
        {!! $integrationData['getbutton']->code !!}
    @endif

    @if(isset($integrationData['getsitecontrol']->status) && $integrationData['getsitecontrol']->status == 1 && ($getsitecontrol == 'All' || $getsitecontrol == 'Public'))
        {!! $integrationData['getsitecontrol']->code !!}
    @endif

    @if(isset($integrationData['google_tag_manager']->status) && $integrationData['google_tag_manager']->status == 1 && ($google_tag_manager == 'All' || $google_tag_manager == 'Public'))
        {!! $integrationData['google_tag_manager']->code !!}
    @endif

    @if(isset($integrationData['jivoChat']->status) && $integrationData['jivoChat']->status == 1 && ($jivoChat == 'All' || $jivoChat == 'Public'))
        {!! $integrationData['jivoChat']->code !!}
    @endif

    @if(isset($integrationData['onesignal']->status) && $integrationData['onesignal']->status == 1 && ($onesignal == 'All' || $onesignal == 'Public'))
        {!! $integrationData['onesignal']->code !!}
    @endif

    @if(isset($integrationData['push_alert']->status) && $integrationData['push_alert']->status == 1 && ($push_alert == 'All' || $push_alert == 'Public'))
        {!! $integrationData['push_alert']->code !!}
    @endif

    @if(isset($integrationData['smartsupp']->status) && $integrationData['smartsupp']->status == 1 && ($smartsupp == 'All' || $smartsupp == 'Public'))
        {!! $integrationData['smartsupp']->code !!}
    @endif

    @if(isset($integrationData['tidio']->status) && $integrationData['tidio']->status == 1 && ($tidio == 'All' || $tidio == 'Public'))
        {!! $integrationData['tidio']->code !!}
    @endif

    @if(isset($integrationData['zendesk_chat']->status) && $integrationData['zendesk_chat']->status == 1 && ($zendesk_chat == 'All' || $zendesk_chat == 'Public'))
        {!! $integrationData['zendesk_chat']->code !!}
    @endif
    <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>

    <script>
        var enableRecapth = "{{ $settings->recaptcha == 2 && !empty($settings->recaptcha_key) ? 1 : 2 }}";
        var whatsapp = @json($whatsapp);
        var snowfall = @json($snowfall);
        var authUser = "{{Auth::user()}}";
        $('document').ready(function(){
            // var integrationData = {!! str_replace("'", "\'", json_encode($integrationData)) !!};
            // var whatsapp = integrationData['whatsapp']['visibility'];
            // var snowfall = integrationData['snowfall']['visibility'];
            // var whatsapp = whatsapp?.visibility;
            // var snowfall = snowfall?.visibility;
    
            if(whatsapp?.status == 1 && whatsapp?.visibility == 'All' || whatsapp?.visibility == 'Public'){
    
                var url = 'https://wati-integration-service.clare.ai/ShopifyWidget/shopifyWidget.js?50426';
                var s = document.createElement('script');
                s.type = 'text/javascript';
                s.async = true;
                s.src = url;
                var options = {
                "enabled":true,
                "chatButtonSetting":{
                    "backgroundColor":"#4dc247",
                    "ctaText":"",
                    "borderRadius":"25",
                    "marginLeft":"20",
                    "marginBottom":"20",
                    "marginRight":"20",
                    "position":whatsapp?.position
                },
                "brandSetting":{
                    "brandName":whatsapp?.name,
                    "brandSubTitle":"Typically replies within a minute",
                    "brandImg":whatsapp?.logo,
                    "welcomeText":"Hi there!\nHow can I help you?",
                    "messageText":whatsapp?.prefilled,
                    "backgroundColor":"#0a5f54",
                    "ctaText":"Start Chat",
                    "borderRadius":"25",
                    "autoShow":false,
                    "phoneNumber":whatsapp?.whatsapp_number
                }
                };
                s.onload = function() {
                    CreateWhatsappChatWidget(options);
                };
                var x = document.getElementsByTagName('script')[0];
                x.parentNode.insertBefore(s, x);
            }
    
            if(snowfall?.status == 1 && snowfall?.visibility == 'All' || snowfall?.visibility == 'Public'){
                snowStorm.snowColor = snowfall?.color;   // blue-ish snow!?
                snowStorm.flakesMaxActive = snowfall?.max;   // show more snow on screen at once
                snowStorm.followMouse = snowfall?.follow;
                snowStorm.snowCharacter = snowfall?.character
            }
        });     
    
        var currentRequest = null;
        
        $("#loginForm").validate({
            rules: {
                password: {
                    required: true,
                    minlength: 6
                },
                email: {
                    required: true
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
                },
                
                
            },
            submitHandler: function(form) {
                // $.LoadingOverlay("show");
                $('.login_errors').html('');
                $('.login_success').html('');
                var formData = new FormData(form);
                currentRequest = jQuery.ajax({
                    type: 'POST',
                    data: formData,
                    url: "{{ route('web.login_post') }}",
                    dataType: 'JSON',
                    processData: false,
                    contentType: false,
                    beforeSend: function() {
                        if (currentRequest != null) {
                            currentRequest.abort();
                        }
                    },
                    success: function(data) {
                        if(enableRecapth == 1) {
                                grecaptcha.reset(); 
                        }
                        
                        // $.LoadingOverlay("hide");
                        if (data.errors) {
                            var errors = data.errors;
                            $.each(errors, function(i, val) {
                                $('.login_errors').append(
                                    '<div class="alert alert-danger alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
                                    val[0] + '</div>');
                            })
                        } else if (data.status == 0) {
                            $('.login_errors').html(
                                '<div class="alert alert-danger alert-dismissible" role="alert"><button type="button" class="close" data-dismiss="alert" aria-label="Close"><span aria-hidden="true">&times;</span></button>' +
                                data.message + '</div>');
                            if (data.csrf_token) {
                                $('#loginForm input[name="_token"]').val(data.csrf_token);
                            }
                        } else {
                            $("#loginForm")[0].reset();
                            window.location.href = '{{ route('neworder') }}';
                        }
                        setTimeout(() => {
                            $('.login_errors').html('');
                            $('.login_success').html('');
                        }, 3000);
                    },
                    error: function(e) {
                            if(enableRecapth == 1) {
                                grecaptcha.reset(); 
                        }
                        // Error
                        $.LoadingOverlay("hide");
                        return false;
                    }
                });
                return false;
            }
        });

        $(".slick-slider").slick({
            slidesToShow: 3,
            infinite: true,
            slidesToScroll: 1,
            autoplay: true,
            dots: true,
            arrows: true,
            responsive: [
                {
                    breakpoint: 992,
                    settings: {
                        slidesToShow: 2
                    }
                },
                {
                    breakpoint: 768,
                    settings: {
                        slidesToShow: 1
                    }
                },
                {
                    breakpoint: 576,
                    settings: {
                        slidesToShow: 1,
                        arrows: false
                    }
                }
            ]
        });
    </script>
</body>

</html>
