<!DOCTYPE html>
<html lang="en">

<head>
    @php
        $website_settings = website_settings();
        $integrationData = integrationData();
    @endphp
    <title>API</title>
    <meta charset="utf-8" />
    <meta name="keywords" content="{{ $website_settings->site_seo }}">
    @if ($website_settings->favicon)
        <link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />
    @endif
    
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
            <div class="col-lg-8 col-lg-offset-2">
               <div class="well api well-float">
                  <div class="center-big-content-block">
                     <h2 class="m-b-md">API Documentation</h2>
                     <table class="table table-bordered">
                        <tbody>
                           <tr>
                              <td class="width-40">HTTP Method</td>
                              <td>POST</td>
                           </tr>
                           <tr>
                                <td>API URL</td>
                                <td>{{ url('/') }}/api/v2</td>
                            </tr>
                            @if (isset(auth()->user()->id))
                            <tr>
                                <td>API Key</td>
                                <td>asda</td>
                            </tr>
                            @endif
                            
                            <tr>
                                <td>Return Format</td>
                                <td>JSON</td>
                            </tr>
                           
                        </tbody>
                     </table>
                     <h4 class="m-t-md"><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Service List </font></font></strong></h4>
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th class="width-40"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Parameter</font></font></th>
                              <th><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Explanation</font></font></th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">the key</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">User API Key</font></font></td>
                           </tr>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">action</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">services</font></font></td>
                           </tr>
                        </tbody>
                     </table>
                     <p><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Sample return</font></font></strong></p>
                     <pre><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">[</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          {</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "service": 1,</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "name": "Followers",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "type": "Default",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "category": "First Category",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "rate": "0.90",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "min": "50",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "max": "10000"</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          },</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          {</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "service": 2,</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "name": "Comments",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "type": "Custom Comments",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "category": "Second Category",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "rate": "8",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "min": "10",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
              "max": "1500"</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          }</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
      ]</font></font></pre>
                     <h4 class="m-t-md"><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> New order </font></font></strong></h4>
                     <p>
                     </p>
                     <form class="form-inline">
                        <div class="form-group">
                           <select class="form-control input-sm" id="api_servicetype">
                              <option value="1"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Standard</font></font></option>
                           </select>
                        </div>
                     </form>
                     <p></p>
                     <div id="add_">
                        <table class="table table-bordered">
                           <thead>
                              <tr>
                                 <th class="width-40"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Parameter</font></font></th>
                                 <th><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Explanation</font></font></th>
                              </tr>
                           </thead>
                           <tbody>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">the key</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">User API Key</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">action</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">addi</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">service</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Service ID</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">link</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Service connection</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">quantity</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Quantity</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">runs (optional)</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Runs to deliver</font></font></td>
                              </tr>
                              <tr>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">interval (optional)</font></font></td>
                                 <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Interval in minutes</font></font></td>
                              </tr>
                           </tbody>
                        </table>
                     </div>
                     <p><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Sample return</font></font></strong></p>
                     <pre><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">{</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "order": 23501</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
      }</font></font></pre>
                     <h4 class="m-t-md"><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> Order status </font></font></strong></h4>
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th class="width-40"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Parameter</font></font></th>
                              <th><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Explanation</font></font></th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">the key</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">User API Key</font></font></td>
                           </tr>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">action</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">status</font></font></td>
                           </tr>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">ORDER</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Order ID</font></font></td>
                           </tr>
                        </tbody>
                     </table>
                     <p><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Sample return</font></font></strong></p>
                     <pre><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">{</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "charge": "0.27819",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "start_count": "3572",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "status": "Partial",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "remains": "157",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "currency": "TRY"</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
      }</font></font></pre>
                     <h4 class="m-t-md"><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;"> User balance </font></font></strong></h4>
                     <table class="table table-bordered">
                        <thead>
                           <tr>
                              <th class="width-40"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Parameter</font></font></th>
                              <th><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Explanation</font></font></th>
                           </tr>
                        </thead>
                        <tbody>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">the key</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">User API Key</font></font></td>
                           </tr>
                           <tr>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">action</font></font></td>
                              <td><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">balance</font></font></td>
                           </tr>
                        </tbody>
                     </table>
                     <p><strong><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Sample return</font></font></strong></p>
                     <pre><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">{</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "balance": "100.84292",</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
          "currency": "TRY"</font></font><font></font><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">
      }</font></font></pre>
                     <!--<a href="example.txt" class="btn btn-default m-t" target="_blank"><font style="vertical-align: inherit;"><font style="vertical-align: inherit;">Sample PHP file</font></font></a> -->
                  </div>
               </div>
            </div>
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
