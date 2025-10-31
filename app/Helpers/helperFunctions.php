<?php

use App\Models\Currency;
use App\Models\Payment;
use App\Models\IntegrationsData;
use App\Models\User;
use App\Models\ServiceUpdates;
use App\Models\{TicketReply, Clients, PanelOrder, Services, Order, Setting};
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

$web_id = WEBSITE_ID;
if (!function_exists('current_currency')) {
    function current_currency()
    {
        // $currency_id = Session::get('current_currency_id'); // if INR then 2
        if(isset(Auth::user()->type) && Auth::user()->type == "user"){
            $currency_id = Auth::user()->currency;
        }elseif(Auth::guard('admin')->user()){
            $currency_id = Auth::guard('admin')->user()->currency;
        }else{
            $panel = PanelOrder::where("id", WEBSITE_ID)->first();
            $currency_table = Currency::where('currency_get', $panel->currency)->first();
            $currency_id = $currency_table->currency_id;
        }
      
        $currency = Currency::select(CURRENCY_TABLE . '.*');
        if ($currency_id != '' && $currency_id != '0') {
            $currency->where('currency_id', $currency_id);
        }
        $currency->where('currency_status', '1');
        $currency->orderBy('currency_id', 'ASC');
        $currency = $currency->first();
        return $currency;
    }
}
if (!function_exists('currency_change')) {
    function currency_change($currency_id)
    {
        // $access = Session::get('access');
        // $access = json_decode($access);
        $auth_admin = auth('admin')->user();
        $user = Clients::where('client_id', $auth_admin->client_id)->first();
        $setting_table = Setting::where('website_id', WEBSITE_ID)->first();
        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
        $currency_client = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $user->currency)->first();
        $fromCurrency = $currency_client->currency_get;
        
        $currency = Currency::select(CURRENCY_TABLE . '.*')->where('currency_status', '1')->where('currency_id', $currency_id)->first();
        $toCurrency = $currency->currency_get;

        $user->currency = (int) $currency_id;
        $user->save();

        if($user->type == "admin"){
            $all_users = Clients::get();
            foreach($all_users as $u){
                $u->currency = (int) $currency_id;
                $u->save();
            }
            $auth_user = Auth::guard('admin')->user();
            $auth_user->currency = (int) $currency_id;
            $auth_user->save();

            if($setting_table){
                $setting_table->site_currency = $currency->currency_get;
                $setting_table->site_currency_icon = $currency->currency_symbol;
                $setting_table->save();
            }
        }else{
            $auth_user = Auth::user();
            $auth_user->currency = (int) $currency_id;
            $auth_user->save();
        }


        PanelOrder::where("id", WEBSITE_ID)->update(["currency" => $currency->currency_get]);

        User::where('website_id', WEBSITE_ID)->chunk(100, function ($clients) use ($fromCurrency, $toCurrency, $rates) {
            foreach ($clients as $client) {
                if ($client->balance != 0) {
                    $client_balance = convertCurrency($client->balance, $fromCurrency, $toCurrency, $rates);
                    $client->balance = $client_balance;
                }
                if ($client->debit_limit != 0) {
                    $debit_limit = convertCurrency($client->debit_limit, $fromCurrency, $toCurrency, $rates);
                    $client->debit_limit = $debit_limit;
                }
                if ($client->spent != 0) {
                    $spent = convertCurrency($client->spent, $fromCurrency, $toCurrency, $rates);
                    $client->spent = $spent;
                }
                if ($client->available_earnings != 0) {
                    $available_earnings = convertCurrency($client->available_earnings, $fromCurrency, $toCurrency, $rates);
                    $client->available_earnings = $available_earnings;
                }
                if ($client->total_earnings != 0) {
                    $total_earnings = convertCurrency($client->total_earnings, $fromCurrency, $toCurrency, $rates);
                    $client->total_earnings = $total_earnings;
                }
                if ($client->total_commission != 0) {
                    $total_commission = convertCurrency($client->total_commission, $fromCurrency, $toCurrency, $rates);
                    $client->total_commission = $total_commission;
                }
                if ($client->referral_payments != 0) {
                    $referral_payments = convertCurrency($client->referral_payments, $fromCurrency, $toCurrency, $rates);
                    $client->referral_payments = $referral_payments;
                }
                $client->save();
            }
        });

        Order::where('website_id', WEBSITE_ID)->chunk(100, function ($orders) use ($fromCurrency, $toCurrency, $rates) {
            foreach ($orders as $order) {
                if ($order->order_profit != 0) {
                    $order_profit = convertCurrency($order->order_profit, $fromCurrency, $toCurrency, $rates);
                    $order->order_profit = $order_profit;
                }

                if ($order->order_charge != 0) {
                    $order_charge = convertCurrency($order->order_charge, $fromCurrency, $toCurrency, $rates);
                    $order->order_charge = $order_charge;
                }

                if ($order->api_charge != 0) {
                    $api_charge = convertCurrency($order->api_charge, $fromCurrency, $toCurrency, $rates);
                    $order->api_charge = $api_charge;
                }

                if ($order->api_currencycharge != 0) {
                    $api_currencycharge = convertCurrency($order->api_currencycharge, $fromCurrency, $toCurrency, $rates);
                    $order->api_currencycharge = $api_currencycharge;
                }

                if ($order->dripfeed_totalcharges != 0) {
                    $dripfeed_totalcharges = convertCurrency($order->dripfeed_totalcharges, $fromCurrency, $toCurrency, $rates);
                    $order->dripfeed_totalcharges = $dripfeed_totalcharges;
                }

                if ($order->order_detail != null) {
                    $decoded = deepJsonDecode($order->order_detail);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $originalCurrency = $decoded['currency'] ?? null;
                        if (isset($originalCurrency) && $originalCurrency != $toCurrency && isset($decoded['charge'])) {
                            $order_charge = convertCurrency($decoded['charge'], $originalCurrency, $toCurrency, $rates);
                            $decoded['charge'] = $order_charge;
                            $decoded['currency'] = $toCurrency;
                        }

                        $api_detail = json_encode($decoded);
                        $order->order_detail = $api_detail;
                    }
                }
                $order->save();
            }
        });
        
        Services::where('website_id', WEBSITE_ID)->chunk(100, function ($services) use ($fromCurrency, $toCurrency, $rates) {
            foreach ($services as $service) {

                if ($service->service_price != 0) {
                    $service_price = convertCurrency($service->service_price, $fromCurrency, $toCurrency, $rates);
                    $service->service_price = $service_price;
                }

                if ($service->api_detail != null) {
                    // $decoded = json_decode($service->api_detail, true); // Decode once
                    $decoded = deepJsonDecode($service->api_detail);

                    if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
                        $originalCurrency = $decoded['currency'] ?? null;
                        if ($originalCurrency && $originalCurrency != $toCurrency) {
                            $decoded['rate'] = convertCurrency($decoded['rate'], $originalCurrency, $toCurrency, $rates);
                            $decoded['currency'] = $toCurrency;
                        }

                        $api_detail = json_encode($decoded); // Proper encoding
                        $service->api_detail = $api_detail;
                    }
                }

                $service->save();
            }
        });
        
        Payment::where('website_id', WEBSITE_ID)->chunk(100, function ($payments) use ($fromCurrency, $toCurrency, $rates) {
            foreach ($payments as $payment) {

                if ($payment->client_balance != 0) {
                    $client_balance = convertCurrency($payment->client_balance, $fromCurrency, $toCurrency, $rates);
                    $payment->client_balance = $client_balance;
                }

                if ($payment->payment_amount != 0) {
                    $payment_amount = convertCurrency($payment->payment_amount, $fromCurrency, $toCurrency, $rates);
                    $payment->payment_amount = $payment_amount;
                }

                $payment->save();
            }
        });

        return $currency_client;
    }
}

if (!function_exists('change_currency_user')) {
    function change_currency_user($amount, $symbol=null)
    {
        $amount = floatval(str_replace(',', '', $amount));
        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();

        $admin = PanelOrder::where('id', WEBSITE_ID)->first();
        $currency = Currency::where('currency_get', $admin->currency)->first();
        $admin_currency = $currency->currency_get;

        $user = Auth::user();
        $user_currency = Currency::where('currency_id', $user->currency)->first();
        $user_currency_symbol = $user_currency->currency_symbol;
        $user_currency = $user_currency->currency_get;
       
        if($admin_currency != $user_currency){
            $client_balance = convertCurrency($amount, $admin_currency, $user_currency, $rates);
            
            $formatted = formatSmartNumber($client_balance);
            if ($symbol === 'non') {
                return $formatted;
            }
            return $user_currency_symbol . ' ' . $formatted;
            // if($symbol=='non'){
            //     return number_format($client_balance, 6);
            // }
            // $no_format = number_format($client_balance, 6);

            // $string_concat = $user_currency_symbol." ".$no_format;
            // return $string_concat;
        }else{
            $formatted = formatSmartNumber($amount);
            if ($symbol === 'non') {
                return $formatted;
            }
            return $user_currency_symbol . ' ' . $formatted;
            // if($symbol=='non'){
            //     return number_format($amount, 6);
            // }
            // $no_format = number_format($amount, 6);
            // $string_concat = $user_currency_symbol." ".$no_format;
            // return $string_concat;
        }
    }
}


