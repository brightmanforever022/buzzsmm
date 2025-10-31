<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $website_settings = website_settings();
        $integrationData = integrationData();
    @endphp
    <title>{{ $blog->site_title }}</title>
    <meta charset="utf-8" />
    <meta name="keywords" content="{{ $blog->meta_keywords }}">
    <meta name="description" content="{{ $blog->meta_description }}">
    @if ($website_settings->favicon)
        <link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />
    @endif
    
    <meta name="robots" content="{{ $blog->meta_robots }}">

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

    <style>
        .app-title {
            font-size: 40px;
            font-weight: 700;
            line-height: 1.4;
            color: #032128;
        }

        @media(max-width:767.98px) {
            .app-title {
                font-size: 30px;
            }
        }

        @media(max-width:480px) {
            .app-title {
                font-size: 20px;
            }
        }

        .article__content {
            position: relative;
            display: flex;
            flex-direction: column;
            min-width: 0;
            word-wrap: break-word;
            background-color: #fff;
            background-clip: border-box;
            border: 5px solid blue;
        }

        .article__content_block {
            border: 4px double lightblue;
            padding: 20px;
        }

        .content__data {
            border: 5px double blue;
            font-size: 16px;
            font-weight: 400;
            line-height: 1.5;
            text-align: right;
            color: #6a858a;
        }
    </style>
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
                    @if ($menu->menu_url != 'signup')
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @elseif ($menu->menu_url == 'signup' && $generalSettings->register_page == 2)
                        <li><a href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a></li>
                    @endif
                @endforeach
            </ul>
        </div>
    </nav>
    <!--end::Theme mode setup on page load-->
    <!--begin::Root-->
    <section class="container">
        <div class="row">
            <section class="section__article mb-5">
                <div class="mx-auto">
                    <div class="text-start">
                        <h1 class="app-title">
                            {{ $blog->post_title }}
                        </h1>
                    </div>
                    <div class="article__content">
                        <div class="article__content_block">
                            <div class="content__img text-center mx-auto">
                                <img class="img-fluid w-100 h-auto"
                                    src="{{ asset('uploads/' . $blog->post_preview_image) }}"
                                    alt="{{ $blog->post_title }}" />
                            </div>
                            <div class="content__data my-4 d-flex justify-content-between align-items-center px-2">
                                <div class="data__author">
                                </div>
                                <div class="data__date">
                                    Dec 29, 2021
                                </div>
                            </div>
                            <div>
                                {!! $blog->post_content_full !!}
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </section>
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

    @if ($integrationData['tawkto']->status == 1)
        <script>
            {!! $integrationData['tawkto']->code !!}
        </script>
    @endif

    @if ($integrationData['analytics']->status == 1)
        <script>
            {!! $integrationData['analytics']->code !!}
        </script>
    @endif
    <!--end::Javascript-->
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
                }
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
