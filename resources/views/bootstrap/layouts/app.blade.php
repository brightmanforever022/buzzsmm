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
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $website_settings->site_title }}</title>
    <meta name="keywords" content="{{ $website_settings->site_keywords }}">
    <meta name="description" content="{{ $website_settings->site_description }}">
    @if ($website_settings->favicon)
        <link rel="shortcut icon" type="image/ico" href="{{ asset('images/' . $website_settings->favicon) }}" />
    @endif
    <meta property="og:site_name" content="{{ $website_settings->site_seo }}" />

    <style>
        :root {
            --theme-color: {{ $themeColor }};
            --font-color: {{ $fontColor }};
            --dropdown-background-color: {{ $dropdownColor }};
            --theme-light-background-color: {{ $theme_light_Color }};
            --theme-dark-font-color: {{ $font_dark_color }};
            --theme-light-font-color: {{ $font_light_color }};
        }
        .swal2-container.swal2-center > .swal2-popup{
            background: #fff !important;
        }
        .swal2-icon.swal2-success [class^=swal2-success-line], .swal2-styled.swal2-confirm{
            background-color: var(--theme-color) !important;
        }
        .swal2-popup .swal2-title{
            font-weight: 700 !important;
            color: var(--theme-color) !important;
            font-size: 26px !important;
        }
    </style>
    <link href="{{ asset('assets/classic/css/style_theme.css') }}" rel="stylesheet" type="text/css" />
    <link href="{{ asset('assets/classic/css/custom_theme.css') }}" rel="stylesheet" type="text/css" />
</head>

@php
    use App\Models\PanelOrder;
    use App\Models\Order;
    use App\Models\Refill;
    $panelDetails = null;
    try {
        if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
            $panelDetails = PanelOrder::find(WEBSITE_ID);
        }
    } catch (\Exception $e) {
        $panelDetails = null;
    }
@endphp