function formatSmartNumber($number) {
    $float = (float) $number;

    if ($float == 0) {
        return '0.00';
    }

    if ($float > 0 && $float < 1) {
        return rtrim(rtrim(number_format($float, 10, '.', ''), '0'), '.');
    }

    return rtrim(rtrim(number_format($float, 2, '.', ''), '0'), '.');
}


if(!function_exists('currency_convert')){
    function currency_convert($providerCurrencyCode, $websiteCurrencyCode, $service_rate){
        if ($providerCurrencyCode != $websiteCurrencyCode) {
            $providerCurrency = Currency::where('currency_get', $providerCurrencyCode)->first();
            $siteCurrency = Currency::where('currency_get', $websiteCurrencyCode)->first();

            $providerRate = $providerCurrency->currency_value ?? null;
            $siteRate = $siteCurrency->currency_value ?? null;

            if ($providerRate && $siteRate) {
                $rate = ($service_rate / $providerRate) * $siteRate;
            } else {
                $rate = $service_rate;
            }
        } else {
            $rate = $service_rate;
        }

        return $rate;
    }
}

function deepJsonDecode($value) {
    $tries = 0;
    while (is_string($value) && $tries < 5) {
        $decoded = json_decode($value, true);
        if (json_last_error() === JSON_ERROR_NONE && is_array($decoded)) {
            return $decoded;
        }
        $value = stripslashes($value);
        $tries++;
    }
    return null; // fail-safe
}

if (!function_exists('convertCurrency')) {
    function convertCurrency($amount, $fromCurrency, $toCurrency, $rates) {
        $amount = floatval(str_replace(',', '', $amount));
        if (!isset($rates[$fromCurrency]) || !isset($rates[$toCurrency])) {
            return "Currency not supported.";
        }

        $amountInUSD = $amount / $rates[$fromCurrency];
        
        $convertedAmount = $amountInUSD * $rates[$toCurrency];

        if ($convertedAmount == 0.0) {
            return '0.00';
        }

        // If < 1, allow up to 10 digits (e.g., 0.000734)
        if ($convertedAmount > 0 && $convertedAmount < 1) {
            return rtrim(rtrim(number_format($convertedAmount, 10, '.', ''), '0'), '.');
        }

        // If it has more than 2 decimal digits, keep full
        if (floor($convertedAmount * 100) != $convertedAmount * 100) {
            return rtrim(rtrim(number_format($convertedAmount, 10, '.', ''), '0'), '.');
        }

        // Otherwise return normal 2-decimal value
        return number_format($convertedAmount, 2, '.', '');

        // $formatted = number_format($convertedAmount, 2, '.', '');
    
        // if ($formatted == '0.00' && $convertedAmount != 0) {
        //     return number_format($convertedAmount, 6, '.', '');
        // }

        // return $formatted;
    }
}

if (!function_exists('convertToHoursMins')) {
    function convertToHoursMins($time, $format = '%02d:%02d')
    {
        if ($time < 1) {
            return;
        }
        $hours = floor($time / 60);
        $minutes = ($time % 60);
        return sprintf($format, $hours, $minutes);
    }
}

if (!function_exists('notification_updates')) {
    function notification_updates()
    {

        $service_updates = ServiceUpdates::where("website_id", WEBSITE_ID)->orderBy('update_date', 'desc')->get()->toArray();

        // $service_updates = array_group_by($service_updates,"update_date");

        return $service_updates;
    }
}

if (!function_exists('CreateApiKey')) {
    function CreateApiKey($data)
    {

        global $conn;
        $data = md5($data["email"] . $data["username"] . rand(9999, 2324332));

        $user = User::where("apikey", $data)->where("website_id", WEBSITE_ID)->first();
        if (!empty($user)) {
            CreateApiKey();
        } else {
            return $data;
        }
    }
}

if (!function_exists('get_timezones')) {
    function get_timezones()
    {

        $timezones  = [
            ["label" => "(UTC -12:00) Baker/Howland Island", "timezone" => "-54000"],
            ["label" => "(UTC -11:00) Niue", "timezone" => "-50400"],
            ["label" => "(UTC -10:00) Hawaii-Aleutian Standard Time, Cook Islands, Tahiti", "timezone" => "-46800"],
            ["label" => "(UTC -9:30) Marquesas Islands", "timezone" => "-45000"],
            ["label" => "(UTC -9:00) Alaska Standard Time, Gambier Islands", "timezone" => "-43200"],
            ["label" => "(UTC -8:00) Pacific Standard Time, Clipperton Island", "timezone" => "-39600"],
            ["label" => "(UTC -7:00) Mountain Standard Time", "timezone" => "-36000"],
            ["label" => "(UTC -6:00) Central Standard Time", "timezone" => "-32400"],
            ["label" => "(UTC -5:00) Eastern Standard Time, Western Caribbean Standard Time", "timezone" => "-28800"],
            ["label" => "(UTC -4:30) Venezuelan Standard Time", "timezone" => "-27000"],
            ["label" => "(UTC -4:00) Atlantic Standard Time, Eastern Caribbean Standard Time", "timezone" => "-25200"],
            ["label" => "(UTC -3:30) Newfoundland Standard Time", "timezone" => "-23400"],
            ["label" => "(UTC -3:00) Argentina, Brazil, French Guiana, Uruguay", "timezone" => "-21600"],
            ["label" => "(UTC -2:00) South Georgia/South Sandwich Islands", "timezone" => "-18000"],
            ["label" => "(UTC -1:00) Azores, Cape Verde Islands", "timezone" => "-14400"],
            ["label" => "(UTC) Greenwich Mean Time, Western European Time", "timezone" => "-10800"],
            ["label" => "(UTC +1:00) Central European Time, West Africa Time", "timezone" => "-7200"],
            ["label" => "(UTC +2:00) Central Africa Time, Eastern European Time, Kaliningrad Time", "timezone" => "-3600"],
            ["label" => "(UTC +3:00) Moscow Time, East Africa Time, Arabia Standard Time", "timezone" => "0"],
            ["label" => "(UTC +3:30) Iran Standard Time", "timezone" => "1800"],
            ["label" => "(UTC +4:00) Azerbaijan Standard Time, Samara Time", "timezone" => "3600"],
            ["label" => "(UTC +4:30) Afghanistan", "timezone" => "5400"],
            ["label" => "(UTC +5:00) Pakistan Standard Time, Yekaterinburg Time", "timezone" => "7200"],
            ["label" => "(UTC +5:30) Indian Standard Time, Sri Lanka Time", "timezone" => "9000"],
            ["label" => "(UTC +5:45) Nepal Time", "timezone" => "9900"],
            ["label" => "(UTC +6:00) Bangladesh Standard Time, Bhutan Time, Omsk Time", "timezone" => "10800"],
            ["label" => "(UTC +6:30) Cocos Islands, Myanmar", "timezone" => "12600"],
            ["label" => "(UTC +7:00) Krasnoyarsk Time, Cambodia, Laos, Thailand, Vietnam", "timezone" => "14400"],
            ["label" => "(UTC +8:00) Australian Western Standard Time, Beijing Time, Irkutsk Time", "timezone" => "18000"],
            ["label" => "(UTC +8:45) Australian Central Western Standard Time", "timezone" => "20700"],
            ["label" => "(UTC +9:00) Japan Standard Time, Korea Standard Time, Yakutsk Time", "timezone" => "21600"],
            ["label" => "(UTC +9:30) Australian Central Standard Time", "timezone" => "23400"],
            ["label" => "(UTC +10:00) Australian Eastern Standard Time, Vladivostok Time", "timezone" => "25200"],
            ["label" => "(UTC +10:30) Lord Howe Island", "timezone" => "27000"],
            ["label" => "(UTC +11:00) Srednekolymsk Time, Solomon Islands, Vanuatu", "timezone" => "28800"],
            ["label" => "(UTC +11:30) Norfolk Island", "timezone" => "30600"],
            ["label" => "(UTC +12:00) Fiji, Gilbert Islands, Kamchatka Time, New Zealand Standard Time", "timezone" => "32400"],
            ["label" => "(UTC +12:45) Chatham Islands Standard Time", "timezone" => "35100"],
            ["label" => "(UTC +13:00) Samoa Time Zone, Phoenix Islands Time, Tonga", "timezone" => "36000"],
            ["label" => "(UTC +14:00) Line Islands", "timezone" => "39600"]
        ];

        return $timezones;
    }
}

