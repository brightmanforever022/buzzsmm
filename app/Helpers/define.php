<?php

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\URL;

defined('_TIME') or define('_TIME', time());
$currenturl = url()->full();

if($currenturl != ""){
	$domain = explode('/', $currenturl);
	$domain = $domain[2];
}

$_SERVER['SERVER_NAME'] = '';
if($currenturl != ""){
	$domain = explode('/', $currenturl);
	$domainName = isset($domain[2]) ? $domain[2] : '';
	if (strpos($domainName, ':') !== false) {
		$domainName = explode(':', $domainName)[0];
	}
	if ($domainName === '127.0.0.1') {
		$domainName = 'localhost';
	}
	$_SERVER['SERVER_NAME'] = $domainName;
}
// $_SERVER['SERVER_NAME'] = "laravel.aularental.com";

$web_details = null;
try {
    $web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('domain', $_SERVER['SERVER_NAME'])->first();
} catch (\Exception $e) {
    $web_details = null;
}

if (!empty($web_details)) {
    Config::set('database.connections.mysql.database', $web_details->database_name);
    Config::set('database.connections.mysql.username', $web_details->database_user);
    Config::set('database.connections.mysql.password', $web_details->database_password);

    DB::purge('mysql');

    DB::setDefaultConnection('mysql');

    define('WEBSITE_ID', $web_details->id);
    define('RENEWAL_DATE', $web_details->renewal_date);
} else {
    define('WEBSITE_ID', '');
}

$settings = null;
try {
    if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
        $settings = DB::connection('mysql')->table(SETTING_TABLE)->where('website_id', WEBSITE_ID)->first();
    }
} catch (\Exception $e) {
    $settings = null;
}
if (!empty($settings)) {
    define('CURRENCY_ROUNDING', $settings->currency_rounding);
    define('DECIMAL_SEPARATOR', $settings->decimal_separator);
    define('CURRENCY_SEPARATOR', $settings->currency_separator);

    define('THEME', $settings->site_theme);
    define('SERVIS_SIRALAMA', $settings->servis_siralama);
} else {
    define('CURRENCY_ROUNDING', '');
    define('DECIMAL_SEPARATOR', '');
    define('CURRENCY_SEPARATOR', '');

    define('THEME', '');
    define('SERVIS_SIRALAMA', 'DESC');
}

define('URL', 'https://' . $_SERVER['SERVER_NAME']);

//full access
define('FULL_ACCESS','{"dashboard":"1","user":"1","user_add_user":"1","user_export_user":"1","user_send_broadcast":"1","orders":"1","orders_all_orders":"1","orders_subscriptions":"1","orders_dripfeeds":"1","orders_refills":"1","services":"1","services_add_services":"1","services_add_subscription":"1","services_add_category":"1","services_import_service":"1","payments":"1","payments_add_payments":"1","tickets":"1","tickets_add_tickets":"1","additionals":"1","additionals_reports":"1","additionals_bulk_tasks":"1","additionals_affiliates":"1","additionals_child_panels":"1","appearance":"1","appearance_integrations":"1","appearance_files":"1","appearance_pages":"1","appearance_notices":"1","appearance_blog":"1","settings":"1","settings_general":"1","settings_currency":"1","settings_seo":"1","settings_payment_method":"1","settings_bonuses":"1","settings_providers":"1","settings_notifications":"1","settings_ticket_settings":"1","settings_page_settings":"1","settings_affiliate":"1","settings_child_panel":"1"}');
