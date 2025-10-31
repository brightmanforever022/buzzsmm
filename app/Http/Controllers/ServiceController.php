<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Category;
use App\Models\Services;
use App\Models\ClientService;
use App\Models\Order;
use App\Models\ClientPrice;
use App\Models\Pages;
use App\Models\{Setting, PaymentMethod};
use App\Models\SocialIcons;
use Exception;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Facade;
use Illuminate\Support\Facades\Lang;
use Yajra\DataTables\Facades\DataTables;

class ServiceController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('prevent-back-history');
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
        if ($settingModel->service_list == 2 || Auth::check()) {
            $categoriesRows = Category::where("category_type", 2)
                ->where("website_id", WEBSITE_ID)
                ->whereExists(function ($query) {
                    $query->select(DB::raw(1))
                          ->from('services')
                          ->whereColumn('services.category_id', 'categories.category_id');
                }) 
                ->orderBy('category_line', 'ASC')
                ->get();

            $user = Auth::guard('web')->user();

            $currency_detail = current_currency();
            $currency_symbol = $currency_detail->currency_symbol;
            $currency_value = $currency_detail->currency_value;

            if (empty($currency_detail->currency_value)) {
                $currency_detail->currency_value = 1;
            }
            $curr = $currency_detail->currency_value;

            if ($request->ajax()) {
                $categories = [];
                $services = [];
                $filter_category = (!empty($request->filter_status)) ? $request->filter_status : '';
                $search_query = (!empty($request->search_query)) ? $request->search_query : '';
                foreach ($categoriesRows as $categoryRow) {
                    if ($user != null) {
                        $search = DB::connection('mysql')->select("select * from clients_category where category_id = ? and client_id = ? and website_id = ?", [$categoryRow->category_id, $user->client_id, WEBSITE_ID]);
                    } else {
                        $search = DB::connection('mysql')->select("select * from clients_category where category_id = ? and website_id = ?", [$categoryRow->category_id, WEBSITE_ID]);
                    }

                    $categoryWiseServices = [];
                    if ($categoryRow->category_secret == 2 || count($search)) {
                        $rows = Services::where("category_id", $categoryRow->category_id)
                            ->where("service_type", 2)
                            ->where("website_id", WEBSITE_ID);
                        if ($filter_category != '') {
                            $rows->where('category_id', $filter_category);
                        }
                        if ($search_query != '') {
                            $rows->where('service_name', 'like', '%' . $search_query . '%');
                        }
                        $rows = $rows->orderBy(SERVICES_TABLE . '.service_line', "ASC")->get();

                        foreach ($rows as $row) {
                            // dd($row->service_price);
                            // old service price
                            // $s["service_price"] = $currency_detail->currency_symbol . round($curr * $row->service_price, 4);

                            // new service price
                            // if ($user != null) {
                            //     $s["service_price"] = $currency_detail->currency_symbol . round($curr * $row->service_price, 4);
                            // } else {
                            //     $s["service_price"] = $currency_detail->currency_symbol . round($curr * $row->service_price, 4);
                            // }

                            $s["service_price"] = $currency_symbol." ".$row->service_price;
                            if(Auth::user()){
                                $s["service_price"] = change_currency_user($row->service_price);    
                            }

                            $name = $row["service_name"];

                            if (!empty($new_name)) {
                                $name = $new_name;
                            }

                            $s["service_id"]    = $row->service_id;
                            $s["website_service_id"]    = $row->website_service_id;
                            $s["service_name"]  = $name;
                            $s["service_description"]  = $row->service_description;
                            $s["service_min"]   = $row->service_min;
                            $s["service_max"]   = $row->service_max;
                            $s["service_line"]   = $row->service_line;

                            // Retrieve data
                            $orderLimit = 10;
                            $defaultOrderQuantity = 1000;
                            $finalAvgMintues = 0;
                            $orders = Order::select('order_quantity')->selectRaw('TIMESTAMPDIFF(MINUTE, order_create, order_complete) AS average_time')
                                ->where('service_id', $row->service_id)
                                ->where('website_id', WEBSITE_ID)
                                ->where('order_status', 'completed')
                                ->orderBy('primary_order_id', 'DESC')
                                ->take($orderLimit)
                                ->get();


                            // Initialize the average time display variable
                            $averageTime = '';

                            // Extract average times while filtering out null or non-numeric values
                            $averageTimes = $orders->filter(function ($time) {

                                return is_numeric($time['average_time']);
                            })->all();

                            foreach ($averageTimes as $data) {
                                if ($data->order_quantity > $defaultOrderQuantity) {
                                    $dataQuantity = $data->order_quantity / $defaultOrderQuantity;
                                    $finalminutes = $data->average_time / $dataQuantity;
                                    $finalAvgMintues += (int)$finalminutes;
                                } else {
                                    $finalAvgMintues += $data->average_time;
                                }
                            }

                            // Calculate the average if there are any valid times
                            if (count($averageTimes) > 0) {
                                $averageCount = $finalAvgMintues / $orderLimit;
                                if ($averageCount > 0) {

                                    $averageTime = convertToHoursMins(round($averageCount), '%02d hours %02d minutes');
                                }
                            }

                            // Assign the calculated average time
                            $s['average_time'] = $averageTime;

                            $iconUrl = $categoryRow->category_icon == -1 ? $categoryRow->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $categoryRow->category_icon)->pluck('icon_code')->first() . '.svg';

                            $s["category_name"] = '<img src="' . $iconUrl . '" alt="" class="pe-2" />' . ' ' . $categoryRow->category_name;
                            $s['category_id'] = $categoryRow->category_id;

                            if ($user != null) {
                                $search = ClientService::where("service_id", $row->service_id)
                                    ->where("client_id", $user->client_id)
                                    ->where("website_id", WEBSITE_ID)
                                    ->get();
                            } else {
                                $search = ClientService::where("service_id", $row->service_id)
                                    ->where("website_id", WEBSITE_ID)
                                    ->get();
                            }

                            if ($row->service_secret == 2 || count($search)) {
                                array_push($services, $s);
                                array_push($categoryWiseServices, $s);
                            }
                        }

                        $iconUrl = $categoryRow->category_icon == -1 ? $categoryRow->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $categoryRow->category_icon)->pluck('icon_code')->first() . '.svg';

                        $c["category_name"]          = '<img src="' . $iconUrl . '" alt="" class="pe-2" />' . '<span style="font-weight:bold"> ' . $categoryRow->category_name . '</span>';
                        $c["category_icon"]          = $iconUrl;
                        $c["category_icon_id"]       = $categoryRow->category_icon;
                        $c["custom_icon_link"]       = $categoryRow->custom_icon_link;
                        $c["category_id"]            = $categoryRow->category_id;
                        $c["services"]               = $categoryWiseServices;
                        array_push($categories, $c);
                    }
                }

                $clientId = Auth::user()->client_id ?? null;
                return DataTables::of($services)
                    ->addColumn('ID', function ($row) {
                        return
                            '<span>
                                ' . $row['service_id'] . '
                            </span>';
                    })
                    ->addColumn('category_name', function ($row) {
                        return $row['category_name'];
                    })
                    ->addColumn('service_name', function ($row) {
                        return $row['service_name'];
                    })
                    ->addColumn('price', function ($row) use ($clientId, $currency_symbol) {
                        $clientPrice = ClientPrice::where("service_id", $row['service_id']);
                        if ($clientId) {
                            $clientPrice->where("client_id", $clientId);
                        }
                        // $current_curr = current_currency();
                        $custom_rates =  $clientPrice->first();
                        if(Auth::user()){
                            $custom_rates = change_currency_user($custom_rates);
                        }
                        return !empty($custom_rates) ?  $custom_rates : $currency_symbol." ".$row['service_price'];
                    })
                    ->addColumn('min', function ($row) {
                        return $row['service_min'];
                    })
                    ->addColumn('max', function ($row) {
                        return $row['service_max'];
                    })
                    ->addColumn('average', function ($row) {
                        if ($row['average_time'] != "") {
                            $average_time = explode(" ", $row['average_time']);
                            $time = "";
                            if ($average_time[0] != "00") {
                                $time = $average_time[0] . " " . $average_time[1];
                            }
                            if ($average_time[3] != "00") {
                                $time .= " " . $average_time[2] . " " . $average_time[3];
                            }
                            return $time;
                        } else {
                            return "Not available";
                        }
                        // return $row['average_time'] != "" ? $row['average_time'] : 'Not available';
                    })
                    ->addColumn('Description', function ($row) {
                        return '<a href="javascript:void(0);" data-id=' . $row['service_id'] . ' data-description="' . $row['service_description'] . '" class="show_description"><span class="fa fa-eye"></span></a>';
                    })
                    ->rawColumns(['ID', 'category_name', 'Description'])
                    ->make(true);
            } else {
                $categories = [];
                $services = [];
                $filter_category = (!empty($request->filter_status)) ? $request->filter_status : '';
                foreach ($categoriesRows as $categoryRow) {
                    if ($user != null) {
                        $search = DB::connection('mysql')->select("select * from clients_category where category_id = ? and client_id = ? and website_id = ?", [$categoryRow->category_id, $user->client_id, WEBSITE_ID]);
                    } else {
                        $search = DB::connection('mysql')->select("select * from clients_category where category_id = ? and website_id = ?", [$categoryRow->category_id, WEBSITE_ID]);
                    }

                    $categoryWiseServices = [];
                    if ($categoryRow->category_secret == 2 || count($search)) {
                        $rows = Services::where("category_id", $categoryRow->category_id)
                            ->where("service_type", 2)
                            // ->where("category_id", 39)
                            ->where("website_id", WEBSITE_ID);
                        if ($filter_category != '') {
                            $rows->where('category_id', $filter_category);
                        }
                        $rows = $rows->orderBy(SERVICES_TABLE . '.service_line', "ASC")->get();

                        foreach ($rows as $row) {
                            // old service price
                            // $s["service_price"] = $currency_detail->currency_symbol . round($curr * $row->service_price, 4);

                            // new service price
                            if ($user != null) {
                                $clientId = Auth::user()->client_id ?? null;
                                $clientPrice = ClientPrice::where("service_id", $row['service_id']);
                                
                                if ($clientId) {
                                    $clientPrice->where("client_id", $clientId);
                                }

                                $custom_rates = $clientPrice->first();
                                $base_price = !empty($custom_rates) ? $custom_rates->service_price : $row['service_price'];

                                $s["service_price"] = Auth::user() ? change_currency_user($base_price) : $currency_symbol." ".$base_price;
                            } else {
                                $s["service_price"] = Auth::user() ? change_currency_user($row['service_price']) : $currency_symbol." ".$row['service_price'];
                            }
                            // if ($user != null) {

                            //     $clientId = Auth::user()->client_id ?? null;
                            //     $clientPrice = ClientPrice::where("service_id", $row['service_id']);
                            //     if ($clientId) {
                            //         $clientPrice->where("client_id", $clientId);
                            //     }
                            //     $custom_rates =  $clientPrice->first();
                            //     $s["service_price"] = !empty($custom_rates) ?  $currency_detail->currency_symbol . round($currency_detail->currency_value * $custom_rates->service_price, 4) :  $currency_detail->currency_symbol . round($currency_detail->currency_value *  $row['service_price'],4);
                            // } else {
                            //     $s["service_price"] = $currency_detail->currency_symbol .round($currency_detail->currency_value *  $row['service_price'],4);                            
                            // }

                            $name = $row["service_name"];

                            if (!empty($new_name)) {
                                $name = $new_name;
                            }

                            $s["service_id"]    = $row->service_id;
                            $s["website_service_id"]    = $row->website_service_id;
                            $s["service_name"]  = $name;
                            $s["service_description"]  = $row->service_description;
                            $s["service_min"]   = $row->service_min;
                            $s["service_max"]   = $row->service_max;
                            $s["service_line"]   = $row->service_line;

                            // dump($s);

                            // Retrieve data
                            $orderLimit = 10;
                            $defaultOrderQuantity = 1000;
                            $finalAvgMintues = 0;
                            $orders = Order::select('order_quantity')->selectRaw('TIMESTAMPDIFF(MINUTE, order_create, order_complete) AS average_time')
                                ->where('service_id', $row->service_id)
                                ->where('website_id', WEBSITE_ID)
                                ->where('order_status', 'completed')
                                ->orderBy('primary_order_id', 'DESC')
                                ->take($orderLimit)
                                ->get();


                            // Initialize the average time display variable
                            $averageTime = '';

                            // Extract average times while filtering out null or non-numeric values
                            $averageTimes = $orders->filter(function ($time) {
                                return is_numeric($time['average_time']);
                            })->all();

                            foreach ($averageTimes as $data) {
                                if ($data->order_quantity > $defaultOrderQuantity) {
                                    $dataQuantity = $data->order_quantity / $defaultOrderQuantity;
                                    $finalminutes = $data->average_time / $dataQuantity;
                                    $finalAvgMintues += (int)$finalminutes;
                                } else {
                                    $finalAvgMintues += $data->average_time;
                                }
                            }

                            // Calculate the average if there are any valid times
                            if (count($averageTimes) > 0) {
                                $averageCount = $finalAvgMintues / $orderLimit;
                                if ($averageCount > 0) {

                                    $averageTime = convertToHoursMins(round($averageCount), '%02d hours %02d minutes');
                                }
                            }

                            // Assign the calculated average time
                            $s['average_time'] = $averageTime;

                            $iconUrl = $categoryRow->category_icon == -1 ? $categoryRow->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $categoryRow->category_icon)->pluck('icon_code')->first() . '.svg';

                            $s["category_name"] = '<img src="' . $iconUrl . '" alt="" class="pe-2" />' . ' ' . $categoryRow->category_name;
                            $s['category_id'] = $categoryRow->category_id;


                            if ($user != null) {
                                $search = ClientService::where("service_id", $row->service_id)
                                    ->where("client_id", $user->client_id)
                                    ->where("website_id", WEBSITE_ID)
                                    ->get();
                            } else {
                                $search = ClientService::where("service_id", $row->service_id)
                                    ->where("website_id", WEBSITE_ID)
                                    ->get();
                            }

                            array_push($services, $s);
                            array_push($categoryWiseServices, $s);
                            // if ($row->service_secret == 2 || count($search)) {
                            // array_push($services, $s);
                            // array_push($categoryWiseServices, $s);
                            // }
                        }

                        $iconUrl = $categoryRow->category_icon == -1 ? $categoryRow->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $categoryRow->category_icon)->pluck('icon_code')->first() . '.svg';

                        $c["category_name"]          = '<img src="' . $iconUrl . '" alt="" class="pe-2" />' . '<span style="font-weight:bold"> ' . $categoryRow->category_name . '</span>';
                        $c["category_icon"]          = $iconUrl;
                        $c["category_icon_id"]       = $categoryRow->category_icon;
                        $c["custom_icon_link"]       = $categoryRow->custom_icon_link;
                        $c["category_id"]            = $categoryRow->category_id;
                        $c["services"]               = $categoryWiseServices;
                        array_push($categories, $c);
                    }
                }

                $clientId = Auth::user()->client_id ?? null;
            }

            $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                ->where('pages.page_get', "services")
                ->where('pages_content.website_id', WEBSITE_ID)
                ->first();
            $settings = Setting::where('website_id', WEBSITE_ID)->first();

            if ($user != null) {
                if ($settings->site_theme) {
                    return view($settings->site_theme . '.services', compact("categoriesRows", "pageContent", "settings", 'services'));
                } else {
                    return view('services', compact("categoriesRows", "pageContent", "settings"));
                }
            } else {
                if ($settings->site_theme) {
                    return view($settings->site_theme . '.services_public', compact("categoriesRows", "pageContent", "settings", "services"));
                } else {
                    return view('services_public', compact("categoriesRows", "pageContent", "settings"));
                }
            }
        } else {
            return redirect()->route('neworder');
        }
    }

    public function update_service_lines(Request $request)
    {
        $services = $request->input('services');

        try {
            foreach ($services as $service) {
                Services::where('category_id', $service["catId"])
                    ->where('service_id', $service["serviceId"])
                    ->where('website_id', WEBSITE_ID)
                    ->update([
                        'service_line' => $service["line"],
                    ]);
            }
            return response()->json(['message' => 'Services line updated successfully', 'success' => true]);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong!!!', 'success' => false]);
        }
    }

    public function new_service_api_import_all(Request $request) {
        $data = $request->all();
        $search = $data['q'];

        $currency = current_currency();
        $currency_value = $currency->currency_value;

        $all_services = Services::where('service_name', 'LIKE', '%' . $search . '%')->get();

        $general_settings = Setting::where("website_id", WEBSITE_ID)->first();

        foreach ($all_services as $service) {
            $new_name = get_service_formatted_name_from_id($general_settings->service_fromat_type, $general_settings->service_format, $service->service_name, $service->service_min, $service->service_max, $service->service_id, $service->service_price);
            $service->service_name = $new_name;
            $custom_rates = ClientPrice::where("service_id", $service->service_id)->where("client_id", Auth::user()->client_id)->first();
            $service->service_price = !empty($custom_rates) ?  $custom_rates->service_price :  getCurrentCurrencyExchnage($service->service_price, $currency_value);
        }

        $data_['services'] = $all_services;
        if(count($data_) > 0){
            return response()->json($data_, 200, []);
        }else{
            return response()->json([], 400, []);
        }
    }

    public function new_order_service_selected_api(Request $request) {
        $single_service = Services::where('service_id', $request->service_id)->first();
        $single_category = null;
        $services = null;
        $categories = Category::get();

        if($single_service){
            $single_category = Category::where('category_id', $single_service->category_id)->first();
            $services = Services::where('category_id', $single_service->category_id)->get();

            $data = [
                'data' => [
                    'single_service' => $single_service,
                    'single_category' => $single_category,
                    'services' => $services,
                    'categories' => $categories,
                ],
                'success' => true,
            ];

            return response()->json($data, 200, []);
        }else{
            $data = ['success' => false];
            return response()->json($data, 400, []);
        }
    }

    public function new_order_service_search(Request $request) {
        $search = $request->search;
        // $fetch_service = Services::where('service_name', 'LIKE', '%' . $search . '%')->get();
        
        // $fetch_service = Services::whereRaw("SOUNDEX(service_name) = SOUNDEX(?)", [$search])->get();
        
        $search = strtolower($search);

        // $fetch_service = Services::all()->filter(function ($item) use ($search) {
        //     return strpos(strtolower($item->service_name), $search) !== false;
        // });

        // $fetch_service = Services::where('service_name', 'LIKE', '%' . $search . '%')->orWhere('service_id', 'LIKE', '%' . $search . '%')->get();
        $fetch_service = Services::whereRaw('LOWER(service_name) LIKE ?', ['%' . strtolower($search) . '%'])
            ->orWhereRaw('LOWER(service_id) LIKE ?', ['%' . strtolower($search) . '%'])
            ->get();
        // dd($fetch_service);

        if(count($fetch_service) > 0){
            $data = [
                'data' => $fetch_service,
                'success' => true,
            ];
            return response()->json($data, 200, []);
        }else{
            $data = ['success' => false];
            return response()->json($data, 400, []);
        }
    }

    public function currencyUpdate() {
        $methods = [
            "Paypal" => "AUD, CAD, CZK, DKK, EUR, HKD, HUF, ILS, JPY, MYR, MXN, NOK, NZD, PHP, PLN, GBP, RUB, SGD, SEK, CHF, TWD, THB, USD",
            "Coinpayments" => "BTC, LTC, ETH, XRP, BCH, DASH, DOGE, USDT, TRX, BNB, ADA, SOL, SHIB, DOT, AVAX, MATIC, LINK, XMR, ZEC, NEO, ETC",
            "PayTM" => "INR",
            "RazorPay" => "INR, USD, EUR, GBP, AED, SGD, AUD, CAD, HKD, JPY, CNY, THB, SAR, BDT, LKR, MYR, QAR, KWD, OMR, ZAR, RUB, MXN, PHP, VND, IDR, CHF, SEK, NOK, DKK, NZD, BRL, TRY,  ▶",
            "PayTM QR" => "INR ",
            "Perfect Money" => "USD, EUR, BTC",
            "Qiwi" => "RUB, USD, EUR, KZT",
            "Tinkoff" => "RUB, USD, EUR",
            "InstaMojo" => "INR, USD",
            "EasyPaisa" => "PKR",
            "Ali Pay" => "CNY, HKD, USD, EUR, GBP, AUD, JPY, KRW, SGD, MYR",
            "Authorize Net" => "USD, CAD, EUR, GBP, AUD, JPY, CNY, MXN, SEK, DKK, NOK, NZD, CHF, PLN, SGD, ZAR, HKD, INR, ILS, BGN, RON, HUF, TRY, THB, KRW, ARS, COP, PHP, IDR, KES, BRL, CLP,  ▶",
            "Airtm" => "USD, EUR, ARS, BRL, COP, MXN, PEN, PAB, VEF, ZAR, KES, NGN, CLP, IDR, JPY, GBP, INR, BOB, QAR, RON, HUF, MAD, TND, MYR, PKR, CAD, KZT, AED, GHS, UGX, UYU, BGN,  ▶",
            "Billplz" => "MYR",
            "CashEnvoy" => "USD, EUR, GBP, ZAR, MYR, INR",
            "Cashfree" => "INR, USD, AED, GBP",
            "CashMall" => "INR, USD",
            "CCAvenue" => "INR, USD, GBP, EUR, AED, BHD, SAR, MYR, SGD, THB, LKR, PHP, KWD, CAD, JPY, NZD, IDR, CNY, VND, ZAR, BDT",
            "Cloud Payments" => "USD, EUR, RUB, KZT, BYN, UAH, CNY, GBP, JPY, AED, KWD, SAR, BHD, QAR, OMR, NZD, PLN, INR, TRY, ZAR, COP, BRL",
            "Coinbase Commerce" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, BRL, INR, ZAR, TRY, CNY",
            "Coingate" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, BRL, INR, ZAR, CNY, RUB, SEK, NOK, DKK, PLN, MXN, ARS, BGN, CZK, HUF, RON, MYR, IDR, VND, PHP, KRW, TRY, SGD, XOF",
            "CryptoChill" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, NZD, INR, ZAR, CNY, RUB, SEK, NOK, DKK, PLN, MXN, ARS, BGN, CZK, HUF, RON, MYR, IDR, VND, PHP, KRW, TRY, SGD, XOF",
            "Esewa" => "NPR, USD, INR",
            "Flutterwave" => "USD, EUR, GBP, NGN, KES, ZAR, UGX, RWF, GHS, BIF, TZS, ZMW, CDF, RWF, BDT, KWD, AED, XOF",
            "Free-Kassa" => "USD, EUR, RUB, UAH, KZT, BYN, TJS, KGS, KHR, VND, ARS, CNY, THB, TRY, IDR, PHP, MYR, BRL, INR, PKR, KWD",
            "G-Pay" => "USD, INR, EUR, GBP, AUD, CAD, JPY, SGD, NZD, HKD, MXN, BRL, CNY, KRW, AED, SEK, NOK, ZAR, SAR, IDR, PHP, THB, MYR, CLP, DKK",
            "Gcash" => "PHP ",
            "Interkassa" => "USD, EUR, RUB, UAH, KZT, BYN, CNY, TRY, UZS, KGS, AZN, MDL, GEL, TJS, THB, MYR, IDR, PHP, PKR, ARS, COP, BRL, CLP, INR",
            "iPaymu" => "IDR,",
            "Kashier" => "USD, IDR, MYR, PHP",
            "Khalti" => "NPR",
            "Mercado Pago" => "ARS, BRL, CLP, COP, MXN, PEN",
            "Mollie" => "AUD, BGN, CAD, CHF, CZK, DKK, EUR, GBP, HUF, NOK, NZD, PLN, SEK, USD",
            "Mycelium Gear" => "USD, EUR, GBP, CNY, JPY, INR, CAD, AUD, BTC",
            "NganLuong" => "VND, USD, THB, MYR, IDR",
            "Noon payments" => "AED, SAR, EGP, KWD, BHD, OMR, QAR, JOD, LYD",
            "Omies" => "USD, EUR, AED, SAR, KWD, BHD, QAR, JOD, EGP, LBP, OMR",
            "Oplata" => "USD, EUR, RUB, UAH, KZT, BYN, AMD, GEL, KGS, AZN, MDL",
            "Paddle" => "USD, EUR, GBP, AUD, CAD, NZD, JPY, SEK, NOK, DKK, CHF, MXN, INR, ZAR, HKD, SGD, AED",
            "Pay2Pay" => "USD, EUR, GBP, AUD, CAD, INR, JPY, NZD, ZAR, AED, SEK, NOK, DKK, MXN, SGD",
            "Payeer" => "USD, EUR, RUB, CNY, BTC, ETH, BCH, LTC, XRP, TRX, DOGE, UAH, KZT, TRY, BRL, PLN, GBP, ARS, MXN, INR",
            "Payfast" => "ZAR, USD, EUR, GBP, AUD, CAD, NZD",
            "PayGuru" => "USD, INR, EUR, GBP, AED, MYR, BDT",
            "PayKun" => "INR, USD, AED, BDT, MYR, EUR",
            "PayOP" => "USD, EUR, INR, GBP, JPY, RUB, CNY, AED, BDT, MYR, IDR, PHP, THB, VND, ZAR",
            "Payssion" => "USD, EUR, GBP, INR, JPY, CNY, RUB, IDR, MYR, PHP, THB, VND, ZAR, BRL, ARS, COP, MXN, KPW, KZT, PKR, TWD, HKD, SGD",
            "Paystack" => "NGN, USD, EUR, GBP, ZAR, GHS",
            "PayTabs" => "USD, EUR, AED, SAR, EGP, KWD, BHD, OMR, QAR, LBP, JOD, INR, PKR, LKR, BDT, MAD, GHS, TND, YER, AFN",
            "Paytr" => "TRY, USD, EUR, GBP, AED, SAR, RUB, CNY, JPY, KWD, BHD, QAR, LBP, MYR, PKR, INR, MAD, NGN, GHS",
            "PayuMoney" => "INR, USD, AED, BHD, CNY, EUR, GBP, KWD, MYR, PKR, QAR, SAR, SGD, THB, ZAR",
            "PayWant" => "USD, EUR, GBP, INR, MYR, PHP, SGD, THB",
            "Payzela" => "USD, EUR, GBP, INR, MYR, PHP, SGD, AED",
            "Phone Pe" => "INR",
            "PicPay" => "BRL",
            "PrimePay" => "USD, EUR, GBP, AUD, CAD, BRL",
            "Przelewy24" => "PLN, EUR, USD, GBP, CZK, HUF, SEK, DKK, NOK, BGN, HRK, RON, JPY",
            "Payza" => "USD, EUR, GBP, CAD, AUD, INR, MXN, BRL, PHP, ZAR, ARS, BGN, HUF, ILS, MYR, RON, SAR, THB, TRY, VND, CNY",
            "Pix by Paghiper" => "BRL ",
            "payoneer" => "USD, EUR, GBP, JPY, CNY, AUD, CAD, INR, AED, MXN, ZAR, HKD, SGD, BRL, SEK, CHF, NZD, PLN, HUF, MYR, TRY, SAR, BGN, DKK, NOK, RON, COP, TWD, THB, QAR, KWD, MAD",
            "2 Checkout" => "USD, EUR, GBP, AUD, CAD, JPY, INR, MXN, ZAR, BRL, CNY, SEK, CHF, RUB, TRY, ARS, NOK, PLN, NZD, SAR, QAR, TWD, DKK, HUF, KWD",
            "Paytr Havale" => "TRY ",
            "Stripe" => "USD, EUR, GBP, AUD, JPY, CAD, CHF, SEK, NZD, MXN, SGD, HKD, NOK, DKK, INR, BRL, CZK, PLN, ILS, HUF, SEK, TRY, TWD, KRW,",
            "Shopier" => "USD, EUR, GBP, TRY",
            "Senangpay" => "MYR, IDR, SGD, PHP",
            "ShopiNext" => "INR, USD, EUR",
            "Shoplemo" => "USD, EUR, INR",
            "Skrill" => "USD, EUR, GBP, AUD, CAD, CHF, JPY, INR, ZAR",
            "Square Pay" => "USD, CAD, GBP, EUR, AUD, JPY, NZD",
            "SSL Commerz" => "BDT",
            "TAP Pay" => "USD, AED, SAR, KWD, BHD, OMR, QAR, EGP, LBP, JOD",
            "Toyyib Pay" => "MYR, USD, SGD, IDR, THB, PHP, VND, INR, CNY, JPY",
            "Tri Pay" => "IDR, MYR, THB, PHP, VND, USD",
            "Unitpay" => "USD, EUR, RUB, KZT, UAH, BYN, KGS, AZN, AMD, CNY, JPY, TRY, GEL, INR, BGN, RON, BRL, PLN, HUF, MXN, THB, CZK, HRK, SEK, NOK, DKK, ARS, COP, PYG, LKR, BDT, ZAR",
            "Jazz Cash" => "PKR, USD, AED, EUR, GBP, SAR, KWD, BHD, OMR, QAR, JOD, LKR, INR, MYR, CNY",
            "Bucksmil" => "USD, EUR, GBP, INR, MYR, AED, SAR, JOD, KWD, BHD, OMR, QAR, LKR",
            "Bookey" => "USD, EUR, GBP, INR, MYR, AED, SAR, JOD, KWD, BHD, OMR, QAR, LKR",
            "AdvCash" => "USD, EUR, RUB, GBP, UAH, ARS, BRL, CNY, INR, KZT, TJS, TRY, VND, ZAR, IDR, NGN",
            "Adyen" => "USD, EUR, GBP, AUD, CAD, CHF, CNY, INR, JPY, SEK, NOK, DKK, MXN, SGD, HKD, PLN, RUB, ZAR",
            "Cardlink" => "EUR, USD, GBP, AUD, CAD, JPY, SEK, DKK, NOK, CHF, PLN",
            "DotPay" => "PLN, EUR, USD, GBP, CHF, HUF, CZK, BGN, RON, HRK, SEK",
            "FedaPay" => "USD, EUR, GBP, AED, CAD",
            "DOKU" => "IDR, USD, MYR, SGD, THB, PHP",
            "ecPay" => "HKD, CNY, USD, JPY, EUR, GBP, AUD, TWD, MYR, THB, PHP, VND, IDR, SGD, KRW, INR",
            "Fondy" => "USD, EUR, GBP, AUD, CAD, CHF, CZK, DKK, HUF, NOK, PLN, SEK, RUB, UAH, JPY, MYR, THB, VND, INR, ARS, BRL, MXN, ZAR, LKR, KZT, BGN, RON, HRK, TMT, AMD, GEL, BYN",
            "GB Prime" => "THB, USD, EUR, MYR, IDR, PHP, VND, CNY, JPY, SGD, AUD, GBP, CAD, HKD, INR",
            "HyperPay" => "SAR, AED, USD, EUR, EGP, KWD, QAR, BHD, OMR, JOD, LBP, IQD, LYD, YER, KGS, PKR, LKR, KZT, BDT, INR, PHP, MYR, THB, VND, CNY, JPY, SGD, RUB, GBP, CAD",
            "GEidea" => "SAR, AED, USD, EUR, EGP, KWD, QAR, BHD, OMR, JOD, LBP, IQD, LYD, YER, KGS, PKR, LKR, KZT, BDT, INR, PHP, MYR, THB, VND, CNY, JPY, SGD, RUB, GBP, CAD",
            "MyPay" => "MYR, USD, EUR, GBP, SGD, JPY, CNY, IDR, THB, VND, PHP, BND",
            "PayDo" => "USD, EUR, GBP, AED, SAR, BHD, QAR, KWD, OMR, JOD, LBP, EGP, LKR, PKR, INR, MYR, CNY, RUB, TRY",
            "PayHesap" => "TRY, USD, EUR, GBP, AED, SAR, KWD, JOD, QAR, LBP, EGP, PKR, MYR",
            "PayMob" => "EGP, USD, AED, SAR, KWD, QAR, JOD, LBP, BHD, OMR, EEK, RUB, EUR",
            "Payniss" => "USD, EUR, GBP, AED, SAR, KWD, QAR, BHD, OMR, LBP, EGP, PKR, INR",
            "Payrexx" => "USD, EUR, GBP, CHF, CAD, AUD, SEK, NOK, DKK, PLN, CZK, HUF, JPY, MXN, RUB, INR, BRL, ZAR, TRY, KWD, QAR, BHD, AED, SAR, LBP, EGP",
            "FonePay" => "NPR",
            "HyperPay (mada)" => "SAR ",
            "Web Money" => null,
            "WePay" => "USD, CAD, GBP, EUR, AUD, BRL",
            "Zarinpal" => "IRR, USD, EUR, GBP",
            "URWAY" => "AED, USD, EUR, SAR, KWD, OMR, QAR, BHD, JOD, LBP",
            "AnyPay" => "USD, EUR, AED, SAR, QAR, BHD, KWD, OMR, JOD, GBP, LBP",
            "Cardcom" => "USD, EUR, AED, SAR, QAR, BHD, KWD, OMR, JOD, GBP",
            "Cardinity" => "EUR, USD, GBP, CAD, AUD, PLN, CZK, HUF, BGN, RON, SEK, NOK, DKK, CHF",
            "Cryptomus" => "USD",
            "Binance" => "USD",
            "Webmoney" => "USD,EUR,GBP,RUB,CHF,JPY,AUD,CAD,HKD,MYR,MXN,SGD,SEK,NOK,PLN,PHP,TWD,THB,ILS,DKK,CZK,HUF,NZD",
            "Enot" => "USD,EUR,GBP,JPY,AUD,CAD,INR",
            "Omise.co" => "THB,USD,EUR,JPY,SGD,MYR,IDR,GBP",
        ];

        foreach($methods as $key => $method){
            PaymentMethod::where('method_name', 'like', '%' . $key . '%')
                ->update([
                    'currency_id' => $method,
                ]);
        }
        dd("=========");

    }
}