if (!function_exists('smm_action')) {
    function smm_action($data, $api)
    {
        $ch = curl_init();
        // curl_setopt($ch, CURLOPT_HTTPHEADER, 'Cookie: PHPSESSID=rfvehilpl7abpn21f6ccquove5; csrf_token=b63fe5dcd2c329772ce4d3b02cddce64_7300888391fb4138dbf9638cc01ec1f9');
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
        curl_setopt($ch, CURLOPT_URL, $api);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, true);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        $result = curl_exec($ch);
        
        if (curl_errno($ch) != 0 && empty($result)) {
            $result = false;
        }
        curl_close($ch);

        return json_decode($result);
    }
}

if (!function_exists('fapi_query')) {
    function fapi_query($data)
    {
        $ch = curl_init();
        curl_setopt_array(
            $ch,
            array(
                CURLOPT_URL             => $data["apiurl"],
                CURLOPT_RETURNTRANSFER  => true,
                CURLOPT_CONNECTTIMEOUT  => 15,
                CURLOPT_TIMEOUT         => 30,
                CURLOPT_POST            => true,
                CURLOPT_POSTFIELDS      => http_build_query(
                    array(
                        'jsonapi' => json_encode(
                            array_merge($this->data, $data),
                            JSON_UNESCAPED_UNICODE
                        )
                    )
                )
            )
        );
        $cr = curl_exec($ch);
        if (curl_errno($ch) == 0 && !empty($cr))
            return @json_decode($cr, true);
        else
            return false;
    }
}

if (!function_exists('get_all_currencies')) {
    function get_all_currencies()
    {
        $currency = Currency::select(CURRENCY_TABLE . '.*');
        $currency->where('currency_status', '1');
        $currency->orderBy('currency_id', 'ASC');
        $currency = $currency->get();
        return $currency;
    }
}

if (!function_exists('priceFormats')) {
    function priceFormat($price)
    {
        return currency_format($price);
    }
}

if (!function_exists('currency_format')) {
    function currency_format($number)
    {
        $decimal = CURRENCY_ROUNDING;
        $decimalpoint = get_value_from_name(DECIMAL_SEPARATOR);
        $separator = get_value_from_name(CURRENCY_SEPARATOR);

        if ($decimal == "") {
            $decimal = 4;
        }

        if ($decimalpoint == "") {
            $decimalpoint = ".";
        }

        if ($separator == "") {
            $separator = ",";
        }

        $number = number_format($number, $decimal, $decimalpoint, $separator);
        return $number;
    }
}

// if (!function_exists('getCurrentCurrencyExchnage')) {
//     function getCurrentCurrencyExchnage($amount, $exchnage)
//     {
//         $float = (float) $amount;
//         if ($float == 0) {
//             return '0.00';
//         }
//         if ($float > 0 && $float < 1) {
//             return rtrim(rtrim(number_format($float, 10, '.', ''), '0'), '.');
//         }
//         return rtrim(rtrim(number_format($float, 2, '.', ''), '0'), '.');
//         // $formatted = number_format($amount, 6, '.', '');
//         // // return round((floatval($amount) * floatval($exchnage)), 4);
//         // // return floatval($formatted);
//         // return $formatted;
//     }
// }
if (!function_exists('getCurrentCurrencyExchnage')) {
    function getCurrentCurrencyExchnage($amount, $exchnage)
    {
        $float = (float) $amount;

        if ($float == 0.0) {
            return '0.00';
        }

        if ($float > 0 && $float < 1) {
            return rtrim(rtrim(number_format($float, 10, '.', ''), '0'), '.');
        }

        if (floor($float * 100) != $float * 100) {
            return rtrim(rtrim(number_format($float, 10, '.', ''), '0'), '.');
        }

        return number_format($float, 2, '.', '');
    }
}

if (!function_exists('getUSDPrice')) {
    function getUSDPrice($price)
    {
        // $currencyId = Session::get('current_currency_id');
        $auth_user = auth('admin')->user(); 
        $currencyId = $auth_user->currency;
        $currency_value = 1;
        if ($currencyId != 1) {
            $getCurrencyPrice = current_currency();
            $currency_value = floatval($getCurrencyPrice->currency_value);
        }
        return round((floatval($price) / $currency_value), 6);
    }
}

if (!function_exists('get_value_from_name')) {
    function get_value_from_name($value)
    {
        switch ($value) {
            case "comma":
                return ",";
                break;
            case "dot":
                return ".";
                break;
            case "space":
                return " ";
                break;
            case "star":
                return "*";
                break;
        }
    }
}

if (!function_exists('send_push_notification')) {
    function send_push_notification($title, $messageString, $type, $additional_data, $target, $device_type = 'I', $isSilent = false)
    {

        $url = 'https://fcm.googleapis.com/fcm/send';
        $notification_data = array();

        $siteTitle = env('APP_NAME');
        if (!empty($title)) {
            $siteTitle = $title;
        }
        $notification_data['title'] = $siteTitle;
        $notification_data['ticker'] = $siteTitle;
        $notification_data['vibrate'] = 1;
        $notification_data['sound'] = 1;
        $notification_data['message'] = $messageString;
        $notification_data['alert'] = $messageString;
        $notification_data['type'] = $type;

        if (!empty($additional_data)) {
            if ((is_array($additional_data)) && (count($additional_data) > 0)) {
                foreach ($additional_data as $key => $val) {
                    $notification_data[$key] = $val;
                }
            } else {
                $additional_data = new stdClass();
            }
        }
        $notification_data['additional_data'] = $additional_data;

        $fields = array();
        if ($device_type == "I") {
            $notification_data['body'] = $notification_data['message'];
            if ($isSilent == true) {
                $fields['content_available'] = true;
                $fields['data'] = $notification_data;
            } else {
                $fields['notification'] = $notification_data;
            }
        } else {
            $fields['notification'] = $notification_data;
            $fields['data'] = $additional_data;
        }

        $fields['priority'] = "high";
        $fields['to'] = $target;
        $headers = array('Content-Type:application/json', 'Authorization:key=' . FCM_SERVER_KEY);
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($fields));
        $result = curl_exec($ch);

        if ($result === FALSE) {
            // die('FCM Send Error: ' . curl_error($ch));
        }
        curl_close($ch);
        return $result;
    }
}

if (!function_exists('get_public_menu')) {
    function get_public_menu()
    {
        $menus = DB::connection('mysql')->table('menus')->where('menu_show', 'public')->get();
        return $menus;
    }
}

if (!function_exists('header_balance')) {
    function header_balance()
    {

        $user =  Auth::guard('web')->user();

        // $currency_detail = current_currency();
        $currency_detail = Currency::find($user->currency);
        $currency_symbol = $currency_detail->currency_symbol;
        $currency_value = $currency_detail->currency_value;

        return  currency_format($user->balance);
        // $balance = $currency_symbol . currency_format($user->balance * $currency_value);
        // $balance = $currency_symbol . currency_format($user->balance);
        // return $balance;
    }
}

if (!function_exists('GetIP')) {
    function GetIP()
    {

        /*foreach (array('HTTP_CLIENT_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_X_FORWARDED', 'HTTP_X_CLUSTER_CLIENT_IP', 'HTTP_FORWARDED_FOR', 'HTTP_FORWARDED', 'REMOTE_ADDR') as $key){
            if (array_key_exists($key, $_SERVER) === true){
                foreach (explode(',', $_SERVER[$key]) as $ip){
                    $ip = trim($ip);
                    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false){
                        return $ip;
                    }
                }
            }
        } */
        $request = new Request();
        $ip =  $request->getClientIp();

        if ($ip == "") {
            $ip = "127.0.0.0";
        }

        return $ip;
    }
}

if (!function_exists('get_after_login_menu')) {
    function get_after_login_menu()
    {
        $menus = DB::connection('mysql')->table('menus')->where('menu_show', 'signed')->get();
        return $menus;
    }
}

if (!function_exists('website_settings')) {
    function website_settings()
    {
        try {
            if (!defined('WEBSITE_ID') || WEBSITE_ID === '') {
                return null;
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('settings')) {
                return null;
            }
            $settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
            return $settings;
        } catch (\Exception $e) {
            return null;
        }
    }
}

if (!function_exists('sendSMSToAdmin')) {
    function sendSMSToAdmin($tel, $text)
    {
        $siteSettings = DB::connection('mysql')->table('settings')->where("website_id", WEBSITE_ID)->first();
        $xml = '<?xml version="1.0" encoding="UTF-8"?>
              <mainbody>
                <header>
                  <company>Netgsm</company>
                  <usercode>' . $siteSettings->sms_user . '</usercode>
                  <password>' . $siteSettings->sms_pass . '</password>
                  <type>1:n</type>
                  <msgheader>' . $siteSettings->sms_title . '</msgheader>
                </header>
                <body>
                  <msg><![CDATA[' . $text . ']]></msg>
                  <no>' . $tel . '</no>
                </body>
              </mainbody>';

        $send  = XMLPOST('https://api.netgsm.com.tr/sms/send/xml', $xml);
        $sonuc  = substr($send, 0, 2);
        if ($sonuc["0"] == 00) {
            return true;
        } else {
            return false;
        }
    }
}


