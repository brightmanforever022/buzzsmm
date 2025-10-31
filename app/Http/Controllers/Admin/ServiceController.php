<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\ClientPrice;
use App\Models\Clients;
use App\Models\Currency;
use App\Models\Order;
use App\Models\ServiceApi;
use App\Models\Services;
use App\Models\ServiceUpdates;
use App\Models\Setting;
use App\Models\{SocialIcons, PanelOrder};
use App\Services\EmailService;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Session;
use Yajra\DataTables\DataTables;

class ServiceController extends Controller
{
    private EmailService $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    //
    public function index(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);
        $search = $request->search;

        if(isset($access->services) && $access->services == 1){
            if ($request->ajax()) {
            $currency = current_currency();

            $data = DB::table('categories')
                ->leftJoin(SERVICES_TABLE . ' as services', 'services.category_id', '=', 'categories.category_id')
                ->leftJoin(SERVICE_API_TABLE . ' as service_api_table', 'service_api_table.id', '=', 'services.service_api')
                ->where('categories.website_id', WEBSITE_ID) // if needed
                // ->where('services.service_id', '686')
                ->orderBy('categories.category_line', 'ASC')
                ->orderBy('services.service_line', 'ASC')
                ->select(
                    'categories.*',
                    'categories.category_id as category_primary_id',
                    'services.*',
                    'service_api_table.*'
                );
                
            $data = $data->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $servicePackageId = Services::servicePackageType($search);
                    if (preg_match('/^\d+(,\d+)*$/', $search)) {
                        $serviceIds = explode(',', $search);
                        $q->orWhereIn('services.service_id', $serviceIds);
                    } else {
                        $q->where('services.service_name', 'LIKE', "%$search%")
                          ->orWhere('services.service_id', 'LIKE', "%$search%")
                          ->orWhere('service_api_table.api_name', 'LIKE', "%$search%")
                          ->orWhere('service_api_table.currency', 'LIKE', "%$search%");
            
                        if (!empty($servicePackageId)) {
                            $q->orWhere('services.service_package', $servicePackageId);
                        }
                    }
                });
            });

            $data = $data->orderBy('categories.category_line', 'ASC')
                ->orderBy(SERVICES_TABLE . '.service_line', "ASC")
                ->get();

            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('category_name', function ($row) {
                    $type = $row->category_type == 1 ? 'Enable Category' : 'Disable Category';
                    $category_type = $row->category_type == 2 ? 'category_enabled' : 'category_disabled';
                    $iconUrl = $row->category_icon == -1 ? $row->custom_icon_link : 'https://everve.net/assets-v2/img/' . SocialIcons::where('icon_id', $row->category_icon)->pluck('icon_code')->first() . '.svg';
                    $options = '<div class="dropdown">
                        <button class="btn btn-default border dropdown-toggle px-2 py-0 font_size_sm" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                            Options
                        </button>
                        <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton1">
                            <li>
                                <a class="dropdown-item text-capitalize editCategoryAction" data-id=' . $row->category_primary_id . ' href="javascript:void(0)">
                                    Edit Category
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-capitalize editCategoryStatus" data-id=' . $row->category_primary_id . ' href="javascript:void(0)">
                                    ' . $type . '
                                </a>
                            </li>
                            <li>
                                <a class="dropdown-item text-capitalize deleteCategoryAction" data-id=' . $row->category_primary_id . ' href="javascript:void(0)">
                                    Delete Category
                                </a>
                            </li>
                            <li class="dropdown-submenu">
                                <a class="dropdown-item text-capitalize dropdown-toggle" href="#">
                                    Sort By
                                </a>
                                <ul class="dropdown-menu category_dropdown_list">
                                    <li>
                                        <a class="dropdown-item groupedCategorySort" data-sort="rate-high" data-groupname="' . $row->category_name . '" href="javascript:void(0)">
                                            Rate (High To Low)
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item groupedCategorySort" data-sort="rate-low" data-groupname="' . $row->category_name . '" href="javascript:void(0)">
                                            Rate (Low To High)
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item groupedCategorySort" data-sort="id-high" data-groupname="' . $row->category_name . '" href="javascript:void(0)">
                                            Id (High To Low)
                                        </a>
                                    </li>
                                    <li>
                                        <a class="dropdown-item groupedCategorySort" data-sort="id-low" data-groupname="' . $row->category_name . '" href="javascript:void(0)">
                                            Id (Low To High)
                                        </a>
                                    </li>
                                </ul>
                            </li>
                        </ul>
                    </div>';
                    return '
                    <div class="d-flex justify-content-between isCategory '.$category_type.'" data-category="'.$row->category_primary_id.'">
                        <div class="d-flex justify-content-between align-items-center dragCategory" style="margin:0px 4px" data-serviceline="' . $row->category_line . '" data-catid="' . $row->category_primary_id . '">
                            <div class="category_head mt-1"><span class="handle pe-2" data-serviceline="1" data-catid="1" data-serviceid="1"><i class="fas fa-grip-vertical" style="font-size:12px;color:#000000"></i></span></div>
                            <div class="h2' . ($row->category_type == 1 ? "text-gray-900" : "text-dark") . ' groupText" data-group="' . $row->category_name . '" data-cat-id="'.$row->category_primary_id.'">
                                <img src="' . $iconUrl . '" alt="" class="pe-2" />
                                ' . $row->category_name . '
                            </div>
                            <div class="ps-5">' . $options . '</div>
                            
                        </div>
                        <div class="toggleServicce border-primary border-0 border-bottom-1 text-dark" style="margin:0px 4px">
                            Hide Service<i class="fa fa-caret-up ps-3" aria-hidden="true"></i>
                        </div>
                    </div>';
                })
                ->addColumn('selectService', function ($row) {
                    return '<div class="dragService" data-service-id="'.$row->service_id.'"><span class="handle pe-2" data-serviceline="' . $row->service_line . '" data-catid=' . $row->category_id . ' data-serviceid=' . $row->service_id . ' ><i class="fas fa-grip-vertical" style="font-size:12px;color:#000000"></i></span><input type="checkbox" class="selectService border-1" value="1" data-id=' . $row->service_id . ' data-group="' . $row->category_name . '" style="margin:0px 4px"></div>';
                })
                // ->addColumn('charges', function ($row) use ($currency) {
                //     $service_totalcharges = isset($row->service_totalcharges) ? $row->service_totalcharges : 0;
                //     return ($service_totalcharges * $currency->currency_value);
                // })
                ->addColumn('service_name', function ($row) {
                    $htmls = '';
                    $bar = '';
                    if (mb_convert_encoding($row->service_secret, "UTF-8", "UTF-8") == 1) {
                        $bar = '<small data-toggle="tooltip" data-placement="top" class="mr-4" title="" data-original-title="Secret service"><i class="fa fa-lock"></i></small> ';
                    }
                    $totalServiceOrderCount = Order::where('website_id', WEBSITE_ID)->where('service_id', $row->service_id)->count();
                    $htmls .= mb_convert_encoding('<div class="d-flex"><a href="javascript:void(0);" class="edit-service-name text-gray-900 service-name-block" data-id="' . $row->service_id . '">' . $row->service_name . '<span class="order_count">'.$totalServiceOrderCount.'</span></a></div>', "UTF-8", "UTF-8");
                    // $htmls .= '<div class="text-gray-500 d-flex">'.$bar.'<p>' . $totalServiceOrderCount . '</p></div>';
                    return $htmls;
                })
                ->addColumn('service_package', function ($row) {
                    $htmls_name = Services::servicePackageType($row->service_package);
                    $htmls = '';
                    $refillClass = 'grey';
                    $style = '';
                    $refillText = 'Enable';
                    if ($row->service_refill) {
                        $refillClass = '';
                        $style = 'style="color: var(--bs-btn-color);"'; 
                        $refillText = 'Disable';
                    }
                    $htmls .= '<a href="javascript:void(0);" data-id="' . $row->service_id . '" class="settings__active-icons-circle dbclickenable ' . $refillClass . ' change-refill-status-btn" '.$style.'><span data-toggle="tooltip" title="Click to ' . $refillText . ' Refill" class="fas fa-sync-alt animate__animated animate__bounceIn"></span></a>';

                    $dripfeedClass = 'grey';
                    $style = '';
                    $dripfeedText = 'Enable';
                    if ($row->service_dripfeed == 2) {
                        $dripfeedClass = '';
                        $style = 'style="color: var(--bs-btn-color);"'; 
                        $dripfeedText = 'Disable';
                    }
                    $htmls .= '<a href="javascript:void(0);" data-id="' . $row->service_id . '" class="settings__active-icons-circle ' . $dripfeedClass . ' dbclickenable change-dripfeed-status-btn" '.$style.'><span data-toggle="tooltip" title="Click to ' . $dripfeedText . ' Drip-feed" class="fas fa-tint animate__animated animate__bounceIn"></span></a>';


                    $cancelClass = 'grey';
                    $style = '';
                    $cancelText = 'Enable';
                    if ($row->service_cancel == 1) {
                        $cancelClass = '';
                        $style = 'style="color: var(--bs-btn-color);"'; 
                        $cancelText = 'Disable';
                    }
                    $htmls .= '<a href="javascript:void(0);" data-id="' . $row->service_id . '" class="settings__active-icons-circle ' . $cancelClass . ' dbclickenable change-cancel-status-btn" '.$style.'><span data-toggle="tooltip" title="Click to ' . $cancelText . ' Cancel" class="fas fa-ban animate__animated animate__bounceIn"></span></a>';
                    return '<div class="services_icon">'.$htmls_name.'<div class="icons">'.$htmls.'</div></div>';
                })
                ->addColumn('service_price', function ($row) use ($currency) {
                    $api_detail = json_decode($row->api_detail, true);
                    if (empty($api_detail)) {
                        $api_detail['rate'] = 0;
                        $api_detail['currency'] = null;
                    }
                    $api_price  = isset($api_detail['rate']) ? $api_detail['rate'] : null;
                    $htmls = '';
                    $textColor = '';
                    if ($row->service_api != 0 && $row->service_price > $api_price) {
                        $textColor = "text-success";
                    } elseif ($row->service_api != 0 && $row->service_price < $api_price) {
                        $textColor = "text-danger";
                    }

                    $service_price_ = $row->currency != $currency->currency_get ? getCurrentCurrencyExchnage($row->service_price, $currency->currency_value) : $row->service_price;

                    $api_detail = json_decode($row->api_detail, true);
                    $sync_rate_with_provider = '';
                    if(isset($api_detail["sync_rate"]) && $api_detail["sync_rate"] == '1'){
                        $sync_rate_with_provider = '<div class="service-table__td-sync-icon" data-toggle="tooltip" data-placement="top" title="sync rate with provider"></div>';
                    }
                    $htmls .= '<div class="set_position_relative">'.$sync_rate_with_provider.'</div><a href="javascript:void(0);" class="edit-service-price text-gray-900 ' . $textColor . '" data-id="' . $row->service_id . '">'
                    . $service_price_ . '</a></div>';

                    if ($row->service_api != 0) {
                        if($row->currency != $currency->currency_get){
                            $currency_ = isset($currency->currency_value) ? $currency->currency_value : null;
                            
                            $USDPrice = getCurrentCurrencyExchnage(isset($api_detail["rate"]) ? $api_detail["rate"] : null, $currency_); 
                            $rate = round($USDPrice, 4);
                            $oldRate = $rate;
                            // $oldRate = getCurrentCurrencyExchnage($rate, $currency->currency_value);
                        }else{
                            $oldRate = isset($api_detail["rate"]) ? $api_detail["rate"] : null;
                            $oldRate = getCurrentCurrencyExchnage($oldRate, $currency->currency_value);
                        }

                        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                        $service_api = ServiceApi::where('id', $row->service_api)->first();
                        $tooltipText = $oldRate;
                        $diff = '';
                        $tolltip_html = '';
                        if($service_api){
                            $fromCurrency = $service_api->currency;
                            $current_setting = Setting::where('website_id', WEBSITE_ID)->first();
                            $toCurrency = $current_setting->site_currency;

                            if($fromCurrency != $toCurrency){
                                $diff = '≈';
                                $tooltipText = convertCurrency($oldRate, $toCurrency, $fromCurrency, $rates)." - ".$fromCurrency;
                                $tolltip_html = 'data-toggle="tooltip" data-placement="top" title="' . $tooltipText . '"';
                            }
                        }
                        $htmls .= '<div class="service-block__provider-value text-gray-500"><a href="javascript:void(0);" class="edit-service-price text-gray-500" data-id="' . $row->service_id . '" '.$tolltip_html.'> '.$diff ."". $oldRate . '</a></div>';
                    }
                    return $htmls;
                })
                ->addColumn('service_min', function ($row) {
                    $api_detail = json_decode($row->api_detail, true);
                    if (empty($api_detail)) {
                        $api_detail["min"] = 0;
                        $api_detail["max"] = 0;
                    }

                    $textColor = '';
                    $api_min = isset($api_detail["min"]) ? $api_detail["min"] : null;
                    if ($row->service_api != 0 && $row->service_min > $api_min) {
                        $textColor = "text-success";
                    } elseif ($row->service_api != 0 && $row->service_min < $api_min) {
                        $textColor = "text-danger";
                    }

                    $sync_min_with_provider = '';
                    if(isset($api_detail["sync_min"]) && $api_detail["sync_min"] == '1'){
                        $sync_min_with_provider = '<div class="service-table__td-sync-icon" data-toggle="tooltip" data-placement="top" title="sync min with provider"></div>';
                    }

                    $htmls = '<div class="set_position_relative">'.$sync_min_with_provider.'<a href="javascript:void(0);" class="edit-service-min text-gray-900 ' . $textColor . '" data-id="' . $row->service_id . '">' . $row->service_min . '</a></div>';
                    if ($row->service_api != 0) {
                        $htmls .= '<div class="service-block__provider-value text-gray-500"><a href="javascript:void(0);" class="edit-service-min text-gray-500" data-id="' . $row->service_id . '">' . $api_min . '</a></div>';
                    }
                    return $htmls;
                })
                ->addColumn('service_max', function ($row) {
                    $api_max = isset($api_detail["max"]) ? $api_detail["max"] : null;
                    $api_detail = json_decode($row->api_detail, true);
                    if (empty($api_detail)) {
                        $api_detail["min"] = 0;
                        $api_detail["max"] = 0;
                    }

                    $textColor = '';
                    if ($row->service_api != 0 && $row->service_max > $api_max) {
                        $textColor = "text-success";
                    } elseif ($row->service_api != 0 && $row->service_max < $api_max) {
                        $textColor = "text-danger";
                    }

                    $sync_max_with_provider = '';
                    if(isset($api_detail["sync_max"]) && $api_detail["sync_max"] == '1'){
                        $sync_max_with_provider = '<div class="service-table__td-sync-icon" data-toggle="tooltip" data-placement="top" title="sync max with provider"></div>';
                    }

                    $htmls = '<div class="set_position_relative">'.$sync_max_with_provider.'<a href="javascript:void(0);" class="edit-service-max text-gray-900 ' . $textColor . '" data-id="' . $row->service_id . '">' . $row->service_max . '</a></div>';
                    if ($row->service_api != 0) {
                        $htmls .= '<div class="service-block__provider-value text-gray-500"><a href="javascript:void(0);" class="edit-service-max text-gray-500" data-id="' . $row->service_id . '">' . $api_max . '</a></div>';
                    }
                    return $htmls;
                })
                ->addColumn('api_name', function ($row) {
                    $html = '<p>Manual</p><div class="text-gray-500"><p>0</p></div>';
                    if ($row->service_api != 0) {
                        $html = '' . $row->api_name . '<div class="text-gray-500"><p>' . $row->api_service . '</p></div>';
                    }
                    return $html;
                })
                ->addColumn('order_create', function ($row) {
                    return isset($row->order_create) ? date("d.m.Y H:i:s", strtotime($row->order_create)) : null;
                })
                // ->addColumn('service_delivery', function ($row) {
                //     if (!isset($row->service_runs) || is_null($row->service_runs)) {
                //         $row->service_runs = '';
                //     }
                //     return '<a href="#">' . isset($row->service_delivery) ? $row->service_delivery : null . '</a>/' . $row->service_runs;
                // })
                ->addColumn('service_status', function ($row) {
                    $api_detail = json_decode($row->api_detail, true);
                    $sync_status_with_provider = '';
                    if(isset($api_detail["sync_status"]) && $api_detail["sync_status"] == '1'){
                        $sync_status_with_provider = '<div class="service-table__td-sync-icon" data-toggle="tooltip" data-placement="top" title="sync status with provider"></div>';
                    }else{
                        $sync_status_with_provider = '<div class="service-table__td-sync-icon" data-toggle="tooltip" data-placement="top" title="Service is Disabled"></div>';
                    }

                    $html = '';
                    if ($row->service_type == 1) {
                        $html = '<div class="set_position_relative">'.$sync_status_with_provider.'<span>Disabled</span></div>';
                    } else {
                        $html = '<div class="set_position_relative">'.$sync_status_with_provider.'<span>Enabled</span></div>';
                    }
                    return $html;
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                        </svg>
                    </span></a>';

                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-600 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-service-modal-btn" data-id="' . $row->service_id . '">Edit Service</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-service-description-modal-btn" data-id="' . $row->service_id . '">Edit Description</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';

                    $statusText =  "Disable";
                    if ($row->service_type == 1) {
                        $statusText = "Enable";
                    }
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 change-status-service-modal-btn" data-service_type="' . $row->service_type . '" data-id="' . $row->service_id . '">' . $statusText . ' Service</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 delete-custom-rates-modal-btn" data-id="' . $row->service_id . '">Delete Custom Rates</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 delete-service-modal-btn" data-id="' . $row->service_id . '">Delete Service</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 duplicate-service-modal-btn" data-id="' . $row->service_id . '">Duplicate Service</a>';
                    $btn .= '</div>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->rawColumns(['action', 'service_name', 'api_name', 'service_price', 'service_min', 'service_max', 'service_package', 'selectService', 'category_name','service_status'])
                ->make(true);
                //  'charges', 'service_delivery',
        }
        $social_icons = SocialIcons::get();
        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();
        $categoriesRows = Category::where('categories.website_id', '=', WEBSITE_ID)
            ->orderBy('categories.category_line', 'ASC')
            ->get();
        return view('admin.services.index', compact('social_icons', 'providers', 'categoriesRows'));
    }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function create_modal(Request $request)
    {
        $categories = Category::where('website_id', WEBSITE_ID)->orderBy('category_line', 'ASC')->get();
        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();
        $view = view('admin.services.create_service_modal', compact('categories', 'providers'));
        $htmls = $view->render();

        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls]]);
    }
    
    public function store(Request $request)
    {
        try {
            $postdata = $request->all();

            foreach ($postdata as $key => $value) {
                $$key = $value;
            }
            
            $cat = intval(@$postdata["category"]);

            if (!isset($auto_rate_fixed) || empty($auto_rate_fixed)) {
                $auto_rate_fixed = 0;
            }
            if (!isset($auto_rate_percent) || empty($auto_rate_percent)) {
                $auto_rate_percent = 0;
            }
            if (!isset($increased_value) || empty($increased_value)) {
                $increased_value = 0;
            }
            if (!isset($refill)) {
                $refill = 0;
            }
            if (!isset($description)) {
                $description = '';
            }

            if (!$cat) {
                $cat = $category;
            }

            $name = $_POST["name"];

            if ($package == 2 || $package == 4) {
                // $max = $min;
                $max = 1;
                $min = 1;
            }

            $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();
            $row = Services::where(['category_id' => $cat, 'website_id' => WEBSITE_ID])->orderBy('service_line', 'DESC')->first();
            $now_service_id = 1;

            if (!empty($last_service)) {
                $now_service_id = $last_service->website_service_id + 1;
            }

            $row_service_line = 0;
            if (!empty($row_service_line)) {
                $row_service_line = $row->service_line;
            }

            ($mode == 1) ? $provider = 0 : $service = 0;
           
            $overflow = isset($postdata['overflow']) && $postdata['overflow'] != null ? $postdata['overflow'] : 0;
            $downflow = isset($postdata['downflow']) && $postdata['downflow'] != null ? $postdata['downflow'] : 0;
            $service_id = isset($postdata['service']) && $postdata['service'] != null ? $postdata['service'] : 0;
            $sync_rate = isset($postdata['sync_rate']) && $postdata['sync_rate'] != null ? $postdata['sync_rate'] : 0;
            $sync_status = isset($postdata['service_sync_status']) && $postdata['service_sync_status'] == 1 ? 1 : 0;
            $auto_rate_fixed = isset($postdata['auto_rate_fixed']) && $postdata['auto_rate_fixed'] != null ? $postdata['auto_rate_fixed'] : 0;
            $auto_rate_percent = isset($postdata['auto_rate_percent']) && $postdata['auto_rate_percent'] != null ? $postdata['auto_rate_percent'] : 0;
            $service = $service_id;

            // if ($mode == 1) : $provider = 0;
            //     $service = 0;
            // endif;

            $api = ServiceApi::where('id', $provider)->first();
            $detail = null;
            $detail_json = '';
            $services = smmapi_action(array('key' => $api->api_key, 'action' => 'services'), $api->api_url);
            $balance = smmapi_action(array('key' => $api->api_key, 'action' => 'balance'), $api->api_url);
            $servicesCollection = collect($services);
        
            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
            $admin = PanelOrder::where('id', WEBSITE_ID)->first();
            $currency = Currency::where('currency_get', $admin->currency)->first();
            $admin_currency = $currency->currency_get;
            $user_currency = $balance->currency;
            if ($mode == 2 && $api->api_type == 1){

                foreach ($servicesCollection as $apiService) {
                    $service_rate = $apiService->rate;
                    if($admin_currency != $user_currency){
                        $service_rate = convertCurrency($service_rate, $user_currency, $admin_currency, $rates);
                    }

                    if ($service_id == $apiService->service) {
                        $serviceDetail = [
                            "description" => isset($apiService->description) ? $apiService->description : '',
                            "min" => $apiService->min,
                            "max" => $apiService->max,
                            "rate" => $service_rate,
                            "currency" => isset($balance->currency) ? $balance->currency : null,
                            "percent_inc" => $auto_rate_percent,
                            "fixed_inc" => $auto_rate_fixed,
                            "sync_rate" => $sync_rate,
                            "sync_min" => $sync_min,
                            "sync_max" => $sync_max,
                            "sync_status" => $sync_status,
                            "auto_status" => (isset($sync_status) && ($sync_status == '1' || $sync_status == 1)) ? true : false,
                            "auto_rate" => (isset($sync_rate) && ($sync_rate == '1' || $sync_rate == 1)) ? true : false,
                            "auto_min" => (isset($sync_min) && ($sync_min == '1' || $sync_min == 1)) ? true : false,
                            "auto_max" => (isset($sync_max) && ($sync_max == '1' || $sync_max == 1)) ? true : false,
                        ];
                        $detail = $serviceDetail;
                    }
                }
                $detail_json = json_encode($detail);
            }else{
                $detail_json = "";
            }

            if ($refill == "1") {
                $refill_details["refill_type"] = $refill_type;
                $refill_details["refill_minimal_quantity"] = $refill_minimal_quantity;
                $refill_details["refill_days"] = $refill_days;
                if(isset($refill_provider) && isset($refill_service) && $refill_type == "paid_order"){
                    $refill_details["refill_provider"] = isset($refill_provider) ? $refill_provider : null;
                    $refill_details["refill_service"] = isset($refill_service) ? $refill_service : null;
                }else{
                    unset($refill_details["refill_provider"]);
                    unset($refill_details["refill_service"]);
                }
                $refill_details = json_encode($refill_details);
            } else {
                $refill = "0";
                $refill_details = "";
            }
           
            $speed = isset($postdata['service_speed']) ? $postdata['service_speed'] : '1';
            // $secret = isset($postdata['service_secret']) ? $postdata['service_secret'] : '1';
            $secret = '2';

            $cleanedPrice = str_replace(',', '', $price);
            $totalPrice = getUSDPrice(floatval($cleanedPrice) + $increased_value);

            if($admin_currency != $user_currency){
                $totalPrice = convertCurrency($totalPrice, $user_currency, $admin_currency, $rates);
            }

            $inArr = [
                "website_service_id" => $now_service_id,
                "service_secret" => $secret,
                "instagram_second" => $instagram_second,
                "service_dripfeed" => $dripfeed,
                "start_count" => isset($start_count) ? $start_count : 0,
                "instagram_private" => $instagram_private,
                "service_api" => $provider,
                "category_id" => $cat,
                "service_line" => $row_service_line + 1,
                "service_type" => 2,
                "service_package" => $package,
                "service_name" => $name,
                "service_price" => $totalPrice,
                "service_description" => $description,
                "service_min" => $min,
                "service_max" => $max,
                "want_username" => $want_username,
                "service_speed" => $speed,
                "overflow" => $overflow,
                "downflow" => $downflow,
                "admin_note" => $admin_note,
                "website_id" => WEBSITE_ID
            ];
           
            if (isset($service)) {
                $inArr["api_service"] = $service_id;
            }
            if (isset($detail_json)) {
                $inArr["api_detail"] = $detail_json;
            }
            if (isset($refill_details)) {
                $inArr["refill_detail"] = $refill_details;
            }
            if (isset($refill)) {
                // $inArr["service_refill"] = 0;
                $inArr["service_refill"] = $refill;
            }

            $service = Services::create($inArr);

            // after service created send mail to all clients
            $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
            $clientEmails = Clients::where('website_id', WEBSITE_ID)->pluck('email')->toArray();

            if ($generalSettings->alert_newmanuelservice == 2) {
                // send service created email
                $data = [
                    'email_recipients' => $clientEmails,
                    'from_email' => $generalSettings->admin_mail,
                    'from_name' => $generalSettings->site_name,
                    'reply_to_email' => $generalSettings->admin_mail,
                    'reply_to_name' => $generalSettings->site_name,
                    'subject' => 'New Service is created',
                    'email_template' => 'serviceUpsert',
                    'content' => "Hello new service '.$name.' is created by admin",
                ];
                $smtpConfig = [
                    "host"  => $generalSettings->smtp_server,
                    "port"  => $generalSettings->smtp_port,
                    "username"  => $generalSettings->smtp_user,
                    "password"  => $generalSettings->smtp_pass,
                    "encryption" => $generalSettings->smtp_protocol,
                ];
                //$this->emailService->sendMultipleEmails($data, $smtpConfig);
            }

            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function edit_modal(Request $request)
    {
        $postdata = $request->post();
        $id = $postdata['id'];

        // $providerCurrency = Currency::where('currency_get',$api_detail['currency'])->first();
        $categories = Category::where('website_id', WEBSITE_ID)->orderBy('category_line', 'ASC')->get();

        $serviceInfo = Services::where([SERVICES_TABLE . '.service_id' => $id, SERVICES_TABLE . '.website_id' => WEBSITE_ID])
            ->leftJoin(SERVICE_API_TABLE, SERVICE_API_TABLE . '.id', '=', SERVICES_TABLE . '.service_api')
            ->first();

        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();

        $api_details = json_decode($serviceInfo->api_detail, true);

        if (empty($api_details)) {
            $api_details['percent_inc'] = '';
            $api_details['fixed_inc'] = '';
            $api_details['sync_rate'] = '';
            $api_details['sync_min'] = '';
            $api_details['sync_max'] = '';
            $api_details['sync_status'] = '';
            $api_details['currency'] = current_currency()->currency_get;
        }

        $refill_details = json_decode($serviceInfo->refill_detail, true);

        if (empty($refill_details)) {
            $refill_details['refill_minimal_quantity'] = '';
            $refill_details['refill_days'] = '';
        }

        $providerCurrency = Currency::where('currency_get',$api_details['currency'])->first();
        $services = smmapi_action(['key' => $serviceInfo->api_key, 'action' => 'services'], $serviceInfo->api_url);
        $refill_services = [];

        if($refill_details != null && isset($refill_details['refill_provider'])){
            $refill_api_data = ServiceApi::find($refill_details['refill_provider']);
            $refill_services = smmapi_action(['key' => $refill_api_data->api_key, 'action' => 'services'], $refill_api_data->api_url);
        }

        $service = $serviceInfo;
        
        if (in_array($serviceInfo->service_package, ['11', '12', '13', '14', '15'])) {
            $view = view('admin.services.edit_service_subscription_modal', compact('refill_services','service', 'categories', 'serviceInfo', 'providers', 'api_details', 'refill_details', 'services','providerCurrency'));
            $htmls = $view->render();
            return response()->json(['status' => '1','type' => 'Subscription', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls], 'serviceInfo' => $serviceInfo]);
        } else {
            $view = view('admin.services.edit_service_modal', compact('refill_services','service','categories', 'serviceInfo', 'providers', 'api_details', 'refill_details', 'services','providerCurrency'));
            $htmls = $view->render();
            return response()->json(['status' => '1','type' => 'Service', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls, 'service' => $service, 'serviceInfo' => $serviceInfo]]);
        }
    }

    public function update(Request $request)
    {
        try {
            $postdata = $request->all();
            // dd($postdata);
            foreach ($postdata as $key => $value) {
                $$key = $value;
            }

            $cat = intval(@$postdata["category"]);

            if (!isset($auto_rate_fixed) || empty($auto_rate_fixed)) {
                $auto_rate_fixed = 0;
            }
            if (!isset($auto_rate_percent) || empty($auto_rate_percent)) {
                $auto_rate_percent = 0;
            }
            if (!isset($increased_value) || empty($increased_value)) {
                $increased_value = 0;
            }
            if (!isset($refill)) {
                $refill = 0;
            }
            if (!isset($cancel)) {
                $cancel = 0;
            }
            if (!isset($description)) {
                $description = '';
            }

            // $sync_rate = isset($request->sync_rate) ? $request->sync_rate : 00;
            $sync_min = isset($request->sync_min) ? $request->sync_min : 00;
            $sync_max = isset($request->sync_max) ? $request->sync_max : 00;

            // dump($sync_min);
            // dd($sync_max);
            // $sync_status = isset($request->sync_status) ? '1' : '0';
            $sync_rate = isset($postdata['sync_rate']) && $postdata['sync_rate'] != null ? $postdata['sync_rate'] : 0;
            $sync_status = isset($postdata['service_sync_status']) && $postdata['service_sync_status'] == 1 ? 1 : 0;

            if (!$cat) {
                $cat = $category;
            }

            $name = $request->input("name");
            if ($package == 2 || $package == 4) {
                $max = 1;
                $min = 1;
            }
            $serviceInfo = Services::where([SERVICES_TABLE . '.service_id' => $service_id, SERVICES_TABLE . '.website_id' => WEBSITE_ID])
                ->leftJoin(SERVICE_API_TABLE, SERVICE_API_TABLE . '.id', '=', SERVICES_TABLE . '.service_api')
                ->first();
            $last_category = $serviceInfo->category_id;
            $last_line = $serviceInfo->service_line;

            // $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();
            $row = Services::where(['category_id' => $cat, 'website_id' => WEBSITE_ID])->orderBy('service_line', 'DESC')->first();
            // $now_service_id = 1;
            // if (!empty($last_service)) {
            //     $now_service_id = $last_service->website_service_id + 1;
            // }
            $row_service_line = 0;
            if (!empty($row_service_line)) {
                $row_service_line = $row->service_line;
            }

            // $service = 0;
            if ($mode == 1) {
                $provider = 0;
                $service = 0;
            }

            $api = ServiceApi::where('id', $provider)->first();

            $services = smmapi_action(array('key' => $api->api_key, 'action' => 'services'), $api->api_url);
            $balance = smmapi_action(array('key' => $api->api_key, 'action' => 'balance'), $api->api_url);
            $appositeSite = ServiceApi::where('api_url', $api->api_url)->first();

            $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
            $admin = PanelOrder::where('id', WEBSITE_ID)->first();
            $currency = Currency::where('currency_get', $admin->currency)->first();
            $admin_currency = $currency->currency_get;
            $user_currency = $appositeSite->currency;

            if (isset($api) && $mode == 2 && $api->api_type == 1) {
                foreach ($services as $apiService) {
                    if ($service == $apiService->service) {

                        $service_rate = $apiService->rate;
                        if($admin_currency != $user_currency){
                            $service_rate = convertCurrency($service_rate, $user_currency, $admin_currency, $rates);
                        }
                        $detail["description"] = (!empty($apiService->description)) ? $apiService->description : '';
                        $detail["min"] = $apiService->min;
                        $detail["max"] = $apiService->max;
                        $detail["rate"] = $service_rate;
                        $detail["currency"] = $balance->currency;
                        $detail["percent_inc"] = $auto_rate_percent;
                        $detail["fixed_inc"] = $auto_rate_fixed;
                        $detail["sync_rate"] = $sync_rate;
                        $detail["sync_min"] = $sync_min;
                        $detail["sync_max"] = $sync_max;
                        $detail["sync_status"] = $sync_status;
                        $detail["auto_status"] = (isset($sync_status) && ($sync_status == '1' || $sync_status == 1)) ? true : false;
                        $detail["auto_rate"] = (isset($sync_rate) && ($sync_rate == '1' || $sync_rate == 1)) ? true : false;
                        $detail["auto_min"] = (isset($sync_min) && ($sync_min == '1' || $sync_min == 1)) ? true : false;
                        $detail["auto_max"] = (isset($sync_max) && ($sync_max == '1' || $sync_max == 1)) ? true : false;
                        $detail = json_encode($detail);
                    }
                }
            } else {
                $detail = "";
            }

            if (in_array($package, ['11', '12', '13', '14', '15'])) {
                if ($serviceInfo->service_package == 14 || $serviceInfo->service_package == 15) {
                    $min = $limited_min;
                    $max = $min;
                    $price = $limited_price;
                }
            }

            if ($refill == "1") {
                $refill_details["refill_type"] = $refill_type;
                $refill_details["refill_minimal_quantity"] = $refill_minimal_quantity;
                $refill_details["refill_days"] = $refill_days;
                if(isset($refill_provider) && isset($refill_service) && $refill_type == "paid_order"){
                    $refill_details["refill_provider"] = isset($refill_provider) ? $refill_provider : null;
                    $refill_details["refill_service"] = isset($refill_service) ? $refill_service : null;
                    $refill_details["category"] = isset($cat) ? $cat : null;
                    $refill_details["website_id"] = WEBSITE_ID;
                    $refill_details["refill_percent"] = isset($refill_percent) ? $refill_percent : null;
                    $refill_details["main_service_id"] = isset($service_id) ? $service_id : null;
                }else{
                    unset($refill_details["refill_provider"]);
                    unset($refill_details["refill_service"]);
                    unset($refill_details["category"]);
                    unset($refill_details["website_id"]);
                    unset($refill_details["refill_percent"]);
                    unset($refill_details["main_service_id"]);
                }
                $refill_details = json_encode($refill_details);
            } else {
                $refill = "0";
                $refill_details = "";
            }

            $speed = isset($postdata['service_speed']) ? $postdata['service_speed'] : '1';
            // $secret = isset($postdata['service_secret']) ? $postdata['service_secret'] : '1';
            $secret = '2';

            if (!in_array($package, ['11', '12', '13', '14', '15'])) {
                $updService = Services::where('service_id', $service_id)->first();

                // $updService->website_service_id = $now_service_id;
                $updService->service_secret = $secret;
                $updService->instagram_second = $instagram_second;
                $updService->service_dripfeed = isset($dripfeed) ? $dripfeed : 1;
                $updService->start_count = $start_count;
                $updService->instagram_private = $instagram_private;
                $updService->service_api = $provider;
                $updService->category_id = $cat;
                $updService->api_servicetype = 2;
                $updService->service_package = $package;
                $updService->service_name = $name;
                // $updService->service_price = getUSDPrice($price + $increased_value);
                $updService->service_price = $price + $increased_value;
                $updService->service_description = $description;
                $updService->service_min = $min;
                $updService->service_max = $max;
                $updService->want_username = isset($want_username) ? $want_username : '1';
                $updService->service_speed = $speed;
                $updService->overflow = $overflow;
                $updService->downflow = $downflow;
                $updService->admin_note = $admin_note;
                $updService->website_id = WEBSITE_ID;
                $updService->service_refill = $refill;
                $updService->service_cancel = $cancel;

                if (isset($service)) {
                    $updService->api_service = $service;
                }
                if (isset($detail)) {
                    $updService->api_detail = $detail;
                }
                if (isset($refill_details)) {
                    $updService->refill_detail = $refill_details;
                }

                $updService->save();
            } else {
                $updService = Services::where('service_id', $service_id)->first();
                $updService->service_secret = $secret;
                $updService->service_api = $provider;
                $updService->category_id = $cat;
                $updService->api_servicetype = 2;
                $updService->service_name = $name;
                $updService->service_price = $price;
                $updService->service_description = $description;
                $updService->service_min = $min;
                $updService->service_max = $max;
                $updService->service_speed = $speed;
                $updService->service_autotime = isset($autotime) ? $autotime : 0;
                $updService->service_autopost = isset($autopost) ? $autopost : 0;
                $updService->subscription_type = isset($subscription_type) ? $subscription_type : '1';
                $updService->service_refill = $refill;
                $updService->service_cancel = $cancel;

                if (isset($service)) {
                    $updService->api_service = $service;
                }
                if (isset($detail)) {
                    $updService->api_detail = $detail;
                }
                if (isset($refill_details)) {
                    $updService->refill_detail = $refill_details;
                }
                $updService->save();

                $serviceLines = Services::where(['category_id' => $last_category, 'website_id' => WEBSITE_ID])->where('service_line', '>=', $last_line)->get();
                if (!empty($serviceLines)) {
                    foreach ($serviceLines as $serviceLine) {
                        $updServiceLine = Services::where('service_id', $serviceLine->service_id)->first();
                        $updServiceLine->service_line = $serviceLine->service_line - 1;
                        $updServiceLine->save();
                    }
                }
            }

            // after service updated send mail to all clients
            $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
            $clientEmails = Clients::where('website_id', WEBSITE_ID)->pluck('email')->toArray();

            if ($generalSettings->alert_newmanuelservice == 2) {
                // send service created email
                $data = [
                    'email_recipients' => $clientEmails,
                    'from_email' => $generalSettings->admin_mail,
                    'from_name' => $generalSettings->site_name,
                    'reply_to_email' => $generalSettings->admin_mail,
                    'reply_to_name' => $generalSettings->site_name,
                    'subject' => 'New Service is updated',
                    'email_template' => 'serviceUpsert',
                    'content' => "Hello new service '.$name.' is updated by admin",
                ];
                $smtpConfig = [
                    "host"  => $generalSettings->smtp_server,
                    "port"  => $generalSettings->smtp_port,
                    "username"  => $generalSettings->smtp_user,
                    "password"  => $generalSettings->smtp_pass,
                    "encryption" => $generalSettings->smtp_protocol,
                ];
                //$this->emailService->sendMultipleEmails($data, $smtpConfig);
            }

            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => $e->getMessage()]);
            // return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
        }
    }

    public function create_subscriptions_modal(Request $request)
    {
        $categories = Category::where('website_id', WEBSITE_ID)->orderBy('category_line', 'ASC')->get();
        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();
        $view = view('admin.services.create_subscriptions_modal', compact('categories', 'providers'));
        $htmls = $view->render();

        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls]]);
    }

    public function subscription_store(Request $request)
    {
        try {
            $postdata = $request->post();

            foreach ($_POST as $key => $value) {
                $$key = $value;
            }
            $cat = intval(@$_POST["category"]);

            if (!isset($auto_rate_fixed) || empty($auto_rate_fixed)) {
                $auto_rate_fixed = 0;
            }
            if (!isset($auto_rate_percent) || empty($auto_rate_percent)) {
                $auto_rate_percent = 0;
            }
            if (!isset($increased_value) || empty($increased_value)) {
                $increased_value = 0;
            }
            if (!isset($refill)) {
                $refill = 0;
            }
            if (!isset($instagram_second)) {
                $instagram_second = 0;
            }
            if (!isset($description)) {
                $description = '';
            }

            if (!$cat) {
                $cat = $category;
            }
            $name = $_POST["name"];
            if ($package == 2) {
                $max = $min;
            }

            $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();
            $row = Services::where(['category_id' => $cat, 'website_id' => WEBSITE_ID])->orderBy('service_line', 'DESC')->first();
            $now_service_id = 1;
            if (!empty($last_service)) {
                $now_service_id = $last_service->website_service_id + 1;
            }
            $row_service_line = 0;
            if (!empty($row_service_line)) {
                $row_service_line = $row->service_line;
            }

            if ($mode == 1) : $provider = 0;
                $service = 0;
            endif;
            $api = ServiceApi::where('id', $provider)->first();
            if ($mode == 2 && $api->api_type == 1) :
                $services = smmapi_action(array('key' => $api->api_key, 'action' => 'services'), $api->api_url);
                $balance = smmapi_action(array('key' => $api->api_key, 'action' => 'balance'), $api->api_url);
                foreach ($services as $apiService) :
                    if ($service == $apiService->service) :
                        $detail["description"] = (!empty($apiService->description)) ? $apiService->description : '';
                        $detail["min"] = $apiService->min;
                        $detail["max"] = $apiService->max;
                        $detail["rate"] = $apiService->rate;
                        $detail["currency"] = $balance->currency;
                        $detail["percent_inc"] = $auto_rate_percent;
                        $detail["fixed_inc"] = $auto_rate_fixed;
                        $detail["sync_rate"] = $sync_rate;
                        $detail["sync_min"] = $sync_min;
                        $detail["sync_max"] = $sync_max;
                        $detail["sync_status"] = $sync_status;
                        $detail = json_encode($detail);
                    endif;
                endforeach;
            else :
                $detail = "";
            endif;
            if ($package == 14 || $package == 15) : $min = $limited_min;
                $max = $min;
                $price = $limited_price;
            endif;
            if ($refill == "1") {
                $refill_details["refill_minimal_quantity"] = $refill_minimal_quantity;
                $refill_details["refill_days"] = $refill_days;
                $refill_details = json_encode($refill_details);
            } else {
                $refill = "0";
                $refill_details = "";
            }

            $inArr = array(
                "website_service_id" => $now_service_id,
                "service_secret" => isset($secret) ? $secret : 1,
                "service_api" => $provider,
                "category_id" => $cat,
                "service_line" => $row_service_line + 1,
                "service_type" => 2,
                "service_package" => $package,
                "service_name" => $name,
                "service_price" => getUSDPrice($price + $increased_value),
                "service_description" => $description,
                "service_min" => $min,
                "service_max" => $max,
                "service_speed" => isset($speed) ? $speed : 1,
                "overflow" => $overflow,
                "downflow" => $downflow,
                "admin_note" => $admin_note,
                "website_id" => WEBSITE_ID,
                "subscription_type" => isset($subscription_type) ? $subscription_type : '1',
            );
            if (isset($service)) {
                $inArr["api_service"] = $service;
            }
            if (isset($detail)) {
                $inArr["api_detail"] = $detail;
            }
            if (isset($refill_details)) {
                $inArr["refill_detail"] = $refill_details;
            }
            if (isset($refill)) {
                $inArr["service_refill"] = 0;
            }
            $in = Services::insert($inArr);
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => $e->getMessage()]);
        }
    }

    public function new_service_api_import(Request $request)
    {
        $postdata = $request->post();
        $id = $postdata['provider'];
        $service_id = isset($postdata['api_service']) && $postdata['api_service'] != null ? $postdata['api_service'] : null;
        $return = '';

        $provider = ServiceApi::where(['id' => $id, 'website_id' => WEBSITE_ID])->first();
        $currency = current_currency();
        
        $services = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);

        $matchedServices = [];
        if($service_id != null){
            $matchedServices = array_filter($services, function($service) use ($service_id) {
                return $service->service == $service_id;
            });
        }

        $firstMatch = reset($matchedServices);

        $service_name = isset($firstMatch) && $firstMatch != null ? $firstMatch->service . ' - ' . $firstMatch->name. ' - ' . $firstMatch->rate : 'Select an Order';
        if (!empty($services) && !isset($services->error)) {
            $return .= '<div class="dropdown_for_service">
            <input type="hidden" id="selected_service" name="service">
            <input type="hidden" id="selected_price" name="price">
            <input type="hidden" id="selected_min" name="min">
            <input type="hidden" id="selected_max" name="max">
            <input type="hidden" id="selected_api_price" name="api_price">
            <label class="service_label">Service</label> 
            <div class="custom-dropdown">
            <div class="dropdown-toggle">
                '.$service_name.'
            </div>
            <ul class="dropdown-menu" id="service_selected">';
            foreach ($services as $service) {
                // if($currency->currency_get != $provider->currency){
                //     $service->rate = $service->rate * $currency->currency_value;
                // }else{
                //     $service->rate = $service->rate;
                // }
                // $service->rate = $service->rate;
                $service->rate = currency_convert($provider->currency, $currency->currency_get, $service->rate);
                $return .= '<li value="' . $service->service . '" data-price="' . $service->rate . '" data-min="' . $service->min . '" data-max="' . $service->max . '">' . $service->service . ' - ' . $service->name. ' - ' . $service->rate . '</li>';
            }
            $return .= '</ul></div></div>';


            // $return .= '<div class="service-mode__block">' . "\r\n" . '  <div class="form-group">' . "\r\n" . '  <label>Service</label>' . "\r\n" . '<select class="form-select w-100 select-chosen" name="service" id="service_select2" class="service_select2"><option value="">Select a service</option>';

            // foreach ($services as $service) {
            //     $currency = current_currency();
               
            //     if($currency->currency_get != $provider->currency){
            //         $service->rate = $service->rate * $currency->currency_value;
            //     }else{
            //         $service->rate = $service->rate;
            //     }
            //     $return .= '<option value="' . $service->service . '" data-price="' . $service->rate . '" data-min="' . $service->min . '" data-max="' . $service->max . '"';

            //     $return .= '><span>' . $service->service . ' - ' . $service->name.'</span></br><span>' . ' - ' . $service->rate . '</span></option>';
            // }

            // $return .= '</select>' . "\r\n" . '  </div>' . "\r\n" . ' </div>';
        }
        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $return]]);
    }

    public function new_service_api_import_refill(Request $request)
    {
        $postdata = $request->post();
        $id = $postdata['provider'];
        $return = '';

        $provider = ServiceApi::where(['id' => $id, 'website_id' => WEBSITE_ID])->first();
        $services = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);
        if (!empty($services) && !isset($services->error)) {
            $return .= '<div class="service-mode__block">' . "\r\n" . '  <div class="form-group">' . "\r\n" . '  <label>Service</label>' . "\r\n" . '<select class="form-control select-chosen" name="refill_service" id="service_select2_refill" class="service_select2"><option value="">Select a service</option>';

            foreach ($services as $service) {
                $currency = current_currency();
                // $service->rate = $service->rate * $currency->currency_value;
                $service->rate = $service->rate;
                $return .= '<option value="' . $service->service . '" data-price="' . $service->rate . '" data-min="' . $service->min . '" data-max="' . $service->max . '"';

                $return .= '>' . $service->service . ' - ' . $service->name . ' - ' . $service->rate . '</option>';
            }

            $return .= '</select>' . "\r\n" . '  </div>' . "\r\n" . ' </div>';
        }
        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $return]]);
    }

    public function service_api(Request $request) {
        $postdata = $request->post();
        dd($postdata);
        $id = $postdata['provider'];
        $provider = ServiceApi::where(['id' => $id, 'website_id' => WEBSITE_ID])->first();
        $services = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);
        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => $services]);
    }

    public function change_service_status(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];
        $service_type = $postdata['service_type'];

        $service_status = 1;
        if ($service_type == 1) {
            $service_status = 2;
        }

        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {
            $service->service_type = $service_status;
            $service->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => $service]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.error')]);
    }

    public function update_expiry_date_store(Request $request)
    {
        $postdata = $request->post();
        $primary_order_id = $postdata['id'];
        $expiry_date = str_replace("/", "-", $postdata['expiry_date']);

        $order = Order::where(['primary_order_id' => $primary_order_id, 'website_id' => WEBSITE_ID])->where('service_status', '!=', 'limit')->first();
        if (!empty($order)) {
            $order->services_expiry = date("Y-m-d", strtotime($expiry_date));
            $order->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.order_not_found')]);
    }

    public function delete_custom_rates(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];

        $client_prices = ClientPrice::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->get();
        if ($client_prices->count() > 0) {
            ClientPrice::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->delete();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.custom_rates_deleted')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.custom_rate_not_found')]);
    }

    public function delete_service(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];

        $orders = Order::where('service_id', $service_id);

        if ($orders->count() > 0) {
            return response()->json(['status' => '0', 'message' => 'Service cannot be deleted!']);
        }

        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {
            $service->delete();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.service_deleted')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.service_not_found')]);
    }

    public function duplicate_service(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];

        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {

            $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();
            $now_service_id = 1;
            if (!empty($last_service)) {
                $now_service_id = $last_service->website_service_id + 1;
            }

            $newService = $service->replicate();
            $newService->service_id = NULL;
            $newService->website_service_id = $now_service_id;
            $newService->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.service_duplicated')]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.service_not_found')]);
    }

    public function change_refill_status(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];
        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {
            $current_refill_status = $service->service_refill;
            // dump($current_refill_status);
            $change_refill_status = ($current_refill_status == 1) ? 0 : 1;

            $change_status_text = ($change_refill_status == 1) ? 'service_refill_activated' : 'service_refill_deactivated';

            // dump($change_refill_status);

            $refillArray = [];
            if($change_refill_status == 1){
                $refillArray['refill_minimal_quantity'] = 10;
                $refillArray['refill_days'] = 30;
            }
            $jsonData = json_encode($refillArray);
            $service->refill_detail = $jsonData;

            $service->service_refill = $change_refill_status;
            $service->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.' . $change_status_text)]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.service_not_found')]);
    }

    public function change_dripfeed_status(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];
        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {
            $current_dripfeed_status = $service->service_dripfeed;
            $change_dripfeed_status = ($current_dripfeed_status == 2) ? 1 : 2;

            $change_status_text = ($change_dripfeed_status == 2) ? 'service_dripfeed_activated' : 'service_dripfeed_deactivated';

            $service->service_dripfeed = $change_dripfeed_status;
            $service->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.' . $change_status_text)]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.service_not_found')]);
    }

    public function change_service_cancel_status(Request $request)
    {
        $postdata = $request->post();
        $service_id = $postdata['id'];
        $service = Services::where(['service_id' => $service_id, 'website_id' => WEBSITE_ID])->first();
        if (!empty($service)) {
            $current_cancel_status = $service->service_cancel;
            $change_cancel_status = ($current_cancel_status == 1) ? 0 : 1;

            $change_status_text = ($change_cancel_status == 1) ? 'service_cancel_activated' : 'service_cancel_deactivated';

            $service->service_cancel = $change_cancel_status;
            $service->save();
            return response()->json(['status' => '1', 'message' => Lang::get('lang.' . $change_status_text)]);
        }
        return response()->json(['status' => '0', 'message' => Lang::get('lang.service_not_found')]);
    }

    public function category_store(Request $request)
    {
        $postdata = $request->post();
        $name = $postdata['name'];
        $icon = $postdata['icon'];
        $custom_icon = $postdata['custom_icon'];
        $secret = 2;
        $last_category = Category::where('website_id', WEBSITE_ID)->orderBy('category_id', 'DESC')->first();

        $category_line = 1;
        if (!empty($last_category)) {
            $category_line = $last_category->category_line + 1;
        }
        $inCategory = new Category();
        $inCategory->category_name = $name;
        $inCategory->category_line = $category_line;
        $inCategory->category_icon = $icon;
        $inCategory->custom_icon_link = $custom_icon;
        $inCategory->category_secret = $secret;
        $inCategory->website_id = WEBSITE_ID;
        $inCategory->save();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.category_added')]);
    }

    public function delete_all_categories(Request $request)
    {
        Category::where('website_id', WEBSITE_ID)->delete();
        ServiceApi::where('website_id', WEBSITE_ID)->delete();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.all_category_deleted')]);
    }

    public function import_services_list(Request $request)
    {
        $postdata = $request->post();
        $provider_id = $postdata['provider_id'];
        
        $provider = ServiceApi::where(['id' => $provider_id, 'website_id' => WEBSITE_ID])->first();
        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();
        
        // $categoriess = Category::where('website_id', WEBSITE_ID)->orderBy('category_name', 'ASC')->get();
        $categoriess = DB::table('categories')->where('categories.website_id', WEBSITE_ID)->orderBy('categories.category_line', 'ASC')->get();
        $htmls = '';
        
        if ($provider->api_type == 1) {
            $services = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);
            if (!empty($services)) {
                $currency = current_currency();

                try {
                    $grouped = array_group_by($services, 'category');
                    //return $grouped;
                    $category_id = 0;
                   
                    $htmls .= '<div class="">' . "\r\n" . '
                    <div class="d-flex justify-content-between align-items-center btn_align">
                        <label class="btn btn-light border-1">
                            <input id="checkk" type="checkbox"> Select All
                        </label>
                        <div class="form-group has-search">
                            <span class="fa fa-search service-search-icon"></span>
                            <input type="text" class="form-control form-control-lg form-control-solid px-15" name="search" value="" placeholder="Search" id="service-search-input" autocomplete="off" />
                        </div>
                    </div>';
                    // $htmls .= view('components.custom-dropdown', [
                    //     'name'     => 'icon',
                    //     'id'       => 'import_providers',
                    //     'modalId'  => 'kt_modal_import_services',
                    //     'label'    => 'Providers',
                    //     'selected' => $provider_id,
                    //     'options'  => $providers
                    // ])->render();
                    
                    $htmls .= '<div class="modal-import__panels-title">
                        <p class="fw-bold fs-5 text-dark">Services</p>
                    </div>' . "\r\n" . '
                    <div class="modal-import__panels">';


                    foreach ($grouped as $category) {
                        $category_id++;
              
                        $htmls .= "\r\n" . '<div class="modal-import__panel search_target_parent">' . "\r\n" . '
                            <div class="modal-import__panel-header d-flex justify-content-between" >' . "\r\n" . '
                                <div>' . "\r\n" . '
                                <div class="modal-import__panel-header-title">' . "\r\n" . '
                                    <div>' . $category[0]->category . '</div>' . "\r\n" . '
                                </div>' . "\r\n" . '
                                <div class="modal-import__panel-header-actions">' . "\r\n" . '
                                    <button class="btn btn-default border dropdown-toggle px-2 py-0 font-size-sm" type="button" id="dropdown_name_' . $category_id . '" data-bs-toggle="dropdown" aria-expanded="false">Create category</button>
                                        <ul class="dropdown-menu category_dropdown_list"><input type="hidden" name="category_dropdown_list_name" id="category_dropdown_list_name" />';

                                        foreach ($categoriess as $categoryy) {
                                            $htmls .= '<li>
                                                <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="' . $categoryy->category_id . '" data-name="' . $categoryy->category_name . '" href="javascript:void(0)">
                                                    ' . $categoryy->category_name . '
                                                </a>
                                            </li>';
                                        }

                                        $htmls .= '<li>
                                                    <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="-2" data-name="Disable Catagory" href="javascript:void(0)">
                                                        Disable Catagory
                                                    </a>
                                                </li>
                                            </ul>
                                    </div>
                                </div>' . "\r\n" . '
                                    <div class="modal-import__panel-hide-show-actions"><span class="font-green">Show Services</span></div>
                                </div>
                                <div class="modal-import__panel-body">' . "\r\n" . '
                                        <div class="modal-import__services-head">' . "\r\n" . '
                                            <div class="row">' . "\r\n" . '
                                                <div class="col-md-6">' . "\r\n" . '
                                                    <label class="modal-import__services-head-title">' . "\r\n" . '
                                                        <input class="check_cate" type="checkbox" data-id="' . $category_id . '" id="checkAll-' . $category_id . '">' . "\r\n" . '
                                                        <span class="modal-import__services-head-label"> Select all</span>' . "\r\n" . '
                                                    </label>' . "\r\n" . '
                                                </div>' . "\r\n" . '
                                                <div class="col-md-6">' . "\r\n" . '
                                                    <div class="modal-import__services-head-rate">Rate</div>' . "\r\n" . '
                                                </div>' . "\r\n" . '
                                            </div>' . "\r\n" . '
                                        </div>' . "\r\n" . '
                                        <div class="modal-import__services-body">';
                                            // for ($i = 0; $i < count($category); $i++) {
                                                
                                                foreach ($category as $service) {
                                                    $chkService = Services::where(["api_service" => $service->service, "service_api" => $provider_id, "website_id" => WEBSITE_ID])->count();
                                                    if ($chkService > 0) {
                                                        $grey  = "grey";
                                                        $disabled  = "disabled";
                                                    } else {
                                                        $grey  = "";
                                                        $disabled  = "";
                                                    }
                                                    $providerCurrencyCode = $provider->currency; 
                                                    $websiteCurrencyCode = $currency->currency_get;

                                                    $rate = currency_convert($providerCurrencyCode, $websiteCurrencyCode, $service->rate);
                                                    // if ($providerCurrencyCode != $websiteCurrencyCode) {
                                                    //     $providerCurrency = Currency::where('currency_get', $providerCurrencyCode)->first();
                                                    //     $siteCurrency = Currency::where('currency_get', $websiteCurrencyCode)->first();

                                                    //     $providerRate = $providerCurrency->currency_value ?? null;
                                                    //     $siteRate = $siteCurrency->currency_value ?? null;

                                                    //     if ($providerRate && $siteRate) {
                                                    //         $rate = ($service->rate / $providerRate) * $siteRate;
                                                    //     } else {
                                                    //         $rate = $service->rate;
                                                    //     }
                                                    // } else {
                                                    //     $rate = $service->rate;
                                                    // }

                                                    $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                                                    // $service_api = ServiceApi::where('id', $row->service_api)->first();
                                                    $tooltipText = $rate;
                                                    $diff = '';
                                                    $tolltip_html = '';

                                                    if($websiteCurrencyCode != $providerCurrencyCode){
                                                        $diff = '≈';
                                                        $tooltipText = convertCurrency($rate, $websiteCurrencyCode, $providerCurrencyCode, $rates)." - ".$providerCurrencyCode;
                                                        $tolltip_html = ' class="custom-tooltip" data-tooltip="' . $tooltipText . '" data-toggle="tooltip" data-placement="top" title="' . $tooltipText . '"';
                                                    }

                                                    $sync_status = isset($service->sync_status) ? $service->sync_status : 0;
                                                    $sync_rate = isset($service->sync_rate) ? $service->sync_rate : 0;
                                                    $sync_min = isset($service->sync_min) ? $service->sync_min : 0;
                                                    $sync_max = isset($service->sync_max) ? $service->sync_max : 0;

                                                    $htmls .= '<div class="modal-import__services-body-row ' . $grey . ' search_target">
                                                                <label class="modal-import__services-body-title">
                                                                    <input ' . $disabled . ' data-service="' . $service->name . '" data-provider="' . $provider->id . '" data-tocate="-1" data-sync_status="'.$sync_status.'" data-sync_rate="'.$sync_rate.'" data-sync_min="'.$sync_min.'" data-sync_max="'.$sync_max.'" data-category="' . $category[0]->category . '" class="selectServices-' . $category_id . '" type="checkbox" value="' . $service->service . '" name="services[]">' . "\r\n" . '
                                                                    <span class="modal-import__services-body-label">' . $service->service . ' - ' . $service->name . '</span>
                                                                </label>
                                                                <div class="modal-import__services-body-title-right">
                                                                    <span '.$tolltip_html.'>' . $currency->currency_symbol . ' ' . $rate . '</span>
                                                                </div>
                                                            </div>';
     
                                                }

                                                // if($currency->currency_get != $provider->currency){ 
                                                //     $providerCurrency = Currency::where('currency_get',$provider->currency)->first();
                                                //     $providerCurrency_ = isset($providerCurrency->currency_value) ? $providerCurrency->currency_value : null;
                                                //     $currency_ = isset($currency->currency_value) ? $currency->currency_value : null;
                                                //     if($providerCurrency_ > $currency_){
                                                //         $USDPrice = ($currency_/$providerCurrency_)*$category[$i]->rate;
                                                //     }else{
                                                //         $USDPrice = getCurrentCurrencyExchnage($category[$i]->rate, $currency_); 
                                                //     }
                                                //     $rate = $USDPrice;
                                                // }else{ 
                                                //     $rate = $category[$i]->rate; 
                                                // }
                                            //     $htmls .= '<div class="modal-import__services-body-row ' . $grey . ' search_target">
                                            //                     <label class="modal-import__services-body-title">
                                            //                         <input ' . $disabled . ' data-service="' . $category[$i]->name . '" data-provider="' . $provider->id . '" data-tocate="-1" data-category="' . $category[0]->category . '" class="selectServices-' . $category_id . '" type="checkbox" value="' . $category[$i]->service . '" name="services[]">' . "\r\n" . '
                                            //                         <span class="modal-import__services-body-label">' . $category[$i]->service . ' - ' . $category[$i]->name . '</span>
                                            //                     </label>
                                            //                     <div class="modal-import__services-body-title-right">
                                            //                         <span>' . $currency->currency_symbol . ' ' . $rate . '</span>
                                            //                     </div>
                                            //                 </div>';
                                            // // }
            
                                            $htmls .= '</div>' . "\r\n" . '
                                </div>' . "\r\n" . '
                            </div>';

                    }

                    $htmls .= "\r\n" . '</div>' . "\r\n" . '</div>
                    <div class="pt-5">
                        <div class="pt-2 border border-1 border-bottom-0 border-left-0 border-right-0 border-top-1 modal-body__import-settings-item">
                            <label class="modal-body__import-switch">
                                <input type="checkbox" checked id="description">
                                <span class="modal-body__import-slider"></span>
                            </label>
                            <label for="description" class="modal-body__import-switch-title">Copy descriptions</label>
                        </div>
                        <div class="pt-2 border border-1 border-bottom-0 border-left-0 border-right-0 border-top-1 modal-body__import-settings-item">
                            <label class="modal-body__import-switch">
                                <input type="checkbox" checked name="sync_service_btn" id="sync_service_btn">
                                <span class="modal-body__import-slider"></span>
                            </label>
                            <label for="sync_service_btn" class="modal-body__import-switch-title">Syncronise Enable</label>
                        </div>
                    </div>';

                    return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls]]);
                } catch (\Throwable $e) {
                    return response()->json(['status' => '0', 'message' => Lang::get('lang.error'), 'data' => ['htmls' => '']]);
                }
            }
        }

        return response()->json(['status' => '0', 'message' => Lang::get('lang.error'), 'data' => ['htmls' => '']]);
    }

  public function import_services_list_new(Request $request)
    {
        $postdata = $request->post();
        $provider_id = $postdata['provider_id'];
        
        $provider = ServiceApi::where(['id' => $provider_id, 'website_id' => WEBSITE_ID])->first();
        $providers = ServiceApi::where('website_id', WEBSITE_ID)->get();
        
        // $categoriess = Category::where('website_id', WEBSITE_ID)->orderBy('category_name', 'ASC')->get();
        $categoriess = DB::table('categories')->where('categories.website_id', WEBSITE_ID)->orderBy('categories.category_line', 'ASC')->get();
        $htmls = '';

        // $newCategories = array_map(function ($category) {
        //     return [
        //         'id'   => $category->category_id,
        //         'api_name' => $category->category_name,
        //     ];
        // }, $categoriess->toArray());

        $newCategories = $categoriess->map(function ($category) {
            $category->id       = $category->category_id;
            $category->api_name = $category->category_name;

            unset($category->category_id, $category->category_name);

            return $category;
        });
        
        if ($provider->api_type == 1) {
            $services = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);
            if (!empty($services)) {
                $currency = current_currency();

                try {
                    $grouped = array_group_by($services, 'category');
                    //return $grouped;
                    $category_id = 0;
                   
                    $htmls .= '<div class="">' . "\r\n" . '
                    <div class="d-flex justify-content-between align-items-center btn_align">
                        <label class="btn btn-light border-1">
                            <input id="checkk" type="checkbox"> Select All
                        </label>
                        <div class="form-group has-search">
                            <span class="fa fa-search service-search-icon"></span>
                            <input type="text" class="form-control form-control-lg form-control-solid px-15" name="search" value="" placeholder="Search" id="service-search-input" autocomplete="off" />
                        </div>
                    </div>';
                    $htmls .= view('components.custom-dropdown', [
                        'name'     => 'icon',
                        'id'       => 'import_providers',
                        'modalId'  => 'kt_modal_import_services',
                        'label'    => 'Providers',
                        'selected' => $provider_id,
                        'options'  => $providers
                    ])->render();
                    
                    $htmls .= '<div class="modal-import__panels-title">
                        <p class="fw-bold fs-5 text-dark">Services</p>
                    </div>' . "\r\n" . '
                    <div class="modal-import__panels">';



                    foreach ($grouped as $category) {
                        $category_id++;
              
                        $htmls .= "\r\n" . '<div class="modal-import__panel search_target_parent">' . "\r\n" . '
                            <div class="modal-import__panel-header d-flex justify-content-between">' . "\r\n" . '
                                <div class="w-100">' . "\r\n" . '
                                <div class="modal-import__panel-header-title import_category_model">' . "\r\n" . '
                                    <div class="category_status">' . 'PRIVATE' . '</div><div class="devider">|</div>' . "\r\n" . '
                                    <div class="category_name">' . $category[0]->category . '</div>' . "\r\n" . '
                                </div>' . "\r\n" . '
                                <div class="modal-import__panel-header-actions category_dropdown_list_second">';
                                    $htmls .= '<span class="assign_arrow">Assigned -></span>';
                                    $htmls .= view('components.custom-dropdown', [
                                        'name'     => 'category_dropdown_list_name',
                                        'id'       => 'change_category',
                                        'modalId'  => 'kt_modal_import_services',
                                        'label'    => null,
                                        'selected' => null,
                                        'options'  => $newCategories
                                    ])->render();
                                    $htmls .= '<button type="button" class="btn btn-default border px-2 py-0 font-size-sm change_catrgory">Change</button>';


                                    // $htmls .= '<ul class="dropdown-menu category_dropdown_list"><input type="hidden" name="category_dropdown_list_name" id="category_dropdown_list_name" />';
                                    //     foreach ($categoriess as $categoryy) {
                                    //         $htmls .= '<li>
                                    //             <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="' . $categoryy->category_id . '" data-name="' . $categoryy->category_name . '" href="javascript:void(0)">
                                    //                 ' . $categoryy->category_name . '
                                    //             </a>
                                    //         </li>';
                                    //     }

                                    //     $htmls .= '<li>
                                    //                 <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="-2" data-name="Disable Catagory" href="javascript:void(0)">
                                    //                     Disable Catagory
                                    //                 </a>
                                    //             </li>
                                    //         </ul>';
                                $htmls .= '</div>
                                </div>' . "\r\n" . '
                                    <div class="modal-import__panel-hide-show-actions"><span class="font-green">Show Services</span></div>' . "\r\n" . '
                                </div>' . "\r\n" . '
                                <div class="modal-import__panel-body">' . "\r\n" . '
                                        <div class="modal-import__services-head">' . "\r\n" . '
                                            <div class="row">' . "\r\n" . '
                                                <div class="col-md-6">' . "\r\n" . '
                                                    <label class="modal-import__services-head-title">' . "\r\n" . '
                                                        <input class="check_cate" type="checkbox" data-id="' . $category_id . '" id="checkAll-' . $category_id . '">' . "\r\n" . '
                                                        <span class="modal-import__services-head-label"> Select all</span>' . "\r\n" . '
                                                    </label>' . "\r\n" . '
                                                </div>' . "\r\n" . '
                                                <div class="col-md-6">' . "\r\n" . '
                                                    <div class="modal-import__services-head-rate">Rate</div>' . "\r\n" . '
                                                </div>' . "\r\n" . '
                                            </div>' . "\r\n" . '
                                        </div>' . "\r\n" . '
                                        <div class="modal-import__services-body">';
                                            // for ($i = 0; $i < count($category); $i++) {
                                                
                                                foreach ($category as $service) {
                                                    $chkService = Services::where(["api_service" => $service->service, "service_api" => $provider_id, "website_id" => WEBSITE_ID])->count();
                                                    if ($chkService > 0) {
                                                        $grey  = "grey";
                                                        $disabled  = "disabled";
                                                    } else {
                                                        $grey  = "";
                                                        $disabled  = "";
                                                    }
                                                    $providerCurrencyCode = $provider->currency; 
                                                    $websiteCurrencyCode = $currency->currency_get;

                                                    $rate = currency_convert($providerCurrencyCode, $websiteCurrencyCode, $service->rate);
                                                  
                                                    $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
                                                    // $service_api = ServiceApi::where('id', $row->service_api)->first();
                                                    $tooltipText = $rate;
                                                    $diff = '';
                                                    $tolltip_html = '';

                                                    if($websiteCurrencyCode != $providerCurrencyCode){
                                                        $diff = '≈';
                                                        $tooltipText = convertCurrency($rate, $websiteCurrencyCode, $providerCurrencyCode, $rates)." - ".$providerCurrencyCode;
                                                        $tolltip_html = ' class="custom-tooltip" data-tooltip="' . $tooltipText . '" data-toggle="tooltip" data-placement="top" title="' . $tooltipText . '"';
                                                    }

                                                    $sync_status = isset($service->sync_status) ? $service->sync_status : 0;
                                                    $sync_rate = isset($service->sync_rate) ? $service->sync_rate : 0;
                                                    $sync_min = isset($service->sync_min) ? $service->sync_min : 0;
                                                    $sync_max = isset($service->sync_max) ? $service->sync_max : 0;

                                                    $htmls .= '<div class="modal-import__services-body-row ' . $grey . ' search_target">
                                                                <label class="modal-import__services-body-title">
                                                                    <input ' . $disabled . ' data-service="' . $service->name . '" data-provider="' . $provider->id . '" data-tocate="-1" data-sync_status="'.$sync_status.'" data-sync_rate="'.$sync_rate.'" data-sync_min="'.$sync_min.'" data-sync_max="'.$sync_max.'" data-category="' . $category[0]->category . '" class="selectServices-' . $category_id . '" type="checkbox" value="' . $service->service . '" name="services[]">' . "\r\n" . '
                                                                    <span class="modal-import__services-body-label">' . $service->service . ' - ' . $service->name . '</span>
                                                                </label>
                                                                <div class="modal-import__services-body-title-right">
                                                                    <span '.$tolltip_html.'>' . $currency->currency_symbol . ' ' . $rate . '</span>
                                                                </div>
                                                            </div>';
     
                                                }
            
                                            $htmls .= '</div>' . "\r\n" . '
                                </div>' . "\r\n" . '
                            </div>';

                    }

                    $htmls .= "\r\n" . '</div>' . "\r\n" . '</div>
                    <div class="pt-5">
                        <div class="pt-2 border border-1 border-bottom-0 border-left-0 border-right-0 border-top-1 border-gray-500 modal-body__import-settings-item">
                            <label class="modal-body__import-switch">
                                <input type="checkbox" checked id="description">
                                <span class="modal-body__import-slider"></span>
                            </label>
                            <label for="description" class="modal-body__import-switch-title">Copy descriptions</label>
                        </div>
                        <div class="pt-2 border border-1 border-bottom-0 border-left-0 border-right-0 border-top-1 border-gray-500 modal-body__import-settings-item">
                            <label class="modal-body__import-switch">
                                <input type="checkbox" checked id="description">
                                <span class="modal-body__import-slider"></span>
                            </label>
                            <label for="description" class="modal-body__import-switch-title">Syncronise Enable</label>
                        </div>
                    </div>';

                    return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls]]);
                } catch (\Throwable $e) {
                    return response()->json(['status' => '0', 'message' => Lang::get('lang.error'), 'data' => ['htmls' => '']]);
                }
            }
        }

        return response()->json(['status' => '0', 'message' => Lang::get('lang.error'), 'data' => ['htmls' => '']]);
    }

    public function import_services_last(Request $request)
    {
        $postdata = $request->post();
        $provider_id = $postdata['provider'];
        $selected_category_id = $postdata['selected_category_id'];
        $services = json_decode($postdata['services']);
        $provider = ServiceApi::where(['id' => $provider_id, 'website_id' => WEBSITE_ID])->first();
        $apiServices = smmapi_action(['key' => $provider->api_key, 'action' => 'services'], $provider->api_url);
        // $categoriess = Category::where('website_id', WEBSITE_ID)->orderBy('category_name', 'ASC')->get();
        $categoriess = DB::table('categories')->where('categories.website_id', WEBSITE_ID)->orderBy('categories.category_line', 'ASC')->limit(5)->get();
        $selected_category = Category::where('category_id', $selected_category_id)->first();
        $selected_category_name = isset($selected_category) ? $selected_category->category_name : null;
        $sync_service_enable = isset($postdata['sync_service_enable']) && $postdata['sync_service_enable'] == '1' ? 1 : 0;
        $grouped = array_group_by($services, 'category');
        $currency = current_currency();

        $htmls = '';

        $htmls .= '
        <div class="services-import__body">
            <div class="modal-body__import-settings-top">
                <div class="services-import__step3-field">
                    <div class="services-import__placeholder-title">Fixed (1.00)</div>
                    <input name="fixed_increase" type="number" placeholder="0" id="raise-fixed" value="">
                </div>
                <div class="services-import__step3-plus">+</div>
                <div class="services-import__step3-field">
                    <div class="services-import__placeholder-title">Percent (%)</div>
                    <input name="percentage_increase" type="number" placeholder="0" id="raise-percent" value="">
                </div>
                <div class="services-import__step3-actions">
                    <span class="btn btn-secondary border-1">Reset raise</span>
                </div>
            </div>
            <div class="modal-import modal-import__step2">
                <div class="modal-import__panels">';
        $c = 0;
        foreach ($grouped as $category) {
            if ($category[0]->to_cate == "-1" || $category[0]->to_cate == "-2") {
                $category_name = $category[0]->category;
            } else if ($category[0]->to_cate == "0") {
                $category_name = "Not Assigned";
            } else {
                $cate_detail = Category::where(['category_id' => $category[0]->to_cate, 'website_id' => WEBSITE_ID])->first();
                $category_name = $cate_detail->category_name;
            }
            $c++;
            $category_id = $c;

            $htmls .= '
                    <input type="hidden" name="sync_service_enable" value="'.$sync_service_enable.'" />
                    <div class="modal-import__panel providerCategory" id="providerCategory-' . $c . '">
                        <div class="modal-import__panel-header">
                            <div class="modal-import__panel-header-title">
                                <div>
                                    <span id="cate_name_' . $c . '">' . $category_name . '</span>&nbsp;
                                    <span class="btn badge badge-secondary" onclick=$("#providerCategory-' . $c . '").remove(); >Remove</span>
                                    <div class="modal-import__panel-header-actions">
                                        <div role="toolbar" class="btn-toolbar">
                                            <div class="dropdown btn-group btn-group-xs">
                                                <button class="btn btn-default border dropdown-toggle px-2 py-0 font-size-sm" type="button" id="dropdown_name_' . $category_id . '" data-bs-toggle="dropdown" aria-expanded="false">
                                                    '.$selected_category_name.'
                                                </button>
                                                <ul class="dropdown-menu" aria-labelledby="dropdownServiceCategoryButton' . $category_id . '">
                                                    <li>
                                                        <a class="dropdown-item text-capitalize set_cate" data-id="' . $category_id . '" data-value="-1" data-name="Create category" href="javascript:void(0)">
                                                            Create category
                                                        </a>
                                                    </li>
                                                    <li class="dropdown-submenu dropdown-submenu__import-service">
                                                        <a class="dropdown-item text-capitalize dropdown-toggle" href="javascript:void(0)">
                                                            Add to category
                                                        </a>
                                                        <ul class="dropdown-menu category_dropdown_list"><input type="hidden" name="category_dropdown_list_name" id="category_dropdown_list_name" value="'.$selected_category_id.'" />';
                                                            foreach ($categoriess as $categoryy) {
                                                                $htmls .= '
                                                                <li>
                                                                    <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="' . $categoryy->category_id . '" data-name="' . $categoryy->category_name . '" href="javascript:void(0)">
                                                                        ' . $categoryy->category_name . '
                                                                    </a>
                                                                </li>';
                                                            }
                                                            $htmls .= '
                                                            <li>
                                                                <a class="dropdown-item set_cate" data-id="' . $category_id . '" data-value="-2" data-name="Disable Catagory" href="javascript:void(0)">
                                                                    Disable Catagory
                                                                </a>
                                                            </li>
                                                        </ul>
                                                    </li>
                                                    <li>
                                                        <a class="dropdown-item text-capitalize set_cate font-size-sm" data-id="' . $category_id . '" data-value="0" data-name="Not assigned" href="javascript:void(0)">
                                                            Not assigned
                                                        </a>
                                                    </li>
                                                </ul>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive mt-5">
                            <table class="table table-rounded table-striped table-row-bordered table-row-gray-400 gy-7 gs-7">
                                <thead class="bg-light">
                                    <tr class="fw-semibold fs-6 text-gray-800 border-bottom border-gray-700">
                                        <th style="width: 0%;">Action</th>
                                        <th style="width: 40%;">Name</th>
                                        <th style="width: 10%;">Min</th>
                                        <th style="width: 10%;">Max</th>
                                        <th style="width: 20%;">Description</th>
                                        <th style="width: 20%;">Rate</th>
                                    </tr>
                                </thead>
                                <tbody>';

            for ($i = 0; $i < count($category); $i++) {
                foreach ($apiServices as $apiService) {
                    if ($apiService->service == $category[$i]->id) {
                        if (!isset($apiService->desc)) {
                            $apiService->desc = '';
                        }
                        $providerCurrencyCode = $provider->currency;
                        $websiteCurrencyCode = $currency->currency_get;

                        $rate = currency_convert($providerCurrencyCode, $websiteCurrencyCode, $apiService->rate);

                        $sync_status = isset($apiService->sync_status) ? $apiService->sync_status : 0;
                        $sync_rate = isset($apiService->sync_rate) ? $apiService->sync_rate : 0;
                        $sync_min = isset($apiService->sync_min) ? $apiService->sync_min : 0;
                        $sync_max = isset($apiService->sync_max) ? $apiService->sync_max : 0;

                        $htmls .= '
                                <tr id="providerService-' . $apiService->service . '" style="padding:6px !important;">
                                    <input type="hidden" name="sync_status[' . $apiService->service . ']" value="'.$sync_status.'" />
                                    <input type="hidden" name="sync_rate[' . $apiService->service . ']" value="'.$sync_rate.'"  />
                                    <input type="hidden" name="sync_min[' . $apiService->service . ']" value="'.$sync_min.'"  />
                                    <input type="hidden" name="sync_max[' . $apiService->service . ']" value="'.$sync_max.'"  />
                                    <td style="padding:6px !important; text-align: center; vertical-align: middle;">
                                        <div class="delete_service" data-category_id="'.$category_id.'" data-service_id="'.$apiService->service.'">
                                            <span class="cross_span" ><i class="fas fa-times"></i></span>
                                        </div>
                                    </td>
                                    <td style="padding:6px !important;">
                                        <textarea name="service_name[' . $apiService->service . ']" class="form-control textarea-autosize" style="padding:6px !important;" rows="1">' . $apiService->name . '</textarea>
                                    </td>
                                    <td style="padding:6px !important;">
                                        <input type="text" oninput="resizeInput(this)" name="service_min[' . $apiService->service . ']" class="form-control textarea-autosize textarea_fix_size" value="'.$apiService->min.'"/>
                                    </td>
                                    <td style="padding:6px !important;">
                                        <input type="text" name="service_max[' . $apiService->service . ']" class="form-control textarea-autosize textarea_fix_size" value="'.$apiService->max.'"/>
                                    </td>
                                    <td style="padding:6px !important;">
                                        <textarea name="description[' . $apiService->service . ']" class="form-control textarea-autosize"  style="padding:6px !important;"autocomplete="off" rows="1">' . $apiService->desc . '</textarea>
                                    </td>
                                    <td style="padding:6px !important;">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <div class="input-group input-group-sm">
                                                    <span class="input-group-text" id="servicePriceCal_icon__' . $apiService->service . '"
                                                        data-id="servicelock-' . $apiService->service . '" data-service="' . $apiService->service . '">
                                                        <i class="fa-solid fa-unlock"></i>
                                                    </span>
                                                    <input type="text" class="services-import__price form-control textarea_fix_size smallbox_number"
                                                        id="servicePriceCal' . $apiService->service . '" data-rate="' . $rate . '" data-service="' . $apiService->service . '"
                                                        name="servicesList[' . $apiService->service . ']" value="' . $rate . '"
                                                        aria-describedby="servicePriceCal_icon__' . $apiService->service . '" style="margin-right: 5px;" />
                                                    <input type="hidden" class="servicesCate-' . $category_id . '" name="servicesCate[' . $apiService->service . ']" value="' . $category[$i]->to_cate . '">
                                                </div>
                                            </div>
                                            <div>
                                                <span>' . $rate . '</span>
                                            </div>
                                        </div>
                                    </td>
                                </tr>';
                    }
                }
            }

            $htmls .= '
                                </tbody>
                            </table>
                        </div>
                    </div>';
        }
        $htmls .= '
                </div>
            </div>';
        $htmls .= '
        </div>';

        return response()->json(['status' => '1', 'message' => Lang::get('lang.success'), 'data' => ['htmls' => $htmls]]);
    }

    public function import_services_store(Request $request)
    {
        $postdata = $request->post();
        // dd($postdata);
        $services     = $postdata["servicesList"];
        $category_dropdown_list_name     = $postdata["category_dropdown_list_name"];
        $category_name = Category::where(['category_id' => $category_dropdown_list_name, 'website_id' => WEBSITE_ID])->first();
        $names     = $postdata["service_name"];
        $mins     = $postdata["service_min"];
        $maxs     = $postdata["service_max"];
        $descs     = $postdata["description"];
        $services_cate = $postdata["servicesCate"];
        $provider_id  = $postdata["provider_id"];
        $percentage_increase = $postdata["percentage_increase"];
        $fixed_increase = $postdata["fixed_increase"];
        $sync_status = $postdata["sync_status"];
        $sync_rate = $postdata["sync_rate"];
        $sync_min = $postdata["sync_min"];
        $sync_max = $postdata["sync_max"];
        $sync_service_enable = $postdata["sync_service_enable"];

        $currency = current_currency();
        $conv_rate = $currency->currency_value;

        $provider = ServiceApi::where('id', $provider_id)->first();

        $apiServices  = smmapi_action(array('key' => $provider->api_key, 'action' => 'services'), $provider->api_url);
        $balance      = smmapi_action(array('key' => $provider->api_key, 'action' => 'balance'), $provider->api_url);

        // $apiServices = array_slice($apiServices, 0, 50);
        $rates = Currency::select(CURRENCY_TABLE . '.*')->get()->pluck('currency_value','currency_get')->toArray();
        $admin = PanelOrder::where('id', WEBSITE_ID)->first();
        $currency = Currency::where('currency_get', $admin->currency)->first();
        $admin_currency = $currency->currency_get;
        $user_currency = $balance->currency;
    
        if (count($services)) {
            foreach ($services as $service => $price) {
                foreach ($apiServices as $apiService) {
                    if ($apiService->dripfeed == 0) {
                        $apiService->dripfeed = 1;
                    } else {
                        $apiService->dripfeed = 2;
                    }
                    if ($service == $apiService->service && $service != 0) {
                        $cat = 0;
                        if ($services_cate[$service] == "-1") {
                            $check_category = Category::where(['category_name' => $apiService->category, 'website_id' => WEBSITE_ID])->first();
                            if (!empty($check_category)) {
                                $cat = isset($category_name) && $category_name->category_id ? $category_name->category_id : $check_category->category_id;
                            } else {
                                if (strpos(strtolower($apiService->category), 'instagram') !== false or strpos(strtolower($apiService->category), 'insta') !== false or strpos(strtolower($apiService->category), 'reel') !== false) {
                                    $icon = 2;
                                } else if (strpos(strtolower($apiService->category), 'twitter') !== false or strpos(strtolower($apiService->category), 'tweet') !== false) {
                                    $icon = 3;
                                } else if (strpos(strtolower($apiService->category), 'vkontakte') !== false or strpos(strtolower($apiService->category), 'vk') !== false) {
                                    $icon = 5;
                                } else if (strpos(strtolower($apiService->category), 'telegram') !== false) {
                                    $icon = 6;
                                } else if (strpos(strtolower($apiService->category), 'tiktok') !== false) {
                                    $icon = 7;
                                } else {
                                    $icon = 1;
                                }

                                $check_category = Category::where('website_id', WEBSITE_ID)->orderBy('category_line', 'DESC')->first();
                                $category_line = 1;
                                
                                if (!empty($check_category)) {
                                    $category_line = $check_category->category_line + 1;
                                }

                                $inCat = new Category();
                                $inCat->category_name = $apiService->category;
                                $inCat->category_line = $category_line;
                                $inCat->category_type = "2";
                                $inCat->category_secret = "2";
                                $inCat->category_icon = $icon;
                                $inCat->website_id = WEBSITE_ID;
                                $inCat->save();
                                
                                $cat = $inCat->category_id;
                            }
                        } else if ($services_cate[$service] == "-2") {
                            $check_category = Category::where(['category_name' => $apiService->category, 'website_id' => WEBSITE_ID])->first();
                            if (!empty($check_category)) {
                                $cat = isset($category_name) && $category_name->category_id ? $category_name->category_id : $check_category->category_id;
                            } else {

                                if (strpos(strtolower($apiService->category), 'instagram') !== false or strpos(strtolower($apiService->category), 'insta') !== false or strpos(strtolower($apiService->category), 'reel') !== false) {
                                    $icon = 2;
                                } else if (strpos(strtolower($apiService->category), 'twitter') !== false or strpos(strtolower($apiService->category), 'tweet') !== false) {
                                    $icon = 3;
                                } else if (strpos(strtolower($apiService->category), 'vkontakte') !== false or strpos(strtolower($apiService->category), 'vk') !== false) {
                                    $icon = 5;
                                } else if (strpos(strtolower($apiService->category), 'telegram') !== false) {
                                    $icon = 6;
                                } else if (strpos(strtolower($apiService->category), 'tiktok') !== false) {
                                    $icon = 7;
                                } else {
                                    $icon = 1;
                                }
                                
                                $check_category = Category::where('website_id', WEBSITE_ID)->orderBy('category_line', 'DESC')->first();
                                $category_line = 1;
                                if (!empty($check_category)) {
                                    $category_line = $check_category->category_line + 1;
                                }

                                $inCat = new Category();
                                $inCat->category_name = $apiService->category;
                                $inCat->category_line = $category_line;
                                $inCat->category_type = "1";
                                $inCat->category_secret = "2";
                                $inCat->category_icon = $icon;
                                $inCat->website_id = WEBSITE_ID;
                                $inCat->save();
                                
                                $cat = $inCat->category_id;
                            }
                        } else if ($services_cate[$service] == "0") {
                            $cat = "0";
                        } else {
                            $cat = $services_cate[$service];
                        }
                        
                        $api_service_rate = $apiService->rate;
                        if($admin_currency != $user_currency){
                            // $api_service_rate = convertCurrency($apiService->rate, $admin_currency, $user_currency, $rates);
                            $api_service_rate = convertCurrency($api_service_rate, $user_currency, $admin_currency, $rates);
                        }

                        $detail["min"] = $apiService->min;
                        $detail["max"] = $apiService->max;
                        $detail["rate"] = $api_service_rate;
                        $detail["currency"] = $admin_currency;
                        $detail["refill"] = $apiService->refill;
                        $detail["sync_rate"] = isset($sync_service_enable) && $sync_service_enable == 1 ? 1 : $sync_rate[$service];
                        $detail["sync_min"] = isset($sync_service_enable) && $sync_service_enable == 1 ? 1 : $sync_min[$service];
                        $detail["sync_max"] = isset($sync_service_enable) && $sync_service_enable == 1 ? 1 : $sync_max[$service];
                        $detail["sync_status"] = isset($sync_service_enable) && $sync_service_enable == 1 ? 1 : $sync_status[$service];
                        $detail["percent_inc"] = $percentage_increase;
                        $detail["fixed_inc"] = $fixed_increase;

                        $package = serviceTypeGetList($apiService->type);
                        //$package= servicePackageType($apiService->type);
                        $name2 = $names[$service];
                        $min = $mins[$service];
                        $max = $maxs[$service];

                        if (empty($apiService->refill)) {
                            $apiService->refill = 0;
                        }

                        $now_service_id = 1;
                        $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();
                        if (!empty($last_service)) {
                            $now_service_id = $last_service->website_service_id + 1;
                        }

                        $siteSettings = DB::connection('mysql')->table('settings')->where('website_id', WEBSITE_ID)->first();

                        if ($siteSettings->site_currency == "INR") {
                            if ($provider->currency != "INR") {
                                $price1 = $price * $conv_rate;
                            }

                            if ($package == 11) {
                            } else {
                                $package = $package == "" ? 1 : $package;
                            }
                            
                            $inService = new Services();
                            $inService->website_service_id = $now_service_id;
                            $inService->service_api = $provider_id;
                            $inService->api_service = $service;
                            $inService->api_detail = json_encode($detail);
                            $inService->category_id = $cat;
                            $inService->service_line = 1;
                            $inService->service_type = 2;
                            $inService->service_package = $package;
                            $inService->service_name = $name2;
                            $inService->service_price = $price;
                            $inService->service_min = $min;
                            $inService->service_max = $max;
                            $inService->service_refill = isset($apiService->refill) && $apiService->refill == true ? 1 : 0;
                            $inService->service_cancel = isset($apiService->cancel) && $apiService->cancel == true ? 1 : 0;
                            $inService->service_dripfeed = $apiService->dripfeed;
                            $inService->service_description = $descs[$service];
                            $inService->website_id = WEBSITE_ID;
                            $inService->save();

                        } else {
                            $price = str_replace(',', '', $price);

                            if ($provider->currency == "INR") {
                                $foo = $price / $conv_rate;

                                $formatted_price = round($foo, 4);
                            } elseif ($provider->currency == "EUR") {
                                $foo = $price * 1.13;
                                $formatted_price = round($foo, 4);
                            } else {
                                $formatted_price = $price;
                            }

                            $foo = $price / $conv_rate;

                            $formatted_price = round($foo, 4);

                            if ($package == 11) {
                            } else {
                                $package = $package == "" ? 1 : $package;
                            }

                            $inService = new Services();
                            $inService->website_service_id = $now_service_id;
                            $inService->service_api = $provider_id;
                            $inService->api_service = $service;
                            $inService->api_detail = json_encode($detail);
                            $inService->category_id = $cat;
                            $inService->service_line = 1;
                            $inService->service_type = 2;
                            $inService->service_package = $package;
                            $inService->service_name = $name2;
                            $inService->service_price = $formatted_price;
                            $inService->service_min = $min;
                            $inService->service_max = $max;
                            // $inService->service_refill = $apiService->refill;
                            $inService->service_refill = isset($apiService->refill) && $apiService->refill == true ? 1 : 0;
                            $inService->service_cancel = isset($apiService->cancel) && $apiService->cancel == true ? 1 : 0;
                            $inService->service_dripfeed = $apiService->dripfeed;
                            $inService->service_description = $descs[$service];
                            $inService->website_id = WEBSITE_ID;
                            $inService->save();
                        }
                        $last_service = Services::where('website_id', WEBSITE_ID)->orderBy('service_id', 'DESC')->first();

                        $iddd = 1;
                        if (!empty($last_service)) {
                            $iddd = $last_service->website_service_id;
                        }

                        $msg = "<strong><b>New service added</b></strong></br> #" . $iddd . " - '" . $name2;
                        $inServiceUpd = new ServiceUpdates();
                        $inServiceUpd->service_id = $iddd;
                        $inServiceUpd->update_msg = $msg;
                        $inServiceUpd->update_date = date("Y-m-d");
                        $inServiceUpd->website_id = WEBSITE_ID;
                        $inServiceUpd->save();
                    }
                }
            }

            return response()->json(['status' => '1', 'message' => Lang::get('lang.service_import_success')]);
        } else {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.select_service_at_least_one')]);
        }
    }


    public function update_services_multi_action(Request $request)
    {
        $serviceIds = $request->input('service_ids');
        $action = $request->input('status');
        $cate_id = $request->input('category_id');
        $all_category_ids = $request->input('all_category_ids');

        if ($action == "active" || $action == "deactive") {
            $type = ($action == "active") ? 2 : 1;

            foreach ($serviceIds as $id) {
                Services::where('service_id', $id)
                    ->where('website_id', WEBSITE_ID)
                    ->update(['service_type' => $type]);
            }
        } elseif ($action == "del_price") {
            foreach ($serviceIds as $id) {
                DB::table(CLIENT_PRICE_TABLE)
                    ->where('service_id', $id)
                    ->where('website_id', WEBSITE_ID)
                    ->delete();
            }
        } elseif ($action == "del_service") {
            foreach ($serviceIds as $id) {
                $orderCount = Order::where('website_id', WEBSITE_ID)->where('service_id', $id)->count();
                if ($orderCount === 0) {
                    DB::table(SERVICES_TABLE)
                        ->where('service_id', $id)
                        ->where('website_id', WEBSITE_ID)
                        ->delete();
                }
            }
        } elseif ($action == "del_categories") {
            foreach ($all_category_ids as $id) {
                $services = Services::where('website_id', WEBSITE_ID)->where('category_id', $id);
                if ($services->count() == 0) {
                    $services->delete();
                    Category::where('website_id', WEBSITE_ID)->where('category_id', $id)->delete();
                }
            }
        } elseif ($action == "assign_cat") {
            foreach ($serviceIds as $id) {
                Services::where('service_id', $id)
                    ->where('website_id', WEBSITE_ID)
                    ->update(['category_id' => $cate_id]);
            }
        }

        return response()->json(['message' => 'Request processed successfully']);
    }

    public function show_edit_category_action_form(Request $request)
    {
        $id = $request->input('catId');

        $category = Category::where('category_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        $icons = SocialIcons::all();

        return response()->json([
            'content' => view('admin.services.edit_category_action_modal', compact('category', 'icons'))->render(),
            'title' => 'Edit Category'
        ]);
    }

    public function update_category(Request $request)
    {
        $category_id = $request->input('catId');

        $category = Category::where('category_id', $category_id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($category)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $validatedData = $request->validate([
            'name' => 'required|string',
            'secret' => 'required',
            'icon' => 'required',
            'custom_icon' => 'required_if:icon,-1'
        ]);

        $category->category_name = $validatedData['name'];
        $category->category_secret = $validatedData['secret'];
        $category->category_icon = $validatedData['icon'];
        $category->custom_icon_link = $validatedData['custom_icon'] ?? '';

        try {
            $category->update();
            return response()->json(['success' => 'true', 'message' => 'Category Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function update_category_status(Request $request)
    {
        $category_id = $request->input('catId');

        $category = Category::where('category_id', $category_id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($category)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        if ($category->category_type == 1) {
            $category->category_type = 2;
        } else {
            $category->category_type = 1;
        }

        try {
            $category->update();
            return response()->json(['success' => 'true', 'message' => 'Category Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function delete_category(Request $request)
    {
        $category_id = $request->input('catId');

        try {
            $services = Services::where('category_id', $category_id);

            if ($services->count() > 0) {
                return response()->json(['success' => 'false', 'message' => 'Category cannot be deleted!']);
            }

            $category = Category::where('category_id', $category_id)
                ->where('website_id', WEBSITE_ID)
                ->delete();

            $servicesDeleted = $services->delete();

            return response()->json(['success' => true, 'message' => 'Category Deleted Successfully!']);
            
        } catch (Exception $e) {
            return response()->json(['success' => false, 'message' => 'Something went to wrong!']);
        }
    }

    public function add_service_name_modal(Request $request)
    {
        $id = $request->input('id');

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.services.add_service_name_modal', compact('service'))->render(),
            'title' => 'Edit Service Name'
        ]);
    }

    public function update_service_name(Request $request)
    {
        $id = $request->input('id');

        $validator = Validator::make($request->all(), [
            'name' => 'required|string',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'message' => $validator->errors()->first()
            ]);
        }

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($service)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }


        $service->service_name = $request->input('name');

        try {
            $service->update();
            return response()->json(['success' => 'true', 'message' => 'Service Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function add_service_min_modal(Request $request)
    {
        $id = $request->input('id');

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.services.add_service_min_modal', compact('service'))->render(),
            'title' => 'Edit Service Min'
        ]);
    }

    public function update_service_min(Request $request)
    {
        $id = $request->input('id');

        $validator = Validator::make($request->all(), [
            'min' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'message' => $validator->errors()->first()
            ]);
        }

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($service)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }


        $service->service_min = $request->input('min');

        try {
            $service->update();
            return response()->json(['success' => 'true', 'message' => 'Service Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function add_service_max_modal(Request $request)
    {
        $id = $request->input('id');

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.services.add_service_max_modal', compact('service'))->render(),
            'title' => 'Edit Service Max'
        ]);
    }

    public function update_service_max(Request $request)
    {
        $id = $request->input('id');

        $validator = Validator::make($request->all(), [
            'max' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'message' => $validator->errors()->first()
            ]);
        }

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($service)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
        $service->service_max = $request->input('max');

        try {
            $service->update();
            return response()->json(['success' => 'true', 'message' => 'Service Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function add_service_price_modal(Request $request)
    {
        $currency = current_currency();
        $id = $request->input('id');

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        $service->service_price = getCurrentCurrencyExchnage($service->service_price, $currency->currency_value);

        return response()->json([
            'content' => view('admin.services.add_service_price_modal', compact('service'))->render(),
            'title' => 'Edit Service Price'
        ]);
    }

    public function update_service_price(Request $request)
    {
        $id = $request->input('id');

        $validator = Validator::make($request->all(), [
            'price' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'message' => $validator->errors()->first()
            ]);
        }

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($service)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $currency = current_currency();

        //dd($currency);
        // $service->service_price = $request->input('price') / $currency->currency_value;

        $service->service_price = $request->input('price');

        try {
            $service->update();
            return response()->json(['success' => 'true', 'message' => 'Service Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function add_service_description_modal(Request $request)
    {
        $id = $request->input('id');

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.services.add_service_description_modal', compact('service'))->render(),
            'title' => 'Edit Service Description'
        ]);
    }

    public function update_service_description(Request $request)
    {
        $id = $request->input('id');

        $validator = Validator::make($request->all(), [
            'description' => 'required',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'success' => "false",
                'message' => $validator->errors()->first()
            ]);
        }

        $service = Services::where('service_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($service)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $service->service_description = $request->input('description');

        try {
            $service->update();
            return response()->json(['success' => 'true', 'message' => 'Service Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function update_service_lines(Request $request)
    {
        $services = $request->input('services');
        $categories = $request->input('categories');
        // $service_id = $request->input('service_id');
        // $category_id = $request->input('category_id');

        try {
            if(isset($services)){
                foreach ($services as $service) {
                    if (isset($service["catId"], $service["serviceId"], $service["line"])) {
                        Services::where('category_id', $service["catId"])
                            ->where('service_id', $service["serviceId"])
                            ->where('website_id', WEBSITE_ID)
                            ->update([
                                'service_line' => $service["line"],
                            ]);
                    }
                }
            }
            if(isset($categories)){
                foreach ($categories as $cat) {
                    Category::where('category_id', $cat["catId"])
                        ->update([
                            'category_line' => $cat["line"],
                        ]);
                }
            }
            return response()->json(['message' => 'Services line updated successfully', 'success' => true]);
        } catch (Exception $e) {
            return response()->json(['message' => 'Something went wrong!!!', 'success' => false]);
        }
    }

    public function show_edit_category_line_form(Request $request)
    {
        $id = $request->input('catId');

        $category = Category::where('category_id', $id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        return response()->json([
            'content' => view('admin.services.edit_category_line_modal', compact('category'))->render(),
            'title' => 'Edit Category Line'
        ]);
    }

    public function update_category_line(Request $request)
    {
        $category_id = $request->input('catId');

        $category = Category::where('category_id', $category_id)
            ->where('website_id', WEBSITE_ID)
            ->first();

        if (empty($category)) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }

        $validatedData = $request->validate([
            'category_line' => 'required|numeric|min:1',
        ]);

        $category->category_line = $validatedData['category_line'];

        try {
            $category->update();
            return response()->json(['success' => 'true', 'message' => 'Category Line Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }
}
