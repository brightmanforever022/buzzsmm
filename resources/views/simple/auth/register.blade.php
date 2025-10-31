<!DOCTYPE html>
<html lang="en">

<head>
    @php
    $website_settings = website_settings();
    $integrationData = integrationData();

    @endphp
    <title>{{  $website_settings->site_title }}</title>
    <meta charset="utf-8" />
    <meta name="keywords" content="{{ $website_settings->site_keywords }}">
    <meta name="description" content="{{ $website_settings->site_description }}">
    @if($website_settings->favicon)<link rel="shortcut icon" type="image/ico" href="{{ asset("images/". $website_settings->favicon) }}" />@endif

    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <meta property="og:locale" content="en_US" />
    <meta property="og:type" content="article" />

    <meta property="og:site_name" content="{{ $website_settings->site_seo }}" />
    <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Inter:300,400,500,600,700" />
    <!--end::Fonts-->
    <!--begin::Global Stylesheets Bundle(mandatory for all pages)-->
    <link href="{{ asset('assets/admin/plugins/global/plugins.bundle.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/admin/css/style.bundle.css') }}" rel="stylesheet" type="text/css" />
    <!--end::Global Stylesheets Bundle-->
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
       <script src="//www.google.com/recaptcha/api.js?hl=en"></script>
</head>
<!--end::Head-->
<!--begin::Body-->

