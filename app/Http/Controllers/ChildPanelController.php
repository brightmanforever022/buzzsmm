<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Setting;
use App\Models\PanelOrder;
use App\Models\PanelPlan;
use App\Models\ChildPanel;
use App\Models\PanelLog;
use App\Models\PanelInvoice;
use App\Models\ClientReport;
use App\Models\Menus;
use App\Models\Pages;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\ServiceApi;
use App\Models\SocialIcons;
use App\Services\EmailService;
use Illuminate\Support\Facades\Validator;
use DB;
use Illuminate\Database\Console\DbCommand;
use Illuminate\Support\Facades\DB as FacadesDB;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Lang;
use stdClass;

class ChildPanelController extends Controller
{
	private EmailService $emailService;

	/**
	 * Create a new controller instance.
	 *
	 * @param EmailService $emailService
	 * @return void
	 */
	public function __construct(EmailService $emailService)
	{
		$this->middleware('auth');

		$this->emailService = $emailService;
	}

	/**
	 * Show the application dashboard.
	 *
	 * @return \Illuminate\Contracts\Support\Renderable
	 */
	public function index(Request $request)
	{

		$panelDetails = PanelOrder::find(WEBSITE_ID);
		if ($panelDetails->type != 'child') {
			if (Auth::guard('web')->check()) {

				$user =  Auth::guard('web')->user();

				$settings = Setting::where("website_id", WEBSITE_ID)->first();
				if ($settings->childpanels_page == 2) {
					return redirect()->route('neworder');
				}

				$currency_detail = current_currency();
				$currency_symbol = $currency_detail->currency_symbol;
				$currency_value = $currency_detail->currency_value;

				if (empty($currency_detail->currency_value)) {
					$currency_detail->currency_value = 1;
				}
				$curr = $currency_detail->currency_value;

				$admin_details = PanelOrder::where("id", WEBSITE_ID)->first();


				if ($settings->childpanel_price == "0" || empty($settings->childpanel_price)) {

					$plan = PanelPlan::where("id", 1)->first();
					$settings->childpanel_price = $plan->price;
				}

				$panel_logs = PanelOrder::where("uid", $admin_details->uid)
					->where("type", "child")
					->where("cust_id", $user->client_id)
					->get();

				$pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
					->where('pages.page_get', "child-panels")
					->where('pages_content.website_id', WEBSITE_ID)
					->first();
					if($settings->site_theme){
				return view($settings->site_theme.'.childpanel', compact('panel_logs', 'settings', 'admin_details', 'pageContent', 'currency_detail'));
					}else{
						return view('childpanel', compact('panel_logs', 'settings', 'admin_details', 'pageContent', 'currency_detail'));
					}
			} else {
				return redirect('login');
			}
		} else {
			return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
		}
	}

	public function renew(Request $request)
	{

		$user =  Auth::guard('web')->user();
		$website_settings = website_settings();
		$renewal_date = date("Y-m-d");

		$renew_id = $request->renew_id;

		$childorders = PanelOrder::where("id", $renew_id)->where("parent_website_id", WEBSITE_ID)->first();

		if ($user->balance < $website_settings->childpanel_price) {

			$updateArr = ['status' => "renewal"];

			PanelOrder::where("id", $renew_id)->where("parent_website_id", WEBSITE_ID)->update($updateArr);

			return redirect()->route('child-panels')->with('error', "Your Balance is not enough.");
		} else {
			$renewal_date = date("Y-m-d", strtotime("+1 month", strtotime(date("Y-m-d"))));

			$price = $website_settings->childpanel_price;
			$updateArr = ['status' => "unpaid", "renewal_date" => $renewal_date];

			$insert = PanelOrder::where("id", $renew_id)->where("parent_website_id", WEBSITE_ID)->update($updateArr);

			$update = User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update(["balance" => ($user->balance - $price), "spent" => ($user->spent + $price)]);

			// $insertArr = [
			// 	"client_id" => $user->client_id,
			// 	"action" => "Child Panel Renewed with id : " . $renew_id . ", ip : " . GetIP() . ", date : " . date("Y-m-d H:i:s"),
			// 	"report_ip" => GetIP(),
			// 	"report_date" => date("Y-m-d H:i:s"),
			// 	"website_id" => WEBSITE_ID
			// ];

			// $insert2 = ClientReport::create($insertArr);
			if ($insert && $update) {
				return redirect()->route('child-panels')->with('success', "Child Panel has been renewed.");
			}
			return redirect()->route('child-panels')->with('error', "There was some problem with renewal.");
		}
	}