if (!function_exists('XMLPOST')) {
    function XMLPOST($PostAddress, $xmlData)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $PostAddress);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 2);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_HTTPHEADER, array("Content-Type: text/xml; charset=UTF-8"));
        curl_setopt($ch, CURLOPT_TIMEOUT, 30);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $xmlData);
        $result = curl_exec($ch);
        return $result;
    }
}


if (!function_exists('sendMailToAdmin')) {
    function sendMailToAdmin()
    {
        $settings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();
        return $settings;
    }
}

if (!function_exists('integrationData')) {
    function integrationData()
    {
        try {
            if (!defined('WEBSITE_ID') || WEBSITE_ID === '') {
                return [];
            }
            if (!\Illuminate\Support\Facades\Schema::hasTable('integrations_data')) {
                return [];
            }
            $integrations = IntegrationsData::where('website_id', WEBSITE_ID)->with('integrations_data_integration')->get();

            $integrationData = [];
            $integrationData["whatsapp"] = $integrationData["tawkto"] = $integrationData["analytics"] = $integrationData["snowfall"] = new stdClass();
            $integrationData["whatsapp"]->status = 0;
            $integrationData["tawkto"]->status = 0;
            $integrationData["analytics"]->status = 0;
            $integrationData["snowfall"]->status = 0;
            foreach ($integrations as $integration) {
                if ($integration->data != "") {
                    $data = json_decode($integration->data);
                    if ($integration->int_id == 1) {
                        $integrationData["whatsapp"] = $data;
                    }
                    if ($integration->int_id == 2) {
                        $integrationData["tawkto"] = $data;
                    }
                    if ($integration->int_id == 3) {
                        $integrationData["analytics"] = $data;
                    }
                    if ($integration->int_id == 4) {
                        $integrationData["snowfall"] = $data;
                    }
                }
            }
            return $integrationData;
        } catch (\Exception $e) {
            return [];
        }
    }
}

if (!function_exists('integrationDataNew')) {
    function integrationDataNew()
    {
        $integrations = IntegrationsData::where('website_id', WEBSITE_ID)->with('integrations_data_integration')->get();

        $integrationData = [];
        
        foreach ($integrations as $integration) {
            $type = $integration->integrations_data_integration->code;
            $data = json_decode($integration->data);
            $integrationData[$type] = $data;
        }
        return $integrationData;
    }
}

if (!function_exists('get_notice')) {
    function get_notice()
    {
        $userData = Auth::guard('web')->user();
        $notice = DB::connection('mysql')->table("notices")
            ->leftjoin("notice_views", "notice_views.view_notice_id", "=", "notices.notice_id")
            // ->leftjoin("notice_views","notice_views.client_id","=",$userData->client_id)
            ->where("notice_views.notice_view", NULL)
            ->where("notices.website_id", WEBSITE_ID)
            ->where("notices.notice_status", '1')
            ->where("notices.notice_time_limit", ">", NOW())
            ->orderBy("notice_id", "DESC")
            ->first();

        if (!empty($notice)) {

            $notice_id = $notice->notice_id;
            $insertArr = [
                'view_notice_id' => $notice_id,
                'client_id' => $userData->client_id,
                'view_website_id' => WEBSITE_ID
            ];
            DB::connection('mysql')->table("notice_views")->insert($insertArr);
        }

        return $notice;
    }
}


if (!function_exists('smmapi_action')) {
    function smmapi_action($data, $api)
    {
        $ch = curl_init();
        // curl_setopt($ch, CURLOPT_HTTPHEADER, 'Cookie: PHPSESSID=rfvehilpl7abpn21f6ccquove5; csrf_token=b63fe5dcd2c329772ce4d3b02cddce64_7300888391fb4138dbf9638cc01ec1f9');
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows; U; Windows NT 5.1; en-US; rv:1.8.1.13) Gecko/20080311 Firefox/2.0.0.13');
        curl_setopt($ch, CURLOPT_URL, $api);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($data));
        
        $result = curl_exec($ch);
        if (curl_errno($ch) != 0 && empty($result)) {
            $result = false;
        }

        curl_close($ch);
        return json_decode($result);
    }
}

function CreateApiKey($data)
{
    $newAPIKey = md5($data["email"] . $data["username"] . rand(9999, 2324332));
    $row = User::where('apikey', $newAPIKey)->where('website_id', WEBSITE_ID)->first();
    if (!empty($row)) {
        CreateApiKey($data);
    } else {
        return $newAPIKey;
    }
}

function getCurrencyUnit()
{
    global $conn;
    $lang = $conn->prepare("SELECT site_currency FROM settings WHERE website_id=:web_id");
    $lang->execute(array("web_id" => WEBSITE_ID));
    $langRow = $lang->fetch(PDO::FETCH_ASSOC);
    return $langRow["site_currency"] ?? 'TRY';
}

function CreateAffiliateId($data)
{
    global $conn;
    $data = md5($data["username"] . rand(9999, 2324332));

    $row = User::where('affiliate_id', $data)->where('website_id', WEBSITE_ID)->first();
    if (!empty($row)) {
        CreateAffiliateId($data);
    } else {
        return $data;
    }
}

function createPaymentCode()
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM payments WHERE payment_method!=:method && website_id=:web_id ORDER BY payment_privatecode DESC LIMIT 1 ");
    $row->execute(array("method" => 4, "web_id" => WEBSITE_ID));
    $row  = $row->fetch(PDO::FETCH_ASSOC);
    return $row["payment_privatecode"];
}

function generate_shopier_form($data)
{
    $api_key  = $data->apikey;
    $secret  = $data->apisecret;
    $user_registered = date("Y.m.d");
    $time_elapsed = time() - strtotime($user_registered);
    $buyer_account_age = (int)($time_elapsed / 86400);
    $currency = 0;
    $dataArray = $data;

    $productinfo = $data->item_name;
    $producttype = 1;

    $productinfo = str_replace('"', '', $productinfo);
    $productinfo = str_replace('"', '', $productinfo);
    $current_language = 0;
    $current_lan = 0;
    $modul_version = ('1.0.4');
    srand(time(NULL));
    $random_number = rand(1000000, 9999999);
    $args = array(
        'API_key' => $api_key,
        'website_index' => $data->website_index,
        'platform_order_id' => $data->order_id,
        'product_name' => $productinfo,
        'product_type' => $producttype,
        'buyer_name' => $data->buyer_name,
        'buyer_surname' => $data->buyer_surname,
        'buyer_email' => $data->buyer_email,
        'buyer_account_age' => $buyer_account_age,
        'buyer_id_nr' => 0,
        'buyer_phone' => $data->buyer_phone,
        'billing_address' => $data->billing_address,
        'billing_city' => $data->city,
        'billing_country' => "TR",
        'billing_postcode' => "",
        'shipping_address' => $data->billing_address,
        'shipping_city' => $data->city,
        'shipping_country' => "TR",
        'shipping_postcode' => "",
        'total_order_value' => $data->ucret,
        'currency' => $currency,
        'platform' => 0,
        'is_in_frame' => 1,
        'current_language' => $current_lan,
        'modul_version' => $modul_version,
        'random_nr' => $random_number
    );

    $data = $args["random_nr"] . $args["platform_order_id"] . $args["total_order_value"] . $args["currency"];
    $signature = hash_hmac("SHA256", $data, $secret, true);
    $signature = base64_encode($signature);
    $args['signature'] = $signature;

    $args_array = array();
    foreach ($args as $key => $value) {
        $args_array[] = "<input type='hidden' name='$key' value='$value'/>";
    }
    if (!empty($dataArray->apikey) && !empty($dataArray->apisecret) && !empty($dataArray->website_index)) {
        $_SESSION["data"]["payment_shopier"]  = true;

        return '<html> <!doctype html><head> <meta charset="UTF-8"> <meta content="True" name="HandheldFriendly"> <meta http-equiv="X-UA-Compatible" content="IE=edge">
      <meta name="robots" content="noindex, nofollow, noarchive" />
      <meta name="viewport" content="width=device-width, initial-scale=1, user-scalable=0" /> <title lang="tr">Güvenli Ödeme Sayfası</title><body><head>
      <form action="https://www.shopier.com/ShowProduct/api_pay4.php" method="post" id="shopier_payment_form" style="display: none">' . implode('', $args_array) .
            '<script>setInterval(function(){document.getElementById("shopier_payment_form").submit();},2000)</script></form></body></html>';
    }
}


