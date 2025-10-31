<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ClientPrice;
use App\Models\ClientReport;
use App\Models\Clients;
use App\Models\Payment;
use App\Models\PaymentMethod;
use App\Models\Services;
use App\Models\{User, SignupSocialFields};
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Session;

class UserController extends Controller
{
    
    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->user) && $access->user == 1){
            $payment_methods = PaymentMethod::select(PAYMENT_METHOD_TABLE . '.*', 'payment_method_detail.method_min')
                ->where(['payment_method_detail.method_type' => 2, 'payment_method_detail.website_id' => WEBSITE_ID])
                ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
                ->get();
            $users = User::where(['type' => 'user', 'website_id' => WEBSITE_ID])->get();

            $active = User::where(['type' => 'user', 'website_id' => WEBSITE_ID])->where('client_type', 2)->count() ?? 0;
            $suspended = User::where(['type' => 'user', 'website_id' => WEBSITE_ID])->where('client_type', 1)->count() ?? 0;
            $unconfirmed = User::where(['type' => 'user', 'website_id' => WEBSITE_ID])->where('client_type', 3)->count() ?? 0;
            $malicious = User::where(['type' => 'user', 'website_id' => WEBSITE_ID])->where('client_type', 4)->count() ?? 0;
            return view('admin.users.index', compact('payment_methods', 'users', 'active', 'suspended', 'unconfirmed', 'malicious'));
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function userList(Request $request) {
        $access = Session::get('access');
        $access = json_decode($access);

        if (isset($access->user) && $access->user == 1) {
            if ($request->ajax()) {
                $search = $request->input('search');
                $status = $request->input('status');
                $currency = current_currency();
                $currency_symbol = $currency->currency_symbol;
                $currency_value = $currency->currency_value;

                $data = User::select('*')
                ->where(['type' => 'user', 'website_id' => WEBSITE_ID])
                ->when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('name', 'LIKE', "%$search%")
                        ->orWhere('email', 'LIKE', "%$search%")
                        ->orWhere('telephone', 'LIKE', "%$search%")
                        ->orWhere('register_date', 'LIKE', "%$search%")
                        ->orWhere('balance', 'LIKE', "%$search%")
                        ->orWhere('spent', 'LIKE', "%$search%");
                    });
                })
                ->when($status, function ($query, $status) {
                    $statusMapping = [
                        "Active" => 2,
                        "Suspended" => 1,
                        "Unconfirmed" => 3,
                        "Malicious" => 4,
                    ];

                    $clientTypes = array_map(function($s) use ($statusMapping) {
                        return $statusMapping[$s] ?? null;
                    }, $status);

                    $clientTypes = array_filter($clientTypes);

                    return $query->whereIn('client_type', $clientTypes);
                })
                ->orderBy('primary_client_id', 'DESC')
                ->get();
            
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->addColumn('selectUser', function ($row) use ($currency_value) {
                        // $balance = $currency_value * $row->balance;
                        $balance = $row->balance;
                        return '<input type="checkbox" class="selectUser border-1" data-disabled=' . $row->client_type . ' data-funds=' . $balance . ' id=' . $row->primary_client_id . ' name="user[' . $row->primary_client_id . ']" value="1" style="margin:0px 4px">';
                    })
                    ->addColumn('name', function ($row) {
                        $first_last_name = $row->firstname . ' ' . $row->lastname;
                        if($row->first_last_name || $first_last_name){
                            return isset($row->first_last_name) ? $row->first_last_name : $first_last_name;
                        }
                    })
                    ->addColumn('social_plaform', function ($row) {
                        $html = '<div class="all_social_link">';

                        $social_platform = SignupSocialFields::where('website_id', WEBSITE_ID)->get();
                        
                        $whatsapp_enabled = $social_platform->firstWhere('name', 'whatsApp');
                        $phone_enabled = $social_platform->firstWhere('name', 'phone');
                        $skype_enabled = $social_platform->firstWhere('name', 'skype');
                        $website_enabled = $social_platform->firstWhere('name', 'website');
                        $telegram_enabled = $social_platform->firstWhere('name', 'telegram');

                        if ($row->whatsapp && $whatsapp_enabled) {
                            $whatsappNumber = preg_replace('/\D/', '', $row->whatsapp);
                            if($whatsappNumber){
                                // $html .= '<a href="https://wa.me/' . $whatsappNumber . '" data-toggle="tooltip" data-placement="top" title="' . $whatsappNumber . '" target="_blank" class="social_icons"><i class="fab fa-whatsapp"></i></a>';
                                $html .= '<a href="javascript:void(0)"  data-toggle="tooltip" data-placement="top" title="' . $whatsappNumber . '" target="_blank" class="social_icons"><i class="fab fa-whatsapp"></i></a>';
                               
                            }else{
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-whatsapp"></i></a>';
                            }
                        }else{
                            if($whatsapp_enabled){
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-whatsapp"></i></a>';
                            }
                        }
                        
                        if ($row->phone || $row->telephone && $phone_enabled) {
                            $phoneNumber = isset($row->phone) ? preg_replace('/\D/', '', $row->phone) : $row->telephone;
                            if($phoneNumber){
                                // $html .= '<a href="tel:' . $phoneNumber . '" data-toggle="tooltip" data-placement="top" title="'.$phoneNumber.'" class="social_icons"><i class="fa fa-phone" aria-hidden="true"></i></a>';
                                $html .= '<a href="tel:' . $phoneNumber . '"  data-toggle="tooltip" data-placement="top" title="'.$phoneNumber.'" class="social_icons"><i class="fa fa-phone" aria-hidden="true"></i></a>';
                                // $html .= '<button type="button" class="btn btn-secondary" data-toggle="tooltip" data-placement="top" title="Tooltip on top"> Tooltip on top </button>';
                            }else{
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fa fa-phone" aria-hidden="true"></i></a>';
                            }
                        }else{
                            if($phone_enabled){
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fa fa-phone" aria-hidden="true"></i></a>';
                            }
                        }

                        if ($row->skype && $skype_enabled) {
                            if(isset($row->skype) && $row->skype && $row->skype != null){
                                $html .= '<a href="skype:' . htmlspecialchars($row->skype) . '?action"  data-toggle="tooltip" data-placement="top" title="' . $row->skype . '" class="social_icons"><i class="fab fa-skype"></i></a>';
                            }else{
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-skype"></i></a>';
                            }
                        }else{
                            if($skype_enabled){
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-skype"></i></a>';
                            }
                        }
                        
                        if ($row->website && $website_enabled) {
                            if($website_enabled){
                                $html .= '<a href="' . htmlspecialchars($row->website) . '"  data-toggle="tooltip" data-placement="top" title="' . $row->website . '" target="_blank" class="social_icons"><i class="fa fa-globe" aria-hidden="true"></i></a>';
                            }else{
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fa fa-globe" aria-hidden="true"></i></a>';
                            }
                        }else{
                            if($website_enabled){
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fa fa-globe" aria-hidden="true"></i></a>';
                            }
                        }

                        // if ($row->first_last_name) {
                        //     $html .= '<a href="' . htmlspecialchars($row->first_last_name) . '" target="_blank" class="social_icons"><i class="fa fa-user" aria-hidden="true"></i></a>';
                        // }

                        if ($row->telegram && $telegram_enabled) {
                            if($telegram_enabled){
                                $telegramUser = ltrim($row->telegram, '@');
                                $html .= '<a href="https://t.me/' . $telegramUser . '"  data-toggle="tooltip" data-placement="top" title="' . $telegramUser . '" target="_blank" class="social_icons"><i class="fab fa-telegram"></i></a>';
                            }else{
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-telegram"></i></a>';
                            }
                        }else{
                            if($telegram_enabled){
                                $html .= '<a href="javascript:void(0)" class="social_icons disabled"><i class="fab fa-telegram"></i></a>';
                            }
                        }


                        $html .= '</div>';
                        return $html;
                    })
                    ->addColumn('debit_limit', function ($row) use ($currency_value, $currency_symbol) {
                        // $debit_limit = $currency_value * $row->debit_limit;
                        $debit_limit = $row->debit_limit;
                        $textClass = '';
                        if ($row->balance_type != 1) {
                            $textClass = 'text-grey';
                        }
                        return '<a href="javascript:void(0);" class="update-debit-limit-btn ' . $textClass . '" data-id="' . encrypt($row->primary_client_id) . '">' . $currency_symbol . ' ' . priceFormat($debit_limit) . '</a>';
                    })
                    ->addColumn('spent', function ($row) use ($currency_value, $currency_symbol) {
                        // $spent = $currency_value * $row->spent;
                        $spent = $row->spent;
                        $currency_symbol = '';
                        return $currency_symbol . ' ' . priceFormat($spent);
                    })
                    ->addColumn('balance', function ($row) use ($currency_value, $currency_symbol) {
                        // $balance = $currency_value * $row->balance;
                        $balance = $row->balance;
                        $currency_symbol = '';
                        return '<a href="javascript:void(0);" class="add-payment-btn" data-id="' . $row->primary_client_id . '">' . $currency_symbol . ' ' . priceFormat($balance) . '</a>';
                    })
                    ->addColumn('status', function ($row) {
                        $status = ($row->client_type == 2) ? 'Active' : 'Inactive';
                        return $status;
                    })
                    ->addColumn('custom_rates', function ($row) {
                        $customRates = User::countRates($row->client_id);
                        $link = route('admin.users.detail', ['id' => $row->client_id]);
                        $btn = $customRates > 0 ? '<a type="button" class="btn btn-xs btn-default border border-secondary p-0 btn-border-outline" href="' . $link . '"><span>Custom Rates</span> <span class="badge badge-default">' . $customRates . '</span></a>' : '<a type="button" class="btn btn-xs btn-secondary border border-secondary p-0 btn-border-outline" href="' . $link . '"><span>custom rates</span></a>';
                        return $btn;
                    })
                    ->addColumn('register_date', function ($row) {
                        return date('Y-m-d H:i:s', strtotime($row->register_date));
                    })
                    ->addColumn('login_date', function ($row) {
                        return date('Y-m-d H:i:s', strtotime($row->login_date));
                    })
                    ->addColumn('action', function ($row) {
                        $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                        <span class="svg-icon svg-icon-12 m-0">
                                                                <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                                                    <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                                                                </svg>
                                                            </span></a>';
                        $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-130px py-4 table-dropdown" data-kt-menu="true">';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-user-btn" data-id="' . $row->primary_client_id . '">Edit User</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-password-btn" data-id="' . $row->primary_client_id . '">Edit Password</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 copy_rates_li" id="copyRates" data-id="' . $row->primary_client_id . '" data-type="copy_rates">Copy rates from user</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="' . route('admin.users.change_api_key', ['id' => $row->primary_client_id]) . '" class="menu-link px-3">Change API Key</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="' . route('admin.users.user_client_logs', ['id' => $row->primary_client_id]) . '" class="menu-link px-3">View Client Logs</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $status = 'active';
                        $statusText = 'Deactive';
                        if ($row->client_type == 1) {
                            $status = 'deactive';
                            $statusText = 'Active';
                        }
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 toggleUserStatus" data-id="' . $row->primary_client_id . '" data-status="' . $status . '">' . $statusText . ' Account</a>';
                        $btn .= '</div>';
                        $btn .= '<div class="menu-item">';
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 delUserDis" data-id="' . $row->client_id . '">Delete Discounts</a>';
                        $btn .= '</div>';
                        $btn .= '</div>';
                        // $btn = '<button class="btn edit-user-btn" data-id="'.$row->primary_client_id.'">c</button>';
                        return $btn;
                    })
                    ->rawColumns(['action', 'name', 'status', 'balance', 'debit_limit', 'custom_rates', 'selectUser', 'social_plaform'])
                    ->make(true);
            }
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function user_detail($id = '')
    {
        if (!Clients::where(['client_id' => $id, 'website_id' => WEBSITE_ID])->count()) {
            return redirect()->route('admin.users');
        }

        $allServices = Services::rightJoin('categories', 'categories.category_id', '=', 'services.category_id')
            ->where('services.website_id', '=', WEBSITE_ID)
            ->orderBy('categories.category_line')
            ->orderBy('services.service_line')
            ->get();

        $allServicesList = [];
        foreach ($allServices as $allService) {
            $alreadyAdded = ClientPrice::where(['service_id' => $allService->service_id, 'client_id' => $id])->count();
            $allService->already_added = $alreadyAdded ? '1' : '0';
            $allServicesList[] = $allService;
        }

        $allServiceList = collect($allServicesList)->groupBy('category_name');

        $clientDetail = Clients::where(['client_id' => $id, 'website_id' => WEBSITE_ID])->first();

        // $clientAccess = json_decode($clientDetail->access, true);

        // $services = ClientPrice::leftJoin('services', 'services.service_id', '=', 'clients_price.service_id')
        //     ->leftJoin('service_api', 'service_api.id', '=', 'services.service_api')
        //     ->rightJoin('categories', 'categories.category_id', '=', 'services.category_id')
        //     ->where(['clients_price.client_id' => $id, 'clients_price.website_id' => WEBSITE_ID])
        //     ->select('*', 'clients_price.service_price as client_price')
        //     ->get();

        // $servicesList = collect($services)->groupBy('category_name');

        $currency = current_currency();

        return view('admin.users.view', compact('allServiceList', 'clientDetail', 'currency'));
    }

    public function custom_rates_ajax(Request $request)
    {
        if ($request->ajax()) {
            $id = $request->id;
            $client_detail = User::where('client_id', $id)->first();

            $currency = current_currency();
            $currency_symbol = $currency->currency_symbol;
            $currency_value = $currency->currency_value;

            $data = ClientPrice::select(CLIENT_PRICE_TABLE . '.*', CLIENT_PRICE_TABLE . '.service_price as client_price', 'service_table.category_id', 'service_table.service_name', 'service_table.service_price', 'service_table.api_detail', 'service_table.website_service_id', 'category_table.category_name')
                ->where(CLIENT_PRICE_TABLE . '.client_id', $client_detail->client_id)
                ->where(CLIENT_PRICE_TABLE . '.website_id', WEBSITE_ID)
                ->leftJoin(SERVICES_TABLE . ' as service_table', 'service_table.service_id', '=', CLIENT_PRICE_TABLE . '.service_id')
                ->leftJoin(SERVICE_API_TABLE . ' as service_api_table', 'service_api_table.id', '=', 'service_table.service_api')
                ->leftJoin(CATEGORY_TABLE . ' as category_table', 'category_table.category_id', '=', 'service_table.category_id')
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($row) {
                    return '<input type="checkbox" class="selectRates input__check border-1" id="category-' . $row->category_id . '" data-id="' . $row->category_id . '" value="" style="margin:0px 1.25rem"><label class="fw-bold text-dark" for="category-' . $row->category_id . '">' . $row->category_name . '</label>';
                })
                ->addColumn('service_name', function ($row) {
                    return '<input type="checkbox" class="selectRate input__check selectPrices-' . $row->service_id . ' selectBulkEdit-' . $row->service_id . ' border-1" id="category-' . $row->service_id . '" data-id="' . $row->id . '" name="rates[' . $row->id . ']" value="1" style="margin:0px 1.25rem"><span class="me-2 item-id">' . $row->service_id . '</span><span class="item__rates-name">' . $row->service_name . '</span>';
                })
                ->addColumn('service_price', function ($row) use ($currency) {
                    // $service_price = $currency->currency_value * $row->service_price;
                    return round(($row->service_price), 4);
                })
                ->addColumn('rate', function ($row) use ($currency) {
                    $api_detail = $row->api_detail;
                    if ($api_detail != '') {
                        $api_detail = json_decode($api_detail, true);
                    }
                    if (!empty($api_detail)) {
                        // $rate = $currency->currency_value * $api_detail["rate"];
                        $rate = $api_detail["rate"];
                        return round(($rate), 4);
                    }
                    return '0';
                })
                ->addColumn('profit', function ($row) use ($currency) {
                    $api_detail = $row->api_detail;
                    if ($api_detail != '') {
                        $api_detail = json_decode($api_detail, true);
                    }
                    if (!empty($api_detail)) {
                        $profit = $row->client_price - $api_detail["rate"];
                        // $cp = $currency->currency_value * $profit;
                        return round(($profit), 4);
                    }
                    return '0';
                })
                ->addColumn('profit_original', function ($row) use ($currency) {
                    $api_detail = $row->api_detail;
                    if ($api_detail != '') {
                        $api_detail = json_decode($api_detail, true);
                    }
                    if (!empty($api_detail)) {
                        $profit_original = $row->service_price - $api_detail["rate"];
                        // $pg = $currency->currency_value * $profit_original;
                        return round(($profit_original), 4);
                    }
                    return '0';
                })
                ->addColumn('action', function ($row) use ($currency) {
                    $rate = 0;
                    $cp = 0;
                    $api_detail = $row->api_detail;
                    if ($api_detail != '') {
                        $api_detail = json_decode($api_detail, true);
                    }
                    if (!empty($api_detail)) {
                        // $rate = $currency->currency_value * $api_detail["rate"];
                        $rate = $api_detail["rate"];
                        $profit = $row->client_price - $api_detail["rate"];
                        // $cp = $currency->currency_value * $profit;
                    }
					$row->client_price = $row->client_price;
					// if($currency->currency_get == "INR"){
					// 	$row->client_price = $row->client_price * $currency->currency_value;
					// }
					// if($currency->currency_get == "EUR"){
					// 	$row->client_price = $row->client_price * $currency->currency_value;
					// }
                    return '<div class="user-rates__custom-prices me-2">
                    <div id="current_price_' . $row->service_id . '">
                        ' . round($row->client_price,4) . '
                    </div>
                    <input id="current_price_input' . $row->service_id . '" type="hidden" name="price[' . $row->service_id . ']" value="' . round($row->client_price,4) . '" />
                    <input type="hidden" id="percent_' . $row->service_id . '" name="percent[' . $row->service_id . ']" value="' . $row->price_percent . '" />
                    <div class="mb-0 edit-rate form-group">
                        <div class="input-group mb-5">
                            <input id="client_price_' . $row->service_id . '"
                                data-id="' . $row->service_id . '" data-serviceprice="' . $row->service_price . '"
                                data-apiprice="' . $rate . '" data-profit="' . $profit . '"
                                data-price="' . $row->client_price . '" data-percent="' . $row->price_percent . '"
                                type="text" aria-describedby="basic-addon2"
                                class="form-control current_price_input" autocomplete="off"
                                value="' . ($row->client_price_type == "percent" ? $row->price_percent : round($row->client_price,4)) . '">
                            <div class="input-group-append w-125px">
                                <input id="price_type_' . $row->service_id . '" type="hidden" name="price_type[' . $row->service_id . ']" value="' . $row->client_price_type . '">
                                <select id="type_toggle_' . $row->service_id . '" class="form-control form-select border-left-0 set_price_type" style="border-radius:1px 0;">
                                    <option data-id="' . $row->service_id . '" data-name="%" data-type="percent" value="percent" ' . ($row->client_price_type == "percent" ? 'selected' : '') . '>% (percent)</option>
                                    <option data-id="' . $row->service_id . '" data-name="$" data-type="fixed" value="fixed" ' . ($row->client_price_type == "fixed" ? 'selected' : '') . '>'.$currency->currency_symbol.' ('.$currency->currency_get.')</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>';
                })
                ->rawColumns(['category_name', 'service_name', 'action'])
                ->make(true);
        }

        $payment_methods = PaymentMethod::select(PAYMENT_METHOD_TABLE . '.*', 'payment_method_detail.method_min')
            ->where(['payment_method_detail.method_type' => 2, 'payment_method_detail.website_id' => WEBSITE_ID])
            ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
            ->get();
        return view('admin.users.index', compact('payment_methods'));
    }

    public function create_user(Request $request)
    {
        $postdata = $request->post();
        // dd($postdata);
        $validator = Validator::make($postdata, [
            'name' => 'required',
            'methods' => 'required',
            // 'balance_type' => 'required',
            // 'tel_type' => 'required',
            'telephone' => 'required',
            // 'email_type' => 'required',
            'password' => 'required|min:6',
            'username' => 'required|unique:' . CLIENT_TABLE . ',username',
            'email' => 'required|email|unique:' . CLIENT_TABLE . ',email',
        ]);
        if ($validator->fails()) {
            $res = [];
            $res['status'] = 0;
            $res['errors'] = $validator->messages();
            return response()->json($res, 200);
        }
        $last_user = User::orderBy('client_id', 'DESC')->first();
        $now_client_id = $last_user->client_id + 1;

        $user = new User();
        $user->client_id = $now_client_id;
        $user->website_id = WEBSITE_ID;
        $user->name = $postdata['name'];
        $user->username = $postdata['username'];
        $user->email = $postdata['email'];
        $user->password = Hash::make($postdata['password']);
        $user->telephone = $postdata['telephone'];
        // $user->balance_type = $postdata['balance_type'];
        // $user->tel_type = $postdata['tel_type'];
        // $user->email_type = $postdata['email_type'];
        $user->payments_access = json_encode($postdata['methods']);
        $user->apikey = CreateApiKey(["email" => $postdata['email'], "username" => $postdata["username"]]);
        $user->affiliate_id = CreateAffiliateId($postdata);
        $user->register_date = date('Y-m-d H:i:s');
        $user->save();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
    }

    public function edit_user_modal(Request $request)
    {
        $id = $request->id;
        $htmls = '';

        $payment_methods = PaymentMethod::select(PAYMENT_METHOD_TABLE . '.*', 'payment_method_detail.method_min')
            ->where(['payment_method_detail.method_type' => 2, 'payment_method_detail.website_id' => WEBSITE_ID])
            ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
            ->get();
        $user = User::select('*')->where(['primary_client_id' => $id, 'type' => 'user'])->first();
        if (!empty($user)) {
            $htmls = view('admin.users.edit_user_modal', compact('user', 'payment_methods'))->render();
        }
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function update_user(Request $request)
    {
        try {
            $postdata = $request->post();

            $id = decrypt($postdata['id']);
            $validator = Validator::make($postdata, [
                'name' => 'required',
                'methods' => 'required',
                // 'balance_type' => 'required',
                'email' => 'required|email|unique:' . CLIENT_TABLE . ',email,' . $id . ',primary_client_id',
            ]);
            if ($validator->fails()) {
                $res = [];
                $res['status'] = 0;
                $res['errors'] = $validator->messages();
                return response()->json($res, 200);
            }
            $user = User::where('primary_client_id', $id)->first();
            if (!empty($user)) {
                $user->name = $postdata['name'];
                $user->email = $postdata['email'];
                $user->telephone = $postdata['telephone'];
                // $user->balance_type = $postdata['balance_type'];
                // if ($postdata['balance_type'] == "1") {
                //     $user->debit_limit = $postdata['debit_limit'];
                // }
                $user->payments_access = json_encode($postdata['methods']);
                $user->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function user_detail_ajax(Request $request)
    {
        try {
            $currency = current_currency();
            $currency_symbol = $currency->currency_symbol;
            $currency_value = $currency->currency_value;

            $postdata = $request->post();

            $id = decrypt($postdata['id']);
            $user = User::where('primary_client_id', $id)->first();
            if (!empty($user)) {
                $user->debit_limit = getCurrentCurrencyExchnage($user->debit_limit, $currency_value);
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'user' => $user]);
            } else {
                return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found'), 'user' => $user]);
            }
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function update_debit_limit(Request $request)
    {
        try {
            $postdata = $request->all();
            $id = decrypt($postdata['id']);

            $debit = $_POST["balance_type"];
            $debit_limit = $_POST["debit_limit"];
            $debit_limit = getUSDPrice($debit_limit);
            $user = User::where(['primary_client_id' => $id, "website_id" => WEBSITE_ID])->first();
            if (!empty($user)) {
                $user->balance_type = $debit;
                $user->debit_limit = $debit_limit;
                $user->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function export_users(Request $request)
    {
        $postdata = $request->post();

        $validator = Validator::make($postdata, [
            'export_type' => 'required',
            'export_columns' => 'required',
        ]);
        if ($validator->fails()) {
            $res = [];
            $res['status'] = 0;
            $res['errors'] = $validator->messages();
            return response()->json($res, 200);
        }

        $export_columns = $postdata['export_columns'];
        $select = [];
        if (in_array('ID', $export_columns)) {
            $select[] = 'client_id';
        }
        if (in_array('EMAIL', $export_columns)) {
            $select[] = 'email';
        }
        if (in_array('NAME_SURNAME', $export_columns)) {
            $select[] = 'name';
        }
        if (in_array('USERNAME', $export_columns)) {
            $select[] = 'username';
        }
        if (in_array('PHONE', $export_columns)) {
            $select[] = 'telephone';
        }
        if (in_array('BALANCE', $export_columns)) {
            $select[] = 'balance';
        }
        if (in_array('SPENT', $export_columns)) {
            $select[] = 'spent';
        }
        if (in_array('REGISTER_DATE', $export_columns)) {
            $select[] = 'register_date';
        }
        if (in_array('LAST_LOGIN_DATE', $export_columns)) {
            $select[] = 'login_date';
        }

        $whereArr = ['type' => 'user', 'website_id' => WEBSITE_ID];
        if ($postdata['balance_type'] != '') {
            $whereArr['client_type'] = $postdata['balance_type'];
        }
        if ($postdata['email_type'] != '') {
            $whereArr['email_type'] = $postdata['email_type'];
        }
        $data = User::select($select)->where($whereArr)->orderBy('primary_client_id', 'DESC')->get();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.export_success'), 'data' => ['users' => $data]]);
    }

    public function send_broadcast_message(Request $request)
    {
        $postdata = $request->post();

        $validator = Validator::make($postdata, [
            'broadcast_users' => 'required',
            'broadcast_message' => 'required',
        ]);
        if ($validator->fails()) {
            $res = [];
            $res['status'] = 0;
            $res['errors'] = $validator->messages();
            return response()->json($res, 200);
        }
        $broadcast_users = $postdata['broadcast_users'];
        $broadcast_message = $postdata['broadcast_message'];

        $whereArr = ['type' => 'user', 'website_id' => WEBSITE_ID];
        if ($broadcast_users != 'ALL_USERS') {
            $whereArr['client_id'] = $broadcast_users;
        }
        User::where($whereArr)->update(['broadcast_msg' => $broadcast_message]);
        return response()->json(['status' => '1', 'message' => Lang::get('lang.broadcast_message_success')]);
    }

    public function edit_user_password(Request $request)
    {
        $postdata = $request->post();

        $validator = Validator::make($postdata, [
            'password' => 'required',
            'id' => 'required',
        ]);
        if ($validator->fails()) {
            $res = [];
            $res['status'] = 0;
            $res['errors'] = $validator->messages();
            return response()->json($res, 200);
        }
        $id = $postdata['id'];
        $password = $postdata['password'];

        $user = User::where(['primary_client_id' => $id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($user)) {
            $user->password = Hash::make($password);
            $user->save();
            return response()->json(['status' => '1', 'message' => Lang::get('auth.password_changed')]);
        } else {
            return response()->json(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        }
    }

    public function change_api_key($id)
    {
        $client_detail = User::where(['primary_client_id' => $id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($client_detail)) {
            $apikey = CreateApiKey(["email" => $client_detail->email, "username" => $client_detail->username, "website_id" => WEBSITE_ID]);
            $client_detail->apikey = $apikey;
            $client_detail->save();

            return redirect()->route('admin.users')->with(['status' => '1', 'message' => Lang::get('lang.api_key_changed')]);
        } else {
            return redirect()->back()->with(['status' => '0', 'message' => Lang::get('auth.user_not_found')]);
        }
    }

    public function user_client_logs($id, Request $request)
    {
        // echo '<pre>'; print_r($request->all()); die;
        $client_detail = User::where(['primary_client_id' => $id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($client_detail)) {
            if ($request->ajax()) {
                $data = ClientReport::select()->where(['client_id' => $client_detail->client_id, 'website_id' => WEBSITE_ID])->get();
                return DataTables::of($data)
                    ->addIndexColumn()
                    ->rawColumns([])
                    ->make(true);
            }
            return view('admin.users.client_logs', compact('client_detail'));
        }
        abort(500);
    }

    public function change_user_status(Request $request)
    {
        $postdata = $request->all();
        $id = $postdata['id'];
        $status = $postdata['status'];

        $msg = 'Enabled Successfully';
        $client_type = 2;
        if ($status == 'active') {
            $client_type = 1;
            $msg = 'Disabled Successfully';
        }
        User::where(['primary_client_id' => $id, 'website_id' => WEBSITE_ID])->update(['client_type' => $client_type]);
        return response()->json(['status' => '1', 'message' => $msg]);
    }

    public function delete_user_discounts(Request $request)
    {
        $postdata = $request->post();
        $client_id = $postdata['id'];

        ClientPrice::where(['client_id' => $client_id, 'website_id' => WEBSITE_ID])->delete();
        return response()->json(['status' => '1', 'message' => 'Deleted discounts']);
    }

    public function getInstaFeed(Request $request)
    {
        $url = $request->order_url;
        $cat = $request->cate;
        $curl = curl_init();

        curl_setopt_array($curl, array(
            CURLOPT_URL => 'https://everve.net/ajax_social_details.php?cmd=get_social_details&order_url=' . $url . '&category_id=' . $cat . '&source=add_order',
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_ENCODING => '',
            CURLOPT_MAXREDIRS => 10,
            CURLOPT_TIMEOUT => 0,
            CURLOPT_FOLLOWLOCATION => true,
            CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
            CURLOPT_CUSTOMREQUEST => 'POST',
            CURLOPT_HTTPHEADER => array(
                'Cookie: PHPSESSID=311b4a3ea90ec6725dd9373ef6266d3a'
            ),
        ));

        $response = curl_exec($curl);

        curl_close($curl);
        return $response;
    }

    public function update_users_multi_action(Request $request)
    {
        $userIds = $request->input('user_ids');
        $status = $request->input('status');

        // Check if the status is valid
        if (in_array($status, ['suspend', 'activate'])) {
            // Set the client type based on the status
            $clientType = ($status === "suspend") ? 1 : 2;

            // Update the client status
            $updated = Clients::whereIn('primary_client_id', $userIds)
                            ->where('website_id', WEBSITE_ID)
                            ->update(['client_type' => $clientType]);

            // Return the response based on the update result
            if ($updated) {
                return response()->json(['status' => 1, 'message' => 'Client status updated successfully.'], 200);
            } else {
                return response()->json(['status' => 0, 'message' => 'Something went wrong while updating client status.'], 500);
            }
            
        } elseif ($status === "delete_rates") {
            // for all users
            $get_all_client = Clients::whereIn('primary_client_id', $userIds)
                            ->where('website_id', WEBSITE_ID)
                            ->get();
            if ($get_all_client) {
                foreach($get_all_client as $client){
                    $custome_rate_count = ClientPrice::where('client_id', $client->client_id)->where('website_id', WEBSITE_ID)->count();
                    if($custome_rate_count > 0){
                        ClientPrice::where('client_id', $client->client_id)->where('website_id', WEBSITE_ID)->delete();
                    }
                }
                return response()->json(['status' => 1, 'message' => 'Client rates deleted successfully.'], 200);
            } else {
                return response()->json(['status' => 0, 'message' => 'Something went wrong while deleting client rates.'], 404);
            }

            // for only one user
            // Fetch the first client (assuming there is at least one result)
            // $client = Clients::whereIn('primary_client_id', $userIds)
            //                 ->where('website_id', WEBSITE_ID)
            //                 ->first();

            // if ($client) {
            //     // Delete the associated client price records
            //     $custome_rate_count = ClientPrice::where('client_id', $client->client_id)->where('website_id', WEBSITE_ID)->count();
            //     if($custome_rate_count > 0){
            //         $deleted = ClientPrice::where('client_id', $client->client_id)
            //                             ->where('website_id', WEBSITE_ID)
            //                             ->delete();
            //         if ($deleted) {
            //             return response()->json(['status' => 1, 'message' => 'Client rates deleted successfully.'], 200);
            //         } else {
            //             return response()->json(['status' => 0, 'message' => 'Something went wrong while deleting client rates.'], 500);
            //         }
            //     }else{
            //         return response()->json(['status' => 0, 'message' => 'No data Here'], 500);
            //     }

            // } else {
            //     return response()->json(['status' => 0, 'message' => 'Client not found.'], 404);
            // }
        } else {
            // Invalid status
            return response()->json(['status' => 0, 'message' => 'Invalid status provided.'], 400);
        }

        // foreach ($userIds as $id) {
        // }
        
        // if ($status === "suspend") {
        //     $updated = Clients::whereIn('primary_client_id', $userIds)->where('website_id', WEBSITE_ID)->update(['client_type' => 1]);
        //     if ($updated) {
        //         return response()->json(['status' => 1,'message' => 'Client status Suspended updated successfully.'], 200);
        //     } else {
        //         return response()->json(['status' => 0,'message' => 'Something want wrong'], 500);
        //     }
        // } elseif ($status === "activate") {
        //     $updated = Clients::whereIn('primary_client_id', $userIds)->where('website_id', WEBSITE_ID)->update(['client_type' => 2]);
        //     if ($updated) {
        //         return response()->json(['status' => 1,'message' => 'Client status Activate updated successfully.'], 200);
        //     } else {
        //         return response()->json(['status' => 0,'message' => 'Something want wrong'], 500);
        //     }
        // } elseif ($status === "delete_rates") {
        //     $client = Clients::whereIn('primary_client_id', $userIds)->where('website_id', WEBSITE_ID)->first();
        //     $deleted = ClientPrice::where('client_id', $client->client_id)->where('website_id', WEBSITE_ID)->delete();
        //     if ($deleted) {
        //         return response()->json(['status' => 1,'message' => 'Client Deleted successfully.'], 200);
        //     } else {
        //         return response()->json(['status' => 0,'message' => 'Something want wrong'], 500);
        //     }
        // }
        // return response()->json(['message' => 'Request processed successfully']);
    }

    public function add_users_custom_rates(Request $request)
    {
        if ($request->has('new_custom')) {
            foreach ($request->input('new_custom') as $serviceId => $price) {
                ClientPrice::insert([
                    'website_id' => WEBSITE_ID,
                    'client_id' => $request->client_id,
                    'service_id' => $serviceId,
                    'service_price' => $price,
                ]);
            }
            return response()->json(['success' => 'true', 'message' => 'Data added successfully!']);
        }
        return response()->json(['success' => 'false', 'message' => 'No new custom data provided.']);
    }


    public function delete_users_custom_rates(Request $request)
    {
        if ($request->has('rate_ids')) {
            foreach ($request->input('rate_ids') as $rate_id) {
                ClientPrice::where('id', $rate_id)
                    ->where('client_id', $request->input('client_id'))
                    ->where('website_id', WEBSITE_ID)
                    ->delete();
            }
            return response()->json(['success' => 'true', 'message' => 'Data deleted successfully!']);
        }
        return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
    }

    public function update_users_custom_rates(Request $request)
    {
        if ($request->has('client_id')) {
            foreach ($request->prices as $id => $price) {
                $price_type = $request['priceTypes'][$id];
                $percent = $request['percents'][$id];

                if ($price === null) {
                    ClientPrice::where('client_id', $request->client_id)
                        ->where('service_id', $id)
                        ->where('website_id', WEBSITE_ID)
                        ->delete();
                } else {
                    $existingRecord = ClientPrice::where('client_id', $request->client_id)
                        ->where('service_id', $id)
                        ->where('website_id', WEBSITE_ID)
                        ->first();

                    if ($existingRecord) {
						$currency = current_currency();
						$price = $price;
						// if($currency->currency_get == "INR"){
						// 	$price = $price / $currency->currency_value;
						// }
						// if($currency->currency_get == "EUR"){
						// 	$price = $price / $currency->currency_value;
						// }

                        $existingRecord->update([
                            'service_price' => str_replace(',', '', round($price,4)),
                            'client_price_type' => $price_type,
                            'price_percent' => str_replace(',', '', $percent),
                        ]);
                    } else {

						$currency = current_currency();
						$price = $price;
						// if($currency->currency_get == "INR"){
						// 	$price = $price / $currency->currency_value;
						// }
						// if($currency->currency_get == "EUR"){
						// 	$price = $price / $currency->currency_value;
						// }

                        ClientPrice::create([
                            'client_id' => $request->client_id,
                            'service_id' => $id,
                            'website_id' => WEBSITE_ID,
                            'service_price' => str_replace(',', '', round($price,4)),
                            'client_price_type' => $price_type,
                            'price_percent' => str_replace(',', '', $percent),
                        ]);
                    }
                }
            }

            return response()->json(['success' => 'true', 'message' => 'Data updated successfully!']);
        }
        return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
    }

    public function show_copy_rates_form(Request $request)
    {
        $id = $request->input('selectedUserId');

        $user_details = Clients::where('website_id', WEBSITE_ID)
            ->where('primary_client_id', $id)
            ->first();

        $users = Clients::where('website_id', WEBSITE_ID)
            ->where('primary_client_id', '!=', $id)
            ->get();

        $return = view('admin.users.copy_rates_modal', [
            'user_details' => $user_details,
            'users' => $users,
        ])->render();

        return response()->json(['content' => $return, 'title' => 'Copy Rates']);
    }

    public function copy_rates(Request $request)
    {
        $from = $request->input('from');
        $to = $request->input('to');

        $userDetails = Clients
            ::where('website_id', WEBSITE_ID)
            ->where('client_id', $from)
            ->first();

        if (empty($userDetails)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $userDetailsTo = Clients
            ::where('website_id', WEBSITE_ID)
            ->where('client_id', $to)
            ->first();

        if (empty($userDetailsTo)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $services = ClientPrice::select('clients_price.*', 'clients_price.service_price as client_price', 'services.service_id', 'services.category_id', 'categories.category_id')
            ->leftJoin('services', 'services.service_id', '=', 'clients_price.service_id')
            ->rightJoin('categories', 'categories.category_id', '=', 'services.category_id')
            ->where('clients_price.client_id', $from)
            ->where('clients_price.website_id', WEBSITE_ID)
            ->get();

        if ($services->isEmpty()) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $totalCopied = 0;
        foreach ($services as $service) {
            $insert = ClientPrice::insert([
                'client_id' => $to,
                'service_price' => $service->client_price,
                'service_id' => $service->service_id,
                'client_price_type' => $service->client_price_type,
                'price_percent' => $service->price_percent,
                'website_id' => WEBSITE_ID,
            ]);

            if ($insert) {
                $totalCopied++;
            }
        }

        if ($totalCopied > 0) {
            return response()->json(['success' => 'true', 'message' => 'Rates Copied Successfully!']);
        } else {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }
}