<body class="body  body-internal">
    <div class="wrapper  wrapper-sidebar-navbar ">
        <div id="block_89" class="component_private_navbar">
            <span class="component_private_navbar ">
                <div class="component-navbar-private__wrapper component_private_sidebar">
                    <div
                        class="sidebar-block__top component-navbar component-navbar__navbar-private editor__component-wrapper">
                        <div>
                            <nav class="navbar navbar-expand-lg navbar-light">
                                <div class="navbar-private__header">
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
                                        data-target="#navbar-collapse-89" aria-controls="navbar-collapse-89"
                                        aria-expanded="false" aria-label="Toggle navigation">
                                        <span class="navbar-burger">
                                            <span class="navbar-burger-line"></span>
                                        </span>
                                    </button>
                                </div>
                                @php
                                    $menus = get_after_login_menu();

                                    $url = Request::url();

                                    $user =  Auth::guard('web')->user();
                                    $data =  Order::select('*')
                                    ->where(ORDER_TABLE.'.website_id', WEBSITE_ID)
                                    ->where('client_table.website_id', WEBSITE_ID)
                                    ->where('client_table.client_id', $user->client_id)
                                    ->where(ORDER_TABLE.'.dripfeed', '2');

                                    $data = $data->join(CLIENT_TABLE.' as client_table', 'client_table.client_id', '=', ORDER_TABLE.'.client_id')
                                    ->join(SERVICES_TABLE.' as service_table', 'service_table.service_id', '=', ORDER_TABLE.'.service_id')
                                    ->get();
                                    $dripfeedsValue = count($data);

                                    $data1 = Refill::join('services', 'refill.refill_service_id', '=', 'services.service_id')
                                        ->join('orders', 'refill.refill_order_id', '=', 'orders.order_id')
                                        ->where("refill.website_id",WEBSITE_ID)
                                        ->where("refill.refill_client_id",$user->client_id);
                                        
                                    $data1 = $data1->orderBy("orders.order_id","DESC")->get();
                                    $refillValue = count($data1);

                                    
                                    $data2 = Order::join('services', 'services.service_id', '=', 'orders.service_id')
                                        ->where("orders.website_id",WEBSITE_ID)
                                        ->where("orders.subscriptions_type",2)
                                        ->where("orders.client_id",$user->client_id)
                                        ->where("orders.dripfeed",1);
                                        
                                    $data2 = $data2->orderBy("orders.order_id","DESC")->get();

                                    $subscriptionValue = count($data2);
                                @endphp
                                <div class="collapse navbar-collapse" id="navbar-collapse-89">
                                    <div class="component-navbar-collapse-divider"></div>
                                    <div class="d-flex component-navbar-collapse mobile-menu">
                                        <ul class="navbar-nav navbar-nav-sidebar-menu">
                                            @foreach ($menus as $menu)
                                                @if (
                                                    $menu->menu_url != 'api' &&
                                                    $menu->menu_url != 'affiliates' &&
                                                    $menu->menu_url != 'child-panels' &&
                                                    $menu->menu_url != 'tickets' &&
                                                    $menu->menu_url != 'dripfeeds' &&
                                                    $menu->menu_url != 'subscriptions')
                                                    <li
                                                        class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                            href="{{ url($menu->menu_url) }}">
                                                            {{ $menu->menu_name }}
                                                        </a>
                                                    </li>
                                                @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                                    <li
                                                        class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                            href="{{ url($menu->menu_url) }}">
                                                            {{ $menu->menu_name }}
                                                        </a>
                                                    </li>
                                                @elseif ($menu->menu_url == 'tickets' && $generalSettings->ticket_system == 2)
                                                    <li
                                                        class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                            href="{{ url($menu->menu_url) }}">
                                                            {{ $menu->menu_name }}
                                                        </a>
                                                    </li>
                                                @elseif ($menu->menu_url == 'affiliates' && $generalSettings->affiliates_page == 1)
                                                    <li
                                                        class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                            href="{{ url($menu->menu_url) }}">
                                                            {{ $menu->menu_name }}
                                                        </a>
                                                    </li>
                                                @elseif ($menu->menu_url == 'child-panels' && $generalSettings->childpanels_page == 1 && $panelDetails->type != 'child')
                                                    <li
                                                        class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                        <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                            href="{{ url($menu->menu_url) }}">
                                                            {{ $menu->menu_name }}
                                                        </a>
                                                    </li>
                                                @elseif ($menu->menu_url == 'dripfeeds' && $dripfeedsValue != 0)
                                                <li
                                                    class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                    <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private component-navbar-nav-link-active__navbar-private"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                            @endif
                                            @endforeach
                                        </ul>
                                        <ul class="navbar-nav navbar-nav-currencies">
                                            <li
                                                class="nav-item d-flex align-items-center component-navbar-nav-item component-navbar-private-nav-item component-navbar-balance-wrap__navbar-private">
                                                @php
                                                    $header_balance = header_balance();
                                                    $auth_user = Auth::user();
                                                @endphp
                                                @if($auth_user)
                                                <a data-bs-toggle="modal" data-bs-animation="effect-scale" data-bs-target="#currency" href="javascript:void(0)"
                                                    class="component-navbar-balance-item__navbar-private">{{ change_currency_user($header_balance) }}</a>
                                                @endif
                                            </li>
                                        </ul>
                                        <ul class="navbar-nav">
                                            <li
                                                class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private"
                                                    href="{{url('account')}}">Account</a>
                                            </li>
                                            <li
                                                class="nav-item component-navbar-nav-item component-navbar-private-nav-item">
                                                <a class="component-navbar-nav-link  component-navbar-nav-link__navbar-private"
                                                    href="{{url('logout')}}">Logout</a>
                                            </li>
                                        </ul>
                                    </div>
                                </div>
                            </nav>
                        </div>
                    </div>
                </div>
            </span>
            <span class="component_private_sidebar ">
                <div class="component-sidebar_wrapper">
                    <div
                        class="sidebar-block__left component-sidebar component-sidebar-with-navbar component_private_navbar editor__component-wrapper">
                        <div class="component-sidebar__menu">
                            <div class="component-sidebar__menu-logo">
                                <div class="component-navbar-brand component-sidebar__menu-brand">
                                    <p><span style="text-transform: uppercase"><span style="letter-spacing: 1.7px"><span
                                                    style="font-size: 24px"><strong
                                                        style="font-weight: bold">{{ $settings->site_name }}</strong></span></span></span>
                                    </p>
                                </div>
                            </div>
                            <ul class="sidebar-block__left-menu editor__component-wrapper">
                                @foreach ($menus as $key => $menu)
                                    @if (
                                        $menu->menu_url != 'api' &&
                                        $menu->menu_url != 'affiliates' &&
                                        $menu->menu_url != 'child-panels' &&
                                        $menu->menu_url != 'tickets' &&
                                        $menu->menu_url != 'dripfeeds' &&
                                        $menu->menu_url != 'subscriptions' &&
                                        $menu->menu_url != 'refills')
                                        @if($url==url('/').'/'.$menu->menu_url)
                                            <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                        @else
                                            <li class="component-sidebar__menu-item ">
                                        @endif
                                                <a class="component-sidebar__menu-item-link"
                                                    href="{{ url($menu->menu_url) }}">
                                                    {{ $menu->menu_name }}
                                                </a>
                                            </li>
                                        @elseif ($menu->menu_url == 'api' && $generalSettings->api_page == 1)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'tickets' && $generalSettings->ticket_system == 2)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'affiliates' && $generalSettings->affiliates_page == 1)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'child-panels' && $generalSettings->childpanels_page == 1 && $panelDetails->type != 'child')
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'dripfeeds' && $dripfeedsValue != 0)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'subscriptions' && $subscriptionValue != 0)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                        @elseif ($menu->menu_url == 'refills' && $refillValue != 0)
                                            @if($url==url('/').'/'.$menu->menu_url)
                                                <li class="component-sidebar__menu-item component-sidebar__menu-item-active">
                                                    @else
                                                    <li class="component-sidebar__menu-item ">
                                                        @endif
                                                    <a class="component-sidebar__menu-item-link"
                                                        href="{{ url($menu->menu_url) }}">
                                                        {{ $menu->menu_name }}
                                                    </a>
                                                </li>
                                            @endif
                                @endforeach
                            </ul>
                        </div>
                    </div>
                </div>
            </span>
        </div>
        @yield('content')
        
        <div id="notify-wrapper" class="alert alert-success mb-3 hidden" style="display: none;"></div>
    </div>
    <div class="modal fade" id="currency" tabindex="-1" aria-labelledby="exampleModalLabel16" aria-modal="true" role="dialog">
        <div class="modal-dialog modal-dialog-centered modal-sm" role="document">
            <div class="modal-content tx-14">
                <div class="modal-header">
                    <h6 class="modal-title" id="exampleModalLabel6">Change Currency</h6>
                    <div class="btn btn-sm btn-icon btn-active-color-primary" data-bs-dismiss="modal">
                        <span class="svg-icon svg-icon-1">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <rect opacity="0.5" x="6" y="17.3137" width="16" height="2" rx="1" transform="rotate(-45 6 17.3137)" fill="currentColor" />
                                <rect x="7.41422" y="6" width="16" height="2" rx="1" transform="rotate(45 7.41422 6)" fill="currentColor" />
                            </svg>
                        </span>
                    </div>
                </div>
                <div id="lang_list_viewport" style="overflow-y: auto;max-height: 200px;">
                    <?php
                    $currencies = get_all_currencies();
                    foreach($currencies as $currency) {
                    ?>
                        <div class="p-4">
                            <a href="{{route('change_currency')}}?action=currencys&id=<?php echo $currency->currency_id ?>"><?php echo $currency->currency_get ?>&nbsp;-&nbsp;<?php echo $currency->currency_symbol ?>&nbsp;-&nbsp;<?php echo $currency->currency_name ?></a>
                        </div>
                    <?php }  ?>
                </div>
                <div class="modal-footer" style="background: var(--bg1);">
                    <button type="button" class="btn btn-light tx-13" data-dismiss="modal" style="text-transform: uppercase;">Close</button>
                </div>
            </div>
        </div>
    </div>
    
        <script src="{{asset('assets/admin/plugins/global/plugins.bundle.js')}}"></script>
		<script src="{{asset('assets/admin/js/scripts.bundle.js')}}"></script>
        <script src="{{ asset('assets/classic/js/custom.js') }}" ></script>
        <script src="{{ asset('assets/classic/js/custom2.js') }}" ></script>

		<script src="{{asset('assets/admin/plugins/custom/fullcalendar/fullcalendar.bundle.js')}}"></script>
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
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap.min.js"></script>
        <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>
        <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>

		<script src="{{asset('assets/admin/js/widgets.bundle.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/widgets.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/apps/chat/chat.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/utilities/modals/upgrade-plan.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/utilities/modals/create-app.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/utilities/modals/new-target.js')}}"></script>
		<script src="{{asset('assets/admin/js/custom/utilities/modals/users-search.js')}}"></script>
        <script src="{{ asset('assets/js/sweetalert.min.js') }}"></script>
        <script src="{{ asset('assets/js/jquery.validate.min.js') }}"></script>
        <script src="{{ asset('assets/js/additional-methods.min.js') }}"></script>

        <script src="https://cdn.jsdelivr.net/npm/gasparesganga-jquery-loading-overlay@2.1.7/dist/loadingoverlay.min.js"></script>
        <script>
            $.LoadingOverlaySetup({
                size: '30',
                maxSize: '30',
                minSize: '30'
            });
        </script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.6-rc.0/js/select2.min.js"></script>
        <script src="https://www.schillmania.com/projects/snowstorm/snowstorm.js"></script>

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

        <script>
			$('document').ready(function(){

				var integrationData = {!! str_replace("'", "\'", json_encode($integrationData)) !!};
                
				if (
                    integrationData['whatsapp'] &&
                    integrationData['whatsapp']['status'] == 1 &&
                    (allow == 'All' || allow == 'Internal')
                ){
                    var allow = integrationData['whatsapp']['visibility'];
                    var authUser = "{{Auth::user()}}";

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

				if (integrationData['snowfall'] && integrationData['snowfall']['status'] == 1) {
                    var script = document.createElement('script');
                    script.src = "https://www.schillmania.com/projects/snowstorm/snowstorm.js";
                    script.onload = function () {
                        snowStorm.start();
                        snowStorm.snowColor = integrationData['snowfall']['color'];
                        snowStorm.flakesMaxActive = integrationData['snowfall']['max'];
                        snowStorm.followMouse = integrationData['snowfall']['follow'];
                        snowStorm.snowCharacter = integrationData['snowfall']['character'];
                    };
                    document.head.appendChild(script);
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
                if(e.target.className !== "menu-sub-dropdown")
                {
                    $(".menu-sub-dropdown").removeClass('show');
                }
            });

            $(document).ready(function () {
                window.Laravel = { routeName: "{{ Route::currentRouteName() }}" };
                var currentUrl = window.Laravel.routeName;

                $('.component-sidebar__menu-item a').each(function () {
                    if (currentUrl != null && currentUrl != "" && this.href.includes(currentUrl)) {
                        $(this).parent().addClass('component-sidebar__menu-item-active');
                    }else{
                        $(this).parent().removeClass('component-sidebar__menu-item-active');
                    }
                });
            });
        </script>
        @yield('script')

</body>
</html>