function username_check($username)
{
    if (preg_match('/^[a-z\d_]{4,32}$/i', $username)) {
        $validate = true;
    } else {
        $validate = false;
    }
    return $validate;
}

function email_check($email)
{
    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $validate = true;
    } else {
        $validate = false;
    }
    return $validate;
}

function userdata_check($where, $data)
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM clients WHERE $where=:data && website_id=:web_id ");
    $row->execute(array("data" => $data, "web_id" => WEBSITE_ID));
    if ($row->rowCount()) {
        $validate = true;
    } else {
        $validate = false;
    }
    return $validate;
}

function userlogin_check($username, $pass, $type)
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM clients WHERE username=:username && password=:password && type=:type && website_id=:web_id ");
    $row->execute(array("username" => $username, "password" => md5(sha1(md5($pass))), "type" => $type, "web_id" => WEBSITE_ID));
    if ($row->rowCount()) {
        $validate = true;
    } else {
        $validate = false;
    }
    return $validate;
}

function serviceSpeed($speed, $price)
{
    $siteLang = strtolower(getCurrencyUnit());
    switch ($speed) {
        case '1':
            return '<span style="color: #f24236;font-weight: 500;">' . priceFormat($price) . ' <span style="font-size:10px;"  class="fa fa-arrow-down"> </span></span>';
            break;
        case '2':
            return '<span style="color: #fe6d86;font-weight: 500;">' . priceFormat($price) . '  <span style="font-size:10px;"  class="fa fa-arrow-down"> </span></span>';
            break;
        case '3':
            return '<span style="color: #5696c9;font-weight: 500;">' . priceFormat($price) . '  <span style="font-size:10px;" class="fa fa-compress"> </span></span>';
            break;
        case '4':
            return '<span style="color: #0dd887;font-weight: 500;">' . priceFormat($price) . ' <span style="font-size:10px;"  class="fa fa-arrow-up"> </span></span>';
            break;
    }
}

function service_price($service, $client_id = null)
{
    $userData = Auth::guard('web')->user();
    if($userData == null){
        $userData = Clients::where('client_id', $client_id)->first();
    }

    $row = DB::connection('mysql')->table('clients_price')->where('service_id', $service)->where('client_id', $userData->client_id)->where('website_id', WEBSITE_ID)->first();

    if (!empty($row)) {
        $price  = $row->service_price;
    } else {
        $row = DB::connection('mysql')->table('services')->where('service_id', $service)->where('website_id', WEBSITE_ID)->first();
        $price  = $row->service_price;
    }
    return $price;
}

function client_price($service, $userid)
{
    global $conn, $user;
    $row = $conn->prepare("SELECT * FROM clients_price WHERE service_id=:s_id && client_id=:c_id && website_id=:web_id ");
    $row->execute(array("s_id" => $service, "c_id" => $userid, "web_id" => WEBSITE_ID));
    if ($row->rowCount()) {
        $row    = $row->fetch(PDO::FETCH_ASSOC);
        $price  = $row["service_price"];
    } else {
        $row    = $conn->prepare("SELECT * FROM services WHERE service_id=:id && website_id=:web_id");
        $row->execute(array("id" => $service, "web_id" => WEBSITE_ID));
        $row    = $row->fetch(PDO::FETCH_ASSOC);
        $price  = $row["service_price"];
    }
    return $price;
}

function open_bankpayment($user)
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM payments WHERE client_id=:client && payment_status=:status && payment_method=:method && website_id=:web_id ");
    $row->execute(array("client" => $user, "status" => 1, "method" => 4, "web_id" => WEBSITE_ID));
    $validate = $row->rowCount();
    return $validate;
}

function open_ticket($user)
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM tickets WHERE client_id=:client && status=:status && website_id=:web_id ");
    $row->execute(array("client" => $user, "status" => "pending", "web_id" => WEBSITE_ID));
    $validate = $row->rowCount();
    return $validate;
}

function new_ticket($user)
{
    global $conn;
    $row  = $conn->prepare("SELECT * FROM tickets WHERE client_id=:client && support_new=:new && website_id=:web_id ");
    $row->execute(array("client" => $user, "new" => 2, "web_id" => WEBSITE_ID));
    $validate = $row->rowCount();
    return $validate;
}

function countRow($data)
{
    global $conn;
    $where    = "";
    if ($data["where"]) :
        $where    = "WHERE ";
        foreach ($data["where"] as $key => $value) {
            $where .= " $key=:$key && ";
            $execute[$key] = $value;
        }
        $where    = substr($where, 0, -3);
    else :
        $execute[] = "";
    endif;
    $row  = $conn->prepare("SELECT * FROM {$data['table']} $where ");
    $row->execute($execute);
    $validate = $row->rowCount();
    return $validate;
}

function countRates($client)
{
    global $conn;
    $row  = $conn->prepare("SELECT *,clients_price.service_price as client_price FROM clients_price LEFT JOIN services ON services.service_id = clients_price.service_id RIGHT JOIN categories ON categories.category_id = services.category_id WHERE clients_price.client_id=:id && clients_price.website_id=:web_id ");
    $row->execute(array("id" => $client, "web_id" => WEBSITE_ID));
    $validate = $row->rowCount();
    return $validate;
}

function getRows($data)
{
    global $conn;
    $where    = "";
    $order    = "";
    $order    = "";
    $limit    = "";
    $execute[] = "";
    if ($data["where"]) :
        $where    = "WHERE ";
        foreach ($data["where"] as $key => $value) {
            $where .= " $key=:$key && ";
            $execute[$key] = $value;
        }
        $where    = substr($where, 0, -3);
    endif;

    if ($data["order"]) : $order  = "ORDER BY " . $data["order"] . " " . $data["order_type"];
    endif;
    if ($data["limit"]) : $limit  = "LIMIT " . $data["limit"];
    endif;
    $row  = $conn->prepare("SELECT * FROM {$data['table']} $where $order $limit ");
    $row->execute($execute);
    if ($row->rowCount()) :
        $rows = $row->fetchAll(PDO::FETCH_ASSOC);
    else :
        $rows = [];
    endif;
    return $rows;
}

function getRow($data)
{
    global $conn;
    $where    = "WHERE ";
    foreach ($data["where"] as $key => $value) {
        $where .= " $key=:$key && ";
        $execute[$key] = $value;
    }
    $where    = substr($where, 0, -3);
    $row  = $conn->prepare("SELECT * FROM {$data['table']} $where ");
    $row->execute($execute);
    if ($row->rowCount()) :
        $row = $row->fetch(PDO::FETCH_ASSOC);
    else :
        $row = [];
    endif;
    return $row;
}

function statutoTR($status)
{
    switch ($status) {
        case 'pending':
            $statu  = "Pending";
            break;
        case 'inprogress':
            $statu  = "In Progress";
            break;
        case 'completed':
            $statu  = "Completed";
            break;
        case 'partial':
            $statu  = "Partial";
            break;
        case 'processing':
            $statu  = "Processing";
            break;
        case 'canceled':
            $statu  = "Cancelled";
            break;
    }
    return $statu;
}

function dripfeedstatutoTR($status)
{
    switch ($status) {
        case 'active':
            $statu  = "Active";
            break;
        case 'canceled':
            $statu  = "Cancelled";
            break;
        case 'completed':
            $statu  = "Completed";
            break;
    }
    return $statu;
}

function ticketStatu($status)
{
    switch ($status) {
        case 'closed':
            $statu  = "Closed";
            break;
        case 'answered':
            $statu  = "Answered";
            break;
        case 'pending':
            $statu  = "Pending";
            break;
    }
    return $statu;
}

function subscriptionstatutoTR($status)
{
    switch ($status) {
        case 'active':
            $statu  = "Active";
            break;
        case 'canceled':
            $statu  = "Cancelled";
            break;
        case 'completed':
            $statu  = "Completed";
            break;
        case 'paused':
            $statu  = "Paused";
            break;
        case 'expired':
            $statu  = "Expired";
            break;
        case 'limit':
            $statu  = "Limit";
            break;
    }
    return $statu;
}

function serviceTypeGetList($type)
{
    $service_type = 1;
    switch (strtolower($type)) {
        case "service":
            $service_type = 1;
            break;
        case "package":
            $service_type = 2;
            break;
        case "custom comments":
            $service_type = 3;
            break;
        case "custom comments package":
            $service_type = 4;
            break;
        case "mentions":
            $service_type = 5;
            break;
        case "mentions hashtag":
            $service_type = 6;
            break;
        case "mentions custom list":
            $service_type = 7;
            break;
        case "mentions user followers":
            $service_type = 9;
            break;
        case "mentions media likers":
            $service_type = 10;
            break;
        case "subscription":
            $service_type = 11;
            break;
        case "mentions with hashtag":
            $service_type = 16;
            break;
        case "seo":
            $service_type = 19;
            break;
        case "poll":
            $service_type = 20;
            break;
        case "comment replies":
            $service_type = 21;
            break;
        case "comment likes":
            $service_type = 22;
            break;
        case "invites from groups":
            $service_type = 23;
            break;
        case "web traffic":
            $service_type = 24;
            break;
        default:
            break;
    }
    return $service_type;
}