<body id="kt_body" class="app-blank">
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

    <nav class="navbar navbar-default" style="min-height:auto;">
        <div class="container-fluid">
            @php
                $menus = get_public_menu();

            @endphp
            <ul class="nav navbar-nav" style="flex-direction:row !important;">
                @foreach ($menus as $menu)
                    @if($menu->menu_url != "signup")
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @elseif ($menu->menu_url == "signup" && $generalSettings->register_page == 2)
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>
    <!--end::Theme mode setup on page load-->
    <!--begin::Root-->
    @if (isset($pageContent) &&
            !is_null($pageContent) &&
            ($pageContent->content_place == 'both' || $pageContent->content_place == 'top'))
        <div class="mx-auto well">
            {!! $pageContent->page_content_top !!}
        </div>
    @endif
    <div class="d-flex flex-column flex-root" id="kt_app_root">
        <!--begin::Authentication - Sign-in -->
        <div class="d-flex flex-column flex-lg-row flex-column-fluid">
            <!--begin::Body-->
            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 order-2 order-lg-1">
                <!--begin::Form-->
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px p-2">
                        <div class="login_errors"></div>
                        <div class="login_success"></div>
                        @if($errors->any())
                            @foreach ($errors->all() as $error)
                                <div class="alert alert-danger">{{ $error }}</div>
                            @endforeach
                        @endif
                        @if (session('error'))
                            <div class="alert alert-danger">{{ session('error') }}</div>
                        @endif
                        <!--begin::Form-->
                        <form action="{{ route('signup.store') }}" method="POST">
                            @csrf
                            @method('POST')
                            <!--begin::Heading-->
                            <div class="text-center mb-11">
                                <!--begin::Title-->
                                <h1 class="text-dark fw-bolder mb-3">Sign Up</h1>
                                <!--end::Title-->
                            </div>
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Name" name="name" autocomplete="off"
                                    class="form-control bg-transparent" required />
                                <!--end::Email-->
                            </div>
                            <!--begin::Heading-->
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Email" name="email" autocomplete="off"
                                    class="form-control bg-transparent" required/>
                                <!--end::Email-->
                            </div>
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Username" name="username" autocomplete="off"
                                    class="form-control bg-transparent" required/>
                                <!--end::Email-->
                            </div>
                            @if($generalSettings->register_page_number == 1)
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Phone Number" name="telephone" autocomplete="off"
                                    class="form-control bg-transparent" required/>
                                <!--end::Email-->
                            </div>
                            @endif
                            <!--end::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input type="password" placeholder="Password" name="password" autocomplete="off"
                                    class="form-control bg-transparent" required/>
                                <!--end::Password-->
                            </div>
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input type="password" placeholder="Confirm Password" name="password_confirmation" autocomplete="off"
                                    class="form-control bg-transparent" required />
                                <!--end::Password-->
                            </div>
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input type="referral" placeholder="Referral" name="referral" autocomplete="off"
                                    value="{{ isset($referralId) && $referralId != null ? $referralId : '' }}"
                                    class="form-control bg-transparent" />
                                <!--end::Password-->
                            </div>
                             @if($generalSettings->recaptcha == 2 && !empty($generalSettings->recaptcha_key))
                                <div class="fv-row mb-3">
                                    <div class="g-recaptcha" data-sitekey="{{$generalSettings->recaptcha_key}}"></div>
                                                                       
                                </div>
                            @endif
                            @if($generalSettings->register_page_terms == 1)
                            <div class="fv-row mb-8">
                                <!--begin::Password-->
                                <input type="checkbox" name="terms" value = "1"
                                    class="" required /> <a href="{{route('terms')}}">Terms</a> I read, I accept
                                <!--end::Password-->
                            </div>
                            @endif
                             
                            <!--end::Input group=-->
                            <!--begin::Submit button-->
                            <div class="d-grid mb-10">
                                <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                    <!--begin::Indicator label-->
                                    <span class="indicator-label">Sign Up</span>
                                    <!--end::Indicator label-->
                                    <!--begin::Indicator progress-->
                                    <span class="indicator-progress">Please wait...
                                        <span class="spinner-border spinner-border-sm align-middle ms-2"></span></span>
                                    <!--end::Indicator progress-->
                                </button>
                            </div>
                            <!--end::Submit button-->
                        </form>
                        <!--end::Form-->
                    </div>
                    <!--end::Wrapper-->
                </div>
                <!--end::Form-->
            </div>
            <!--end::Body-->
        </div>
        <!--end::Authentication - Sign-in-->
    </div>
    @if (isset($pageContent) &&
            !is_null($pageContent) &&
            ($pageContent->content_place == 'both' || $pageContent->content_place == 'bottom'))
        <div class="mx-auto well">
            {!! $pageContent->page_content_bottom !!}
        </div>
    @endif
    <!--end::Root-->
    <!--begin::Javascript-->
    <script>
        var hostUrl = "assets/";
    </script>
    <!--begin::Global Javascript Bundle(mandatory for all pages)-->
    <script src="{{ asset('assets/admin/plugins/global/plugins.bundle.js') }}"></script>
    <script src="{{ asset('assets/admin/js/scripts.bundle.js') }}"></script>
    <!--end::Global Javascript Bundle-->
    <!--begin::Custom Javascript(used for this page only)-->
    <script src="{{ asset('assets/admin/js/custom/authentication/sign-in/general.js') }}"></script>
    <!--end::Custom Javascript-->
    <!-- jQuery Validator -->
    <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
    <script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>

    <!-- Snow effect -->
    {{-- <script src="https://aularental.com/assets/js/snowstorm.js"></script> --}}

		@php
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
		@endphp
    <!--end::Javascript-->
    <script>
    $('document').ready(function(){
        var integrationData = {!! str_replace("'", "\'", json_encode($integrationData)) !!};
        console.log(integrationData);

        if(integrationData['whatsapp']['status'] == 1){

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
                "position":integrationData['whatsapp']['position']
            },
            "brandSetting":{
                "brandName":integrationData['whatsapp']['name'],
                "brandSubTitle":"Typically replies within a minute",
                "brandImg":integrationData['whatsapp']['logo'],
                "welcomeText":"Hi there!\nHow can I help you?",
                "messageText":integrationData['whatsapp']['prefilled'],
                "backgroundColor":"#0a5f54",
                "ctaText":"Start Chat",
                "borderRadius":"25",
                "autoShow":false,
                "phoneNumber":integrationData['whatsapp']['whatsapp_number']
            }
            };
            s.onload = function() {
                CreateWhatsappChatWidget(options);
            };
            var x = document.getElementsByTagName('script')[0];
            x.parentNode.insertBefore(s, x);
        }

        if(integrationData['snowfall']['status'] == 1){
            snowStorm.snowColor = integrationData['snowfall']['color'];   // blue-ish snow!?
            snowStorm.flakesMaxActive = integrationData['snowfall']['max'];   // show more snow on screen at once
            snowStorm.followMouse = integrationData['snowfall']['follow'];
            snowStorm.snowCharacter = integrationData['snowfall']['character']
        }
    });

    </script>
</body>
<!--end::Body-->

</html>