	public function order(Request $request)
	{

		$panelInfo = PanelOrder::find(WEBSITE_ID);
		$this->validate($request, [
			'domain' => 'required',
			'currency' => 'required',
			'username' => 'required',
			'password' => 'min:6|required_with:password_confirm|same:password_confirm',
			'password_confirm' => 'required'
		]);


		$ip               = GetIP();
		$domain           = $request->domain;
		$currency         = $request->currency;
		$username         = $request->username;
		$password         = $request->password;
		$re_password      = $request->password_confirm;

		$renewal_date = date("Y-m-d", strtotime("+1 month", strtotime(date("Y-m-d"))));

		$user =  Auth::guard('web')->user();

		$plan = PanelPlan::where("id", 1)->first();

		$settings = Setting::where("website_id", WEBSITE_ID)->first();

		if ($settings->childpanel_price == "0" || empty($settings->childpanel_price)) {
			$price = $plan->price;
		} else {
			$price = $settings->childpanel_price;
		}

		$provider = PanelOrder::where("id", WEBSITE_ID)->first();
		if ($user->balance < $settings->childpanel_price) {

			return redirect()->route('child-panels')->with('error', "Your Balance is not enough.");
		} else {

			$insertArr = [
				'plan_id' => 1,
				"ids" => md5(time()),
				"uid" => $provider->uid,
				"parent_website_id" => WEBSITE_ID,
				"charge" => $plan->price,
				"type" => "child",
				"cust_id" => $user->client_id,
				"domain" => $domain,
				"currency" => $currency,
				"username" => $username,
				"password" => $password,
				"renewal_date" => $renewal_date,
				"changed" => date("Y.m.d H:i:s"),
				"created" => date("Y.m.d H:i:s")
			];

			$insert = PanelOrder::create($insertArr);
			$last_id = $insert->id;

			$insertArr = [
				"ids" => md5(time()),
				"order_id" => $last_id,
				"uid" => $provider->uid,
				"invoice_description" => "First invoice for " . $domain,
				"invoice_charge" => $plan->price,
				"create_cpanel" => 1,
				"changed" => date("Y.m.d H:i:s"),
				"created" => date("Y.m.d H:i:s")
			];
			$insert2 = PanelInvoice::create($insertArr);

			$updateArr = ["balance" => ($user->balance - $price), "spent" => ($user->balance + $price)];

			$update = User::where("client_id", $user->client_id)->update($updateArr);

			$insertArr = [
				"client_id" => $user->client_id,
				"action" => "New Child Panel Order with id : " . $last_id,
				"report_ip" => GetIP(),
				"report_date" => date("Y-m-d H:i:s"),
				"website_id" => WEBSITE_ID
			];

			$insert3 = ClientReport::create($insertArr);
			if ($insert && $insert2 && $update && $insert3) {
				// if child panel created then send mail to client
				$generalSettings = Setting::where('website_id', WEBSITE_ID)->first();

				// send child pael details mail
				$data = [
					'email_to' => $user->email,
					'from_email' => $generalSettings->admin_mail,
					'from_name' => $generalSettings->site_name,
					'reply_to_email' => $generalSettings->admin_mail,
					'reply_to_name' => $generalSettings->site_name,
					'subject' => 'New Child Panel Created',
					'email_template' => 'childPanelDetails',
					'content' => "New Child Panel Order with id : " . $last_id,
				];
				$smtpConfig = [
					"host"  => $generalSettings->smtp_server,
					"port"  => $generalSettings->smtp_port,
					"username"  => $generalSettings->smtp_user,
					"password"  => $generalSettings->smtp_pass,
					"encryption" => $generalSettings->smtp_protocol,
				];
				//$this->emailService->sendEmail($data, $smtpConfig);

				$time = time();

				$database_name = 'panel_' . $time;

				$dbcreation = FacadesDB::statement('CREATE DATABASE ' . $database_name);

				if ($dbcreation) {
					$childpanel = PanelOrder::find($last_id);
					// $childpanel->update(['database_name' => $database_name, 'database_user' => 'root', 'database_password' => 'ssaqj!].*DBwX4V~FX[MMMdssaqj']);
					$childpanel->database_name = $database_name;
					$childpanel->database_user = "root";
					$childpanel->database_password = "ssaqj!].*DBwX4V~FX[MMMdssaqj";
					$childpanel->save();
				}

				$api_providers = "CREATE TABLE `$database_name`.`api_providers` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `ids` text DEFAULT NULL,
				  `uid` int(11) DEFAULT NULL,
				  `name` text DEFAULT NULL,
				  `url` varchar(255) DEFAULT NULL,
				  `key` text DEFAULT NULL,
				  `type` varchar(100) NOT NULL DEFAULT 'standard',
				  `balance` decimal(15,5) DEFAULT NULL,
				  `currency_code` varchar(10) DEFAULT NULL,
				  `description` text DEFAULT NULL,
				  `status` int(1) NOT NULL DEFAULT 1,
				  `created` datetime DEFAULT NULL,
				  `changed` datetime DEFAULT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
				FacadesDB::statement($api_providers);

				$bank_accounts = "CREATE TABLE `$database_name`.`bank_accounts` (
                    `id` int NOT NULL AUTO_INCREMENT,
                    `website_id` int(11) NOT NULL,
                    `bank_name` varchar(225) NOT NULL,
                    `bank_sube` varchar(225) NOT NULL,
                    `bank_hesap` varchar(225) NOT NULL,
                    `bank_iban` text NOT NULL,
                    `bank_alici` varchar(225) NOT NULL,
                    PRIMARY KEY (`id`)
                  ) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($bank_accounts);

				$blog = "CREATE TABLE `$database_name`.`blog` (
					  `post_id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int(11) NOT NULL,
					  `post_url` text NOT NULL,
					  `post_title` text NOT NULL,
					  `post_preview_image` text NOT NULL,
					  `post_content_short` text NOT NULL,
					  `post_content_full` text NOT NULL,
					  `post_visibility` int(11) NOT NULL DEFAULT 1,
					  `seo_page_title` text DEFAULT NULL,
					  `meta_keywords` text DEFAULT NULL,
					  `meta_robots` text DEFAULT NULL,
					  `meta_description` text DEFAULT NULL,
					  `custom_header` text DEFAULT NULL,
					  PRIMARY KEY (`post_id`)
					) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;";
				FacadesDB::statement($blog);

				$bug_reports = "CREATE TABLE `$database_name`.`bug_reports` (
					  `bug_id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int(11) NOT NULL,
					  `bug_title` text NOT NULL,
					  `bug_desc` text NOT NULL,
					  `screenshots` text DEFAULT NULL,
					  `bug_status` enum('pending','inprogress','solved','') NOT NULL DEFAULT 'pending',
					  `bug_date` datetime NOT NULL,
					  PRIMARY KEY (`bug_id`)
					) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;";
				FacadesDB::statement($bug_reports);

				$bulk_tasks = "CREATE TABLE `$database_name`.`bulk_tasks` (
					  `task_id` int NOT NULL AUTO_INCREMENT,
					  `task_type` varchar(191) NOT NULL,
					  `website_id` int(11) NOT NULL,
					  `task_extras` text DEFAULT NULL,
					  `task_status` int(11) NOT NULL DEFAULT 0,
					  `task_create_date` datetime NOT NULL,
					  PRIMARY KEY (`task_id`)
					) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;";
				FacadesDB::statement($bulk_tasks);


				$bulk_tasks_logs = "CREATE TABLE `$database_name`.`bulk_tasks_logs` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `log_task_id` int(11) NOT NULL,
				  `website_id` int(11) NOT NULL,
				  `log_task_type` varchar(191) NOT NULL,
				  `task_desc` text NOT NULL,
				  `log_date` datetime NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;";
				FacadesDB::statement($bulk_tasks_logs);


