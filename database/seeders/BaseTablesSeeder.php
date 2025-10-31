<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BaseTablesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $dbName = env('DB_DATABASE', 'buzzsmm');
        
        if (!Schema::connection('mysql')->hasTable('themes')) {
            DB::connection('mysql')->statement("CREATE TABLE `themes` (
                `id` int NOT NULL AUTO_INCREMENT,
                `theme_name` varchar(255) NOT NULL,
                `theme_dirname` varchar(255) NOT NULL,
                `theme_extras` text,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }

        if (!Schema::connection('mysql')->hasTable('payment_methods')) {
            DB::connection('mysql')->statement("CREATE TABLE `payment_methods` (
                `id` int NOT NULL AUTO_INCREMENT,
                `currency_id` longtext NULL,
                `method_name` varchar(255) NOT NULL,
                `method_get` varchar(255) NOT NULL,
                `method_logo` text,
                `status` enum('1','2') NOT NULL DEFAULT '1',
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }

        if (!Schema::connection('mysql')->hasTable('pages')) {
            DB::connection('mysql')->statement("CREATE TABLE `pages` (
                `page_id` int NOT NULL AUTO_INCREMENT,
                `page_name` varchar(225) NOT NULL,
                `page_get` text,
                PRIMARY KEY (`page_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('primary')->hasTable('integrations')) {
            DB::connection('primary')->statement("CREATE TABLE `integrations` (
                `int_id` int NOT NULL AUTO_INCREMENT,
                `int_name` varchar(191) NOT NULL,
                `int_image` text NOT NULL,
                `int_desc` text NOT NULL,
                `code` varchar(191) NOT NULL,
                PRIMARY KEY (`int_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;");
        }

        if (!Schema::connection('mysql')->hasTable('integrations_data')) {
            DB::connection('mysql')->statement("CREATE TABLE `integrations_data` (
                `id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `int_id` int NOT NULL,
                `data` text NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;");
        }

        if (!Schema::connection('mysql')->hasTable('categories')) {
            DB::connection('mysql')->statement("CREATE TABLE `categories` (
                `category_id` int NOT NULL AUTO_INCREMENT,
                `website_id` int(11) NOT NULL,
                `category_name` text NOT NULL,
                `category_line` double NOT NULL,
                `category_type` enum('1','2') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '2',
                `category_secret` enum('1','2') NOT NULL DEFAULT '2',
                `category_icon` int(11) NOT NULL DEFAULT 1,
                `custom_icon_link` text DEFAULT NULL,
                PRIMARY KEY (`category_id`)
            ) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;");
        }

        if (!Schema::connection('mysql')->hasTable('clients')) {
            DB::connection('mysql')->statement("CREATE TABLE `clients` (
                `primary_client_id` int NOT NULL AUTO_INCREMENT,
                `client_id` int(11) NOT NULL,
                `website_id` int(11) NOT NULL,
                `name` varchar(255) DEFAULT NULL,
                `email` varchar(225) DEFAULT NULL,
                `username` varchar(225) NOT NULL,
                `password` text NOT NULL,
                `type` enum('user','admin') NOT NULL DEFAULT 'user',
                `telephone` varchar(225) DEFAULT NULL,
                `balance` decimal(15,4) NOT NULL DEFAULT 0.0000,
                `balance_type` enum('1','2') NOT NULL DEFAULT '2',
                `debit_limit` decimal(15,4) NOT NULL DEFAULT 0.0000,
                `spent` double NOT NULL DEFAULT 0,
                `register_date` datetime NOT NULL,
                `login_date` datetime DEFAULT NULL,
                `login_ip` varchar(255) DEFAULT NULL,
                `apikey` text NOT NULL,
                `tel_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
                `email_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
                `client_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF',
                `access` text DEFAULT NULL,
                `payments_access` text NOT NULL,
                `lang` varchar(255) NOT NULL DEFAULT 'en',
                `timezone` varchar(255) CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'Asia/Kolkata',
                `affiliate_id` varchar(191) NOT NULL DEFAULT '0',
                `referral_id` text DEFAULT NULL,
                `total_visits` int(11) NOT NULL DEFAULT 0,
                `pending_referrals` int(11) NOT NULL DEFAULT 0,
                `successful_referrals` int(11) NOT NULL DEFAULT 0,
                `affiliate_status` enum('0','1') NOT NULL DEFAULT '1',
                `available_earnings` decimal(15,4) NOT NULL DEFAULT 0.0000,
                `total_earnings` decimal(15,4) NOT NULL DEFAULT 0.0000,
                `total_commission` decimal(15,4) NOT NULL DEFAULT 0.0000,
                `referral_payments` int(11) NOT NULL DEFAULT 0,
                `broadcast_msg` text DEFAULT NULL,
                `theme_mode` enum('light','dark') NOT NULL DEFAULT 'light',
                `currency` int(11) NOT NULL DEFAULT 1,
                PRIMARY KEY (`primary_client_id`)
            ) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;");
        }

        if (!Schema::connection('mysql')->hasTable('services')) {
            DB::connection('mysql')->statement("CREATE TABLE `services` (
                `service_id` int NOT NULL AUTO_INCREMENT,
                `website_service_id` int DEFAULT NULL,
                `website_id` int NOT NULL,
                `service_api` int NOT NULL DEFAULT '0',
                `api_service` int NOT NULL DEFAULT '0',
                `api_servicetype` enum('1','2') NOT NULL DEFAULT '2',
                `api_detail` text,
                `refill_detail` text,
                `category_id` int NOT NULL,
                `service_line` double NOT NULL,
                `service_type` enum('1','2') NOT NULL DEFAULT '2',
                `service_package` enum('1','2','3','4','5','6','7','8','9','10','11','12','13','14','15','16','17') NOT NULL,
                `service_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin NOT NULL,
                `service_description` text CHARACTER SET utf8mb4 COLLATE utf8mb4_bin,
                `service_price` double NOT NULL DEFAULT '0',
                `service_min` double NOT NULL DEFAULT '0',
                `service_max` double NOT NULL DEFAULT '0',
                `service_refill` tinyint(1) NOT NULL DEFAULT '0',
                `service_cancel` int NOT NULL DEFAULT '0',
                `service_dripfeed` enum('1','2') NOT NULL DEFAULT '1',
                `service_autotime` double NOT NULL DEFAULT '0',
                `service_autopost` double NOT NULL DEFAULT '0',
                `service_speed` enum('1','2','3','4') NOT NULL,
                `want_username` enum('1','2') NOT NULL DEFAULT '1',
                `service_secret` enum('1','2') NOT NULL DEFAULT '2',
                `price_type` enum('normal','percent','amount') NOT NULL DEFAULT 'normal',
                `price_cal` text,
                `instagram_second` enum('1','2') NOT NULL DEFAULT '2',
                `start_count` enum('none','instagram_follower','instagram_photo','') NOT NULL,
                `instagram_private` enum('1','2') NOT NULL,
                `name_lang` text,
                `description_lang` text,
                `overflow` int NOT NULL DEFAULT '0',
                `downflow` int NOT NULL DEFAULT '0',
                `admin_note` text,
                PRIMARY KEY (`service_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('service_updates')) {
            DB::connection('mysql')->statement("CREATE TABLE `service_updates` (
                `id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `service_id` int NOT NULL,
                `update_msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
                `update_extra` text,
                `update_date` date NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('orders')) {
            DB::connection('mysql')->statement("CREATE TABLE `orders` (
                `primary_order_id` int NOT NULL AUTO_INCREMENT,
                `order_id` int NOT NULL,
                `website_id` int NOT NULL,
                `client_id` int NOT NULL,
                `service_id` int NOT NULL,
                `api_orderid` int NOT NULL DEFAULT '0',
                `order_error` text,
                `order_detail` text,
                `order_api` int NOT NULL DEFAULT '0',
                `api_serviceid` int NOT NULL DEFAULT '0',
                `api_charge` double NOT NULL DEFAULT '0',
                `api_currencycharge` double DEFAULT '1',
                `order_profit` double NOT NULL,
                `order_quantity` double NOT NULL,
                `order_extras` text,
                `order_charge` double NOT NULL,
                `dripfeed` enum('1','2','3') DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
                `dripfeed_id` double NOT NULL DEFAULT '0',
                `subscriptions_id` double NOT NULL DEFAULT '0',
                `subscriptions_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF',
                `dripfeed_totalcharges` double DEFAULT NULL,
                `dripfeed_runs` double DEFAULT NULL,
                `dripfeed_delivery` double NOT NULL DEFAULT '0',
                `dripfeed_interval` double DEFAULT NULL,
                `dripfeed_totalquantity` double DEFAULT NULL,
                `dripfeed_status` enum('active','completed','canceled') NOT NULL DEFAULT 'active',
                `order_url` text NOT NULL,
                `order_start` double NOT NULL DEFAULT '0',
                `order_finish` double NOT NULL DEFAULT '0',
                `order_remains` double NOT NULL DEFAULT '0',
                `order_create` datetime NOT NULL,
                `order_complete` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `order_status` enum('pending','inprogress','completed','partial','processing','canceled') NOT NULL DEFAULT 'pending',
                `subscriptions_status` enum('active','paused','completed','canceled','expired','limit') NOT NULL DEFAULT 'active',
                `subscriptions_username` text,
                `subscriptions_posts` double DEFAULT NULL,
                `subscriptions_delivery` double NOT NULL DEFAULT '0',
                `subscriptions_delay` double DEFAULT NULL,
                `subscriptions_min` double DEFAULT NULL,
                `subscriptions_max` double DEFAULT NULL,
                `subscriptions_expiry` date DEFAULT NULL,
                `is_refill` enum('true','false') NOT NULL DEFAULT 'false',
                `last_check` datetime NOT NULL,
                `order_where` enum('site','api') NOT NULL DEFAULT 'site',
                `updated_at` datetime DEFAULT NULL,
                `created_at` datetime DEFAULT NULL,
                PRIMARY KEY (`primary_order_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('payments')) {
            DB::connection('mysql')->statement("CREATE TABLE `payments` (
                `primary_payment_id` int NOT NULL AUTO_INCREMENT,
                `payment_id` int NOT NULL,
                `website_id` int NOT NULL,
                `client_id` int NOT NULL DEFAULT '0',
                `client_balance` double NOT NULL DEFAULT '0',
                `payment_amount` double NOT NULL DEFAULT '0',
                `payment_privatecode` double DEFAULT NULL,
                `payment_method` int NOT NULL DEFAULT '-1',
                `payment_status` enum('1','2','3') NOT NULL DEFAULT '1',
                `payment_delivery` enum('1','2') NOT NULL DEFAULT '1',
                `payment_note` text,
                `payment_mode` enum('Manuel','Otomatik') NOT NULL DEFAULT 'Otomatik',
                `payment_create_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `payment_update_date` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
                `payment_ip` varchar(225) DEFAULT NULL,
                `payment_extra` text,
                `payment_bank` int NOT NULL DEFAULT '0',
                PRIMARY KEY (`primary_payment_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('payment_methods_details')) {
            DB::connection('mysql')->statement("CREATE TABLE `payment_methods_details` (
                `id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `method_id` int NOT NULL,
                `method_min` double NOT NULL DEFAULT '1',
                `method_max` double NOT NULL DEFAULT '1000',
                `method_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF',
                `method_extras` text,
                `method_line` double NOT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('service_api')) {
            DB::connection('mysql')->statement("CREATE TABLE `service_api` (
                `id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `api_name` varchar(225) NOT NULL,
                `api_url` text NOT NULL,
                `api_key` varchar(225) NOT NULL,
                `api_type` int NOT NULL DEFAULT '1',
                `api_limit` double NOT NULL DEFAULT '0',
                `currency` enum('INR','USD','EUR') DEFAULT NULL,
                `api_alert` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> Gönder, 1 -> Gönderildi',
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('mysql')->hasTable('refill')) {
            DB::connection('mysql')->statement("CREATE TABLE `refill` (
                `refill_id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `refill_order_id` int NOT NULL,
                `refill_api_order_id` int NOT NULL,
                `refill_client_id` int NOT NULL,
                `refill_service_id` int NOT NULL,
                `refill_mode` enum('manual','auto') COLLATE utf8mb3_unicode_ci NOT NULL,
                `refill_status` varchar(190) COLLATE utf8mb3_unicode_ci NOT NULL,
                `last_updated` datetime NOT NULL,
                `refill_created` datetime NOT NULL,
                PRIMARY KEY (`refill_id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;");
        }

        if (!Schema::connection('mysql')->hasTable('menus')) {
            DB::connection('mysql')->statement("CREATE TABLE `menus` (
                `menu_id` int NOT NULL AUTO_INCREMENT,
                `menu_name` text NOT NULL,
                `menu_url` text,
                `menu_show` enum('public','signed') NOT NULL,
                `menu_icon` text,
                PRIMARY KEY (`menu_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;");
        }

        if (!Schema::connection('mysql')->hasTable('menus_content')) {
            DB::connection('mysql')->statement("CREATE TABLE `menus_content` (
                `menu_content_id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `menu_id` int NOT NULL DEFAULT '0',
                `menu_content_name` text NOT NULL,
                `menu_position` int NOT NULL,
                `menu_content_url` text NOT NULL,
                `menu_content_type` enum('default','custom') NOT NULL DEFAULT 'default',
                `menu_show_type` enum('public','signed') NOT NULL,
                `menu_content_icon` text,
                `custom_page_id` int NOT NULL,
                PRIMARY KEY (`menu_content_id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;");
        }

        if (!Schema::connection('mysql')->hasTable('settings')) {
            DB::connection('mysql')->statement("CREATE TABLE `settings` (
                `id` int NOT NULL AUTO_INCREMENT,
                `website_id` int NOT NULL,
                `site_seo` text NOT NULL,
                `site_title` text,
                `site_description` text,
                `site_keywords` text,
                `site_logo` text,
                `site_name` text,
                `site_currency` varchar(2555) NOT NULL DEFAULT 'USD',
                `site_currency_icon` varchar(191) DEFAULT '$',
                `favicon` text,
                `site_language` varchar(225) NOT NULL DEFAULT 'en',
                `site_theme` text NOT NULL DEFAULT 'simple',
                `site_theme_alt` text,
                `theme_mode` enum('light','dark') DEFAULT NULL,
                `recaptcha` enum('1','2') NOT NULL DEFAULT '1',
                `recaptcha_key` text,
                `recaptcha_secret` text,
                `custom_header` text,
                `custom_footer` text,
                `ticket_system` enum('1','2') NOT NULL DEFAULT '2',
                `max_open_tickets` int NOT NULL DEFAULT '2',
                `ticket_auto_reply` enum('1','2') NOT NULL DEFAULT '1',
                `register_page` enum('1','2') NOT NULL DEFAULT '2',
                `service_speed` enum('1','2') NOT NULL DEFAULT '1',
                `service_list` enum('1','2') NOT NULL DEFAULT '1',
                `service_updates_modal` int NOT NULL DEFAULT '1',
                `dolar_charge` double NOT NULL DEFAULT '1',
                `euro_charge` double NOT NULL DEFAULT '1',
                `smtp_user` text,
                `smtp_pass` text,
                `smtp_server` text,
                `smtp_port` varchar(225) DEFAULT NULL,
                `smtp_protocol` enum('0','ssl','tls') NOT NULL DEFAULT 'ssl',
                `alert_type` enum('1','2','3') NOT NULL DEFAULT '2',
                `alert_newbankpayment` enum('1','2') NOT NULL DEFAULT '2',
                `alert_newmanuelservice` enum('1','2') NOT NULL DEFAULT '2',
                `alert_newticket` enum('1','2') NOT NULL DEFAULT '2',
                `alert_apibalance` enum('1','2') NOT NULL DEFAULT '2',
                `alert_serviceapialert` enum('1','2') NOT NULL DEFAULT '2',
                `sms_provider` varchar(225) DEFAULT NULL,
                `sms_title` varchar(225) DEFAULT NULL,
                `sms_user` varchar(225) DEFAULT NULL,
                `sms_pass` varchar(225) DEFAULT NULL,
                `sms_validate` enum('0','1') NOT NULL DEFAULT '0',
                `admin_mail` varchar(225) DEFAULT NULL,
                `admin_telephone` varchar(225) DEFAULT NULL,
                `resetpass_page` enum('1','2') NOT NULL DEFAULT '1',
                `resetpass_sms` enum('1','2') NOT NULL DEFAULT '2',
                `resetpass_email` enum('1','2') NOT NULL DEFAULT '1',
                `site_maintenance` enum('1','2') NOT NULL DEFAULT '2',
                `servis_siralama` varchar(255) NOT NULL DEFAULT 'DESC',
                `bronz_statu` int NOT NULL DEFAULT '0',
                `silver_statu` int NOT NULL DEFAULT '0',
                `gold_statu` int NOT NULL DEFAULT '0',
                `bayi_statu` int NOT NULL DEFAULT '0',
                `ns1` varchar(191) DEFAULT NULL,
                `ns2` varchar(191) DEFAULT NULL,
                `childpanel_price` double DEFAULT NULL,
                `affiliate_commission` int NOT NULL DEFAULT '0',
                `affiliate_payout` decimal(15,4) NOT NULL DEFAULT '1.0000',
                `affiliate_payout_type` enum('auto','manual') NOT NULL DEFAULT 'manual',
                `currency_separator` enum('comma','dot','space','star') NOT NULL DEFAULT 'comma',
                `decimal_separator` enum('dot','comma','space','star') NOT NULL DEFAULT 'dot',
                `currency_rounding` int NOT NULL DEFAULT '4',
                `service_fromat_type` int DEFAULT '1',
                `service_format` varchar(190) NOT NULL DEFAULT '[service.name] Min: [service.min] Max: [service.max]',
                `api_page` int NOT NULL DEFAULT '1',
                `childpanels_page` int NOT NULL DEFAULT '1',
                `affiliates_page` int NOT NULL DEFAULT '1',
                `register_page_number` int NOT NULL DEFAULT '1',
                `register_page_name` int NOT NULL DEFAULT '1',
                `register_page_email` int NOT NULL DEFAULT '1',
                `register_page_terms` int NOT NULL DEFAULT '1',
                `providers_page_password` text,
                `custom_color` text,
                `terms_policy` text NOT NULL DEFAULT '',
                `homepage_title` varchar(100) DEFAULT NULL,
                `homepage_desc` text DEFAULT NULL,
                `new_order_comman_search` varchar(255) DEFAULT NULL,
                `google_login_enabled` tinyint(1) DEFAULT 0,
                `google_client_id` varchar(255) DEFAULT NULL,
                `google_client_secret` varchar(255) DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;");
        }

        if (!Schema::connection('primary')->hasTable('panel_orders')) {
            DB::connection('primary')->statement("CREATE TABLE `panel_orders` (
                `id` int NOT NULL AUTO_INCREMENT,
                `ids` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
                `plan_id` int NOT NULL DEFAULT '1',
                `uid` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
                `parent_website_id` int NOT NULL DEFAULT '0',
                `cust_id` int NOT NULL DEFAULT '0',
                `domain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
                `username` text COLLATE utf8mb4_unicode_ci NOT NULL,
                `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
                `currency` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'USD',
                `charge` decimal(15,4) DEFAULT NULL,
                `cpanel_username` text COLLATE utf8mb4_unicode_ci,
                `database_name` varchar(255) DEFAULT NULL,
                `database_user` varchar(255) DEFAULT NULL,
                `database_password` varchar(255) DEFAULT NULL,
                `status` enum('active','completed','processing','inprogress','pending','partial','canceled','refunded','awaiting','error','fail','unpaid','renewal') COLLATE utf8mb4_unicode_ci DEFAULT 'active',
                `note` text COLLATE utf8mb4_unicode_ci,
                `type` enum('rental','child') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rental',
                `renewal_date` datetime NOT NULL,
                `suspension_date` date DEFAULT NULL,
                `changed` datetime DEFAULT NULL,
                `created` datetime DEFAULT NULL,
                PRIMARY KEY (`id`)
            ) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;");
        }

        $domain = parse_url(env('APP_URL', 'http://localhost'), PHP_URL_HOST) ?: 'localhost';
        $existing = DB::connection('primary')->table('panel_orders')->where('domain', $domain)->first();
        
        if (!$existing) {
            DB::connection('primary')->table('panel_orders')->insert([
                'plan_id' => 1,
                'domain' => $domain,
                'username' => 'admin',
                'password' => bcrypt('password'),
                'currency' => 'USD',
                'database_name' => $dbName,
                'database_user' => env('DB_USERNAME', 'root'),
                'database_password' => env('DB_PASSWORD', ''),
                'status' => 'active',
                'type' => 'rental',
                'renewal_date' => now()->addYear(),
                'created' => now(),
                'changed' => now(),
            ]);
            
            $panelOrderId = DB::connection('primary')->getPdo()->lastInsertId();
        }

        if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
            $existingSettings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
            
            if (!$existingSettings && Schema::connection('mysql')->hasTable('settings')) {
                DB::connection('mysql')->table('settings')->insert([
                    'website_id' => WEBSITE_ID,
                    'site_seo' => '',
                    'site_title' => 'BuzzSMM',
                    'site_description' => 'Social Media Marketing Panel',
                    'site_currency' => 'USD',
                    'site_currency_icon' => '$',
                    'site_language' => 'en',
                    'site_theme' => 'simple',
                    'recaptcha' => '1',
                    'ticket_system' => '2',
                    'max_open_tickets' => 2,
                    'ticket_auto_reply' => '1',
                    'register_page' => '2',
                    'service_speed' => '1',
                    'service_list' => '1',
                    'service_updates_modal' => 1,
                    'dolar_charge' => 1,
                    'euro_charge' => 1,
                    'smtp_protocol' => 'ssl',
                    'alert_type' => '2',
                    'alert_newbankpayment' => '2',
                    'alert_newmanuelservice' => '2',
                    'alert_newticket' => '2',
                    'alert_apibalance' => '2',
                    'alert_serviceapialert' => '2',
                    'sms_validate' => '0',
                    'resetpass_page' => '1',
                    'resetpass_sms' => '2',
                    'resetpass_email' => '1',
                    'site_maintenance' => '2',
                    'servis_siralama' => 'DESC',
                    'bronz_statu' => 0,
                    'silver_statu' => 0,
                    'gold_statu' => 0,
                    'bayi_statu' => 0,
                    'affiliate_commission' => 0,
                    'affiliate_payout' => 1.0000,
                    'affiliate_payout_type' => 'manual',
                    'currency_separator' => 'comma',
                    'decimal_separator' => 'dot',
                    'currency_rounding' => 4,
                    'service_fromat_type' => 1,
                    'service_format' => '[service.name] Min: [service.min] Max: [service.max]',
                    'api_page' => 1,
                    'childpanels_page' => 1,
                    'affiliates_page' => 1,
                    'register_page_number' => 1,
                    'register_page_name' => 1,
                    'register_page_email' => 1,
                    'register_page_terms' => 1,
                    'terms_policy' => '',
                ]);
            }
        }

        echo "✅ Base tables created successfully!\n";
    }
}

