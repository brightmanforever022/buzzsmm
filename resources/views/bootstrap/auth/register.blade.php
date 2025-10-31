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
    <link rel="canonical" href="{{ url('/register') }}" />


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
                                                <p>
                                                    <span style="text-transform: uppercase">
                                                        <span style="letter-spacing: 1.7px">
                                                            <span style="font-size: 24px">
                                                                <strong style="font-weight: bold">{{ $generalSettings->site_name }}</strong>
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
                                                    @if ($menu->menu_url != 'signup' && $menu->menu_url != 'api' && $menu->menu_url != 'login')
                                                        <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public " href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'signup' && $generalSettings->register_page == 2)
                                                        <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public {{ $menu->menu_url == 'signup' ? 'component-navbar-nav-link-active__navbar-public' : '' }}" href="{{ $menu->menu_url }}"> {{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public" href="{{ $menu->menu_url }}"> {{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif($menu->menu_url == 'login')
                                                        <li class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public" href="login"> {{ $menu->menu_name }}</a>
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
                <div id="block_111">
                    <div class="block-bg"></div>
                    <div class="container">
                        <div class="sign-in">
                            <div class="row sign-up-center-alignment">
                                <div class="col-lg-8">
                                    <div class="login_errors"></div>
                                    <div class="login_success"></div>
                                    @if ($errors->any())
                                        @foreach ($errors->all() as $error)
                                            <div class="alert alert-danger">{{ $error }}</div>
                                        @endforeach
                                    @endif
                                    @if (session('error'))
                                        <div class="alert alert-danger">{{ session('error') }}</div>
                                    @endif
                                    <div class="component_card">
                                        <div class="card">
                                            <form action="{{ route('signup.store') }}" method="post">
                                                @csrf
                                                @method('POST')
                                                <div>
                                                    @if(isset($social_platform) && count($social_platform) > 0)
                                                        @foreach($social_platform as $d)
                                                            @if($d->name == "first_last_name")
                                                                <div class="component_form_group">
                                                                    <div class="">
                                                                        <div class="form-group">
                                                                            <label for="telephone" class="control-label">{{isset($d->name) && $d->name == "first_last_name" ? 'Name' : ucwords(str_replace('_', ' ', $d->name))}}</label>
                                                                            <input type="text" class="form-control" id="{{ $d->name }}" name="{{ $d->name }}" @required($d->required == 'yes')>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="username" class="control-label">Username</label>
                                                                <input type="text" class="form-control" id="username" value="" required name="username">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <!-- <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="login" class="control-label">Name</label>
                                                                <input type="text" class="form-control"
                                                                    id="name" value="" required
                                                                    name="name">
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="email" class="control-label">Email</label>
                                                                <input type="email" class="form-control" id="email" value="" required name="email">
                                                            </div>
                                                        </div>
                                                    </div>
                                                    
                                                    @if ($website_settings->register_page_number == 1)
                                                    <!-- <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="telephone" class="control-label">Phone Number</label>
                                                                <input type="text" class="form-control" id="telephone" value="" required name="telephone">
                                                            </div>
                                                        </div>
                                                    </div> -->
                                                    @endif
                                                    @if(isset($social_platform) && count($social_platform) > 0)
                                                        @foreach($social_platform as $d)
                                                            @if($d->name != "first_last_name")
                                                                <div class="component_form_group">
                                                                    <div class="">
                                                                        <div class="form-group">
                                                                            <label for="telephone" class="control-label">{{isset($d->name) && $d->name == "first_last_name" ? 'First Name - Last Name' : ucwords(str_replace('_', ' ', $d->name))}}</label>
                                                                            <input type="text" class="form-control" id="{{ $d->name }}" name="{{ $d->name }}" @required($d->required == 'yes')>
                                                                        </div>
                                                                    </div>
                                                                </div>
                                                            @endif
                                                        @endforeach
                                                    @endif
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="password"
                                                                    class="control-label">Password</label>
                                                                <input type="password" class="form-control"
                                                                    id="password" value="" name="password" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                    <div class="component_form_group">
                                                        <div class="">
                                                            <div class="form-group">
                                                                <label for="password_confirmation"
                                                                    class="control-label">Confirm password</label>
                                                                <input type="password" class="form-control"
                                                                    id="password_confirmation" value=""
                                                                    name="password_confirmation" required>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                <!-- <div class="component_form_group">
                                                    <div class="">
                                                        <div class="form-group">
                                                            <label for="referral"
                                                                class="control-label">Referral</label>
                                                            <input type="referral" class="form-control"
                                                                id="referral"
                                                                value="{{ isset($referralId) && $referralId != null ? $referralId : '' }}"
                                                                name="referral">
                                                        </div>
                                                    </div>
                                                </div> -->

                                                @if ($website_settings->register_page_terms == 1)
                                                <div class="component_form_group">
                                                    <div class="">
                                                        <div class="form-group">
                                                            <label for="terms" class="control-label">Terms</label>
                                                            <div class="d-flex">
                                                                <input type="checkbox" style="margin-right: 10px;" class="form-control" id="terms" required name="terms"> 
                                                                <label class="control-label">By checking this box you allow our terms and conditions</label>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                                @endif

                                               <div class="component_button_submit">
                                                    <div class="form-group">
                                                        <div class="">
                                                            <button type="submit" class="btn btn-block btn-big-primary">Sign up</button>
                                                        </div>
                                                    </div>
                                                </div>
                                                
                                               @if(isset($website_settings) && $website_settings->google_login_enabled == 1 && $website_settings->google_client_id && $website_settings->google_client_secret)
                                                    <div class="mt-3">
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
                                                    </div>
                                                @endif
                                                
                                                {{-- clear google_email so it doesn't persist if used --}}
                                                @php session()->forget('google_email'); @endphp

                                                
                                                
                                                <div class="text-center">
                                                    Already have an account?
                                                    <a href="/" class="sign-up-center-signin-link">Sign in</a>
                                                </div>
                                            </form>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!--<div id="block_122"><div class="footer ">-->
            <!--<div class="component_footer_single_line">-->
                <!--<div class="component-footer">-->
                <!--    <div class="component-footer__public">-->
                <!--        <div class="container-fluid">-->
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
        <!--</div>-->
    <!-- Notifications wrapper -->
    <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>

    <script src="{{ asset('assets/classic/js/custom.js') }}" ></script>
    <script src="{{ asset('assets/classic/js/custom2.js') }}" ></script>

</body>

</html>