function array_group_by(array $arr, $key): array
{
    if (!is_string($key) && !is_int($key) && !is_float($key) && !is_callable($key)) {
        trigger_error('array_group_by(): The key should be a string, an integer, a float, or a function', E_USER_ERROR);
    }
    $isFunction = !is_string($key) && is_callable($key);
    $grouped = [];
    foreach ($arr as $value) {
        $groupKey = null;
        if ($isFunction) {
            $groupKey = $key($value);
        } else if (is_object($value)) {
            $groupKey = $value->{$key};
        } else {
            $groupKey = $value[$key];
        }
        $grouped[$groupKey][] = $value;
    }
    if (func_num_args() > 2) {
        $args = func_get_args();
        foreach ($grouped as $groupKey => $value) {
            $params = array_merge([$value], array_slice($args, 2, func_num_args()));
            $grouped[$groupKey] = call_user_func_array('array_group_by', $params);
        }
    }
    return $grouped;
}

function instagramProfilecheck($array)
{
    $type     = $array["type"];
    if ($type == "username") {
        $profile = "https://www.instagram.com/" . $array["url"];
        $search_type  = "profile";
    } else {
        $profile  = $array["url"];
        $check = explode("instagram.com/", $profile);

        if (isset($check[1])) {
            if (substr($check[1], 0, 2) == "p/") {
                $search_type  = "photo";
            } else {
                $search_type  = "profile";
            }
        } else {
            $search_type  = "profile";
        }
    }

    $html     = @file_get_contents($profile);
    $arr      = explode('window._sharedData = ', $html);
    if (isset($arr[1])) {
        $arr      = explode(';</script>', $arr[1]);
    }
    $obj      = json_decode($arr[0], true);

    $private = 1;

    if (!empty($obj)) {
        if ($search_type == "profile") {
            $user              =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"];
            $private          =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["is_private"];
        } else {
            $user              =    $obj["entry_data"]["PostPage"][0]["graphql"]["shortcode_media"]["owner"];
            $private          =    $obj["entry_data"]["PostPage"][0]["graphql"]["shortcode_media"]["owner"]["is_private"];
            if (!$user) {
                $user          =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"];
                $private      =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["is_private"];
            }
        }
    }

    if ($array["return"] == "private") {
        return $private;
    }
}

function instagramCount($array)
{
    $type     = $array["type"];
    $count = 0;

    if ($type == "username") {
        $profile = "https://www.instagram.com/" . $array["url"];
        $search_type  = "profile";
    } else {
        $profile  = $array["url"];

        $check = explode("instagram.com/", $profile);

        /*if (substr($check[1], 0, 2) == "p/") {
            $search_type  = "photo";
        } else {
            $search_type  = "profile";
        } */
    }

    try {
        $html     = file_get_contents($profile);

        $arr      = explode('window._sharedData = ', $html);

        if (!empty($arr) && isset($arr[1])) {
            $arr      = explode(';</script>', $arr[1]);
            $obj      = json_decode($arr[0], true);

            if ($array["search"] == "instagram_follower") {
                $user          =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"];
                $count    =    $obj["entry_data"]["ProfilePage"][0]["graphql"]["user"]["edge_followed_by"]["count"];
            } else {
                $user          =    $obj["entry_data"]["PostPage"][0]["graphql"]["shortcode_media"]["edge_media_preview_like"]["count"];
                $count    =    $obj["entry_data"]["PostPage"][0]["graphql"]["shortcode_media"]["edge_media_preview_like"]["count"];
            }
        }

        if (!$count) {
            return 0;
        } else {
            return $count;
        }
    } catch (Exception $ex) {
        //Process the exception
    }
}

function force_download($file)
{
    if ((isset($file)) && (file_exists($file))) {
        header("Content-length: " . filesize($file));
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $file . '"');
        readfile("$file");
    } else {
        echo "No file selected";
    }
}

function dayPayments($day, $ay, $year, $type = "amount", $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $ay . "-" . $day . " 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $ay . "-" . $day . " 23:59:59"));

    if ($type == "count") {
        $row = Payment::select('payment_id')
            ->where(['website_id' => WEBSITE_ID, 'payment_delivery' => '2', 'payment_status' => '3'])
            ->whereDate('payment_create_date', '<=', $last)
            ->whereDate('payment_create_date', '>=', $first);
        if (count($extra["methods"])) {
            $methods = $extra["methods"];
            $row->where(function ($query) use ($methods) {
                foreach ($methods as $method) {
                    $query->orWhere('payment_method', $method);
                }
            });
        }
        $row = $row->count();
    } else {
        $row = Payment::selectRaw('SUM(payment_amount)')
            ->where(['website_id' => WEBSITE_ID, 'payment_delivery' => '2', 'payment_status' => '3'])
            ->whereDate('payment_create_date', '<=', $last)
            ->whereDate('payment_create_date', '>=', $first);
        if (count($extra["methods"])) {
            $methods = $extra["methods"];
            $row->where(function ($query) use ($methods) {
                foreach ($methods as $method) {
                    $query->orWhere('payment_method', $method);
                }
            });
        }
        $row = $row->first();

        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        if (empty($row)) {
            $row['SUM(payment_amount)'] = 0;
        }

        $row = $currency->currency_value * $row['SUM(payment_amount)'];
        $row = $currency_symbol . '' . number_format($row, 2, ".", ",");
    }
    return $row;
}

function monthPayments($ay, $year, $type = "amount", $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $ay . "-1 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $ay . "-31 23:59:59"));
    if ($type == "count") {
        $row = Payment::select('payment_id')
            ->where(['website_id' => WEBSITE_ID, 'payment_delivery' => '2', 'payment_status' => '3'])
            ->whereDate('payment_create_date', '<=', $last)
            ->whereDate('payment_create_date', '>=', $first);
        if (count($extra["methods"])) {
            $methods = $extra["methods"];
            $row->where(function ($query) use ($methods) {
                foreach ($methods as $method) {
                    $query->orWhere('payment_method', $method);
                }
            });
        }
        $row = $row->count();
    } else {
        $row = Payment::selectRaw('SUM(payment_amount)')
            ->where(['website_id' => WEBSITE_ID, 'payment_delivery' => '2', 'payment_status' => '3'])
            ->whereDate('payment_create_date', '<=', $last)
            ->whereDate('payment_create_date', '>=', $first);
        if (count($extra["methods"])) {
            $methods = $extra["methods"];
            $row->where(function ($query) use ($methods) {
                foreach ($methods as $method) {
                    $query->orWhere('payment_method', $method);
                }
            });
        }
        $row = $row->first();

        $currency = current_currency();
        $currency_symbol = $currency->currency_symbol;
        if (empty($row)) {
            $row['SUM(payment_amount)'] = 0;
        }

        $row = $currency->currency_value * $row['SUM(payment_amount)'];
        $row = $currency_symbol . '' . number_format($row, 2, ".", ",");
    }
    return $row;
}

function dayCharge($day, $ay, $year, $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $ay . "-" . $day . " 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $ay . "-" . $day . " 23:59:59"));
    $row = Order::select(DB::connection('mysql')->raw('SUM(order_charge) as tot_sum'))
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row->where('order_error', '!=', '-');
        }
        $row->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row = $row->first();

    //this code is only defual currancy change and as above code not manetion//////////////////
    $currency = current_currency();
    $currency_symbol = $currency->currency_symbol;
    //////////////////////////////////////////////////////////////////////////////////////////
    // $charge = $currency->currency_value * $row->tot_sum;
    $charge = $row->tot_sum;
    return   $currency_symbol . '' . number_format($charge, 2, ".", ",");
}

function monthCharge($month, $year, $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d H:i:s', strtotime($year . "-" . $month . "-1 00:00:00"));
    $last   = date('Y-m-d H:i:s', strtotime($year . "-" . $month . "-31 23:59:59"));
    $row = Order::selectRaw('SUM(order_charge)')
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row->where('order_error', '!=', '-');
        }
        $row->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row = $row->first();

    //this code is only defual currancy change and as above code not manetion//////////////////
    $currency = current_currency();
    $currency_symbol = $currency->currency_symbol;
    //////////////////////////////////////////////////////////////////////////////////////////

    //   $charge = $row['SUM(order_charge)'];
    // $charge = $currency->currency_value  * $row['SUM(order_charge)'];
    $charge = $row['SUM(order_charge)'];

    return $currency_symbol . '' . number_format($charge, 2, ".", ",");
}

