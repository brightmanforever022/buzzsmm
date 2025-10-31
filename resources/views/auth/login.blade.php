<!DOCTYPE html>
<html lang="en">

<head>
    @php
    $website_settings = website_settings();
    if(empty($website_settings)){
        $website_settings = new stdClass();
        $website_settings->site_seo = "";
        $website_settings->site_keywords = "";
        $website_settings->site_description = "";
        $website_settings->favicon = "";
        $website_settings->site_title = "";
        $website_settings->site_logo = "";
    }
    $integrationData = integrationData();
    @endphp
    <title>{{ $website_settings->site_title ?? '' }}</title>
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
                    @elseif ($menu->menu_url == "signup" && isset($generalSettings) && $generalSettings->register_page == 2)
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

            <div class="d-flex flex-column flex-lg-row-fluid w-lg-50 p-10 order-2 order-lg-1">
                <!--begin::Form-->
                <img alt="Logo" src="{{ !empty($website_settings->site_logo) ? asset('images/'. $website_settings->site_logo) : asset('assets/admin/media/logos/Untitled.png') }}" class="h-auto mx-auto img-fluid" />
                <div class="d-flex flex-center flex-column flex-lg-row-fluid">
                    <!--begin::Wrapper-->
                    <div class="w-lg-500px p-10">
                        <div class="login_errors"></div>
                        <div class="login_success"></div>
                        <!--begin::Form-->
                        <form action="{{ route('web.login_post') }}" method="POST" id="loginForm">
                            @csrf
                            @method('POST')
                            <!--begin::Heading-->
                            <div class="text-center mb-11">
                                <!--begin::Title-->
                                <h1 class="text-dark fw-bolder mb-3">Sign In</h1>
                                <!--end::Title-->
                                <!--begin::Subtitle-->
                                <div class="text-gray-500 fw-semibold fs-6">Users Section</div>
                                <!--end::Subtitle=-->
                            </div>
                            <!--begin::Heading-->
                            <!--begin::Input group=-->
                            <div class="fv-row mb-8">
                                <!--begin::Email-->
                                <input type="text" placeholder="Email" name="email" autocomplete="off"
                                    class="form-control bg-transparent" />
                                <!--end::Email-->
                            </div>
                            <!--end::Input group=-->
                            <div class="fv-row mb-3">
                                <!--begin::Password-->
                                <input type="password" placeholder="Password" name="password" autocomplete="off"
                                    class="form-control bg-transparent" />
                                <!--end::Password-->
                            </div>
                            <div class="form-group">
                                <div class="g-recaptcha" data-sitekey="{{ config('services.recaptcha.sitekey') }}"></div>
                                @if ($errors->has('g-recaptcha-response'))
                                    <span class="text-danger">{{ $errors->first('g-recaptcha-response') }}</span>
                                @endif
                            </div>
                            @if(isset($settings) && $settings->recaptcha == 2 && !empty($settings->recaptcha_key))
                                <!-- <div class="fv-row mb-3">
                                    <div class="g-recaptcha" data-sitekey="{{$settings->recaptcha_key}}"></div>                        
                                </div> -->
                            @endif
                            @if(isset($website_settings->resetpass_page) && $website_settings->resetpass_page == 2)
                                <div class="fv-row mb-3">
                                    Forgot Password? Click <a href="{{route('forgot-password')}}">here</a> to reset
                                </div>
                            @endif
                            <!--end::Input group=-->
                            <!--begin::Submit button-->
                            <div class="d-grid mb-10">
                                <button type="submit" id="kt_sign_in_submit" class="btn btn-primary">
                                    <!--begin::Indicator label-->
                                    <span class="indicator-label">Sign In</span>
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
    <script src="https://www.google.com/recaptcha/api.js" async defer></script>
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

    <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
    <script>
        $.LoadingOverlaySetup({
            size: '30',
            maxSize: '30',
            minSize: '30'
        });
    </script>

    <!-- @php
        if ($integrationData['tawkto']->status == 1) {
            echo '<script>';
            echo $integrationData['tawkto']->code;
            echo '</script>';
        }

        if ($integrationData['analytics']->status == 1) {
            echo '<script>';
            echo $integrationData['analytics']->code;
            echo '</script>';
        }
    @endphp -->
    @if($integrationData['tawkto']->status == 1)
        {!! $integrationData['tawkto']->code !!}
    @endif

    @if($integrationData['analytics']->status == 1)
        {!! $integrationData['analytics']->code !!}
    @endif
    <!--end::Javascript-->
    <script>
    var enableRecapth = "{{ isset($settings) && $settings->recaptcha == 2 && !empty($settings->recaptcha_key) ? 1 : 2 }}";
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
                $.LoadingOverlay("show");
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
                      
                        $.LoadingOverlay("hide");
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
    </script>
</body>
<!--end::Body-->

</html>
