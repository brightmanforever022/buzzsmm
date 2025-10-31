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
        $font_dark_color = '#777777';
        $font_light_color = '#777777';
        if($website_settings->site_theme_alt == "orange"){
            $themeColor = '#c9b550';
            $fontColor = '#c9b550';
            $dropdownColor = '#dbd1a5';
            $theme_light_Color = '#fcfbf5';
            $font_dark_color = '#777777';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "red"){
            $themeColor = '#f73c5e';
            $fontColor = '#f73c5e';
            $dropdownColor = '#f899aa';
            $theme_light_Color = '#faf5f6';
            $font_dark_color = '#777777';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "green"){
            $themeColor = '#46b649';
            $fontColor = '#46b649';
            $dropdownColor = '#9ad79b';
            $theme_light_Color = '#edf8ed';
            $font_dark_color = '#777777';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "purple"){
            $themeColor = '#8b56be';
            $fontColor = '#8b56be';
            $dropdownColor = '#ebe3f4';
            $theme_light_Color = '#f6f2fa';
            $font_dark_color = '#777777';
            $font_light_color = '#777777';
        }elseif($website_settings->site_theme_alt == "pink"){
            $themeColor = '#f9a5b4';
            $fontColor = '#f9a5b4';
            $dropdownColor = '#ffe4e7';
            $theme_light_Color = '#fdf4f5';
            $font_dark_color = '#777777';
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
    <link rel="canonical" href="{{ url('/api') }}" />


    <!-- <link href="{{ asset('assets/classic/css/style_' . $settings->site_theme_alt . '.css') }}" rel="stylesheet"
        type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_' . $settings->site_theme_alt . '.css') }}" rel="stylesheet"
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
    </style>
    <link href="{{ asset('assets/classic/css/style_theme.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_theme.css') }}" rel="stylesheet" type="text/css" />
    <style>
        .form-control:focus{
            background-color: var(--light-background) !important;
        }
    </style>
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
                                                    @if ($menu->menu_url != 'signup' && $menu->menu_url != 'api' && $menu->menu_url != 'login')
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public "
                                                                href="{{ $menu->menu_url }}">{{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'signup' && $generalSettings->register_page == 2)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public"
                                                                href="{{ $menu->menu_url }}">
                                                                {{ $menu->menu_name }}</a>
                                                        </li>
                                                    @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                                        <li
                                                            class="nav-item component-navbar-nav-item component_navbar component-navbar-public-nav-item">
                                                            <a class="component-navbar-nav-link component-navbar-nav-link__navbar-public {{ $menu->menu_url == 'api' ? 'component-navbar-nav-link-active__navbar-public' : '' }}" href="{{ $menu->menu_url }}" href="{{ $menu->menu_url }}">
                                                                {{ $menu->menu_name }}</a>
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
                <div id="block_api" class="pt-5 pb-5">
                    <div class="block-api">
                        <div class="bg"></div>
                        <div class="divider-top"></div>
                        <div class="divider-bottom"></div>
                        <div class="container-fluid">
                            <div class="row justify-content-center">
                                <div class="col-lg-6">
                                    <div class="card">
                                        <div class="center-big-content-block">
                                            <h2 class="mb-3">API</h2>
                                            <div class="table-responsive mb-3">
                                                <table class="table">
                                                    <tbody>
                                                        <tr>
                                                            <td class="width-40">HTTP Method</td>
                                                            <td>POST</td>
                                                        </tr>
                                                        <tr>
                                                            <td>API URL</td>
                                                            <td><a href="javascript:void(0)" class="link">{{ url('/') }}/api/v2</a></td>
                                                        </tr>
                                                        <tr>
                                                            <td>Response format</td>
                                                            <td>JSON</td>
                                                        </tr>
                                                    </tbody>
                                                </table>
                                            </div>
                                            <h4 class="mb-3">Service list</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>services</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
[
    {
        "service": 1,
        "name": "Followers",
        "type": "Default",
        "category": "First Category",
        "desc": "Description",
        "rate": "0.90",
        "min": "50",
        "max": "10000",
        "refill": true,
        "cancel": true
    },
    {
        "service": 2,
        "name": "Comments",
        "type": "Custom Comments",
        "category": "Second Category",
        "desc": "Description",
        "rate": "8",
        "min": "10",
        "max": "1500",
        "refill": false,
        "cancel": true
    }
]
</pre>
                                            <h4 class="mb-3">Add order</h4>
                                            <form class="">
                                                <div class="form-group">
                                                    <select class="form-control input-sm" id="service_type">
                                                        <option value="1">Default</option>
                                                        <option value="2">Package</option>
                                                        <option value="3">Custom Comments</option>
                                                        <option value="4">Custom Comments Package</option>
                                                        <option value="6">Mentions Hashtag</option>
                                                        <option value="7">Mentions Custom List</option>
                                                        <option value="9">Mentions User Followers</option>
                                                        <option value="10">Mentions Media Likers</option>
                                                        <option value="11">Subscriptions</option>
                                                        <option value="16">Mentions with Hashtag</option>
                                                        <option value="19">SEO</option>
                                                        <option value="20">Poll</option>
                                                        <option value="21">Comment Replies</option>
                                                        <option value="22">Comment Likes</option>
                                                        <option value="23">Invites From Groups</option>
                                                    </select>
                                                </div>
                                            </form>
                                            <div id="type_1" style="display:block;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>runs (optional)</td>
                                                                    <td>Runs to deliver</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>interval (optional)</td>
                                                                    <td>Interval in minutes</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_2" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_3" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>comments</td>
                                                                    <td>Comments list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_4" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>comments</td>
                                                                    <td>Comments list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_6" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>hashtag</td>
                                                                    <td>Hashtag to scrape usernames from</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_7" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>usernames</td>
                                                                    <td>Usernames list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_9" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>username</td>
                                                                    <td>URL to scrape followers from</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_10" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>media</td>
                                                                    <td> Media URL to scrape likers from</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_11" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>username</td>
                                                                    <td>Username</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>min</td>
                                                                    <td>Quantity min</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>max</td>
                                                                    <td>Runs to deliver</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>posts (optional)</td>
                                                                    <td>Use this parameter if you want to limit the number of new (future) posts that will be parsed and for which orders will be created. If posts parameter is not set, the subscription will be created for an unlimited number of posts.</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>old_posts (optional)</td>
                                                                    <td>Number of existing posts that will be parsed and for which orders will be created, can be used if this option is available for the service.</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>delay</td>
                                                                    <td>Delay in minutes. Possible values: 0, 5, 10, 15, 30, 60, 90, 120, 150, 180, 210, 240, 270, 300, 360, 420, 480, 540, 600</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>expiry  (optional)</td>
                                                                    <td>Expiry date. Format d/m/Y</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_16" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>runs (optional)</td>
                                                                    <td>Runs to deliver</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>interval (optional)</td>
                                                                    <td>Interval in minutes</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_19" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>keywords</td>
                                                                    <td>Keywords list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_20" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>answer_number</td>
                                                                    <td>Answer number of the poll</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_21" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>username</td>
                                                                    <td>Username</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>comments</td>
                                                                    <td>Comments list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_22" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>username</td>
                                                                    <td>Username of the comment owner</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>
                                            <div id="type_23" style="display:none;">
                                                <div class="table-bg">
                                                    <div class="table-wr ">
                                                        <table class="table mb-3">
                                                            <thead>
                                                                <tr>
                                                                    <th class="width-40">Parameters</th>
                                                                    <th>Description</th>
                                                                </tr>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
                                                                    <td>key</td>
                                                                    <td>Your API key</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>action</td>
                                                                    <td>add</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>service</td>
                                                                    <td>Service ID</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>link</td>
                                                                    <td>Link to page</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>quantity</td>
                                                                    <td>Needed quantity</td>
                                                                </tr>
                                                                <tr>
                                                                    <td>groups</td>
                                                                    <td>Groups list separated by \r\n or \n</td>
                                                                </tr>
                                                            </tbody>
                                                        </table>
                                                    </div>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "order": 23501
}
</pre>
                                            <h4 class="mb-3">Order status</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>status</td>
                                                            </tr>
                                                            <tr>
                                                                <td>order</td>
                                                                <td>Order ID</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "charge": "0.27819",
    "start_count": "3572",
    "status": "Partial",
    "remains": "157",
    "currency": "USD"
}
</pre>
                                            <h4 class="mb-3">Multiple orders status</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>status</td>
                                                            </tr>
                                                            <tr>
                                                                <td>orders</td>
                                                                <td>Order IDs (separated by a comma, up to 100 IDs)</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "1": {
        "charge": "0.27819",
        "start_count": "3572",
        "status": "Partial",
        "remains": "157",
        "currency": "USD"
    },
    "10": {
        "error": "Incorrect order ID"
    },
    "100": {
        "charge": "1.44219",
        "start_count": "234",
        "status": "In progress",
        "remains": "10",
        "currency": "USD"
    }
}
</pre>
                                            <h4 class="mb-3">Create refill</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>refill</td>
                                                            </tr>
                                                            <tr>
                                                                <td>order</td>
                                                                <td>Order ID</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "refill": "1"
}
</pre>
                                            <h4 class="mb-3">Create multiple refill</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>refill</td>
                                                            </tr>
                                                            <tr>
                                                                <td>orders</td>
                                                                <td>Order IDs (separated by a comma, up to 100 IDs)</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