function ApimonthChargeNet($month, $year, $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $month . "-1 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $month . "-31 23:59:59"));
    $row = Order::select(DB::connection('mysql')->raw('SUM(api_charge)'))
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->where('order_api', '!=', '0')
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row->where('order_error', '!=', '-');
        }
        $row->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row = $row->first();
    //$charge = $row['SUM(api_charge)'];
    if (empty($row)) {
        $row['SUM(api_charge)'] = 0;
    }

    //this code is only defual currancy change and as above code not manetion//////////////////
    $currency = current_currency();
    $currency_symbol = $currency->currency_symbol;
    //////////////////////////////////////////////////////////////////////////////////////////
    // $charge = $currency->currency_value * $row['SUM(api_charge)'];
    $charge = $row['SUM(api_charge)'];

    return   $currency_symbol . '' . number_format($charge, 2, ".", ",");
}


function dayApiCharge($day, $ay, $year, $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $ay . "-1 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $ay . "-31 23:59:59"));
    $row = Order::select(DB::connection('mysql')->raw('SUM(api_charge)'))
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->where('order_api', '!=', '0')
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row->where('order_error', '!=', '-');
        }
        $row->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row = $row->first();
    if (empty($row)) {
        $row['SUM(api_charge)'] = 0;
    }

    $charge = $row['SUM(api_charge)'];
    return   number_format($charge, 2, ".", ",");
}

/*old monthchargenet
function monthChargeNet($month,$year,$extra=null){
    $web_id = WEBSITE_ID;

    global $conn;
    if( count($extra["status"]) ):
        $where  = "&& ( ";
        if( in_array("cron",$extra["status"]) ): $where .= "order_detail='cronpending' || "; endif;
        if( in_array("fail",$extra["status"]) ): $where .= "order_error!='-' || "; endif;
        foreach( $extra["status"] as $statu ):
            if( $statu != "cron" || $statu != "fail" ):
                $where .= "order_status='$statu' || ";
            endif;
        endforeach;
        $where  = substr($where,0,-3);
        $where .= ")";
    else:
        $where = "";
    endif;
    if( count($_POST["services"]) ):
        $where .= "&& ( ";
        foreach( $extra["services"] as $service ):
            $where .= " service_id='$service' || ";
        endforeach;
        $where  = substr($where,0,-3);
        $where .= ") ";
    endif;
    $first  = $year."-".$month."-1 00:00:00";
    $last   = $year."-".$month."-31 23:59:59";
    $row    = $conn->query("SELECT SUM(order_profit) FROM orders WHERE website_id='$web_id' && order_create<='$last' && order_create>='$first' && dripfeed='1' && subscriptions_type='1' && order_api!='0' $where  ")->fetch(PDO::FETCH_ASSOC);
    $row2   = $conn->query("SELECT SUM(order_charge) FROM orders WHERE website_id='$web_id' && order_create<='$last' && order_create>='$first' && dripfeed='1' && subscriptions_type='1'  $where  ")->fetch(PDO::FETCH_ASSOC);
    $charge = $row2['SUM(order_charge)']-$row['SUM(order_profit)'];

    return   number_format($charge,2,".",",");
}*/

/*29/06/2023*/
function monthChargeNet($month, $year, $extra = null)
{
    $first  = date('Y-m-d H:i:s', strtotime($year . "-" . $month . "-1 00:00:00"));
    $last   = date('Y-m-d H:i:s', strtotime($year . "-" . $month . "-31 23:59:59"));
    $row = Order::selectRaw('SUM(order_charge)')
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->where('order_api', '!=', '0')
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row->where('order_error', '!=', '-');
        }
        $row->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row = $row->first();
    $row2 = Order::selectRaw('SUM(api_charge)')
        ->where(['website_id' => WEBSITE_ID, 'dripfeed' => '1', 'subscriptions_type' => '1'])
        ->whereDate('order_create', '<=', $last)
        ->whereDate('order_create', '>=', $first);
    if (count($extra["status"])) {
        if (in_array("cron", $extra["status"])) {
            $row2->where('order_detail', 'cronpending');
        }
        if (in_array("fail", $extra["status"])) {
            $row2->where('order_error', '!=', '-');
        }
        $row2->where(function ($query) use ($extra) {
            foreach ($extra["status"] as $statu) {
                if ($statu != "cron" || $statu != "fail") {
                    $query->orWhere('order_status', $statu);
                }
            }
        });
    }
    if (count($_POST["services"])) {
        $services = $_POST['services'];
        $row2->where(function ($query) use ($services) {
            foreach ($services as $service) {
                $query->orWhere('service_id', $service);
            }
        });
    }
    $row2 = $row2->first();
    if (empty($row)) {
        $row['SUM(order_charge)'] = 0;
    }
    if (empty($row2)) {
        $row2['SUM(api_charge)'] = 0;
    }
    $netprofit = $row['SUM(order_charge)'] - $row2['SUM(api_charge)'];

    //this code is only defual currancy change and as above code not manetion//////////////////
    $currency = current_currency();
    $currency_symbol = $currency->currency_symbol;
    //////////////////////////////////////////////////////////////////////////////////////////
    $charge = $currency->currency_value * $netprofit;
    return   $currency_symbol . '' . number_format($charge, 2, ".", ",");
}

function dayOrders($day, $month, $year, $type = "orders", $extra = null)
{
    $web_id = WEBSITE_ID;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $month . "-" . $day . " 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $month . "-" . $day . " 23:59:59"));
    if ($type == "charges") {
        $fetch = Order::selectRaw('SUM(order_charge)')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $fetch->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $fetch->where('order_error', '!=', '-');
            }
            $fetch->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $fetch->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $fetch = $fetch->first();
        $row = $fetch['SUM(order_charge)'];
        $row = number_format($row, 2, ".", ",");
    } else if ($type == "quantity") {
        $fetch = Order::selectRaw('SUM(order_quantity)')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $fetch->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $fetch->where('order_error', '!=', '-');
            }
            $fetch->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $fetch->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $fetch = $fetch->first();
        $row = $fetch['SUM(order_quantity)'];
        $row = number_format($row);
    } else {
        $row = Order::select('order_id')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $row->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $row->where('order_error', '!=', '-');
            }
            $row->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $row->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $row = $row->count();
    }
    return $row;
}

function monthOrders($month, $year, $type = "orders", $extra = null)
{
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $month . "-1 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $month . "-31 23:59:59"));
    if ($type == "charges") {
        $fetch = Order::selectRaw('SUM(order_charge)')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $fetch->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $fetch->where('order_error', '!=', '-');
            }
            $fetch->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $fetch->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $fetch = $fetch->first();
        $row = $fetch['SUM(order_charge)'];
        $row = number_format($row, 2, ".", ",");
    } else if ($type == "quantity") {
        $fetch = Order::selectRaw('SUM(order_quantity)')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $fetch->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $fetch->where('order_error', '!=', '-');
            }
            $fetch->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $fetch->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $fetch = $fetch->first();
        $row = $fetch['SUM(order_quantity)'];
        $row = number_format($row);
    } else {
        $row = Order::select('order_id')
            ->where('website_id', WEBSITE_ID)
            ->whereDate('order_create', '<=', $last)
            ->whereDate('order_create', '>=', $first);
        if (count($extra["status"])) {
            if (in_array("cron", $extra["status"])) {
                $row->where('order_detail', 'cronpending');
            }
            if (in_array("fail", $extra["status"])) {
                $row->where('order_error', '!=', '-');
            }
            $row->where(function ($query) use ($extra) {
                foreach ($extra["status"] as $statu) {
                    if ($statu != "cron" || $statu != "fail") {
                        $query->orWhere('order_status', $statu);
                    }
                }
            });
        }
        if (count($_POST["services"])) {
            $services = $_POST['services'];
            $row->where(function ($query) use ($services) {
                foreach ($services as $service) {
                    $query->orWhere('service_id', $service);
                }
            });
        }
        $row = $row->count();
    }
    return $row;
}

function dayTickets($day, $month, $year, $type = "orders")
{
    $web_id = WEBSITE_ID;
    global $conn;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $month . "-" . $day . " 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $month . "-" . $day . " 23:59:59"));
    if ($type == "staff_reply") {
        // $row = $conn->query("SELECT id FROM ticket_reply WHERE website_id='$web_id' && time<='$last' && time>='$first' && support='2' ")->rowCount();
        $row = TicketReply::select('id')->where(['website_id' => WEBSITE_ID, 'support' => '2'])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    } else if ($type == "user_reply") {
        // $row = $conn->query("SELECT id FROM ticket_reply WHERE website_id='$web_id' && time<='$last' && time>='$first' && support='1' ")->rowCount();
        $row = TicketReply::select('id')->where(['website_id' => WEBSITE_ID, 'support' => '1'])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    } else {
        // $row = $conn->query("SELECT ticket_id FROM tickets WHERE website_id='$web_id' && time<='$last' && time>='$first' ")->rowCount();
        $row = TicketReply::select('ticket_id')->where(['website_id' => WEBSITE_ID])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    }
    return $row;
}

