<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Services;
use App\Models\Order;
use App\Models\User;
use App\Models\Currency;
use App\Models\ClientReport;
use App\Models\Pages;
use App\Models\ServiceApi;
use App\Models\ClientPrice;
use App\Models\{Setting, Clients, PanelOrder};
use App\Services\EmailService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class HomeController extends Controller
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
        $this->middleware('extract-referral-id');
        $this->middleware('auth');

        $this->emailService = $emailService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $notice = get_notice();

        $has_notice = 0;

        if (!empty($notice)) {
            $has_notice = 1;
        }

        $user = Auth::guard('web')->user();
        $categories = Category::leftjoin('social_icons', 'icon_id', '=', 'category_icon')
            ->where('category_type', 2)
            ->where('website_id', WEBSITE_ID)
            ->whereExists(function ($query) {
                $query->select(DB::raw(1))
                      ->from('services')
                      ->whereColumn('services.category_id', 'categories.category_id');
            })        
            ->orderBy('category_line', 'ASC')
            ->get();

        $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
            ->where('pages.page_get', "neworder")
            ->where('pages_content.website_id', WEBSITE_ID)
            ->first();
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        
        if ($settings->site_theme) {
            return view($settings->site_theme . '.user.neworder.neworder', compact('categories', 'user', 'notice', 'has_notice', 'pageContent', 'settings'));
        } else {
            return view('user.neworder.neworder', compact('categories', 'user', 'notice', 'has_notice', 'pageContent', 'settings'));
        }
    }

    public function dashboard()
    {
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if ($settings->site_theme) {
            return view($settings->site_theme . '.user.neworder.neworder');
        } else {
            return view('user.neworder.neworder');
        }
    }

    public function createNewOrder(Request $request)
    {
        $currency = current_currency();
        $category = $request->category;
        // $currency_symbol = $currency->currency_symbol;
        // $currency_value = $currency->currency_value;

        $defaultCategoryId = "";

        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $currencycharge = 1;

        $postData = (array)$request->post();

        // $ip               = GetIP(); // Uye ıp
        $service  = htmlspecialchars($postData["neworder_services"]);
        $quantity = isset($postData["quantity"]) ? htmlspecialchars($postData["quantity"]) : 0;
        $user = Auth::guard('web')->user();

        if (!$quantity) {
            $quantity = 0;
        }

        $link = "";
        $order = "";
        if (isset($postData["link"])) {
            $link = filter_var($postData["link"], FILTER_SANITIZE_STRING);
            $link = htmlspecialchars($link); 
            // $medialink  = filter_var($postData["media_link"], FILTER_SANITIZE_STRING);
            // $medialink             = htmlspecialchars($medialink); 
            if (substr($link, -1) == "/") : $link = substr($link, 0, -1);
            endif;
        }

        $username = "";

        if (isset($postData["username"])) {
            $username = filter_var($postData["username"], FILTER_SANITIZE_STRING);
            $username = htmlspecialchars($username);
        }

        $posts   = isset($postData["posts"]) ? htmlspecialchars($postData["posts"]) : null;
        $delay   = isset($postData["delay"]) ? htmlspecialchars($postData["delay"]) : null;
        $otoMin  = isset($postData["min"]) ? htmlspecialchars($postData["min"]) : null;
        $otoMax = isset($postData["max"]) ? htmlspecialchars($postData["max"]) : null;

        $enddate   = (isset($postData["expiry"])) ? htmlspecialchars($postData["expiry"]) : null;
        $comments = (isset($postData["comments"])) ? htmlspecialchars(filter_var($postData["comments"], FILTER_SANITIZE_STRING)) : "";
        $runs     = (isset($postData["runs"])) ? htmlspecialchars($postData["runs"]) : 1;
        $hashtags     = (isset($postData["hashtags"])) ? htmlspecialchars($postData["hashtags"]) : null;
        $media_url     = (isset($postData["media_url"])) ? htmlspecialchars($postData["media_url"]) : null;
        $groups     = (isset($postData["groups"])) ? htmlspecialchars($postData["groups"]) : null;
        $country     = (isset($postData["country"])) ? htmlspecialchars($postData["country"]) : null;
        $device     = (isset($postData["device"])) ? htmlspecialchars($postData["device"]) : null;
        $traffic     = (isset($postData["traffic"])) ? htmlspecialchars($postData["traffic"]) : null;
        $google_keywords     = (isset($postData["google_keywords"])) ? htmlspecialchars($postData["google_keywords"]) : null;

        if (!isset($runs)) {
            $runs = 1;
        }

        $interval         = (isset($postData["interval"])) ? htmlspecialchars($postData["interval"]) : ''; // dripfeed gecikme süresi

        $dripfeedon       = (isset($postData["check"]) && $postData["check"] == "on") ? 1 : 0; // dripfeed aktif
        $expiry           = (isset($postData["expiry"])) ? htmlspecialchars(date("d/m/Y", strtotime($postData["expiry"]))) : null;

        $subscriptions    = 1;

        $service_detail = Services::where("service_id", $service)->where("website_id", WEBSITE_ID)->first();

        $now_order_id = 1;
        $last_order = Order::orderBy("order_id", "DESC")->first();

        if (!empty($last_order)) {
            $now_order_id = $last_order->order_id + 1;
        }

        // $category_detail = Category::where("category_id", $service_detail->category_i)->where("website_id", WEBSITE_ID)->first();
        $currency_detail = current_currency();
        $extras   = "";
        if ($service_detail->service_api != 0) {
            $api_detail = ServiceApi::where("id", $service_detail->service_api)->where("website_id", WEBSITE_ID)->first();
        }

        if ($service_detail->service_package == 2) {
            $quantity = $service_detail->service_min;
            $price    = service_price($service_detail->service_id);
            $extras   = "";
        } elseif ($service_detail->service_package == 3 || $service_detail->service_package == 4) {
            $quantity = count(explode("\n", $comments)); // count custom comments
            $extras   = json_encode(["comments" => $request->comments]);
        } elseif ($service_detail->service_package == 6) {
            $extras   = json_encode(["hashtags" => $hashtags]);
            $price    = service_price($service_detail->service_id) * $quantity;
        } elseif ($service_detail->service_package == 7) {
        } elseif ($service_detail->service_package == 9) {

        } elseif ($service_detail->service_package == 10) {
        } elseif ($service_detail->service_package == 11){
            $otoMin = $service_detail->service_min;
            $otoMax = $service_detail->service_max;
            
            $data = [
                "usersname" => $username,
                "hashtags" => $hashtags
            ];
            
            $jsonString = json_encode($data);
            $extras = $jsonString;
            // $quantity = $quantity = count(explode("\n", $comments)); 
            $quantity = $request->quantity; 
           
            $link = $request->link;
            // $subscriptions    = 2;
            $subscriptions    = 1;
            $price            = service_price($service_detail->service_id) * $quantity;
        } elseif ($service_detail->service_package == 12 ||  $service_detail->service_package == 13) {
            $extras           = "";
            $quantity         = $otoMin; // Sipariş miktarı
            $link             = $username; // Sipariş link
            $subscriptions    = 2;
            $price            = 0;
        } elseif ($service_detail->service_package == 14 ||  $service_detail->service_package == 15) {
            $extras           = "";
            $link             = $username; // Sipariş link
            $subscriptions    = 2;
            $quantity         = $service_detail->service_min;
            $price            = service_price($service_detail->service_id);
            $posts            = $service_detail->service_autopost;
            $delay            = 0;
            $time             = '+' . $service_detail->service_autotime . ' days';
            $expiry           = date('Y-m-d H:i:s', strtotime($time));
            $otoMin           = $service_detail->service_min;
            $otoMax           = $service_detail->service_min;
        } elseif ($service_detail->service_package == 16 ||  $service_detail->service_package == 17) {
            $hashtags = (isset($postData["hashtags"])) ? htmlspecialchars($postData["hashtags"]) : '';
            $extras   = json_encode(["usernames" => $request->comments, "hashtags" => $hashtags]);
        } elseif ($service_detail->service_package == 19) {
            $extras   = json_encode(["keywords" => $request->comments]);
        } elseif ($service_detail->service_package == 20) {
            $extras   = json_encode(["answer_number" => $request->comments]);
        } elseif ($service_detail->service_package == 21) {
            $quantity = count(explode("\n", $comments));
        } elseif ($service_detail->service_package == 5){
            $quantity = $request->quantity;
        } elseif ($service_detail->service_package == 23){
            $quantity = count(explode("\n", $groups));
        } else {
            $extras   = "";
        }

        if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
            $price = service_price($service_detail->service_id);
        } elseif ($service_detail->service_package != 2 && $service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13) {
            $price = (service_price($service_detail->service_id) / 1000) * $quantity;
            // $price    = service_price($service_detail->service_id) * $quantity;
        }

        if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
            $subscriptions_status = "limit";
            $expiry               = date("Y-m-d", strtotime('+' . $service_detail->service_autotime . ' days'));
        } else {
            $subscriptions_status = "active";
        }

        if ($dripfeedon == 1) {
            $dripfeedon             = '2';
            $dripfeed_totalquantity = $quantity * $runs; //dripfeed toplam gönderim miktarı
            // $dripfeed_totalcharges  = service_price($service_detail->service_id) * $dripfeed_totalquantity;
            // $price                  = service_price($service_detail->service_id) * $dripfeed_totalquantity;
            $dripfeed_totalcharges  = service_price($service_detail->service_id) * $dripfeed_totalquantity / 1000;
            $price                  = service_price($service_detail->service_id) * $dripfeed_totalquantity / 1000;
        } else {
            $dripfeedon             = 1;
            $dripfeed_totalcharges  = "";
            $dripfeed_totalquantity = "";
        }

        if ($service_detail->want_username == 2) {
            $private_type = "username";
            $rows = Order::where("order_url", $link)
                ->where(function ($query) {
                    $query->where('order_status', "pending");
                    $query->where('order_status', "inprogress");
                    $query->where('order_status', "processing");
                })
                ->where("dripfeed", 1)
                ->where("subscriptions_type", 1)
                ->where("website_id", WEBSITE_ID)
                ->get();

            $countRow = count($rows);
        } else {
            $private_type = "url";
            $linkSearch = '';
            if (substr($link, 0, 7) == "http://") {
                $linkSearch = substr($link, 7);
            }
            if (substr($linkSearch, 0, 8) == "https://") {
                $linkSearch = substr($linkSearch, 8);
            }
            if (substr($linkSearch, 0, 4) == "www.") {
                $linkSearch = substr($link, 4);
            }

            $rows = Order::where("order_url", 'like', '%' . $linkSearch . '%')
                ->where(function ($query) {
                    $query->where('order_status', "pending");
                    $query->where('order_status', "inprogress");
                    $query->where('order_status', "processing");
                })
                ->where("dripfeed", 1)
                ->where("subscriptions_type", 1)
                ->where("website_id", WEBSITE_ID)
                ->get();

            $countRow = count($rows);
        }

        if ($service_detail->start_count == "none") {
            $start_count = "0";
        } else {
            $start_count = instagramCount(["type" => $private_type, "url" => $link, "search" => $service_detail->start_count]);
        }

        $error = "";
        if ($service_detail->service_type == 1) {
            $error    = 1;
            $errorText = "Service Deactive";
        } elseif ($service_detail->service_package == 1 && (empty($link) || empty($quantity))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 2 && empty($link)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 3 && (empty($link) || empty($comments))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 14 || $service_detail->service_package == 15) && empty($username)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($service_detail->service_package == 4 && (empty($link) || empty($comments))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 1 || $service_detail->service_package == 3) && $quantity < $service_detail->service_min) {
            $error    = 1;
            $errorText = str_replace("{min}", $service_detail->service_min, "Min Order : {min}");
        } elseif (($service_detail->service_package == 1 || $service_detail->service_package == 3) && $quantity > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif ($dripfeedon == '2' && (empty($runs) || empty($interval))) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif ($dripfeedon == '2' && $dripfeed_totalquantity > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif (($service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($username)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMin)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMax)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 10) && empty($media_url)) {
            $error    = 1;
            $errorText = "You must fill media URL fields.";
        } elseif (($service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($posts)) {
            $error    = 1;
            $errorText = "You must fill in all fields.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax < $otoMin) {
            $error    = 1;
            $errorText = "The minimum amount cannot be greater than the maximum amount.";
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMin < $service_detail->service_min) {
            $error    = 1;
            $errorText = str_replace("{min}", $service_detail["service_min"], "Min Order : {min}");
        } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax > $service_detail->service_max) {
            $error    = 1;
            $errorText = str_replace("{max}", $service_detail["service_max"], "Max Order : {max}");
        } elseif (instagramProfilecheck(["type" => $private_type, "url" => $link, "return" => "private"]) && $service_detail->instagram_private == 2) {
            $error    = 1;
            $errorText = "Profile Secret";
        } elseif ($service_detail->instagram_second == 1 && $countRow && ($service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13 && $service_detail->service_package != 14 && $service_detail->service_package != 15)) {
            $error    = 1;
            $errorText = "You cannot enter a new order on the link with shipping.";
        } elseif (($price > $user->balance) && $user->balance_type == 2) {
            $error    = 1;
            $errorText = "You don't have enough balance.";
        } elseif (($price > $user->balance + $user->debit_limit) && $price > $user->debit_limit && $user->balance_type == 1) {
            $error    = 1;
            $errorText = "You don't have enough balance or debit limit.";
        } elseif($quantity < $service_detail->service_min || $quantity > $service_detail->service_max && $service_detail->service_package != 4){
            $error    = 1;
            $errorText = "Please set enough quantity.";
        } else {

            $order_quantity = $quantity;

            // manuall => service_api = 0
            if ($service_detail->overflow > 0) {
                $order_quantity = ($quantity / 100) * $service_detail->overflow;
                $order_quantity = $quantity + $order_quantity;
            }

            if ($service_detail->downflow > 0) {
                $order_quantity = ($quantity / 100) * $service_detail->downflow;
                $order_quantity = $quantity - $order_quantity;
            }

            if ($service_detail->service_api == 0) {
                $order_detail = [
                    // 'min' => $service_detail->service_min, 
                    // 'max' => $service_detail->service_max, 
                    'charge' => $service_detail->service_price, 
                    'currency' => isset($service_detail->price_type) && $service_detail->price_type == "normal" ? 'USD' : $service_detail->price_type, 
                    'refill' => isset($service_detail->refill_detail) ? true : false, 
                    'start_count' => 0, 
                    'remains' => 0, 
                    // 'sync_rate' => 1, 
                    // 'sync_min' => 1, 
                    // 'sync_max' => 1, 
                    // 'sync_status' => 1, 
                    // 'percent_inc' => null, 
                    // 'fixed_inc' => null 
                ];
                $order_detail = json_encode($order_detail);
                $insertArr = [
                    'order_id' => $now_order_id,
                    'order_start' => $start_count,
                    'order_profit' => $price,
                    'order_error' => "-",
                    'order_detail' => $order_detail,
                    "client_id" => $user->client_id,
                    "service_id" => $service_detail->service_id,
                    "order_quantity" => $quantity,
                    "order_charge" => $price,
                    "order_url" => $link,
                    "order_status" => 'pending',
                    "order_create" => date("Y.m.d H:i:s"),
                    "order_extras" => $extras,
                    // "order_extras" => $request->comments,
                    "last_check" => date("Y.m.d H:i:s"),
                    "subscriptions_status" => $subscriptions_status,
                    "subscriptions_type" => $subscriptions,
                    "subscriptions_username" => $username,
                    "subscriptions_posts" => $posts,
                    "subscriptions_delay" => $delay,
                    "subscriptions_min" => $otoMin,
                    "subscriptions_max" => $otoMax,
                    "subscriptions_expiry" => $enddate,
                    "website_id" => WEBSITE_ID
                ];

                $insert = Order::create($insertArr);

                if ($insert) {
                    $last_id = $insert->order_id;
                    // order created send mail to admin
                    //$this->sendOrderCreationMail($now_order_id);
                }

                $newBalance = $user->balance - $price;
                if ($newBalance < 0) {
                    $remainingDebit = abs($newBalance);
                    $newDebitLimit = $user->debit_limit - $remainingDebit;
                    if ($newDebitLimit >= 0) {
                        $user->debit_limit = $newDebitLimit;
                    } else {
                        $user->debit_limit = 0;
                    }
                }
                $spent = $user->spent + $price;

                $updateArr = [
                    "balance" => $newBalance,
                    "debit_limit" => $user->debit_limit,
                    "spent" => $spent
                ];

                User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

                $insertArr = [
                    "client_id" => $user->client_id,
                    "action" => "A new order worth $" . $price . " has been placed #" . $last_id,
                    "report_ip" => GetIP(),
                    "report_date" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];

                ClientReport::create($insertArr);

                $order_data = [
                    'success' => 1,
                    'id' => $last_id,
                    "service" => $service_detail->service_name,
                    "link" => $link,
                    "quantity" => $quantity,
                    // "price" => $price * $currency_detail->currency_value,
                    "price" => $price,
                    "balance" => $user->balance
                ];

                $defaultCategoryId = $service_detail->category_id;
                Session::flash('defaultCategoryId', $defaultCategoryId);
                Session::flash('order_details', $order_data);

                return redirect()->route('neworder', ['service_id' => $insert->service_id, 'category' => $category]);
            } else {
               
                // https://smmguo.com/api/v2 api_type = 1, currency USD
                if ($api_detail->api_type == 1) {
                    ## Standart api başla ##
                    if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                        ## Standart başla ##
                        // $device = "desktop";

                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'country' => $country, 'device' => $device, 'device_type' => $device, 'traffic' => $traffic, 'google_keywords' => $google_keywords), $api_detail->api_url);
                      
                        if (@!$order->order) {
                            $error = json_encode($order);
                            $order_id = "";
                        } else {
                            $error = "-";
                            $order_id = @$order->order;
                        }

                        ## Standart bitti ##
                    } elseif ($service_detail->service_package == 3 || $service_detail->service_package == 4) {
                        ## Custom comments başla ##
                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'comments' => $comments), $api_detail->api_url);
                        if (@!$order->order) {
                            $error = json_encode($order);
                            $order_id = "";
                        } else {
                            $error = "-";
                            $order_id = @$order->order;
                        }

                        ## Custom comments bitti ##
                    } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13 || $service_detail->service_package == 14 || $service_detail->service_package == 15 || $service_detail->service_package == 18) {

                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'username' => $link, 'min' => $otoMin, 'max' => $otoMax, 'posts' => $posts, 'old_posts' => "0", 'delay' => $delay, 'expiry' => $expiry, 'comments' => $comments,'hashtags' => $hashtags), $api_detail->api_url);
                        // $quantity = $otoMin;
                        if (isset($order->error) && $order->error != null) {
                            $error    = json_encode($error);
                            $order_id = "";
                        } else {
                            $error    = "-";
                            $order_id = $order->order;
                        }
                    } elseif ($service_detail->service_package == 5) {
                        $custom_mention = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'custom_mention' => $custom_mention, 'comments' => $comments), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 6) {
                        // $hashtags = $comments;
                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'hashtag' => $hashtags, 'comments' => $comments), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 7) {

                        $usernames = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'usernames' => $usernames), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 22) {

                        $username = $comments;

                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'username' => $username, 'comments' => $comments), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 9){
                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'username' => $username), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 10) {

                        // $media = $comments;
                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'media' => $media_url, 'media_url' => $media_url), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 16 || $service_detail->service_package == 17) {

                        $usernames = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'usernames' => $usernames, 'hashtags' => $hashtags), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 19) {

                        $keywords = $comments;

                        $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'keywords' => $keywords), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 20) {

                        $answer_number = $comments;

                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $order_quantity, 'answer_number' => $answer_number, 'comments' => $comments), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 21) {
                        $comments = $comments;

                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'username' => $username, 'comments', $comments, 'quantity', $quantity), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    } elseif ($service_detail->service_package == 23) {
                        $groups = isset($postData['groups']) ? $postData['groups'] : null;
                       
                        $order = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'groups' => $groups, 'quantity' => $quantity), $api_detail->api_url);
                        if (!isset($order->order)) {
                            $error    = json_encode($order);
                            $order_id = 0;
                        } else {
                            $error    = "-";
                            $order_id = @$order->order;
                        }
                    }

                    if (isset($order_id) && $order_id > 0) {

                        // dump($api_detail->api_key);
                        // dump($order_id);
                        // dump($api_detail->api_url);
                        $orderstatus = smm_action(array('key' => $api_detail->api_key, 'action' => 'status', 'order' => $order_id), $api_detail->api_url);
                        $balance = smm_action(array('key' => $api_detail->api_key, 'action' => 'balance'), $api_detail->api_url);

                        $api_charge = 0;
                        if (isset($orderstatus->charge)) {
                            $api_charge = $orderstatus->charge;
                        }

                        // dump($orderstatus);
                        // dump($balance);
                        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                        $auth_user = Auth::user();
                        $currency_id = $auth_user->currency;
                        $currency = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $currency_id)->first();
                        $fromCurrency = isset($orderstatus->currency) ? $orderstatus->currency : $balance->currency;
                        $toCurrency = $currency->currency_get;

                        $api_charge = convertCurrency($api_charge, $fromCurrency, $toCurrency, $rates);

                        // dd($api_charge);

                        if (!isset($balance->currency)) {
                            $error    = json_encode($balance);
                            $order_id = "";
                        } else {
                            $currency   = $balance->currency;
                            $currencycharge = 1;
                            if ($currency == "TRY") {
                                $currencycharge = 1;
                            } elseif ($currency == "USD") {
                                $currencycharge = $settings->currency_value;
                            } elseif ($currency == "EUR") {
                                $currencycharge = $settings->currency_value;
                            }
                            $balance = $balance->balance;
                        }
                    }
                    ## Standart api bitti ##
                } elseif ($api_detail->api_type == 3) {

                    if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                        ## Standart başla ##
                        $order = fapi_query(array('cmd' => 'orderadd', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orders' => [['service' => $service_detail->api_service, 'amount' => $order_quantity, 'data' => $link]]));
                       
                        if (@$order[0][0]['status'] == "error") {
                            $error    = json_encode($order);
                            $order_id = "";
                            $api_charge = "0";
                            $currencycharge = 1;
                        } else {
                            $error    = "-";
                            $order_id = @$order[0][0]["id"];
                            $orderstatus = fapi_query(array('cmd' => 'orderstatus', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orderid' => [$order_id]));
                            $balance    = fapi_query(array('cmd' => 'profile', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url));
                            $api_charge = $orderstatus[$order_id]["order"]["price"];
                            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                            $auth_user = Auth::user();
                            $currency_id = $auth_user->currency;
                            $currency = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $currency_id)->first();
                            $fromCurrency = $orderstatus->currency;
                            $toCurrency = $currency->currency_get;

                            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                            $auth_user = Auth::user();
                            $currency_id = $auth_user->currency;
                            $currency = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $currency_id)->first();
                            $fromCurrency = $orderstatus->currency;
                            $toCurrency = $currency->currency_get;

                            $api_charge = convertCurrency($api_charge, $fromCurrency, $toCurrency, $rates);

                            $currency   = "TRY";
                            if ($currency == "TRY") {
                                $currencycharge = 1;
                            } elseif ($currency == "USD") {
                                $currencycharge = $settings->currency_value;
                            } elseif ($currency == "EUR") {
                                $currencycharge = $settings->currency_value;
                            }
                        }
                        ## Standart bitti ##
                    } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) {
                        $error    = "-";
                        $order_id = "";
                    }
                }

                if ($dripfeedon == '2') {
                    if (empty($api_charge)) {
                        $api_charge = 0;
                    }
                    if (empty($order_id)) {
                        $order_id = 0;
                    }
                    if (empty($posts)) {
                        $posts = 0;
                    }
                    if (empty($delay)) {
                        $delay = 0;
                    }
                    if (empty($otoMin)) {
                        $otoMin = 0;
                    }
                    if (empty($otoMax)) {
                        $otoMax = 0;
                    }
                    if (empty($expiry)) {
                        $expiry = 0;
                    }

                    $insertArr = [
                        'order_id' => $now_order_id,
                        "order_start" => $start_count,
                        "order_error" => "-",
                        "client_id" => $user->client_id,
                        "api_orderid" => 0,
                        "service_id" => $service_detail->service_id,
                        "order_quantity" => $quantity,
                        "order_charge" => $price,
                        "order_url" => $link,
                        "order_create" => date("Y.m.d H:i:s"),
                        "order_extras" => $extras,
                        // "order_extras" => $request->comments,
                        "last_check" => date("Y.m.d H:i:s"),
                        "order_api" => $api_detail->id,
                        "api_serviceid" => $service_detail->api_service,
                        "dripfeed" => $dripfeedon,
                        "dripfeed_totalcharges" => $dripfeed_totalcharges,
                        "dripfeed_runs" => $runs,
                        "dripfeed_interval" => $interval,
                        "dripfeed_totalquantity" => $dripfeed_totalquantity,
                        "dripfeed_delivery" => 1,
                        "website_id" => WEBSITE_ID,
                        // "order_profit" => $api_charge * $currencycharge,
                        "order_profit" => $api_charge,
                    ];

                    $insert = Order::create($insertArr);
                    $last_id = "";
                    if ($insert) {
                        $last_id = $insert->order_id;
                        $now_order_id += 1;
                        // order created send mail to admin
                        //$this->sendOrderCreationMail($last_id);
                    }
                    $dripfeed_id = $last_id;
                } else {
                    $dripfeed_id  = 0;
                }
                if (empty($api_charge)) {
                    $api_charge = 0;
                }
                if (empty($order_id)) {
                    $order_id = 0;
                }
                if (empty($posts)) {
                    $posts = 0;
                }
                if (empty($delay)) {
                    $delay = 0;
                }
                if (empty($otoMin)) {
                    $otoMin = 0;
                }
                if (empty($otoMax)) {
                    $otoMax = 0;
                }
                if (empty($expiry)) {
                    $expiry = 0;
                }

                // dump(current_currency()->currency_get);
                // dump("from currency-->> ", $fromCurrency);
                // dump($toCurrency);
                // dd($api_charge);

                $insertArr = [
                    "order_id" => $now_order_id,
                    "order_start" => $start_count,
                    "order_error" => $error,
                    "order_detail" => json_encode($order),
                    "client_id" => $user->client_id,
                    "api_orderid" => $order_id,
                    "service_id" => $service_detail->service_id,
                    "order_quantity" => $quantity,
                    "order_charge" => $price / $runs,
                    "order_url" => $link,
                    "order_create" => date("Y.m.d H:i:s"),
                    "order_extras" => $extras,
                    // "order_extras" => $request->comments,
                    "last_check" => date("Y.m.d H:i:s"),
                    "order_api" => $api_detail->id,
                    "api_serviceid" => $service_detail->api_service,
                    "subscriptions_status" => $subscriptions_status,
                    "subscriptions_type" => $subscriptions,
                    "subscriptions_username" => $username,
                    "subscriptions_posts" => $posts,
                    "subscriptions_delay" => $delay,
                    "subscriptions_min" => $otoMin,
                    "subscriptions_max" => $otoMax,
                    "subscriptions_expiry" => $enddate,
                    "dripfeed_id" => $dripfeed_id,
                    "api_charge" => $api_charge,
                    "api_currencycharge" => $currencycharge,
                    // "order_profit" => $api_charge * $currencycharge,
                    "order_profit" => $api_charge,
                    "website_id" => WEBSITE_ID
                ];

                // dd($insertArr);
                $insert = Order::create($insertArr);

                if ($insert) {
                    $last_id = $insert->order_id;
                    // order created send mail to admin
                    //$this->sendOrderCreationMail($last_id);
                }

                $newBalance = $user->balance - $price;
                if ($newBalance < 0) {
                    $remainingDebit = abs($newBalance);
                    $newDebitLimit = $user->debit_limit - $remainingDebit;
                    if ($newDebitLimit >= 0) {
                        $user->debit_limit = $newDebitLimit;
                    } else {
                        $user->debit_limit = 0;
                    }
                }

                $spent = $user->spent + $price;

                $updateArr = [
                    "balance" => $newBalance,
                    "debit_limit" => $user->debit_limit,
                    "spent" => $spent
                ];

                User::where("client_id", $user->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

                $insertArr = [
                    "client_id" => $user->client_id,
                    "action" => "A new order worth $" . $price . " has been placed #" . $last_id,
                    "report_ip" => GetIP(),
                    "report_date" => date("Y-m-d H:i:s"),
                    "website_id" => WEBSITE_ID
                ];

                ClientReport::create($insertArr);

                $order_data = [
                    'success' => 1, 
                    'id' => $last_id, 
                    "service" => $service_detail->service_name, 
                    "service_id" => $service_detail->service_id, 
                    "category_id" => $service_detail->category_id, 
                    "link" => $link, 
                    "quantity" => $quantity, 
                    "price" => $price, 
                    "balance" => $user->balance
                ];

                Session::flash('order_details', $order_data);

                $defaultCategoryId = $service_detail->category_id;

                Session::flash('defaultCategoryId', $defaultCategoryId);

                return redirect()->route('neworder', ['service_id' => $insert->service_id, 'category' => $category]);
                /* api ile sipariş - bitir */
            }
            /* Sipariş ver - bitir */
        }
        return redirect()->route('neworder', ['service_id' => $service_detail->service_id, 'category' => $category])->withError($errorText);
    }

    public function createMassOrder(Request $request)
    {
        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');
        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $error    = 0;
        $postdata = $request->post();
        $validatedData = $request->validate([
            'mass_order' => 'required'
        ]);

        $userData = Auth::guard('web')->user();

        $username = $userData->username;
        $private_type = "url";

        $userData->balance = 100;
        if ($userData->balance == 0) {
            $error    = 1;
            return redirect()->route('neworder')->with('error', "You don't have enough balance");
        }
        $mass_order = preg_split('/\r\n|\r|\n/', $postdata['mass_order']);
        $start_count = "0";
        $runs = 1;
        $enddate = null;
        if (is_array($mass_order)) {
            $errors = 0;
            $successes = 0;
            $current_balance = $userData->balance;
            foreach ($mass_order as $key => $row) {
                $order       = explode("|", $row);
                $order_count = count($order);
                $service     = $order[0];
                $quantity    = $order[1];
                $link        = htmlspecialchars($order[2]);
                $ip          = $request->ip();
                if (substr($link, -1) == "/") {
                    $link = substr($link, 0, -1);
                }
                $subscriptions    = 1;
                $service_detail = DB::connection('mysql')->table('services')->where('api_service', $service)->where('website_id', WEBSITE_ID)->first();

                if ($service_detail == null) {
                    return redirect()->route('neworder')->with('error', "Service details not found!");
                }

                $last_order = Order::where('website_id', WEBSITE_ID)->latest('created_at')->first();
                $now_order_id = $last_order->order_id + 1;
                $api_detail = [];

                if ($service_detail->start_count == "none") {
                    $start_count = "0";
                } else {
                    $start_count = instagramCount(["type" => $private_type, "url" => $link, "search" => $service_detail->start_count]);
                }

                if ($service_detail->service_api != 0) {
                    $api_detail       = DB::connection('mysql')->table('service_api')->where('id', $service_detail->service_api)->where('website_id', WEBSITE_ID)->first();
                }

                if ($service_detail->service_package == 2) {
                    $quantity = $service_detail->service_min;
                    $price    = service_price($service_detail->service_id);
                    $extras   = "";
                } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) {
                    $otoMin           = $service_detail->service_min;
                    $otoMax           = $service_detail->service_min;
                    $extras           = "";
                    $quantity         = $otoMin . "-" . $otoMax;
                    $subscriptions    = 2;
                    $price            = 0;
                } elseif ($service_detail->service_package == 14 ||  $service_detail->service_package == 15) {
                    $extras           = "";
                    $subscriptions    = 2;
                    $quantity         = $service_detail->service_min;
                    $price            = service_price($service_detail->service_id);
                    $posts            = $service_detail->service_autopost;
                    $delay            = 0;
                    $time             = '+' . $service_detail->service_autotime . ' days';
                    $expiry           = date('Y-m-d H:i:s', strtotime($time));
                    $otoMin           = $service_detail->service_min;
                    $otoMax           = $service_detail->service_min;
                } else {
                    $extras   = "";
                }

                if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
                    $price    = service_price($service_detail->service_id);
                } elseif ($service_detail->service_package != 2 && $service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13) {
                    $price    = (service_price($service_detail->service_id) / 1000) * $quantity;
                }

                if ($service_detail->service_package == 14 || $service_detail->service_package == 15) {
                    $subscriptions_status = "limit";
                    $expiry               = date("Y-m-d", strtotime('+' . $service_detail->service_autotime . ' days'));
                } else {
                    $subscriptions_status = "active";
                }
                $dripfeedon             = 1;
                $dripfeed_totalcharges  = "";
                $dripfeed_totalquantity = "";

                if ($service_detail->service_type == 1) {
                    $errors    = $errors + 1;
                } elseif ($service_detail->service_package == 1 && (empty($link) || empty($quantity))) {
                    $errors    = $errors + 1;
                } elseif ($service_detail->service_package == 2 && empty($link)) {
                    $errors    = $errors + 1;
                } elseif ($service_detail->service_package == 3 && (empty($link) || empty($comments))) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 14 || $service_detail->service_package == 15) && empty($username)) {
                    $errors    = $errors + 1;
                } elseif ($service_detail->service_package == 4 && (empty($link) || empty($comments))) {
                    $errors    = $errors + 1;
                    $errorText = "You must fill in all fields.";
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 1 || $service_detail->service_package == 2 || $service_detail->service_package == 3 || $service_detail->service_package == 4) && $quantity > $service_detail->service_max) {
                    $errors    = $errors + 1;
                } elseif ($dripfeedon == 2 && (empty($runs) || empty($interval))) {
                    $errors    = $errors + 1;
                } elseif ($dripfeedon == 2 && $dripfeed_totalquantity > $service_detail["service_max"]) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($username)) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMin)) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($otoMax)) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && empty($posts)) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax < $otoMin) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMin < $service_detail->service_min) {
                    $errors    = $errors + 1;
                } elseif (($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) && $otoMax > $service_detail->service_max) {
                    $errors    = $errors + 1;
                } elseif (instagramProfilecheck(["type" => $private_type, "url" => $link, "return" => "private"]) && $service_detail->instagram_private == 2) {
                    $errors    = $errors + 1;
                    // } elseif ($service_detail->instagram_second == 1 && $countRow && ($service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13 && $service_detail->service_package != 14 && $service_detail->service_package != 15)) {
                    // removed countRow
                } elseif ($service_detail->instagram_second == 1 && ($service_detail->service_package != 11 && $service_detail->service_package != 12 && $service_detail->service_package != 13 && $service_detail->service_package != 14 && $service_detail->service_package != 15)) {
                    $errors    = $errors + 1;
                } elseif (($price > $userData["balance"]) && $userData["balance_type"] == 2) {
                    $errors    = $errors + 1;
                } elseif (($userData->balance - $price < "-" . $userData->debit_limit) && $userData->balance_type == 1) {
                    $errors    = $errors + 1;
                } else {

                    if ($errors < 1) {
                        if ($service_detail->service_api == 0) {
                            $insertArr = [
                                'order_id' => $now_order_id,
                                'order_start' => $order_count,
                                'order_profit' => $price,
                                'order_error' => '-',
                                'client_id' => $userData->client_id,
                                'service_id' => $service_detail->service_id,
                                'order_quantity' => $quantity,
                                'order_charge' => $price,
                                'order_url' => $link,
                                'order_create' => date("Y.m.d H:i:s"),
                                'order_extras' => $extras,
                                'last_check' => date("Y.m.d H:i:s"),
                                'website_id' => WEBSITE_ID
                            ];

                            $orderID = Order::create($insertArr);
                            // order created send mail to admin
                            $this->sendOrderCreationMail($now_order_id);

                            $last_id = $now_order_id;

                            $updateArr = [
                                'balance' => ($userData["balance"] - $price),
                                'spent' => ($userData["spent"] + $price)
                            ];

                            $updateUser = User::where('client_id', $userData->client_id)
                                ->where('website_id', WEBSITE_ID)
                                ->upadte($updateArr);

                            $insertArr = [
                                'client_id' => $userData->client_id,
                                'action' => "A new order worth $" . $price . " has been placed #" . $last_id,
                                'report_ip' => GetIP(),
                                'report_date' => date("Y-m-d H:i:s"),
                                'website_id' => WEBSITE_ID
                            ];

                            $reportCLient = ClientReport::create($insertArr);

                            if ($orderID && $updateUser && ($orderID || $error) && $reportCLient) {
                                $successes = $successes + 1;
                                if ($api_detail->api_limit < $updateUser->balance) {
                                    $updateArr = [
                                        'api_alert' => 2,
                                    ];

                                    ServiceApi::where('id', $api_detail->id)->where('website_id', WEBSITE_ID)->update($updateArr);
                                }
                            } else {
                                $errors    = $errors + 1;
                            }
                        } else {

                            if ($api_detail->api_type == 1) {
                                if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                                    $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'quantity' => $quantity), $api_detail->api_url);
                                    if (@!$order->order) {
                                        $error    = json_encode($order);
                                        $order_id = "";
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } elseif ($service_detail->service_package == 3) {
                                    $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'link' => $link, 'comments' => $comments), $api_detail->api_url);
                                    if (@!$order->order) {
                                        $error    = json_encode($order);
                                        $order_id = "";
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13 || $service_detail->service_package == 14 || $service_detail->service_package == 15) {
                                    $order    = smm_action(array('key' => $api_detail->api_key, 'action' => 'add', 'service' => $service_detail->api_service, 'username' => $link, 'min' => $otoMin, 'max' => $otoMax, 'posts' => $posts, 'old_posts' => "0", 'delay' => $delay, 'expiry' => $expiry), $api_detail->api_url);

                                    if (@!$order->order) {
                                        $error    = json_encode($order);
                                        $order_id = "";
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order->order;
                                    }
                                }
                                $orderstatus = smm_action(array('key' => $api_detail->api_key, 'action' => 'status', 'order' => $order_id), $api_detail->api_url);
                                $balance    = smm_action(array('key' => $api_detail->api_key, 'action' => 'balance'), $api_detail->api_url);

                                $api_charge = 0;
                                if (isset($orderstatus->charge)) {
                                    $api_charge = $orderstatus->charge;
                                }
                                $currencycharge = 1;
                                if (@!$balance->currency) {
                                    $error    = json_encode($balance);
                                    $order_id = "";
                                } else {
                                    $currency   = $balance->currency;
                                    if ($currency == "TRY") {
                                        $currencycharge = 1;
                                    } elseif ($currency == "USD") {
                                        $currencycharge = $settings->currency_value;
                                    } elseif ($currency == "EUR") {
                                        $currencycharge = $settings->currency_value;
                                    }
                                    $balance = $balance->balance;
                                }


                                ## Standart api bitti ##
                            } elseif ($api_detail->api_type == 3) {
                                if ($service_detail->service_package == 1 || $service_detail->service_package == 2) {
                                    ## Standart başla ##
                                    $order    = fapi_query(array('cmd' => 'orderadd', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orders' => [['service' => $service_detail->api_service, 'amount' => $order_quantity, 'data' => $link]]));
                                    if (@$order[0][0]['status'] == "error") {
                                        $error    = json_encode($order);
                                        $order_id = "";
                                        $api_charge = "0";
                                        $currencycharge = 1;
                                    } else {
                                        $error    = "-";
                                        $order_id = @$order[0][0]["id"];
                                        $orderstatus = fapi_query(array('cmd' => 'orderstatus', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url, 'orderid' => [$order_id]));
                                        $balance    = fapi_query(array('cmd' => 'profile', 'token' => $api_detail->api_key, 'apiurl' => $api_detail->api_url));
                                        $api_charge = $orderstatus[$order_id]["order"]["price"];
                                        $currency   = "TRY";
                                        if ($currency == "TRY") {
                                            $currencycharge = 1;
                                        } elseif ($currency == "USD") {
                                            $currencycharge = $settings->currency_value;
                                        } elseif ($currency == "EUR") {
                                            $currencycharge = $settings->currency_value;
                                        }
                                    }
                                    ## Standart bitti ##
                                } elseif ($service_detail->service_package == 11 || $service_detail->service_package == 12 || $service_detail->service_package == 13) {
                                    ## oto başla ##
                                    $error    = "-";
                                    $order_id = "";
                                    ## oto bitti ##
                                }
                            }
                            /* API SİPARİŞ GEÇ BİTTİ */
                            if ($dripfeedon == '2') {
                                if (empty($api_charge)) {
                                    $api_charge = 0;
                                }
                                if (empty($order_id)) {
                                    $order_id = 0;
                                }
                                if (empty($posts)) {
                                    $posts = 0;
                                }
                                if (empty($delay)) {
                                    $delay = 0;
                                }
                                if (empty($otoMin)) {
                                    $otoMin = 0;
                                }
                                if (empty($otoMax)) {
                                    $otoMax = 0;
                                }
                                if (empty($expiry)) {
                                    $expiry = 0;
                                }

                                $insertArr = [
                                    'order_id' => $now_order_id,
                                    "order_start" => $start_count,
                                    "order_error" => "-",
                                    "client_id" => $userData->client_id,
                                    "api_orderid" => 0,
                                    "service_id" => $service_detail->service_id,
                                    "order_quantity" => $quantity,
                                    "order_charge" => $price,
                                    "order_url" => $link,
                                    "order_create" => date("Y.m.d H:i:s"),
                                    "order_extras" => $price,
                                    "last_check" => date("Y.m.d H:i:s"),
                                    "order_api" => $api_detail->id,
                                    "api_serviceid" => $service_detail->api_service,
                                    "dripfeed" => $dripfeedon,
                                    "dripfeed_totalcharges" => $dripfeed_totalcharges,
                                    "dripfeed_runs" => $runs,
                                    "dripfeed_interval" => $interval,
                                    "dripfeed_totalquantity" => $dripfeed_totalquantity,
                                    "dripfeed_delivery" => 1,
                                    "website_id" => WEBSITE_ID,
                                    "order_profit" => $api_charge * $currencycharge,
                                ];

                                $insert = Order::create($insertArr);
                                $last_id = "";
                                if ($insert) {
                                    $last_id = $insert->order_id;
                                    // order created send mail to admin
                                    $this->sendOrderCreationMail($last_id);
                                }
                                $dripfeed_id = $last_id;
                            } else {
                                $dripfeed_id  = 0;
                            }
                            if (empty($api_charge)) {
                                $api_charge = 0;
                            }
                            if (empty($order_id)) {
                                $order_id = 0;
                            }
                            if (empty($posts)) {
                                $posts = 0;
                            }
                            if (empty($delay)) {
                                $delay = 0;
                            }
                            if (empty($otoMin)) {
                                $otoMin = 0;
                            }
                            if (empty($otoMax)) {
                                $otoMax = 0;
                            }
                            if (empty($expiry)) {
                                $expiry = 0;
                            }

                            $insertArr = [
                                "order_id" => $now_order_id,
                                "order_start" => $start_count,
                                "order_error" => $error,
                                "order_detail" => json_encode($order),
                                "client_id" => $userData->client_id,
                                "api_orderid" => $order_id,
                                "service_id" => $service_detail->service_id,
                                "order_quantity" => $quantity,
                                "order_charge" => $price / $runs,
                                "order_url" => $link,
                                "order_create" => date("Y.m.d H:i:s"),
                                "order_extras" => $extras,
                                "last_check" => date("Y.m.d H:i:s"),
                                "order_api" => $api_detail->id,
                                "api_serviceid" => $service_detail->api_service,
                                "subscriptions_status" => $subscriptions_status,
                                "subscriptions_type" => $subscriptions,
                                "subscriptions_username" => $username,
                                "subscriptions_posts" => $posts,
                                "subscriptions_delay" => $delay,
                                "subscriptions_min" => $otoMin,
                                "subscriptions_max" => $otoMax,
                                "subscriptions_expiry" => $enddate,
                                "dripfeed_id" => $dripfeed_id,
                                "api_charge" => $api_charge,
                                "api_currencycharge" => $currencycharge,
                                "order_profit" => $api_charge * $currencycharge,
                                "website_id" => WEBSITE_ID
                            ];

                            $insert = Order::create($insertArr);

                            //dd($insert);
                            if ($insert) {
                                $last_id = $insert->order_id;
                                // order created send mail to admin
                                //$this->sendOrderCreationMail($last_id);
                            }

                            $updateArr = [
                                'balance' => $userData->balance - $price,
                                "spent" => $userData->balance + $price,
                            ];

                            $update = User::where("client_id", $userData->client_id)->where("website_id", WEBSITE_ID)->update($updateArr);

                            $insertArr = [
                                "client_id" => $userData->client_id,
                                "action" => "A new order worth $" . $price . " has been placed #" . $last_id,
                                "report_ip" => GetIP(),
                                "report_date" => date("Y-m-d H:i:s"),
                                "website_id" => WEBSITE_ID
                            ];

                            $insert2 = ClientReport::create($insertArr);

                            if ($insert && $update && ($order_id || $error) && $insert2) {
                                return redirect()->route('neworder');
                            } else {

                                $error    = 1;
                                $errorText = "Error Server";
                            }
                            /* api ile sipariş - bitir */
                        }
                    }
                }
            }

            $pricee = ($current_balance - $userData->balance);
            $total = $errors + $successes;
            $currency = current_currency();
            $currency_symbol = $currency->currency_symbol;
            $currency_value = $currency->currency_value;
            $order_data = [
                'success' => 3,
                "total" => $total,
                "errors" => $errors,
                "successes" => $successes,
                "price" => ($pricee * $currency_value),
                "balance" => ($userData->balance * $currency_value)
            ];

            Session::flash('order_detail_mass', $order_data);
            return redirect()->route('neworder');
        } else {
            return redirect()->route('neworder')->with(['status' => '0', 'message' => "Mass order format is not correct"]);
        }
    }

    public function getServicesByCategory(Request $request)
    {
        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        $currency_value = $currency->currency_value;

        $currency = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->pluck('currency');

        $settings = DB::connection('primary')->table('currency')->where('currency_get', $currency)->first();
        $category_id = $request->input('category_id');
        $services = [];
        if ($category_id != "") {
            $services = Services::where('category_id', $category_id)->where('website_id', WEBSITE_ID)->where('service_type', 2)->orderBy('service_line', 'ASC')->get();
        }
        $data['settings'] = $settings;

        $general_settings = Setting::where("website_id", WEBSITE_ID)->first();
        foreach ($services as $service) {
            $new_name = get_service_formatted_name_from_id($general_settings->service_fromat_type, $general_settings->service_format, $service->service_name, $service->service_min, $service->service_max, $service->service_id, $service->service_price);
            $service->service_name = $new_name;
            $custom_rates = ClientPrice::where("service_id", $service->service_id)->where("client_id", Auth::user()->client_id)->first();
            $service->service_price = !empty($custom_rates) ?  $custom_rates->service_price :  getCurrentCurrencyExchnage($service->service_price, $currency_value);
            $service->service_price = change_currency_user($service->service_price);
        }

        $data['services'] = $services;
        return response()->json($data);
    }

    public function getServiceDetailsById(Request $request)
    {
        $service_id = $request->input('service_id');
        $service = Services::where('service_id', $service_id)->where('website_id', WEBSITE_ID)->first();
        $custom_rates = ClientPrice::where("service_id", $service_id)->where("client_id", Auth::user()->client_id)->first();

        if (!empty($custom_rates)) {
            $service->service_price = $custom_rates->service_price;
        }

        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        $currency_value = $currency->currency_value;
        // $service->service_price = $service->service_price * $currency->currency_value;
        $service->service_price = $service->service_price;
        $service->service_price = change_currency_user($service->service_price, 'non');

        return response()->json($service);
    }

    public function change_currency(Request $request)
    {
        $id = (int) $request->id;
        $auth = Auth::user();

        if (!empty($id)) {
            $currency = Currency::where(['currency_id' => $id, 'currency_status' => '1'])->first();
            if (!empty($currency)) {
                // Session::put('current_currency_id', $id);
                $auth->currency = $id;
                $auth->save();
                // change_currency_user(1452);
            }
        }
        return redirect()->route('neworder');
    }

    public function sendOrderCreationMail($last_id)
    {
        $user =  Auth::guard('web')->user();
        $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();

        if ($generalSettings->alert_newmanuelservice == 2) {
            // send order details mail
            $data = [
                'email_to' => $generalSettings->admin_mail,
                'from_email' => $user->email,
                'from_name' => $user->username,
                'reply_to_email' => $user->email,
                'reply_to_name' => $user->username,
                'subject' => 'New Order Created',
                'email_template' => 'orderDetails',
                'content' => "Your website has a new order with the ID #'.$last_id.' available.",
            ];
            $smtpConfig = [
                "host"  => $generalSettings->smtp_server,
                "port"  => $generalSettings->smtp_port,
                "username"  => $generalSettings->smtp_user,
                "password"  => $generalSettings->smtp_pass,
                "encryption" => $generalSettings->smtp_protocol,
            ];
            $this->emailService->sendEmail($data, $smtpConfig);
        }

        // send sms to admin
        sendSMSToAdmin($generalSettings->admin_telephone, "New Order Created");
    }

    public function LayoutChange()
    {
        $access = Session::get('access');
        $access = json_decode($access);

        $login_date = Carbon::now()->subHours(1)->format('Y-m-d H:i:s');
        $login_date_admin = Carbon::now()->subHours(24)->format('Y-m-d H:i:s');
        // Count paying users
        $payingUsers = Clients::where('website_id', WEBSITE_ID)
            ->where('type', 'user')
            ->where('balance', '>', 0)
            ->where('spent', '>', 0)
            ->count();

        // Count total users
        $totalUsers = Clients::where('website_id', WEBSITE_ID)
            ->where('type', 'user')
            ->count();

        // Calculate conversion rate
        $conversionRate = ($totalUsers > 0) ? round(($payingUsers / $totalUsers) * 100, 2) : 0;

        $totalOrders = Order::where('website_id', WEBSITE_ID)->count();

        // Count failed orders
        $failCount = Order::where(['dripfeed' => '1', 'subscriptions_type' => '1', 'website_id' => WEBSITE_ID])->where('order_error', '!=', '-')->count();

        $completeCount = Order::where(['dripfeed' => '1', 'subscriptions_type' => '1', 'order_status' => 'completed', 'website_id' => WEBSITE_ID])->count();

        $pendingCount = Order::where(['dripfeed' => '1', 'subscriptions_type' => '1', 'order_status' => 'pending', 'website_id' => WEBSITE_ID])->count();

        $partialCount = Order::where(['dripfeed' => '1', 'subscriptions_type' => '1', 'order_status' => 'partial', 'website_id' => WEBSITE_ID])->count();

        // $totalOrders = countRow(["table"=>"orders","where"=>["website_id"=>WEBSITE_ID]]);
        $totalOrders = Order::where(['website_id' => WEBSITE_ID])->count();

        $failPercent = $completePercent = $pendingPercent = $partialPercent = 0;
        if ($totalOrders != 0) {
            $failPercent = round($failCount / $totalOrders * 100, 2);
            $completePercent = round($completeCount / $totalOrders * 100, 2);
            $pendingPercent = round($pendingCount / $totalOrders * 100, 2);
            $partialPercent = round($partialCount / $totalOrders * 100, 2);
        }

        $totalPayments = Payment::where('website_id', WEBSITE_ID)->count();

        // Count pending tickets
        $totalPendingTickets = Tickets::where('client_new', '2')
            ->where('website_id', WEBSITE_ID)
            ->count();

        // Fetch latest payments with joins
        $latestPayments = Payment::join('payment_methods', 'payment_methods.id', '=', 'payments.payment_method')
            ->join('clients', 'clients.client_id', '=', 'payments.client_id')
            ->where('payments.payment_method', '!=', '6')
            ->where('payments.payment_status', '3')
            ->where('payments.website_id', WEBSITE_ID)
            ->where('clients.website_id', WEBSITE_ID)
            ->orderByDesc('payments.payment_id')
            ->limit(5)
            ->get();

        // Fetch latest users
        $latestUsers = Clients::where('website_id', WEBSITE_ID)
            ->where('type', 'user')
            ->orderByDesc('client_id')
            ->limit(5)
            ->get();

        // Fetch recent users
        $recentUsers = Clients::where('website_id', WEBSITE_ID)
            ->where('type', 'user')
            ->where('login_date', '>=', $login_date)
            ->get();

        // Fetch recent admin users
        $recentAdminUsers = Clients::where('website_id', WEBSITE_ID)
            ->where('type', 'admin')
            ->where('login_date', '>=', $login_date_admin)
            ->get();

        // Fetch ServiceApi logs using direct query
        $serviceApiLogs = DB::connection('mysql')->select("SELECT * FROM serviceapi_alert WHERE website_id = :website_id ORDER BY id DESC", ['website_id' => WEBSITE_ID]);

        // Pass multiple variables to the view using compact
        return view('admin.dashboard', compact('totalUsers', 'totalOrders', 'failCount', 'completeCount', 'pendingCount', 'failPercent', 'completePercent', 'pendingPercent', 'partialPercent', 'partialCount', 'totalPayments', 'totalPendingTickets', 'conversionRate', 'latestPayments', 'latestUsers', 'recentUsers', 'recentAdminUsers', 'serviceApiLogs'));
        // return view('admin.layouts.app_header');
    }

}