				$categories = "CREATE TABLE `$database_name`.`categories` (
					  `category_id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int(11) NOT NULL,
					  `category_name` text NOT NULL,
					  `category_line` double NOT NULL,
					  `category_type` enum('1','2') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL DEFAULT '2',
					  `category_secret` enum('1','2') NOT NULL DEFAULT '2',
					  `category_icon` int(11) NOT NULL DEFAULT 1,
					  `custom_icon_link` text DEFAULT NULL,
					  PRIMARY KEY (`category_id`)
					) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;";
				FacadesDB::statement($categories);


				$childpanels = "CREATE TABLE `$database_name`.`childpanels` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int(11) NOT NULL,
					  `client_id` int(11) NOT NULL,
					  `domain` varchar(191) NOT NULL,
					  `currency` varchar(191) NOT NULL,
					  `child_username` varchar(191) NOT NULL,
					  `child_password` varchar(191) NOT NULL,
					  `charge` double NOT NULL,
					  `status` enum('active','terminated','disabled') CHARACTER SET utf8 COLLATE utf8_general_ci NOT NULL,
					  `renewal_date` date NOT NULL,
					  `date_created` datetime NOT NULL,
					   PRIMARY KEY (`id`)
					) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_unicode_ci;";
				FacadesDB::statement($childpanels);


				$clients = "CREATE TABLE `$database_name`.`clients` (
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
					  `tel_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF	',
					  `email_type` enum('1','2') NOT NULL DEFAULT '1' COMMENT '2 -> ON, 1 -> OFF	',
					  `client_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF	',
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
					) ENGINE=InnoDB DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($clients);


				$clients_category = "CREATE TABLE `$database_name`.`clients_category` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int(11) NOT NULL,
				  `client_id` int(11) NOT NULL,
				  `category_id` int(11) NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($clients_category);


				$clients_price = "CREATE TABLE `$database_name`.`clients_price` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int(11) NOT NULL,
				  `client_id` int(11) NOT NULL,
				  `service_id` int(11) NOT NULL,
				  `service_price` double NOT NULL,
				  `client_price_type` enum('fixed','percent') NOT NULL DEFAULT 'fixed',
				  `price_percent` int(11) NOT NULL DEFAULT 100,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($clients_price);


				$clients_service = "CREATE TABLE `$database_name`.`clients_service` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int(11) NOT NULL,
				  `client_id` int(11) NOT NULL,
				  `service_id` int(11) NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($clients_service);


				$client_report = "CREATE TABLE `$database_name`.`client_report` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int(11) NOT NULL,
				  `client_id` int(11) NOT NULL,
				  `action` text NOT NULL,
				  `report_ip` varchar(225) NOT NULL,
				  `report_date` datetime NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM DEFAULT CHARSET=utf8 COLLATE=utf8_general_ci;";
				FacadesDB::statement($client_report);


				$currency = "CREATE TABLE `$database_name`.`currency` (
				  `currency_id` int NOT NULL AUTO_INCREMENT,
				  `currency_name` varchar(191) NOT NULL,
				  `currency_symbol` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
				  `currency_get` varchar(191) NOT NULL,
				  `currency_value` float(15,2) NOT NULL COMMENT 'this currency value in 1 USD',
				  `currency_status` int NOT NULL DEFAULT '0',
				  PRIMARY KEY (`currency_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($currency);


				$faqs = "CREATE TABLE `$database_name`.`faqs` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_general_ci,
			  `uid` int DEFAULT NULL,
			  `question` text COLLATE utf8mb4_general_ci,
			  `answer` longtext COLLATE utf8mb4_general_ci,
			  `sort` int DEFAULT NULL,
			  `status` int DEFAULT '1',
			  `created` datetime DEFAULT NULL,
			  `changed` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($faqs);


				$files = "CREATE TABLE `$database_name`.`files` (
				  `file_id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int NOT NULL,
				  `file_name` text COLLATE utf8mb3_unicode_ci NOT NULL,
				  `file_link` text COLLATE utf8mb3_unicode_ci NOT NULL,
				  PRIMARY KEY (`file_id`)
				) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;";
				FacadesDB::statement($files);

				$general_custom_page = "CREATE TABLE `$database_name`.`general_custom_page` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_general_ci,
			  `pid` int DEFAULT '1',
			  `position` int DEFAULT '0',
			  `name` text COLLATE utf8mb4_general_ci,
			  `slug` text COLLATE utf8mb4_general_ci,
			  `image` text COLLATE utf8mb4_general_ci,
			  `description` longtext COLLATE utf8mb4_general_ci,
			  `content` longtext COLLATE utf8mb4_general_ci,
			  `status` int DEFAULT '1',
			  `changed` datetime DEFAULT NULL,
			  `created` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_custom_page);


				$general_file_manager = "CREATE TABLE `$database_name`.`general_file_manager` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `ids` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `uid` int DEFAULT NULL,
				  `file_name` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `file_type` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `file_ext` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `file_size` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `is_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci,
				  `image_width` int DEFAULT NULL,
				  `image_height` int DEFAULT NULL,
				  `created` datetime DEFAULT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($general_file_manager);


				$general_lang = "CREATE TABLE `$database_name`.`general_lang` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `ids` varchar(100) DEFAULT NULL,
				  `lang_code` varchar(10) DEFAULT NULL,
				  `slug` text,
				  `value` text,
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($general_lang);


				$general_lang_list = "CREATE TABLE `$database_name`.`general_lang_list` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` varchar(225) DEFAULT NULL,
			  `code` varchar(10) DEFAULT NULL,
			  `country_code` varchar(225) DEFAULT NULL,
			  `is_default` int DEFAULT NULL,
			  `status` int DEFAULT NULL,
			  `created` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($general_lang_list);