function monthTickets($month, $year, $type = "orders", $extra = null)
{
    $web_id = WEBSITE_ID;
    global $conn;
    $first  = date('Y-m-d 00:00:00', strtotime($year . "-" . $month . "-1 00:00:00"));
    $last   = date('Y-m-d 23:59:59', strtotime($year . "-" . $month . "-31 23:59:59"));
    if ($type == "staff_reply") {
        // $row = $conn->query("SELECT id FROM ticket_reply WHERE website_id='$web_id' && time<='$last' && time>='$first' && support='2' ")->rowCount();
        $row = TicketReply::select('id')->where(['website_id' => WEBSITE_ID, 'support' => '2'])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    } else if ($type == "user_reply") {
        // $row = $conn->query("SELECT id FROM ticket_reply WHERE website_id='$web_id' && time<='$last' && time>='$first' && support='1' ")->rowCount();
        $row = TicketReply::select('id')->where(['website_id' => WEBSITE_ID, 'support' => '1'])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    } else {
        // $row = $conn->query("SELECT ticket_id FROM tickets WHERE website_id='$web_id' && time<='$last' && time>='$first' ")->rowCount();
        $row = TicketReply::select('id')->where(['website_id' => WEBSITE_ID])->whereDate('time', '<=', $last)->whereDate('time', '>=', $first)->count();
    }
    return $row;
}

function get_service_formatted_name_from_id($id, $other, $service_name, $service_min, $service_max, $service_id, $service_price)
{
    $string = "";
    switch ($id) {
        case 1:
            $string = "[service.name] | Min: [service.min] | Max: [service.max]";
            break;
        case 2:
            $string = "[service.name] | Min: [service.min] | Max: [service.max] | Price: [service.price]";
            break;
        case 3:
            $string = "[service.name] | Price: [service.price]";
            break;
        case 4:
            if (empty($other)) {
                $other = "[service.name] | Min: [service.min] | Max: [service.max] | Price: [service.price]";
            }
            $string = $other;
            break;
        default:
            $string = "[service.name] | Min: [service.min] | Max: [service.max] | Price: [service.price]";
            break;
    }

    $to_get_replaced = ["[service.id]", "[service.name]", "[service.min]", "[service.max]", "[service.price]"];
    $to_replace   = [$service_id, $service_name, $service_min, $service_max, $service_price];

    $new_name = str_replace($to_get_replaced, $to_replace, $string);

    return $new_name;
}

function defaultCurrancyChange()
{
    var_dump('hello');
    session_start();
    $getcurrancy = 1;
    $currency = $conn->prepare("SELECT * FROM currency WHERE currency_id=$getcurrancy");
    $currency->execute(array());
    $currency = $currency->fetchAll(PDO::FETCH_ASSOC);
    $currency_symbol = $currency[0]['currency_symbol'];

    $row = $currency[0]['currency_value'];
    return $row;
}

function getCurrentExchnage()
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $currencyId = $_SESSION['setcurrency'];

    global $conn;
    $getCurrencyPrice = $conn->prepare("SELECT * FROM currency WHERE currency_id=:currency_id ");
    $getCurrencyPrice->execute(array(
        "currency_id" => $currencyId
    ));

    $getCurrencyPrice = $getCurrencyPrice->fetch(PDO::FETCH_ASSOC);

    return $getCurrencyPrice;
}

function getCurrentExchnagePrice($amount)
{
    $getCurrencyPrice = getCurrentExchnage();

    return getCurrentCurrencyExchnage($amount, $getCurrencyPrice['currency_value']);
}

function updateCurrencyPrices()
{
    global $conn;

    $apiUrl = 'https://v6.exchangerate-api.com/v6/28654611e47822badf06faba/latest/USD';

    // Fetch data from the API
    $apiResponse = file_get_contents($apiUrl);

    if ($apiResponse === false) {
        // Error occurred while fetching data from the API
        return json_encode([
            'result' => false,
            'message' => 'Error occurred while fetching data from the API'
        ]);
    }

    // Parse the API response
    $data = json_decode($apiResponse, true);

    if ($data['result'] !== 'success') {
        // API request was unsuccessful
        return json_encode([
            'result' => false,
            'message' => 'API request was unsuccessful'
        ]);
    }

    if (!$conn) {
        // Error connecting to the database
        return json_encode([
            'result' => false,
            'message' => 'Error connecting to the database'
        ]);
    }

    foreach ($data['conversion_rates'] as $currencyCode => $rate) {
        $selectQuery = "SELECT * FROM currency WHERE currency_get = :currencyCode";
        $selectStmt = $conn->prepare($selectQuery);
        $selectStmt->bindParam(':currencyCode', strtolower($currencyCode));
        $selectStmt->execute();

        if ($selectStmt->rowCount() > 0) {
            $updateQuery = "UPDATE currency SET currency_value = :rate WHERE currency_get = :currencyCode";
            $updateStmt = $conn->prepare($updateQuery);
            $updateStmt->bindParam(':rate', $rate);
            $updateStmt->bindParam(':currencyCode', strtolower($currencyCode));
            $updateResult = $updateStmt->execute();

            if (!$updateResult) {
                // Error updating the currency price
                return json_encode([
                    'result' => false,
                    'message' => 'Error updating the currency price'
                ]);
            }
        } else {
            // $insertQuery = "INSERT INTO currency (currency_name, currency_get, currency_value, currency_status) VALUES ('', :currencyCode, :rate, '')";
            // $insertStmt = $conn->prepare($insertQuery);
            // $insertStmt->bindParam(':currencyCode', $currencyCode);
            // $insertStmt->bindParam(':rate', $rate);
            // $insertResult = $insertStmt->execute();

            // if (!$insertResult) {
            //     // Error inserting the new currency
            //     return false;
            // }
        }
    }

    return json_encode([
        'result' => true,
        'message' => ''
    ]);
}

if (!function_exists('site_url')) {
    function site_url($url = false)
    {
        return URL . '/' . $url;
    }
}

function displayOrderStatus($statu, $error, $cron)
{
    if (($error == "-" || $error == "")) {
        switch ($statu) {
            case 'pending':
                $statu  = "Pending";
                break;
            case 'inprogress':
                $statu  = "In Progress";
                break;
            case 'completed':
                $statu  = "Completed";
                break;
            case 'partial':
                $statu  = "Partial";
                break;
            case 'canceled':
                $statu  = "Canceled";
                break;
            case 'processing':
                $statu  = "Processing";
                break;
            case 'api':
                $statu  = "API";
                break;
            case 'cronpending':
                $statu  = "Cronpending";
                break;
        }
    } 
    // elseif ($error) {
    //     $statu  = "Error";
    // } 
    else {
        $statu  = "Failed";
    }
    return $statu;
}

function getBridgeDetails($username)
{
    $link = "https://www.instagram.com/" . $username . "/";

    $oturum = curl_init();

    $proxylist = ["185.251.33.194:39613", "185.251.33.194:39613"];

    $proxy  = "185.251.33.194:39613";

    curl_setopt($oturum, CURLOPT_URL, $link);
    curl_setopt($oturum, CURLOPT_HTTPPROXYTUNNEL, 0);
    curl_setopt($oturum, CURLOPT_PROXY, $proxy);
    curl_setopt($oturum, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 6.1) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/41.0.2228.0 Safari/537.36');
    curl_setopt($oturum, CURLOPT_HEADER, 0);
    curl_setopt($oturum, CURLOPT_RETURNTRANSFER, 1);
    curl_setopt($oturum, CURLOPT_CONNECTTIMEOUT, 33);
    $cekilendatalar = curl_exec($oturum);
    curl_close($oturum);

    return $cekilendatalar;
}


function formatChatTime(Carbon $time)
{
    $time = \Carbon\Carbon::parse($time)->timezone(config('app.timezone'));
    $now = \Carbon\Carbon::now(config('app.timezone'));

    if ($time->diffInSeconds($now) < 60 && $time->lessThanOrEqualTo($now)) {
        return 'Just now';
    } elseif ($time->isToday()) {
        return 'Today at ' . $time->format('g:i A');
    } elseif ($time->isYesterday()) {
        return 'Yesterday at ' . $time->format('g:i A');
    } elseif ($time->greaterThan($now->subDays(7))) {
        return $time->format('l') . ' at ' . $time->format('g:i A');
    } elseif ($time->year == $now->year) {
        return $time->format('M d') . ' at ' . $time->format('g:i A');
    } else {
        return $time->format('M d, Y') . ' at ' . $time->format('g:i A');
    }
}