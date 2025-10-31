<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Http\Request;
use App\Models\Setting;
use App\Models\PaymentMethod;
use App\Models\PaymentMethodDetail;
use App\Models\PaymentBonuses;
use App\Models\TicketAutoReplies;
use App\Models\Notices;
use App\Models\NoticeViews;
use App\Models\ServiceApi;
use App\Models\SignupSocialFields;
use App\Http\Controllers\Controller;
use App\Models\Clients;
use App\Models\PanelOrder;
use App\Models\User;
use Exception;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Yajra\DataTables\Facades\DataTables;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use PragmaRX\Google2FA\Google2FA;

class SettingsController extends Controller
{
    protected $data = [];

    public function __construct()
    {
        $this->data['route'] = 'general'; // for general settings
    }
    
    public function generalSetting()
    {
        $access = Session::get('access');
        $access = json_decode($access);
        $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();

        if(isset($access->settings_general) && $access->settings_general == 1){
            $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
            if($user->google2fa_secret != null && $user->qrCode != null){
                $qrCode = $user->qrCode;
                $secret = $user->google2fa_secret;
                return view('admin.settings.general.index', compact('settingModel','qrCode','secret'));
            }else{
                $google2fa = new Google2FA();
                $secretKey = $google2fa->generateSecretKey();
                
                $qrCodeUrl = $google2fa->getQRCodeUrl(
                    config('app.name'),
                    $user->email,
                    $secretKey
                );
                
                // $qrCodeImage = \QrCode::size(200)->generate($qrCodeUrl);
                $qrCodeImage = 'data:image/svg+xml;base64,' . base64_encode(\QrCode::size(200)->generate($qrCodeUrl));
    
                $user->google2fa_secret = $secretKey;
                $user->qrCode = $qrCodeImage;
                $user->save();

                $qrCode = $user->qrCode;
                $secret = $user->google2fa_secret;
    
                return view('admin.settings.general.index', compact('settingModel','qrCode','secret'));
            }
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function updateGeneralSetting(Request $request)
    {
        $data = $request->all();
       
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();

        if ($request->hasFile('general_site_logo')) {
            $request->validate([
                'general_site_logo' => 'required|max:10000'
            ]);
            $image = $request->file('general_site_logo');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $file_path = public_path('images');
            if (!file_exists($file_path)) {
                mkdir($file_path, 0777, true);
            }
            $logoFilePath = public_path('images/' . $settingModel->site_logo);
            if (File::exists($logoFilePath)) {
                File::delete($logoFilePath);
            }
            $image->move($file_path, $name);
            $settingModel->site_logo = $name;
        }

        if ($request->hasFile('general_site_favicon')) {
            $request->validate([
                'general_site_favicon' => 'required|max:10000'
            ]);
            $image = $request->file('general_site_favicon');
            $name = time() . '.' . $image->getClientOriginalExtension();
            $file_path = public_path('images');
            if (!file_exists($file_path)) {
                mkdir($file_path, 0777, true);
            }
            $favIconPath = public_path('images/' . $settingModel->favicon);
            if (File::exists($favIconPath)) {
                File::delete($favIconPath);
            }
            $image->move($file_path, $name);
            $settingModel->favicon = $name;
        }

        $settingModel->website_id = WEBSITE_ID;
        $settingModel->site_maintenance = $data['general_maintenance_mode'];
        // $settingModel->resetpass_page = $data['general_i_forgot_my_password'];
        // $settingModel->resetpass_sms = $data['general_send_my_password_to_my_phone'];
        $settingModel->resetpass_email = $data['general_send_my_password_to_my_mail'];
        $settingModel->site_name = $data['general_panel_name'];
        $settingModel->recaptcha = $data['general_recaptcha'];
        $settingModel->recaptcha_secret = $data['general_recaptcha_secret_key'];
        $settingModel->recaptcha_key = $data['general_recaptcha_site_key'];
        $settingModel->ticket_system = $data['general_support_system'];
        $settingModel->register_page = $data['general_registration_page'];
        $settingModel->service_list = $data['general_service_list'];
        // $settingModel->service_speed = isset($data['general_service_speed_indicator']) ? isset($data['general_service_speed_indicator']) : 1;
        // $settingModel->service_updates_modal = $data['general_service_updates_modal'];
        // $settingModel->custom_footer = $data['general_footer_codes'];
        // $settingModel->custom_header = $data['general_header_codes'];
        $settingModel->currency_separator = $data['general_currency_separator'];
        $settingModel->decimal_separator = $data['general_decimal_separator'];
        $settingModel->currency_rounding = $data['general_rates_rounding'];
        $settingModel->service_fromat_type = $data['general_services_list_format'];
        $settingModel->service_format = isset($data['general_custom_list_format']) ? $data['general_custom_list_format'] : "";
		$settingModel->terms_policy = isset($data['terms_policy']) ? $data['terms_policy'] : "";
        $settingModel->homepage_title = isset($data['general_homepage_title']) ? $data['general_homepage_title'] : 'Best SMM Panel';
        $settingModel->homepage_desc = isset($data['general_homepage_desc']) ? $data['general_homepage_desc'] : 'Fully automated & cheap SMM services with super fast delivery.';
        $settingModel->new_order_comman_search = isset($data['new_order_comman_search']) ? $data['new_order_comman_search'] : 'off';
        $settingModel->max_open_tickets   = $request->max_open_tickets;
        $settingModel->register_page_terms = isset($request->register_page_terms) && $request->register_page_terms == 1 ? 1 : 0;
        if ($settingModel->update()) {
            return redirect()
                ->route('admin.general')
                ->with('success', 'General setting saved successfully!');
        }
    }

    public function SEOSetting(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->settings_seo) && $access->settings_seo == 1){
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
        return view('admin.settings.seo.index', compact('settingModel'));
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function updateSEOSetting(Request $request)
    {
        $data = $request->all();
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
        $settingModel->site_seo = $data['site_seo'];
        $settingModel->site_title = $data['site_title'];
        $settingModel->site_keywords = $data['site_keywords'];
        $settingModel->site_description = $data['site_description'];
        if ($settingModel->update()) {
            return redirect()
                ->route('admin.seo')
                ->with('success', 'SEO setting saved successfully!');
        } else {
            return redirect()
                ->route('admin.seo')
                ->with('error', 'SEO setting could not be saved.');
        }
    }

    public function paymentMethods(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->settings_payment_method) && $access->settings_payment_method == 1){
        if ($request->ajax()) {
            $search = $request->search;
            $methodList = PaymentMethodDetail::select("*")
                ->join("payment_methods", "payment_methods.id", "=", "payment_methods_details.method_id")
                ->where("payment_methods_details.website_id", WEBSITE_ID)
                ->when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('payment_methods.method_name', 'LIKE', "%$search%")
                        ->orWhere('payment_methods.id', 'LIKE', "%$search%");
                    });
                })
                ->orderBy('payment_methods_details.method_line', 'asc')
                ->get();

            return DataTables::of($methodList)
                ->addColumn('method_id', function ($row) {
                    return $row->method_id;
                })
                ->addColumn('method_line', function ($row) {
                    return $row->method_line;
                })
                ->addColumn('method_name', function ($row) {
                    return (!empty($row->method_name)) ? $row->method_name : '';
                })
                ->addColumn('name', function ($row) {
                    return (!empty($row->method_name)) ? $row->method_name : '';
                })
                ->addColumn('method_min', function ($row) {
                    return (!empty($row->method_min)) ? $row->method_min : '';
                })
                ->addColumn('method_max', function ($row) {
                    return (!empty($row->method_max)) ? $row->method_max : '';
                })
                ->addColumn('status', function ($row) {
                    $method_type = '';
                    // if ($row->method_type == "2") {
                    //     $method_type = 'Enabled';
                    // } else {
                    //     $method_type = 'Desabled';
                    // }
                    // $method_type = "<div class='form-check form-switch'><input class='form-check-input' type='checkbox' role='switch' id='switch_" . $row->id . "'><label class='form-check-label' for='switch_" . $row->id . "'>Toggle</label></div>";
                    // return $method_type;
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';
                    return $btn; 
                })
                ->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';
                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 table-dropdown" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="' . $row->id . '">Edit Payment</a>';
                    $btn .= '</div>';
                    $btn .= '</div>';
                    return $btn;
                })
                ->addColumn('action_1', function ($row) {
                    $method_type = false;
                    if ($row->method_type == "2") {
                        $method_type = true;
                    }
                    $checked = $method_type ? 'checked' : '';
                    $btn = '<div class="form-check form-switch">
                            <input class="form-check-input toggle-switch" type="checkbox" role="switch" data-id="' . $row->id . '" id="switch_' . $row->id . '" ' . $checked . '>
                            <label class="form-check-label" for="switch_' . $row->id . '"></label>
                        </div>';
                    return $btn;
                })
                // ->addColumn('allow_disallow', function ($row) {
                //     $btn = '<a href="javascript:void(0);" class="action-btn opacity_1" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end"><i class="fas fa-ellipsis-v"></i></a>';
                //     $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 table-dropdown" data-kt-menu="true">';
                //     $btn .= '<div class="menu-item px-3">';
                //     $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="' . $row->id . '">Allow for all users</a>';
                //     $btn .= '</div>';
                //     $btn .= '<div class="menu-item px-3">';
                //     $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="' . $row->id . '">Disallow for all users</a>';
                //     $btn .= '</div>';
                //     $btn .= '</div>';
                //     return $btn;
                // })
                ->rawColumns(['action', 'method_name', 'name', 'method_min', 'method_max', 'method_line', 'method_id', 'action_1','allow_disallow'])
                ->make(true);
        }
        return view('admin.settings.payment-methods.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function editPaymentMethodModel(Request $request)
    {
        $id = $request->id;
        $htmls = '';

        $payment_method = PaymentMethodDetail::select("*")
            ->join("payment_methods", "payment_methods.id", "=", "payment_methods_details.method_id")
            ->where("payment_methods.id", $id)
            ->where("payment_methods_details.website_id", WEBSITE_ID)
            ->first();
  
        $method_extras = $payment_method->method_extras;
        
        $htmls = view('admin.settings.payment-methods.edit_payment_method', compact('payment_method', 'method_extras'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function addPaymentMethodModel(Request $request)
    {
        $id = $request->id;
        $htmls = '';
        $methodList = PaymentMethod::select(PAYMENT_METHOD_TABLE . '.*')->orderBy("method_name", "ASC")->get();
        $currency = DB::connection('primary')->table('currency')->get()->pluck('currency_get')->toArray();
        $methodListData = [];
        $currencies = [
            "USD", "INR", "EUR", "AFN", "ALL", "AMD", "ANG", "AOA", "ARS", "AUD", 
            "AWG", "DZD", "AZN", "BAM", "BBD", "BDT", "BGN", "BHD", "BIF", "BMD", 
            "BND", "BOB", "BRL", "BSD", "BTN", "BWP", "BYN", "BZD", "CAD", "CDF", 
            "CHF", "CLP", "KHR", "CNY", "COP", "KMF", "CRC", "CUP", "CVE", "CZK", 
            "XAF", "DJF", "DKK", "DOP", "EGP", "ERN", "ETB", "XCD", "FJD", "FKP", 
            "FOK", "GBP", "GEL", "GGP", "GHS", "GIP", "GMD", "GNF", "GTQ", "GYD", 
            "HKD", "HNL", "HRK", "HTG", "HUF", "IDR", "ILS", "IMP", "IQD", "IRR", 
            "ISK", "JEP", "JMD", "JOD", "JPY", "KES", "KGS", "KRW", "KWD", "KYD", 
            "KZT", "LAK", "LBP", "LRD", "LSL", "LYD", "MAD", "MDL", "MGA", "MKD", 
            "MMK", "MNT", "MOP", "MRU", "MUR", "MVR", "MWK", "MXN", "MYR", "MZN", 
            "NAD", "NGN", "NIO", "NOK", "NPR", "NZD", "OMR", "PAB", "PEN", "PGK", 
            "PHP", "PKR", "PLN", "PYG", "QAR", "RON", "RUB", "RWF", "SAR", "SBD", 
            "SCR", "SDG", "SEK", "SGD", "SHP", "SLE", "SLL", "SOS", "SRD", "SSP", 
            "LKR", "STN", "SYP", "SZL", "ZAR", "RSD", "THB", "TJS", "TMT", "TND", 
            "TOP", "TRY", "TTD", "TVD", "TWD", "TZS", "UAH", "UGX", "UYU", "UZS", 
            "VES", "VND", "VUV", "WST", "XOF", "YER", "ZMW", "ZWL", "AED", "BTC", 
            "LTC", "ETH", "XRP", "BCH", "DASH", "DOGE", "USDT", "TRX", "BNB", 
            "ADA", "SOL", "SHIB", "DOT", "AVAX", "MATIC", "LINK", "XMR", "ZEC", 
            "NEO", "ETC"
        ];
        foreach ($methodList as $method) {
            $payment_methods = PaymentMethod::select('*')
                ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
                ->where(['payment_method_detail.website_id' => WEBSITE_ID])
                ->where(['payment_method_detail.method_id' => $method->id])
                ->first();
            
            $allowedCurrencies = explode(',', $method->currency_id);
            foreach ($currencies as $currency) {
                if (in_array($currency, $allowedCurrencies)) {
                    $isChecked = "";
                    if (!empty($payment_methods)) {
                        $isChecked = "checked";
                    }
                    $methodListData[$currency][] = [
                        'id' => $method->id,
                        'method_name' => $method->method_name,
                        'isChecked' => $isChecked,
                    ];
                }
            }
        }

        // foreach ($methodList as $key => $value) {
        //     $payment_methods = PaymentMethod::select('*')
        //         ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
        //         ->where(['payment_method_detail.website_id' => WEBSITE_ID])
        //         ->where(['payment_method_detail.method_id' => $value->id])
        //         ->first();

        //     $isChecked = "";
        //     if (!empty($payment_methods)) {
        //         $isChecked = "checked";
        //     }
        //     $methodListData[] = array(
        //         'id'          => $value->id,
        //         'method_name' => $value->method_name,
        //         'isChecked'   => $isChecked
        //     );
        // }
        // dd($methodListData);
        $htmls = view('admin.settings.payment-methods.add_payment_method', compact('methodListData'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function storeAddPaymentMethodModel(Request $request)
    {
        $postdata = $request->post();
        $payment_method_id = $postdata['payment_method'];
        $check_payment_method_detail = PaymentMethodDetail::where(['method_id' => $payment_method_id, 'website_id' => WEBSITE_ID])->first();
        if (empty($check_payment_method_detail)) {

            $method = PaymentMethod::where('id', $payment_method_id)->first();

            $method_line = 1;
            $methodList = PaymentMethod::select('*')
                ->where('payment_method_detail_table.website_id', WEBSITE_ID)
                ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail_table', 'payment_method_detail_table.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
                ->orderBy('payment_method_detail_table.method_line', 'DESC')
                ->first();
            if (!empty($methodList)) {
                $method_line = $methodList->method_line + 1;
            }
            unset($postdata['_token']);
            unset($postdata['_method']);
            unset($postdata['payment_method_id']);

            $payment_method_detail = new PaymentMethodDetail();
            $payment_method_detail->method_id = $payment_method_id;
            $payment_method_detail->website_id = WEBSITE_ID;
            $payment_method_detail->method_line = $method_line;
            $payment_method_detail->method_min = 1;
            $payment_method_detail->method_max = 1000;
            $payment_method_detail->method_type = 1;
            // $payment_method_detail->method_extras = json_encode(['method_type' => "1", 'name' => $method->method_name, 'min' => "1", "max" => "1000"]);
            $payment_method_detail->save();
        }
        return response()->json(['status' => 1, 'message' => Lang::get('lang.success')]);
    }

    public function updatePaymentMethodModel(Request $request)
    {
        $postdata = $request->post();
        $payment_method_id = $postdata['payment_method_id'];
        $payment_method_detail = PaymentMethodDetail::where(['method_id' => $payment_method_id, 'website_id' => WEBSITE_ID])->first();
        $payment_method_detail->method_min = $postdata['min'];
        $payment_method_detail->method_max = $postdata['max'];
        $payment_method_detail->method_type = $postdata['method_type'];
        // $payment_method_detail->checkout_currency = $postdata['checkout_currency'];
        unset($postdata['_token']);
        unset($postdata['_method']);
        unset($postdata['payment_method_id']);
        // dd(json_encode($postdata));
        $payment_method_detail->method_extras = $postdata;
        $payment_method_detail->save();
        return response()->json(['status' => 1, 'message' => Lang::get('lang.success')]);
    }

    //sifted this code to updatemodule fuunction 

    // public function affiliateSetting(Request $request)
    // {
    //     $access = Session::get('access');
    //     $access = json_decode($access);

    //     if(isset($access->settings_affiliate) && $access->settings_affiliate == 1){
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    //     return view('admin.settings.affiliate.index', compact('settingModel'));
    // }else{
    //     return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    // }
    // }

    // public function updateaffiliateSetting(Request $request)
    // {
    //     $data = $request->all();
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    //     $settingModel->affiliate_commission = $data['affiliate_commission'];
    //     $settingModel->affiliate_payout = $data['affiliate_payout'];
    //     $settingModel->affiliate_payout_type = $data['affiliate_payout_type'];
    //     if ($settingModel->update()) {
    //         // return redirect()->route('admin.affiliateSetting')->with('success', "Affiliate setting saved successful.");
    //         toastr()->success('Affiliate setting saved successful.');
    //         return redirect()->route('admin.affiliateSetting');
    //     }else{
    //         toastr()->error('Affiliate setting not saved successful.');
    //         return redirect()->route('admin.affiliateSetting');
    //     }
    // }
    

    // public function childPanelSetting(Request $request)
    // {
    //     $access = Session::get('access');
    //     $access = json_decode($access);
    //     $panelDetails = PanelOrder::find(WEBSITE_ID);

    //     if(isset($access->settings_child_panel) && $access->settings_child_panel == 1 && $panelDetails->type != 'child'){
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    //     return view('admin.settings.child-panel.index', compact('settingModel'));
    // }else{
    //     return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    // }
    // }

    // public function updatechildPanelSetting(Request $request)
    // {
    //     $data = $request->all();
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    //     $settingModel->childpanel_price = $data['childpanel_price'];
    //     if ($settingModel->update()) {
    //         // return redirect()->route('admin.childPanelSetting')->with('success', "Child Panel setting saved successful.");
    //         toastr()->success('Child Panel setting saved successful.');
    //         return redirect()->route('admin.childPanelSetting');
    //     }
    // }

    public function settingBonuses(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->settings_bonuses) && $access->settings_bonuses == 1){
        if ($request->ajax()) {
            $search = $request->search;
            $bonusList = PaymentBonuses::where('payments_bonus.website_id', WEBSITE_ID)
                ->join('payment_methods', 'payment_methods.id', '=', 'payments_bonus.bonus_method')
                ->when($search, function ($query, $search) {
                    return $query->where(function ($q) use ($search) {
                        $q->where('payment_methods.method_name', 'LIKE', "%$search%");
                    });
                })
                ->orderBy("payment_methods.id", "DESC")
                ->get();
            return DataTables::of($bonusList)
                ->addIndexColumn()
                ->addColumn('method_name', function ($row) {
                    return (!empty($row->method_name)) ? $row->method_name : '';
                })->addColumn('bonus_from', function ($row) {
                    return (!empty($row->bonus_from)) ? $row->bonus_from : '';
                })->addColumn('bonus_amount', function ($row) {
                    return (!empty($row->bonus_amount)) ? $row->bonus_amount : '';
                })->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';
                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 table-dropdown" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="' . $row->bonus_id . '">Edit Bonuses</a>';
                    $btn .= '</div>';
                    $btn .= '</div>';
                    return $btn;
                })->rawColumns(['action', 'method_name', 'bonus_from', 'bonus_amount'])
                ->make(true);
        }
        return view('admin.settings.bonuses.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function addBonusesModel(Request $request)
    {
        $id = $request->id;
        $htmls = '';
        $methodList = PaymentMethod::select('*')->join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.website_id", WEBSITE_ID)->get();

        $htmls = view('admin.settings.bonuses.add', compact('methodList'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function storeBonuses(Request $request)
    {
        $paymentBonuses = new PaymentBonuses();
        $paymentBonuses->website_id = WEBSITE_ID;
        $paymentBonuses->bonus_method = $request->method_type;
        $paymentBonuses->bonus_from = $request->from;
        $paymentBonuses->bonus_amount = $request->amount;
        $paymentBonuses->bonus_type = 2;

        if ($paymentBonuses->save()) {
            // return redirect()->route('admin.settingBonuses')->with('success', "Bonuses saved successful.");
            toastr()->success('Bonuses saved successful.');
            return redirect()->route('admin.settingBonuses');
        }else{
            toastr()->error('Bonuses not saved successful.');
            return redirect()->route('admin.settingBonuses');
        }
    }

    public function editBonusesModel(Request $request)
    {
        $id = $request->id;
        $htmls = '';
        $methodList = PaymentMethod::select('*')->join("payment_methods_details", "payment_methods_details.method_id", "=", "payment_methods.id")
            ->where("payment_methods_details.website_id", WEBSITE_ID)->get();
        $paymentBonuses = PaymentBonuses::where("bonus_id", $request->id)->first();
        $htmls = view('admin.settings.bonuses.edit', compact('methodList', 'paymentBonuses'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function updateBonuses(Request $request)
    {
        $paymentBonuses = PaymentBonuses::where("bonus_id", $request->id)->first();
        $paymentBonuses->bonus_method = $request->method_type;
        $paymentBonuses->bonus_from = $request->from;
        $paymentBonuses->bonus_amount = $request->amount;
        $paymentBonuses->bonus_type = 2;
        $paymentBonuses->bonus_id = $request->id;

        if ($paymentBonuses->update()) {
            // return redirect()->route('admin.settingBonuses')->with('success', "Bonuses saved successful.");
            toastr()->success('Bonuses saved successful.');
            return redirect()->route('admin.settingBonuses');
        }else{
            toastr()->error('Bonuses not saved successful.');
            return redirect()->route('admin.settingBonuses');
        }
    }

    // public function ticketsSetting(Request $request)
    // {
    //     $access = Session::get('access');
    //     $access = json_decode($access);

    //     if(isset($access->settings_ticket_settings) && $access->settings_ticket_settings == 1){
    //     $replies = TicketAutoReplies::where("website_id", WEBSITE_ID)->first();
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    //     return view('admin.settings.tickets.index', compact('settingModel', 'replies'));
    // }else{
    //     return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    // }
    // }

    // public function updateTicketsSetting(Request $request)
    // {
    //     // $replies = TicketAutoReplies::where("website_id", WEBSITE_ID)->first();

    //     // if( empty( $replies ) ) {
    //     //     $ticketAutoReplies = new TicketAutoReplies();
    //     //     $ticketAutoReplies->order_refill = $request->order_refill;
    //     //     $ticketAutoReplies->order_cancel = $request->order_cancel;
    //     //     $ticketAutoReplies->order_speedup = $request->order_speedup;
    //     //     $ticketAutoReplies->order_restart = $request->order_restart;
    //     //     $ticketAutoReplies->order_not_started = $request->order_not_started;
    //     //     $ticketAutoReplies->order_false_completed = $request->order_false_completed;
    //     //     $ticketAutoReplies->order_others = $request->order_others;
    //     //     $ticketAutoReplies->payment_query = $request->payment_query;
    //     //     $ticketAutoReplies->others = $request->others;
    //     //     $ticketAutoReplies->website_id = $request->website_id;
    //     //     $ticketAutoReplies->save();
    //     // }
    //     $settingModel = Setting::where('website_id', WEBSITE_ID)->first();

    //     $settingModel->max_open_tickets   = $request->max_open_tickets;
    //     //$settingModel->tickets_auto_reply = $request->tickets_auto_reply;
    //     $settingModel->update();

    //     // $replies = TicketAutoReplies::where("website_id", WEBSITE_ID)->first();
    //     // $ticketAutoReplies = new TicketAutoReplies();
    //     // $ticketAutoReplies->order_refill = $request->order_refill;
    //     // $ticketAutoReplies->order_cancel = $request->order_cancel;
    //     // $ticketAutoReplies->order_speedup = $request->order_speedup;
    //     // $ticketAutoReplies->order_restart = $request->order_restart;
    //     // $ticketAutoReplies->order_not_started = $request->order_not_started;
    //     // $ticketAutoReplies->order_false_completed = $request->order_false_completed;
    //     // $ticketAutoReplies->order_others = $request->order_others;
    //     // $ticketAutoReplies->payment_query = $request->payment_query;
    //     // $ticketAutoReplies->others = $request->others;
    //     // $ticketAutoReplies->website_id = $request->website_id;
    //     // $ticketAutoReplies->update();
    //     // return redirect()->route('admin.ticketsSetting')->with('success', "Ticket setting saved successful.");
    //     toastr()->success('Ticket setting saved successful.');
    //     return redirect()->route('admin.ticketsSetting');
    // }
    
    
    public function dynamicFieldsGet()
    {
        $get_remaining_fields = SignupSocialFields::where('website_id', WEBSITE_ID)->get()->pluck('name');
        $collection = collect($get_remaining_fields);
        $collectionArray = $collection->toArray();
        $all_fields = [ 'whatsApp', 'skype', 'website', 'first_last_name', 'phone', 'telegram'];

        $onlyInArray = array_diff($all_fields, $collectionArray);
       
        return response()->json($onlyInArray);
    }

    public function pageSettings(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->settings_page_settings) && $access->settings_page_settings == 1){
            $replies = TicketAutoReplies::where("website_id", WEBSITE_ID)->first();
            $settingModel = Setting::where('website_id', WEBSITE_ID)->first();

            $social_data = SignupSocialFields::where('website_id', WEBSITE_ID)->orderBy('series_no', 'ASC')->get();
            $already_added = SignupSocialFields::where('website_id', WEBSITE_ID)->get()->pluck('name')->toArray();
            $total_fields = ['first_last_name','website','telegram','phone','whatsapp','skype'];
            $remaining_fields = array_diff($total_fields, $already_added);
            return view('admin.settings.page.index', compact('settingModel', 'replies','social_data','remaining_fields'));
        }else{
            return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
        }
    }

    public function updateSignupSettingSocial(Request $request) {

        $data = [];
        $data['website_id'] = WEBSITE_ID;
        $data['name'] = $request->name;
        $data['required'] = isset($request->required) && $request->required == 'yes' ? 'yes' : 'no';

        $old_data = SignupSocialFields::where('website_id', WEBSITE_ID)->get()->count();

        $data['series_no'] = $old_data + 1;

        $social_media = SignupSocialFields::create($data);

        if($social_media){
            return response()->json(true);
        }else{
            return response()->json(false);
        }
    }

    public function editSignupSettingSocial(Request $request) {
        $already = SignupSocialFields::where('website_id', $request->website_id)->where('name', $request->name)->where('id', $request->id)->first();

        if($already){
            $already->update(['required' => $request->required]);
        }
        return response()->json(true, 200, []);
    }

    public function deleteSignupSettingSocial($id) {
        $data = SignupSocialFields::find($id);
        $data->delete();

        return response()->json(true, 200, []);
    }

    public function updatePlatformSocial(Request $request) {
        $data = $request->order;
        if(count($data) > 0){
            foreach($data as $d){
                SignupSocialFields::where('website_id', WEBSITE_ID)->where('name', $d['name'])->update(['series_no' => $d['series_no']]);
            }
        }
        return response()->json(true, 200, []);
    }

    public function updatePageSettings(Request $request)
    {
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
        // $settingModel->api_page = isset($request->api_page) && $request->api_page == 1 ? 1 : 0;
        // $settingModel->affiliates_page = isset($request->affiliates_page) && $request->affiliates_page == 1 ? 1 : 0;
        // $settingModel->childpanels_page = isset($request->childpanels_page) && $request->childpanels_page == 1 ? 1 : 0;
        $settingModel->register_page = isset($request->register_page) && $request->register_page == 2 ? 2 : 1;
        // $settingModel->register_page_number = $request->register_page == 1 ? 0 : $request->register_page_number;
        // $settingModel->register_page_terms = isset($request->register_page_terms) && $request->register_page_terms == 1 ? 1 : 0;

        if ($settingModel->update()) {
            // return redirect()->route('admin.pageSettings')->with('success', "Page setting saved successful.");
            toastr()->success('Page setting saved successful.');
            return redirect()->route('admin.pageSettings');
        }else{
            toastr()->error('Page setting not saved successful.');
            return redirect()->route('admin.pageSettings');
        }
    }

    public function notificationsSetting(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->settings_notifications) && $access->settings_notifications == 1){
        $replies = TicketAutoReplies::where("website_id", WEBSITE_ID)->first();
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
        return view('admin.settings.notifications.index', compact('settingModel', 'replies'));
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function updateNotificationsSetting(Request $request)
    {
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    
        // Only update the admin email
        $settingModel->admin_mail = $request->admin_mail;
    
        // All other fields are no longer in the form, so comment them out
        // $settingModel->alert_apibalance = $request->alert_apibalance;
        // $settingModel->alert_newticket = $request->alert_newticket;
        // $settingModel->alert_newmanuelservice = $request->alert_newmanuelservice;
        // $settingModel->alert_newbankpayment = $request->alert_newbankpayment;
        // $settingModel->alert_serviceapialert = $request->alert_serviceapialert;
        // $settingModel->alert_type = $request->alert_type;
        // $settingModel->smtp_user = $request->smtp_user;
        // $settingModel->smtp_pass = $request->smtp_pass;
        // $settingModel->smtp_server = $request->smtp_server;
        // $settingModel->smtp_port = $request->smtp_port;
        // $settingModel->smtp_protocol = $request->smtp_protocol;
    
        if ($settingModel->update()) {
            toastr()->success('Notification setting saved successfully.');
            return redirect()->route('admin.notificationsSetting');
        } else {
            toastr()->error('Notification setting not saved.');
            return redirect()->route('admin.notificationsSetting');
        }
    }

    public function providersSetting(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        $panelDetails = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $panelDetails = PanelOrder::find(WEBSITE_ID);
            }
        } catch (\Exception $e) {
            $panelDetails = null;
        }

        if(isset($access->settings_providers) && $access->settings_providers == 1){
       
        if ($request->ajax()) {
            $search = $request->search;
            // if($panelDetails->type == 'child'){
            //     $serviceApi = ServiceApi::select('*')->where('website_id', "=", $panelDetails->parent_website_id)->orderBy('id', 'DESC')->get();
            // }else{
            $serviceApi = ServiceApi::select('*')
            ->where('website_id', "=", WEBSITE_ID)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('api_name', 'LIKE', "%$search%");
                });
            })
            ->orderBy('id', 'DESC')
            ->get();
            // }
            return DataTables::of($serviceApi)
                ->addIndexColumn()
                ->addColumn('api_name', function ($row) {
                    return (!empty($row->api_name)) ? $row->api_name : '';
                })->editColumn('balance', function ($row) {
                    $ht = '<td data-id="' . $row->id . '">';
                    $ht .= '<span class="pe-2" id="balance_' . $row->id . '"></span>';
                    $ht .= '<span data-id="' . $row->id . '" id="sync_icon_' . $row->id . '" data-toggle="tooltip" title="Sync" class="fas fa-sync-alt animate__animated animate__bounceIn sync-api-date"></span>';
                    $ht .= '</td>';
                    return $ht;
                })->addColumn('action', function ($row) {
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary opacity_1 btn-border-outline" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                            </svg>
                        </span></a>';

                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4 table-dropdown" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-payment-btn" data-id="' . $row->id . '">Edit</a>';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 delete-payment-btn" data-id="' . $row->id . '">Delete</a>';
                    $btn .= '</div>';
                    $btn .= '</div>';

                    return $btn;
                })->rawColumns(['action', 'api_name', 'balance'])
                ->make(true);
        }
        return view('admin.settings.providers.index',compact('panelDetails'));
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function addProviders(Request $request)
    {
        $htmls = view('admin.settings.providers.add')->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function storeproviders(Request $request)
    {
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
        curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
        curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
        curl_setopt($ch, CURLOPT_ENCODING, '');
        curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
        curl_setopt($ch, CURLOPT_TIMEOUT, 0);
        curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
        curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.55 Safari/537.36');

        $_post = array(
            'key' => $request->apikey,
            'action' => 'balance'
        );

        if (is_array($_post)) {
            foreach ($_post as $name => $value) {
                $toast[] = $name . '=' . urlencode($value);
            }
        }
     
        curl_setopt($ch, CURLOPT_URL, $request->url . '?' . join('&', $toast));
        if (curl_errno($ch)) {
            print_r(curl_error($ch));
        }
        $result = curl_exec($ch);

        curl_close($ch);
        $veri = json_decode($result);

        $serviceApi = new ServiceApi();
        $serviceApi->website_id = WEBSITE_ID;
        $serviceApi->api_name   = $request->name;
        $serviceApi->api_url    = $request->url;
        $serviceApi->api_key    = $request->apikey;
        $serviceApi->api_alert  = 2;
        $serviceApi->currency  = isset($veri->currency) ? $veri->currency : null;

        if ($serviceApi->save()) {
            // return redirect()->route('admin.providersSetting')->with('success', "Providers setting saved successful.");
            toastr()->success('Providers setting saved successful.');
            return redirect()->route('admin.providersSetting');
        }
    }

    public function editProviders(Request $request)
    {
        $serviceApi = ServiceApi::select('*')->where('id', $request->id)->where('website_id', "=", WEBSITE_ID)->first();
        $htmls = view('admin.settings.providers.edit', compact('serviceApi'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function updateProviders(Request $request)
    {
        $serviceApi = ServiceApi::select('*')->where('id', $request->id)->where('website_id', "=", WEBSITE_ID)->first();
        $serviceApi->api_name   = $request->name;
        $serviceApi->api_url    = $request->url;
        $serviceApi->api_key    = $request->apikey;

        if ($serviceApi->update()) {
            // return redirect()->route('admin.providersSetting')->with('success', "Providers setting update successful.");
            toastr()->success('Providers setting update successful.');
            return redirect()->route('admin.providersSetting');
        }
    }

    public function deleteProviders(Request $request)
    {
        $serviceApi = ServiceApi::select('*')->where('id', $request->id)->where('website_id', "=", WEBSITE_ID)->first();
        if ($serviceApi->delete()) {
            // return redirect()->route('admin.providersSetting')->with('success', "Providers deleted successful.");
            toastr()->success('Providers deleted successful.');
            return redirect()->route('admin.providersSetting');
        }
    }

    public function syncProviders(Request $request)
    {
        $serviceApi = ServiceApi::select('*')->where('id', $request->id)->where('website_id', "=", WEBSITE_ID)->first();
        if (!empty($serviceApi)) {
            $ch = curl_init();
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, "POST");
            curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, 1);
            curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
            curl_setopt($ch, CURLOPT_ENCODING, '');
            curl_setopt($ch, CURLOPT_MAXREDIRS, 10);
            curl_setopt($ch, CURLOPT_TIMEOUT, 0);
            curl_setopt($ch, CURLOPT_HTTP_VERSION, CURL_HTTP_VERSION_1_1);
            curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/96.0.4664.55 Safari/537.36');

            $_post =     array(
                'key' => $serviceApi->api_key,
                'action' => 'balance'
            );
            if (is_array($_post)) {
                foreach ($_post as $name => $value) {
                    $toast[] = $name . '=' . urlencode($value);
                }
            }
            curl_setopt($ch, CURLOPT_URL, $serviceApi->api_url . '?' . join('&', $toast));
            if (curl_errno($ch)) {
                print_r(curl_error($ch));
            }
            $result = curl_exec($ch);
            curl_close($ch);
            $veri = json_decode($result);
            $currency = isset($veri->currency) ? $veri->currency : null;

            return response()->json(['status' => 1, 'balance' => isset($veri->balance) ? $currency." - ".$veri->balance : 0]);
        }
    }

    public function passwordProviders(Request $request)
    {
        $htmls = view('admin.settings.providers.password')->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function updatePasswordProviders(Request $request)
    {

        $setting = Setting::where("website_id", WEBSITE_ID)->first();
        if ($setting->providers_page_password != $request->old_password) {
            return redirect()->route('admin.providersSetting')->with('error', "Old Password is not valid.");
        }
        $setting->providers_page_password = $request->new_password;
        if ($setting->update()) {
            return redirect()->route('admin.providersSetting')->with('success', "Password update successful.");
        }
    }

    public function passwordVerificationProviders(Request $request)
    {
        $htmls = view('admin.settings.providers.verification')->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function passwordUnlockProviders(Request $request)
    {
        $setting = Setting::where("website_id", WEBSITE_ID)->first();
        if ($setting->providers_page_password == $request->password) {
            request()->session()->put('unlock', 'valid');
            return redirect()->route('admin.providersSetting');
        }
        return redirect()->route('admin.providersSetting')->with('error', "Old Password is not valid.");
    }

    public function noticesSetting(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);

        if(isset($access->appearance_notices) && $access->appearance_notices == 1){
        if ($request->ajax()) {
            $search = $request->search;

            $notice = Notices::where('website_id', WEBSITE_ID)
            ->when($search, function ($query, $search) {
                return $query->where(function ($q) use ($search) {
                    $q->where('notice_subject', 'LIKE', "%$search%")
                    ->orWhere('notice_msg', 'LIKE', "%$search%")
                    ->orWhere('notice_id', 'LIKE', "%$search%")
                    ->orWhere('notice_type', 'LIKE', "%$search%");
                });
            })
            ->orderBy('notice_id', "DESC")->get();

            return DataTables::of($notice)
                ->addIndexColumn()
                ->addColumn('notice_subject', function ($row) {
                    return (!empty($row->notice_subject)) ? $row->notice_subject : '';
                })
                ->addColumn('notice_status', function ($row) {
                    return $row->notice_status == 1 ? 'Visible' : 'Disabled';
                })
                ->addColumn('notice_views', function ($row) {
                    $noticeViews = NoticeViews::where("view_notice_id", $row->notice_id)->where('view_website_id', WEBSITE_ID)->count();
                    $html = '<a href="javascript:void(0);" class="notice_views" data-id="' . $row->notice_id . '">
                    ' . $noticeViews . '
                    </a>';
                    return $html;
                })
                ->addColumn('status', function ($row) {
                    $method_type = '';
                    if ($row->notice_status == "1") {
                        $method_type = 'Enabled';
                    } else {
                        $method_type = 'Disabled';
                    }
                    return $method_type;
                })
                ->addColumn('action', function ($row) {
                    if ($row->notice_status == 0) {
                        $btn = '<a href="javascript:void(0);" class="btn btn-sm fw-bold btn-primary">Disabled</a>';
                    } else {
                        $btn = '<a href="javascript:void(0);" data-id="' . $row->notice_id . '" class="btn btn-sm fw-bold btn-danger change-status-btn">Disable</a>';
                    }
                    return $btn;
                })->rawColumns(['action', 'method_name', 'bonus_from', 'bonus_amount', 'notice_views', 'notice_status'])
                ->make(true);
        }
        return view('admin.settings.notices.index');
    }else{
        return response()->json(['status' => 0, 'message' => Lang::get('validation.noaccess')], 200);
    }
    }

    public function addNoticesModel(Request $request)
    {
        $htmls = view('admin.settings.notices.add')->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function storeNotices(Request $request)
    {
        $notice = new Notices();
        $notice->notice_subject = $request->notice_subject;
        $notice->notice_msg = $request->notice_msg;
        $notice->notice_type = $request->method_type;
        $notice->notice_time_limit = $request->notice_time_limit;
        $notice->website_id = WEBSITE_ID;

        if ($notice->save()) {
            // return redirect()->route('admin.noticesSetting')->with('success', "Notices setting saved successful.");
            toastr()->success('Notices setting saved successful.');
            return redirect()->route('admin.noticesSetting');
        }else{
            toastr()->error('Notices setting not saved successful.');
            return redirect()->route('admin.noticesSetting');
        }
    }

    public function updateNoticesStatus(Request $request)
    {
        $notice = Notices::where("notice_id", $request->id)->first();

        $notice->notice_status = "0";
        if ($notice->update()) {
            return response()->json(['status' => 1]);
        }
    }

    public function add_notice_views_modal(Request $request)
    {
        $id = $request->input('id');

        $views = NoticeViews::select('notice_views.*', 'clients.username')
            ->join('clients', 'clients.client_id', '=', 'notice_views.client_id')
            ->where('notice_views.view_notice_id', $id)
            ->where('notice_views.view_website_id', WEBSITE_ID)
            ->where('clients.website_id', WEBSITE_ID)
            ->get();

        return response()->json([
            'content' => view('admin.settings.notices.add_notice_views_modal', compact('views'))->render(),
            'title' => 'Notice Views'
        ]);
    }

    public function updatePaymentMethodsOrder(Request $request)
    {
        $newOrder = $request->input('newOrder');
        try {
            foreach ($newOrder as $data) {
                PaymentMethodDetail::where('method_id', $data['id'])
                    ->where('website_id', WEBSITE_ID)
                    ->update(['method_line' => $data['position']]);
            }
            return response()->json(['success' => 'true', 'message' => 'Sort Order Updated Successfully!']);
        } catch (Exception $e) {
            return response()->json(['success' => 'false', 'message' => 'Something went to wrong!']);
        }
    }

    public function paymentMethodSearch(Request $request) {
        $search = $request->search;

        // $payment_method = PaymentMethod::where('method_get', 'LIKE', '%'.$search.'%')->get();

        // return response()->json($payment_method, 200, []);
        $htmls = '';
        $methodList = PaymentMethod::select(PAYMENT_METHOD_TABLE . '.*')->where('method_get', 'LIKE', '%'.$search.'%')->orderBy("method_name", "ASC")->get();
        $currency = DB::connection('primary')->table('currency')->get()->pluck('currency_get')->toArray();
        $methodListData = [];
        $currencies = [
            "USD", "INR", "EUR", "AFN", "ALL", "AMD", "ANG", "AOA", "ARS", "AUD", 
            "AWG", "DZD", "AZN", "BAM", "BBD", "BDT", "BGN", "BHD", "BIF", "BMD", 
            "BND", "BOB", "BRL", "BSD", "BTN", "BWP", "BYN", "BZD", "CAD", "CDF", 
            "CHF", "CLP", "KHR", "CNY", "COP", "KMF", "CRC", "CUP", "CVE", "CZK", 
            "XAF", "DJF", "DKK", "DOP", "EGP", "ERN", "ETB", "XCD", "FJD", "FKP", 
            "FOK", "GBP", "GEL", "GGP", "GHS", "GIP", "GMD", "GNF", "GTQ", "GYD", 
            "HKD", "HNL", "HRK", "HTG", "HUF", "IDR", "ILS", "IMP", "IQD", "IRR", 
            "ISK", "JEP", "JMD", "JOD", "JPY", "KES", "KGS", "KRW", "KWD", "KYD", 
            "KZT", "LAK", "LBP", "LRD", "LSL", "LYD", "MAD", "MDL", "MGA", "MKD", 
            "MMK", "MNT", "MOP", "MRU", "MUR", "MVR", "MWK", "MXN", "MYR", "MZN", 
            "NAD", "NGN", "NIO", "NOK", "NPR", "NZD", "OMR", "PAB", "PEN", "PGK", 
            "PHP", "PKR", "PLN", "PYG", "QAR", "RON", "RUB", "RWF", "SAR", "SBD", 
            "SCR", "SDG", "SEK", "SGD", "SHP", "SLE", "SLL", "SOS", "SRD", "SSP", 
            "LKR", "STN", "SYP", "SZL", "ZAR", "RSD", "THB", "TJS", "TMT", "TND", 
            "TOP", "TRY", "TTD", "TVD", "TWD", "TZS", "UAH", "UGX", "UYU", "UZS", 
            "VES", "VND", "VUV", "WST", "XOF", "YER", "ZMW", "ZWL", "AED", "BTC", 
            "LTC", "ETH", "XRP", "BCH", "DASH", "DOGE", "USDT", "TRX", "BNB", 
            "ADA", "SOL", "SHIB", "DOT", "AVAX", "MATIC", "LINK", "XMR", "ZEC", 
            "NEO", "ETC"
        ];

        foreach ($methodList as $method) {
            $payment_methods = PaymentMethod::select('*')
                ->join(PAYMENT_METHOD_DETAIL_TABLE . ' as payment_method_detail', 'payment_method_detail.method_id', '=', PAYMENT_METHOD_TABLE . '.id')
                ->where(['payment_method_detail.website_id' => WEBSITE_ID])
                ->where(['payment_method_detail.method_id' => $method->id])
                ->first();
            
            $allowedCurrencies = explode(',', $method->currency_id);
            foreach ($currencies as $currency) {
                if (in_array($currency, $allowedCurrencies)) {
                    $isChecked = "";
                    if (!empty($payment_methods)) {
                        $isChecked = "checked";
                    }
                    $methodListData[$currency][] = [
                        'id' => $method->id,
                        'method_name' => $method->method_name,
                        'isChecked' => $isChecked,
                    ];
                }
            }
        }

        $htmls = view('admin.settings.payment-methods.add_payment_method', compact('methodListData'))->render();
        return response()->json(['status' => 1, 'htmls' => $htmls]);
    }

    public function paymentstatusUpdate(Request $request) {
        $payment_detail = PaymentMethodDetail::where('method_id', $request->id)->first();
        $payment_detail->method_type = isset($request->status) && $request->status == '1' ? '2' : '1';

        $method_extra = json_decode($payment_detail->method_extras);
        $method_extra->method_type = isset($request->status) && $request->status == '1' ? '2' : '1';

        // $payment_detail->method_extras = json_encode($method_extra);
        
        $payment_detail->method_extras = $method_extra;
       
        $payment_detail->save();

        return response()->json(true, 200, []);
    }

    public function defaultCurrency()
    {
        $access = Session::get('access');
        $access = json_decode($access);
    
        //Allowed domains
        $allowedDomains = ['work.aularental.com', 'zozomedia.in'];
    
        $currentDomain = request()->getHost();
    
        if (isset($access->settings_currency) && $access->settings_currency == 1 
            && in_array($currentDomain, $allowedDomains)) 
        {
            return view('admin.settings.default-currency.index');
        } else {
            return response()->json([
                'status' => 0,
                'message' => Lang::get('validation.noaccess')
            ], 200);
        }
    }


    public function modules(Request $request)
    {
        $access = Session::get('access');
        $access = json_decode($access);
        $panelDetails = PanelOrder::find(WEBSITE_ID);
    
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    
        return view('admin.settings.modules.index', compact('settingModel', 'panelDetails', 'access'));
    }


    
       public function updateModules(Request $request)
    {
        $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
    
        // === Affiliate===
        if ($request->has('activate_affiliate')) {
            $settingModel->affiliate_commission   = $request->affiliate_commission;
            $settingModel->affiliate_payout       = $request->affiliate_payout;
            $settingModel->affiliate_payout_type  = $request->affiliate_payout_type;
            $settingModel->affiliates_page        = 1; // Active
        }
        if ($request->has('update_affiliate')) {
            $settingModel->affiliate_commission   = $request->affiliate_commission;
            $settingModel->affiliate_payout       = $request->affiliate_payout;
            $settingModel->affiliate_payout_type  = $request->affiliate_payout_type;
        }
        if ($request->has('deactivate_affiliate')) {
            $settingModel->affiliates_page = 2; // Deactivated
        }
    
        // === Child Panel===
        if ($request->has('activate_childpanel')) {
            $settingModel->childpanel_price = $request->childpanel_price;
            $settingModel->childpanels_page = 1; // Active
        }
        if ($request->has('update_childpanel')) {
            $settingModel->childpanel_price = $request->childpanel_price; // only update
        }
        if ($request->has('deactivate_childpanel')) {
            $settingModel->childpanels_page = 2; // Deactivated
        }
        
        // === Google Login===
        if ($request->has('activate_google_login')) {
            $settingModel->google_client_id     = $request->google_client_id;
            $settingModel->google_client_secret = $request->google_client_secret;
            $settingModel->google_login_enabled = 1; // Active
        }
        if ($request->has('update_google_login')) {
            $settingModel->google_client_id     = $request->google_client_id;
            $settingModel->google_client_secret = $request->google_client_secret;
        }
        if ($request->has('deactivate_google_login')) {
            $settingModel->google_login_enabled = 0; // Disabled
        }
    
        if ($settingModel->save()) {
            return redirect()
                ->route('admin.modules')
                ->with('success', 'Module updated successfully!');
        } else {
            return redirect()
                ->route('admin.modules')
                ->with('error', 'Module update failed!');
        }
    }

}