				$general_news = "CREATE TABLE `$database_name`.`general_news` (
			  `id` int unsigned NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_unicode_ci,
			  `uid` int DEFAULT NULL,
			  `type` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
			  `description` text COLLATE utf8mb4_unicode_ci,
			  `status` int DEFAULT '1',
			  `created` datetime DEFAULT NULL,
			  `expiry` datetime DEFAULT NULL,
			  `changed` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`),
			  KEY `tickets_user_id_foreign` (`uid`)
			) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
				FacadesDB::statement($general_news);

				$general_options = "CREATE TABLE `$database_name`.`general_options` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `name` text COLLATE utf8mb4_general_ci,
			  `value` longtext COLLATE utf8mb4_general_ci,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_options);


				$general_purchase = "CREATE TABLE `$database_name`.`general_purchase` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `ids` text COLLATE utf8mb4_general_ci,
				  `pid` text COLLATE utf8mb4_general_ci,
				  `purchase_code` text COLLATE utf8mb4_general_ci,
				  `version` text COLLATE utf8mb4_general_ci,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_purchase);


				$general_sessions = "CREATE TABLE `$database_name`.`general_sessions` (
				  `id` varchar(128) NOT NULL,
				  `ip_address` varchar(45) NOT NULL,
				  `timestamp` int unsigned NOT NULL DEFAULT '0',
				  `data` blob NOT NULL,
				  KEY `ci_sessions_timestamp` (`timestamp`)
				) ENGINE=MyISAM DEFAULT CHARSET=latin1;";
				FacadesDB::statement($general_sessions);

				$general_subscribers = "CREATE TABLE `$database_name`.`general_subscribers` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_general_ci,
			  `first_name` text COLLATE utf8mb4_general_ci,
			  `last_name` text COLLATE utf8mb4_general_ci,
			  `email` text COLLATE utf8mb4_general_ci,
			  `ip` text COLLATE utf8mb4_general_ci,
			  `country` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `changed` datetime DEFAULT NULL,
			  `created` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_subscribers);

				$general_transaction_logs = "CREATE TABLE `$database_name`.`general_transaction_logs` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_general_ci,
			  `uid` int DEFAULT NULL,
			  `payer_email` varchar(255) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `type` text COLLATE utf8mb4_general_ci,
			  `transaction_id` text COLLATE utf8mb4_general_ci,
			  `invoice_id` int NOT NULL,
			  `txn_fee` double DEFAULT NULL,
			  `note` int DEFAULT NULL,
			  `data` text COLLATE utf8mb4_general_ci,
			  `amount` float DEFAULT NULL,
			  `status` int DEFAULT '1',
			  `created` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_transaction_logs);


				$general_users = "CREATE TABLE `$database_name`.`general_users` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `ids` text COLLATE utf8mb4_general_ci,
			  `role` enum('admin','user') COLLATE utf8mb4_general_ci DEFAULT 'user',
			  `login_type` text COLLATE utf8mb4_general_ci,
			  `first_name` text COLLATE utf8mb4_general_ci,
			  `last_name` text COLLATE utf8mb4_general_ci,
			  `number` text COLLATE utf8mb4_general_ci,
			  `email` text COLLATE utf8mb4_general_ci,
			  `password` text COLLATE utf8mb4_general_ci,
			  `timezone` text COLLATE utf8mb4_general_ci,
			  `more_information` text COLLATE utf8mb4_general_ci,
			  `settings` longtext COLLATE utf8mb4_general_ci,
			  `desc` longtext COLLATE utf8mb4_general_ci,
			  `balance` decimal(15,4) DEFAULT '0.0000',
			  `affiliate_bal_available` decimal(15,4) DEFAULT '0.0000',
			  `affiliate_bal_transferred` decimal(15,4) DEFAULT '0.0000',
			  `custom_rate` int NOT NULL DEFAULT '0',
			  `api_key` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `affiliate_id` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `referral_id` varchar(191) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `spent` varchar(225) COLLATE utf8mb4_general_ci DEFAULT NULL,
			  `activation_key` text COLLATE utf8mb4_general_ci,
			  `reset_key` text COLLATE utf8mb4_general_ci,
			  `forget_id` int NOT NULL,
			  `history_ip` text COLLATE utf8mb4_general_ci,
			  `status` int DEFAULT '1',
			  `changed` datetime DEFAULT NULL,
			  `created` datetime DEFAULT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($general_users);

				$general_users_price = "CREATE TABLE `$database_name`.`general_users_price` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `uid` int NOT NULL,
			  `service_id` int NOT NULL,
			  `service_price` double NOT NULL,
			  PRIMARY KEY (`id`)
			) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($general_users_price);


				$integrations = "CREATE TABLE `$database_name`.`integrations` (
			  `int_id` int NOT NULL AUTO_INCREMENT,
			  `int_name` varchar(191) NOT NULL,
			  `int_image` text NOT NULL,
			  `int_desc` text NOT NULL,
			  `code` varchar(191) NOT NULL,
			  PRIMARY KEY (`int_id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($integrations);

				$integrations_data = "CREATE TABLE `$database_name`.`integrations_data` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int NOT NULL,
				  `int_id` int NOT NULL,
				  `data` text NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($integrations_data);


				$languages = "CREATE TABLE `$database_name`.`languages` (
			  `id` int NOT NULL AUTO_INCREMENT,
			  `website_id` int NOT NULL,
			  `language_name` varchar(225) NOT NULL,
			  `language_code` varchar(225) NOT NULL,
			  `language_type` enum('2','1') NOT NULL DEFAULT '2',
			  `default_language` enum('0','1') NOT NULL DEFAULT '0',
			  PRIMARY KEY (`id`)
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($languages);