[
    {
        "order": 1,
        "refill": 1
    },
    {
        "order": 2,
        "refill": 2
    },
    {
        "order": 3,
        "refill": {
            "error": "Incorrect order ID"
        }
    }
]
</pre>
                                            <h4 class="mb-3">Get refill status</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>refill_status</td>
                                                            </tr>
                                                            <tr>
                                                                <td>refill</td>
                                                                <td>Refill ID</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "status": "Completed"
}
</pre>
                                            <h4 class="mb-3">Get multiple refill status</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>refill_status</td>
                                                            </tr>
                                                            <tr>
                                                                <td>refills</td>
                                                                <td>Refill IDs (separated by a comma, up to 100 IDs)
                                                                </td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
[
    {
        "refill": 1,
        "status": "Completed"
    },
    {
        "refill": 2,
        "status": "Rejected"
    },
    {
        "refill": 3,
        "status": {
            "error": "Refill not found"
        }
    }
]
</pre>
                                            <h4 class="mb-3">Create cancel</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>cancel</td>
                                                            </tr>
                                                            <tr>
                                                                <td>orders</td>
                                                                <td>Order IDs (separated by a comma, up to 100 IDs)</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
[
    {
        "order": 9,
        "cancel": {
            "error": "Incorrect order ID"
        }
    },
    {
        "order": 2,
        "cancel": 1
    }
]
</pre>
                                            <h4 class="mb-3">User balance</h4>
                                            <div class="table-bg">
                                                <div class="table-wr ">
                                                    <table class="table mb-3">
                                                        <thead>
                                                            <tr>
                                                                <th class="width-40">Parameters</th>
                                                                <th>Description</th>
                                                            </tr>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
                                                                <td>key</td>
                                                                <td>Your API key</td>
                                                            </tr>
                                                            <tr>
                                                                <td>action</td>
                                                                <td>balance</td>
                                                            </tr>
                                                        </tbody>
                                                    </table>
                                                </div>
                                            </div>

                                            <div>
                                                <h6>Example response</h6>
                                            </div>
                                            <pre>
{
    "balance": "100.84292",
    "currency": "USD"
}
</pre>
                                            <a href="/example.txt" class="btn btn-big-secondary"
                                                target="_blank">Example of PHP code</a>
                                        </div>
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
    <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>

    <script src="{{ asset('assets/classic/js/custom.js') }}"></script>
    <script src="{{ asset('assets/classic/js/custom2.js') }}"></script>


    <script>
        $('#service_type').change(function() {
            $('#type_1').css('display', 'none');
            $('#type_2').css('display', 'none');
            $('#type_3').css('display', 'none');
            $('#type_4').css('display', 'none');
            $('#type_5').css('display', 'none');
            $('#type_6').css('display', 'none');
            $('#type_7').css('display', 'none');
            $('#type_9').css('display', 'none');
            $('#type_10').css('display', 'none');
            $('#type_11').css('display', 'none');
            $('#type_16').css('display', 'none');
            $('#type_19').css('display', 'none');
            $('#type_20').css('display', 'none');
            $('#type_21').css('display', 'none');
            $('#type_22').css('display', 'none');
            $('#type_23').css('display', 'none');
            $('#type_' + this.value).css('display', 'block');
        });
    </script>

</body>

</html>