				$menus = "CREATE TABLE `$database_name`.`menus` (
				  `menu_id` int NOT NULL AUTO_INCREMENT,
				  `menu_name` text NOT NULL,
				  `menu_url` text,
				  `menu_show` enum('public','signed') NOT NULL,
				  `menu_icon` text,
				  PRIMARY KEY (`menu_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($menus);


				$menus_content = "CREATE TABLE `$database_name`.`menus_content` (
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
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($menus_content);

				$notice_views = "CREATE TABLE `$database_name`.`notice_views` (
				  `notice_view_id` int NOT NULL AUTO_INCREMENT,
				  `view_notice_id` int NOT NULL,
				  `view_website_id` int NOT NULL,
				  `client_id` int NOT NULL,
				  `notice_view` int NOT NULL DEFAULT '1',
				  PRIMARY KEY (`notice_view_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($notice_views);


				$notices = "CREATE TABLE `$database_name`.`notices` (
				  `notice_id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int NOT NULL,
				  `notice_subject` text NOT NULL,
				  `notice_msg` text NOT NULL,
				  `notice_type` enum('success','warning','info','error') NOT NULL,
				  `notice_status` enum('0','1') NOT NULL DEFAULT '1',
				  `notice_time_limit` date NOT NULL,
				  PRIMARY KEY (`notice_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($notices);


				$orders = "CREATE TABLE `$database_name`.`orders` (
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
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($orders);


				$pages = "CREATE TABLE `$database_name`.`pages` (
				  `page_id` int NOT NULL AUTO_INCREMENT,
				  `page_name` varchar(225) NOT NULL,
				  `page_get` text,
				  PRIMARY KEY (`page_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($pages);


				$pages_content = "CREATE TABLE `$database_name`.`pages_content` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `page_id` int NOT NULL,
				  `website_id` int NOT NULL,
				  `custom_page_name` text,
				  `custom_page_url` text,
				  `page_content` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
				  `page_content_top` text,
				  `page_content_bottom` text,
				  `content_place` enum('bottom','top','both') NOT NULL DEFAULT 'bottom',
				  `page_type` enum('default','custom') NOT NULL DEFAULT 'default',
				  `seo_page_title` text,
				  `meta_keywords` text,
				  `meta_description` text,
				  `meta_robots` text,
				  `custom_header` text,
				  `visibility` int NOT NULL DEFAULT '1',
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($pages_content);


				$panel_invoices = "CREATE TABLE `$database_name`.`panel_invoices` (
			  `invoice_id` int NOT NULL AUTO_INCREMENT,
			  `ids` text NOT NULL,
			  `order_id` int NOT NULL,
			  `uid` int NOT NULL,
			  `invoice_description` text,
			  `invoice_charge` decimal(15,4) NOT NULL,
			  `invoice_status` enum('unpaid','paid') NOT NULL DEFAULT 'unpaid',
			  `create_cpanel` int NOT NULL DEFAULT '0',
			  `changed` datetime NOT NULL,
			  `created` datetime NOT NULL,
			  PRIMARY KEY (`invoice_id`)
			) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($panel_invoices);

				$panel_orders = "CREATE TABLE `$database_name`.`panel_orders` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `ids` text CHARACTER SET utf8mb3 COLLATE utf8mb3_general_ci,
				  `plan_id` int NOT NULL,
				  `uid` varchar(191) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
				  `parent_website_id` int NOT NULL DEFAULT '0',
				  `cust_id` int NOT NULL DEFAULT '0',
				  `domain` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
				  `username` text COLLATE utf8mb4_unicode_ci NOT NULL,
				  `password` text COLLATE utf8mb4_unicode_ci NOT NULL,
				  `currency` varchar(191) COLLATE utf8mb4_unicode_ci NOT NULL,
				  `charge` decimal(15,4) DEFAULT NULL,
				  `cpanel_username` text COLLATE utf8mb4_unicode_ci,
				  `status` enum('active','completed','processing','inprogress','pending','partial','canceled','refunded','awaiting','error','fail','unpaid','renewal') COLLATE utf8mb4_unicode_ci DEFAULT 'unpaid',
				  `note` text COLLATE utf8mb4_unicode_ci,
				  `type` enum('rental','child') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'rental',
				  `renewal_date` datetime NOT NULL,
				  `suspension_date` date DEFAULT NULL,
				  `changed` datetime DEFAULT NULL,
				  `created` datetime DEFAULT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
				FacadesDB::statement($panel_orders);


				$panel_payments = "CREATE TABLE `$database_name`.`panel_payments` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `type` varchar(255) DEFAULT NULL,
				  `name` varchar(225) NOT NULL,
				  `min` double NOT NULL,
				  `max` double NOT NULL,
				  `new_users` int NOT NULL DEFAULT '0' COMMENT '1:Allowed, 0: Not Allowed',
				  `status` int NOT NULL DEFAULT '1' COMMENT '1 -> ON, 0 -> OFF',
				  `show_on_paid` int NOT NULL DEFAULT '1',
				  `params` text NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($panel_payments);


				$panel_plans = "CREATE TABLE `$database_name`.`panel_plans` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `ids` text COLLATE utf8mb4_general_ci,
					  `uid` int DEFAULT NULL,
					  `cate_id` int DEFAULT NULL,
					  `name` text COLLATE utf8mb4_general_ci,
					  `desc` text COLLATE utf8mb4_general_ci,
					  `price` decimal(15,4) DEFAULT NULL,
					  `original_price` decimal(15,4) DEFAULT NULL,
					  `min` int DEFAULT NULL,
					  `max` int DEFAULT NULL,
					  `add_type` enum('manual','api') COLLATE utf8mb4_general_ci DEFAULT 'manual',
					  `type` varchar(100) COLLATE utf8mb4_general_ci DEFAULT 'default',
					  `api_service_id` varchar(200) COLLATE utf8mb4_general_ci DEFAULT NULL,
					  `api_provider_id` int DEFAULT NULL,
					  `dripfeed` int DEFAULT '0',
					  `status` int DEFAULT '1',
					  `changed` datetime DEFAULT NULL,
					  `created` datetime DEFAULT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;";
				FacadesDB::statement($panel_plans);


				$panel_ticket_messages = "CREATE TABLE `$database_name`.`panel_ticket_messages` (
					  `id` int unsigned NOT NULL AUTO_INCREMENT,
					  `ids` text COLLATE utf8mb4_unicode_ci,
					  `uid` int DEFAULT NULL,
					  `ticket_id` int DEFAULT NULL,
					  `message` text COLLATE utf8mb4_unicode_ci NOT NULL,
					  `is_read` tinyint(1) DEFAULT NULL,
					  `changed` datetime DEFAULT NULL,
					  `created` datetime DEFAULT NULL,
					  PRIMARY KEY (`id`),
					  KEY `ticket_messages_user_id_foreign` (`uid`),
					  KEY `ticket_messages_ticket_id_foreign` (`ticket_id`)
					) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
				FacadesDB::statement($panel_ticket_messages);


				$panel_tickets = "CREATE TABLE `$database_name`.`panel_tickets` (
					  `id` int unsigned NOT NULL AUTO_INCREMENT,
					  `ids` text COLLATE utf8mb4_unicode_ci,
					  `uid` int DEFAULT NULL,
					  `description` text COLLATE utf8mb4_unicode_ci,
					  `subject` varchar(255) COLLATE utf8mb4_unicode_ci DEFAULT NULL,
					  `status` enum('new','pending','closed','answered') COLLATE utf8mb4_unicode_ci NOT NULL DEFAULT 'pending',
					  `user_read` double NOT NULL DEFAULT '0',
					  `admin_read` double NOT NULL DEFAULT '1',
					  `created` datetime DEFAULT NULL,
					  `changed` datetime DEFAULT NULL,
					  PRIMARY KEY (`id`),
					  KEY `tickets_user_id_foreign` (`uid`)
					) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;";
				FacadesDB::statement($panel_tickets);


				$payment_methods = "CREATE TABLE `$database_name`.`payment_methods` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `method_name` varchar(225) NOT NULL,
					  `method_get` varchar(225) NOT NULL,
					  `method_logo` text,
					  PRIMARY KEY (`id`)
					) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($payment_methods);

				$payment_methods_details = "CREATE TABLE `$database_name`.`payment_methods_details` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int NOT NULL,
				  `method_id` int NOT NULL,
				  `method_min` double NOT NULL DEFAULT '1',
				  `method_max` double NOT NULL DEFAULT '1000',
				  `method_type` enum('1','2') NOT NULL DEFAULT '2' COMMENT '2 -> ON, 1 -> OFF	',
				  `method_extras` text,
				  `method_line` double NOT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($payment_methods_details);


				$payments = "CREATE TABLE `$database_name`.`payments` (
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
			) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($payments);

				$payments_bonus = "CREATE TABLE `$database_name`.`payments_bonus` (
					  `bonus_id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int NOT NULL,
					  `bonus_method` int NOT NULL,
					  `bonus_from` double NOT NULL,
					  `bonus_amount` double NOT NULL,
					  `bonus_type` enum('1','2') NOT NULL DEFAULT '2',
					  PRIMARY KEY (`bonus_id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($payments_bonus);

				$payouts = "CREATE TABLE `$database_name`.`payouts` (
					  `payout_id` int NOT NULL AUTO_INCREMENT,
					  `client_id` int NOT NULL,
					  `website_id` int NOT NULL,
					  `payout_amount` decimal(15,4) NOT NULL DEFAULT '0.0000',
					  `status` enum('pending','rejected','approved') COLLATE utf8mb3_unicode_ci NOT NULL DEFAULT 'pending',
					  `mode` enum('auto','manual') COLLATE utf8mb3_unicode_ci NOT NULL,
					  `updated` datetime NOT NULL,
					  `created` datetime NOT NULL,
					  PRIMARY KEY (`payout_id`)
					) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;";
				FacadesDB::statement($payouts);

				$refill = "CREATE TABLE `$database_name`.`refill` (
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
					) ENGINE=InnoDB AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3 COLLATE=utf8mb3_unicode_ci;";
				FacadesDB::statement($refill);


				$service_api = "CREATE TABLE `$database_name`.`service_api` (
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
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($service_api);

				$service_broadcast = "CREATE TABLE `$database_name`.`service_broadcast` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int NOT NULL,
					  `service_id` int NOT NULL,
					  `broadcast_msg` text NOT NULL,
					  `boradcast_extra` text,
					  `broadcast_date` date NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($service_broadcast);

				$service_updates = "CREATE TABLE `$database_name`.`service_updates` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int NOT NULL,
					  `service_id` int NOT NULL,
					  `update_msg` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci NOT NULL,
					  `update_extra` text,
					  `update_date` date NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($service_updates);

				$serviceapi_alert = "CREATE TABLE `$database_name`.`serviceapi_alert` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int NOT NULL,
					  `service_id` int NOT NULL,
					  `serviceapi_alert` text NOT NULL,
					  `servicealert_extra` text NOT NULL,
					  `servicealert_date` datetime NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($serviceapi_alert);

				$services = "CREATE TABLE `$database_name`.`services` (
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
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($services);

				$settings = "CREATE TABLE `$database_name`.`settings` (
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
					  `site_theme` text NOT NULL,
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
					  `service_speed` enum('1','2') NOT NULL,
					  `service_list` enum('1','2') NOT NULL,
					  `service_updates_modal` int NOT NULL DEFAULT '1',
					  `dolar_charge` double NOT NULL,
					  `euro_charge` double NOT NULL,
					  `smtp_user` text,
					  `smtp_pass` text,
					  `smtp_server` text,
					  `smtp_port` varchar(225) DEFAULT NULL,
					  `smtp_protocol` enum('0','ssl','tls') NOT NULL DEFAULT 'ssl',
					  `alert_type` enum('1','2','3') NOT NULL,
					  `alert_newbankpayment` enum('1','2') NOT NULL DEFAULT '2',
					  `alert_newmanuelservice` enum('1','2') NOT NULL DEFAULT '2',
					  `alert_newticket` enum('1','2') NOT NULL DEFAULT '2',
					  `alert_apibalance` enum('1','2') NOT NULL DEFAULT '2',
					  `alert_serviceapialert` enum('1','2') NOT NULL DEFAULT '2',
					  `sms_provider` varchar(225) DEFAULT NULL,
					  `sms_title` varchar(225) DEFAULT NULL,
					  `sms_user` varchar(225) DEFAULT NULL,
					  `sms_pass` varchar(225) DEFAULT NULL,
					  `sms_validate` enum('0','1') NOT NULL DEFAULT '0' COMMENT '1 -> OK, 0 -> NO',
					  `admin_mail` varchar(225) DEFAULT NULL,
					  `admin_telephone` varchar(225) DEFAULT NULL,
					  `resetpass_page` enum('1','2') NOT NULL DEFAULT '1',
					  `resetpass_sms` enum('1','2') NOT NULL DEFAULT '2',
					  `resetpass_email` enum('1','2') NOT NULL DEFAULT '1',
					  `site_maintenance` enum('1','2') NOT NULL DEFAULT '2',
					  `servis_siralama` varchar(255) NOT NULL,
					  `bronz_statu` int NOT NULL DEFAULT '0',
					  `silver_statu` int NOT NULL DEFAULT '0',
					  `gold_statu` int NOT NULL DEFAULT '0',
					  `bayi_statu` int NOT NULL DEFAULT '0',
					  `ns1` varchar(191) DEFAULT NULL,
					  `ns2` varchar(191) CHARACTER SET utf16 COLLATE utf16_general_ci DEFAULT NULL,
					  `childpanel_price` double DEFAULT NULL,
					  `affiliate_commission` int NOT NULL DEFAULT '0',
					  `affiliate_payout` decimal(15,4) NOT NULL DEFAULT '1.0000',
					  `affiliate_payout_type` enum('auto','manual') NOT NULL DEFAULT 'manual',
					  `currency_separator` enum('comma','dot','space','star') NOT NULL DEFAULT 'comma',
					  `decimal_separator` enum('dot','comma','space','star') NOT NULL DEFAULT 'dot',
					  `currency_rounding` int NOT NULL DEFAULT '4',
					  `service_fromat_type` int DEFAULT '1',
					  `service_format` varchar(190) NOT NULL DEFAULT '	[service.name] Min: [service.min] Max: [service.max]',
					  `api_page` int NOT NULL DEFAULT '1',
					  `childpanels_page` int NOT NULL DEFAULT '1',
					  `affiliates_page` int NOT NULL DEFAULT '1',
					  `register_page_number` int NOT NULL DEFAULT '1',
					  `register_page_name` int NOT NULL DEFAULT '1',
					  `register_page_email` int NOT NULL DEFAULT '1',
					  `register_page_terms` int NOT NULL DEFAULT '1',
					  `providers_page_password` text,
					  `custom_color` text,
					  `terms_policy` text NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($settings);

				$social_icons = "CREATE TABLE `$database_name`.`social_icons` (
					  `icon_id` int NOT NULL AUTO_INCREMENT,
					  `icon_name` text COLLATE utf8mb4_bin NOT NULL,
					  `icon_code` text COLLATE utf8mb4_bin NOT NULL,
					  PRIMARY KEY (`icon_id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_bin;";
				FacadesDB::statement($social_icons);

				$themes = "CREATE TABLE `$database_name`.`themes` (
				  `id` int NOT NULL AUTO_INCREMENT,
				  `theme_name` text NOT NULL,
				  `theme_dirname` text NOT NULL,
				  `theme_extras` text NOT NULL,
				  `updated` date DEFAULT NULL,
				  PRIMARY KEY (`id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($themes);

				$ticket_auto_replies = "CREATE TABLE `$database_name`.`ticket_auto_replies` (
				  `t_auto_id` int NOT NULL AUTO_INCREMENT,
				  `website_id` int NOT NULL,
				  `order_refill` text NOT NULL,
				  `order_cancel` text NOT NULL,
				  `order_speedup` text NOT NULL,
				  `order_restart` text NOT NULL,
				  `order_not_started` text NOT NULL,
				  `order_false_completed` text NOT NULL,
				  `order_others` text NOT NULL,
				  `payment_query` text NOT NULL,
				  `others` text NOT NULL,
				  PRIMARY KEY (`t_auto_id`)
				) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=latin1;";
				FacadesDB::statement($ticket_auto_replies);

				$ticket_reply = "CREATE TABLE `$database_name`.`ticket_reply` (
					  `id` int NOT NULL AUTO_INCREMENT,
					  `website_id` int NOT NULL,
					  `ticket_id` int NOT NULL,
					  `client_id` int NOT NULL,
					  `time` datetime NOT NULL DEFAULT CURRENT_TIMESTAMP,
					  `support` enum('1','2') NOT NULL DEFAULT '1',
					  `message` text NOT NULL,
					  PRIMARY KEY (`id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($ticket_reply);

				$tickets = "CREATE TABLE `$database_name`.`tickets` (
					  `primary_ticket_id` int NOT NULL AUTO_INCREMENT,
					  `ticket_id` int NOT NULL,
					  `website_id` int NOT NULL,
					  `client_id` int NOT NULL,
					  `subject` varchar(225) NOT NULL,
					  `time` datetime NOT NULL,
					  `lastupdate_time` datetime NOT NULL,
					  `client_new` enum('1','2') NOT NULL DEFAULT '2',
					  `status` enum('pending','answered','closed') NOT NULL DEFAULT 'pending',
					  `support_new` enum('1','2') NOT NULL DEFAULT '1',
					  `canmessage` enum('1','2') NOT NULL DEFAULT '2',
					  `ticket_preview_image` text CHARACTER SET utf8mb4 COLLATE utf8mb4_general_ci DEFAULT NULL,
					  PRIMARY KEY (`primary_ticket_id`)
					) ENGINE=MyISAM AUTO_INCREMENT=1 DEFAULT CHARSET=utf8mb3;";
				FacadesDB::statement($tickets);

				$user_details = $user;
				$menus = Menus::all();
				$payment_methods = PaymentMethod::all();
				$page_Content = Pages::all();
				$social_icons = SocialIcons::all();

				$order_details = PanelOrder::find($last_id);
				$username_explode = explode(".", $order_details->domain);
				$username = substr($username_explode[0], 0, 3);
				$username = $username . rand(0000, 9999);

				$admin_access = '{"dashboard":"1","user":"1","user_add_user":"1","user_export_user":"1","user_send_broadcast":"1","orders":"1","orders_all_orders":"1","orders_subscriptions":"1","orders_dripfeeds":"1","orders_refills":"1","services":"1","services_add_services":"1","services_add_subscription":"1","services_add_category":"1","services_import_service":"1","payments":"1","payments_add_payments":"1","tickets":"1","tickets_add_tickets":"1","additionals":"1","additionals_reports":"1","additionals_bulk_tasks":"1","additionals_affiliates":"1","additionals_child_panels":"1","appearance":"1","appearance_integrations":"1","appearance_files":"1","appearance_pages":"1","appearance_notices":"1","appearance_blog":"1","settings":"1","settings_general":"1","settings_currency":"1","settings_seo":"1","settings_payment_method":"1","settings_bonuses":"1","settings_providers":"1","settings_notifications":"1","settings_ticket_settings":"1","settings_page_settings":"1","settings_affiliate":"1","settings_child_panel":"1"}';
				$payments_access = '{"paypal":"1","coinpayments":"1","paytm":"1","razorpay":"1","paytmqr":"1","perfectmoney":"1"}';
				$adminInfo['client_id'] = '1';
				$adminInfo['website_id'] = $order_details->id;
				$adminInfo['name'] = $order_details->username;
				$adminInfo['email'] = $user_details->email;
				$adminInfo['username'] = $order_details->username;
				$adminInfo['password'] = password_hash($order_details->password, PASSWORD_BCRYPT);
				$adminInfo['debit_limit'] = '0';
				$adminInfo['register_date'] = date("Y-m-d");
				$adminInfo['apikey'] = md5(sha1(md5($order_details->password)));
				$adminInfo['access'] = $admin_access;
				$adminInfo['payments_access'] = $payments_access;
				$adminInfo['type'] = 'admin';
				$adminInfo['affiliate_id'] = md5($order_details->username . rand(9999, 2324332));
				$clientstable = $database_name . '.clients';

				FacadesDB::table($clientstable)->insert($adminInfo);

				$settingsInfo['website_id'] = $order_details->id;
				$settingsInfo['site_seo'] = 'smm panel';
				$settingsInfo['site_theme'] = 'bootstrap';
				$settingsInfo['theme_mode'] = 'light';
				$settingsInfo['site_currency'] = $order_details->currency;
				$settingsInfo['recaptcha'] = '0';
				$settingsInfo['ticket_system'] = '2';
				$settingsInfo['register_page'] = '2';
				$settingsInfo['service_speed'] = '2';
				$settingsInfo['service_list'] = '2';
				$settingsInfo['dolar_charge'] = '76';
				$settingsInfo['euro_charge'] = '76';
				$settingsInfo['resetpass_page'] = '2';
				$settingsInfo['servis_siralama'] = 'asc';
				$settingsInfo['terms_policy'] = ' ';

				$settingstable = $database_name . '.settings';
				FacadesDB::table($settingstable)->insert($settingsInfo);

				$menustable = $database_name . '.menus';
				$menusContenttable = $database_name . '.menus_content';


				$menu_postition = 1;
				foreach ($menus as $menu) {

					$menuContent = array();
					$menuContent['website_id'] = $order_details->id;
					$menuContent['menu_id'] = $menu->menu_id;
					$menuContent['menu_content_name'] = $menu->menu_name;
					$menuContent['menu_position'] = $menu_postition;
					$menuContent['menu_content_url'] = $menu->menu_url;
					$menuContent['menu_show_type'] = $menu->menu_show;
					$menuContent['menu_content_icon'] = $menu->menu_icon;
					$menuContent['custom_page_id'] = 0;
					FacadesDB::table($menusContenttable)->insert($menuContent);

					$destinationRecord = array();
					$destinationRecord['menu_id'] = $menu->menu_id;
					$destinationRecord['menu_name'] = $menu->menu_name;
					$destinationRecord['menu_url'] = $menu->menu_url;
					$destinationRecord['menu_show'] = $menu->menu_show;
					$destinationRecord['menu_icon'] = $menu->menu_icon;
					FacadesDB::table($menustable)->insert($destinationRecord);

					$menu_postition++;
				}
				$pagesContenttable = $database_name . '.pages_content';
				$pagestable = $database_name . '.pages';

				foreach ($page_Content as $key => $page_value) {
					$pagesContentInfo = array();
					$pagesContentInfo['page_id'] = $page_value->page_id;
					$pagesContentInfo['custom_page_name'] = $page_value->page_name;
					$pagesContentInfo['website_id'] = $order_details->id;
					$pagesContentInfo['custom_page_url'] = $page_value->page_get;
					FacadesDB::table($pagesContenttable)->insert($pagesContentInfo);

					$pagesInfo = array();
					$pagesInfo['page_id'] = $page_value->page_id;
					$pagesInfo['page_name'] = $page_value->page_name;
					$pagesInfo['page_get'] = $page_value->page_get;
					FacadesDB::table($pagestable)->insert($pagesInfo);
				}
				$socialIconsTable = $database_name . '.social_icons';
				foreach ($social_icons as $key => $social_icon) {
					$socialIconsInfo = array();
					$socialIconsInfo['icon_id'] = $social_icon->icon_id;
					$socialIconsInfo['icon_name'] = $social_icon->icon_name;
					$socialIconsInfo['icon_code'] = $social_icon->icon_code;
					FacadesDB::table($socialIconsTable)->insert($socialIconsInfo);
				}
				$paymentMethodsDetailstable = $database_name . '.payment_methods_details';
				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '1';
				$paymentMethodDetailsInfo['method_line'] = '3';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '8';
				$paymentMethodDetailsInfo['method_line'] = '4';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '12';
				$paymentMethodDetailsInfo['method_line'] = '2';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '13';
				$paymentMethodDetailsInfo['method_line'] = '1';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '14';
				$paymentMethodDetailsInfo['method_line'] = '5';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodDetailsInfo = array();
				$paymentMethodDetailsInfo['website_id'] = $order_details->id;
				$paymentMethodDetailsInfo['method_id'] = '15';
				$paymentMethodDetailsInfo['method_line'] = '6';
				FacadesDB::table($paymentMethodsDetailstable)->insert($paymentMethodDetailsInfo);

				$paymentMethodtable = $database_name . '.payment_methods';
				foreach ($payment_methods as $payment_method) {
					$paymentMethodInfo = array();
					$paymentMethodInfo['id'] = $payment_method->id;
					$paymentMethodInfo['method_name'] = $payment_method->method_name;
					$paymentMethodInfo['method_get'] = $payment_method->method_get;
					$paymentMethodInfo['method_logo'] = $payment_method->method_logo;
					FacadesDB::table($paymentMethodtable)->insert($paymentMethodInfo);
				}

				$serviceApitable = $database_name . '.service_api';
				$serviceApiInfo = array();
				$serviceApiInfo['website_id'] = $order_details->id;
				$serviceApiInfo['api_key'] = $user_details->apikey;
				$serviceApiInfo['api_url'] = 'https://' . $panelInfo->domain . '/api/v2';
				$serviceApiInfo['currency'] = $request->currency;
				$serviceApiInfo['api_name'] = $panelInfo->domain;
				FacadesDB::table($serviceApitable)->insert($serviceApiInfo);

				$themeTable = $database_name . '.themes';
				$themeInfo = array();
				$themeInfo['theme_name'] = "Simple";
				$themeInfo['theme_dirname'] = "simple";
				$themeInfo['theme_extras'] = '{"default":"Simple"}';
				FacadesDB::table($themeTable)->insert($themeInfo);

				$themeInfo1 = array();
				$themeInfo1['theme_name'] = "Classic";
				$themeInfo1['theme_dirname'] = "bootstrap";
				$themeInfo1['theme_extras'] = '{"red":"Red","green":"Green","orange":"Orange","purple":"Purple","pink":"Pink"}';
				FacadesDB::table($themeTable)->insert($themeInfo1);

				return redirect()->route('child-panels')->with('success', "Child Panel order placed");
			} else {
				return redirect()->route('child-panels')->with('error', "Child Panel order failed");
			}
		}
	}
}
