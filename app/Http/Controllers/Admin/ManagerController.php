<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\PaymentMethod;
use Yajra\DataTables\Facades\DataTables;
use App\Models\User;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\DB;
use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Auth;


class ManagerController extends Controller
{

    public function manager_login(Request $request)
    {
        $web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
        if ($web_details->status == "renewal" && $web_details->suspension_date <= date("Y-m-d")) {
            return redirect()->route('suspended');
        }
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if (Auth::guard('manager')->check()) {
            return redirect()->route('admin.dashboard');
        }
        return view('admin.managers.login', compact('settings'));
    }

    function managers(Request $request)
    {
        if ($request->ajax()) {
            $currency = current_currency();
            $currency_symbol = $currency->currency_symbol;
            $currency_value = $currency->currency_value;

            $data = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID,])->orderBy('primary_client_id', 'DESC')->get();
            return DataTables::of($data)
                ->addIndexColumn()
                ->addColumn('selectUser', function ($row) use ($currency_value) {
                    $balance = $currency_value * $row->balance;
                    return '<input type="checkbox" class="selectUser border-1" data-disabled=' . $row->client_type . ' data-funds=' . $balance . ' id=' . $row->primary_client_id . ' name="user[' . $row->primary_client_id . ']" value="1" style="margin:0px 4px">';
                })
                ->addColumn('name', function ($row) {
                    return $row->name;
                })
                ->addColumn('username', function ($row) {
                    return $row->username;
                })
                ->addColumn('status', function ($row) {
                    $status = ($row->client_type == 2) ? 'Active' : 'Inactive';
                    return $status;
                })
                ->addColumn('access',function($row){
                    $access = ($row->access == FULL_ACCESS) ? 'Full': 'Limited';
                    return $access;
                })
                ->addColumn('custom_rates', function ($row) {
                    $customRates = User::countRates($row->client_id);
                    $link = route('admin.users.detail', ['id' => $row->client_id]);
                    $btn = $customRates > 0 ? '<a type="button" class="btn btn-xs btn-default border border-secondary p-0" href="' . $link . '"><span>Custom Rates</span> <span class="badge badge-default">' . $customRates . '</span></a>' : '<a type="button" class="btn btn-xs btn-default border border-secondary p-0" href="' . $link . '"><span>Set custom rates</span></a>';
                    return $btn;
                })
                ->addColumn('register_date', function ($row) {
                    return date('Y-m-d H:i:s', strtotime($row->register_date));
                })
                ->addColumn('login_date', function ($row) {
                    return date('Y-m-d H:i:s', strtotime($row->login_date));
                })
                ->addColumn('action', function ($row) {
                    $access = json_decode($row->access);
                    $dashboard = null;
                    $user = null;
                    $user_add_user = null;
                    $user_export_user = null;
                    $user_send_broadcast = null;
                    $orders = null;
                    $orders_all_orders = null;
                    $orders_subscriptions = null;
                    $orders_dripfeeds = null;
                    $orders_refills = null;
                    $services = null;
                    $services_add_services = null;
                    $services_add_subscription = null;
                    $services_add_category = null;
                    $services_import_service = null;
                    $payments = null;
                    $payments_add_payments = null;
                    $tickets = null;
                    $tickets_add_tickets = null;
                    $additionals = null;
                    $additionals_reports = null;
                    $additionals_bulk_tasks = null;
                    $additionals_affiliates = null;
                    $additionals_child_panels = null;
                    $appearance = null;
                    $appearance_integrations = null;
                    $appearance_files = null;
                    $appearance_pages = null;
                    $appearance_notices = null;
                    $appearance_blog = null;
                    $settings = null;
                    $settings_general = null;
                    $settings_currency = null;
                    $settings_seo = null;
                    $settings_payment_method = null;
                    $settings_bonuses = null;
                    $settings_providers = null;
                    $settings_notifications = null;
                    $settings_ticket_settings = null;
                    $settings_page_settings = null;
                    $settings_affiliate = null;
                    $settings_child_panel = null;
                    if (isset($access->dashboard)) {
                        $dashboard = 'data-dashboard="1"';
                    }
                    if (isset($access->user)) {
                        $user = 'data-user="1"';
                    }
                    if (isset($access->user_add_user)) {
                        $user_add_user = 'data-user_add_user="1"';
                    }
                    if (isset($access->user_export_user)) {
                        $user_export_user = 'data-user_export_user="1"';
                    }
                    if (isset($access->user_send_broadcast)) {
                        $user_send_broadcast = 'data-user_send_broadcast="1"';
                    }
                    if (isset($access->orders)) {
                        $orders = 'data-orders="1"';
                    }
                    if (isset($access->orders_all_orders)) {
                        $orders_all_orders = 'data-orders_all_orders="1"';
                    }if (isset($access->orders_subscriptions)) {
                        $orders_subscriptions = 'data-orders_subscriptions="1"';
                    }if (isset($access->orders_dripfeeds)) {
                        $orders_dripfeeds = 'data-orders_dripfeeds="1"';
                    }if (isset($access->orders_refills)) {
                        $orders_refills = 'data-orders_refills="1"';
                    }if (isset($access->services)) {
                        $services = 'data-services="1"';
                    }if (isset($access->services_add_services)) {
                        $services_add_services = 'data-services_add_services="1"';
                    }if (isset($access->services_add_subscription)) {
                        $services_add_subscription = 'data-services_add_subscription="1"';
                    }if (isset($access->services_add_category)) {
                        $services_add_category = 'data-services_add_category="1"';
                    }if (isset($access->services_import_service)) {
                        $services_import_service = 'data-services_import_service="1"';
                    }if (isset($access->payments)) {
                        $payments = 'data-payments="1"';
                    }if (isset($access->payments_add_payments)) {
                        $payments_add_payments = 'data-payments_add_payments="1"';
                    }if (isset($access->tickets)) {
                        $tickets = 'data-tickets="1"';
                    }if (isset($access->tickets_add_tickets)) {
                        $tickets_add_tickets = 'data-tickets_add_tickets="1"';
                    }if (isset($access->additionals)) {
                        $additionals = 'data-additionals="1"';
                    }if (isset($access->additionals_reports)) {
                        $additionals_reports = 'data-additionals_reports="1"';
                    }if (isset($access->additionals_bulk_tasks)) {
                        $additionals_bulk_tasks = 'data-additionals_bulk_tasks="1"';
                    }if (isset($access->additionals_affiliates)) {
                        $additionals_affiliates = 'data-additionals_affiliates="1"';
                    }if (isset($access->additionals_child_panels)) {
                        $additionals_child_panels = 'data-additionals_child_panels="1"';
                    }if (isset($access->appearance)) {
                        $appearance = 'data-appearance="1"';
                    }if (isset($access->appearance_integrations)) {
                        $appearance_integrations = 'data-appearance_integrations="1"';
                    }if (isset($access->appearance_files)) {
                        $appearance_files = 'data-appearance_files="1"';
                    }if (isset($access->appearance_pages)) {
                        $appearance_pages = 'data-appearance_pages="1"';
                    }if (isset($access->appearance_notices)) {
                        $appearance_notices = 'data-appearance_notices="1"';
                    }if (isset($access->appearance_blog)) {
                        $appearance_blog = 'data-appearance_blog="1"';
                    }if (isset($access->settings)) {
                        $settings = 'data-settings="1"';
                    }if (isset($access->settings_general)) {
                        $settings_general = 'data-settings_general="1"';
                    }if (isset($access->settings_currency)) {
                        $settings_currency = 'data-settings_currency="1"';
                    }if (isset($access->settings_seo)) {
                        $settings_seo = 'data-settings_seo="1"';
                    }if (isset($access->settings_payment_method)) {
                        $settings_payment_method = 'data-settings_payment_method="1"';
                    }if (isset($access->settings_bonuses)) {
                        $settings_bonuses = 'data-settings_bonuses="1"';
                    }if (isset($access->settings_providers)) {
                        $settings_providers = 'data-settings_providers="1"';
                    }if (isset($access->settings_notifications)) {
                        $settings_notifications = 'data-settings_notifications="1"';
                    }if (isset($access->settings_ticket_settings)) {
                        $settings_ticket_settings = 'data-settings_ticket_settings="1"';
                    }if (isset($access->settings_page_settings)) {
                        $settings_page_settings = 'data-settings_page_settings="1"';
                    }if (isset($access->settings_affiliate)) {
                        $settings_affiliate = 'data-settings_affiliate="1"';
                    }if (isset($access->settings_child_panel)) {
                        $settings_child_panel = 'data-settings_child_panel="1"';
                    }
                    $access = $dashboard . $user . $user_add_user . $user_export_user . $user_send_broadcast . $orders . $orders_all_orders.$orders_subscriptions.$orders_dripfeeds.$orders_refills.$services.$services_add_services.$services_add_subscription.$services_add_category.$services_import_service.$payments.$payments_add_payments.$tickets.$tickets_add_tickets.$additionals.$additionals_reports.$additionals_bulk_tasks.$additionals_affiliates.$additionals_child_panels.$appearance.$appearance_integrations.$appearance_files.$appearance_pages.$appearance_notices.$appearance_blog.$settings.$settings_general.$settings_currency.$settings_seo.$settings_payment_method.$settings_bonuses.$settings_providers.$settings_notifications.$settings_ticket_settings.$settings_page_settings.$settings_affiliate.$settings_child_panel;
                    $btn = '<a href="javascript:void(0);" class="action-btn btn btn-sm btn-secondary btn-active-light-primary" data-kt-menu-trigger="click" data-kt-menu-placement="bottom-end">Actions
                    <span class="svg-icon svg-icon-5 m-0">
                    										<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    											<path d="M11.4343 12.7344L7.25 8.55005C6.83579 8.13583 6.16421 8.13584 5.75 8.55005C5.33579 8.96426 5.33579 9.63583 5.75 10.05L11.2929 15.5929C11.6834 15.9835 12.3166 15.9835 12.7071 15.5929L18.25 10.05C18.6642 9.63584 18.6642 8.96426 18.25 8.55005C17.8358 8.13584 17.1642 8.13584 16.75 8.55005L12.5657 12.7344C12.2533 13.0468 11.7467 13.0468 11.4343 12.7344Z" fill="currentColor" />
                    										</svg>
                    									</span></a>';
                    $btn .= '<div class="menu menu-sub menu-sub-dropdown menu-column menu-rounded menu-gray-900 menu-state-bg-light-primary fw-semibold fs-7 w-125px py-4" data-kt-menu="true">';
                    $btn .= '<div class="menu-item px-3">';
                    if($row->access != FULL_ACCESS){
                        $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-user-btn" data-id="' . $row->primary_client_id . '" data-name="' . $row->name . '" data-email="' . $row->email . '" data-username="' . $row->username . '" ' . $access . '>Edit User</a>';
                    }
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 edit-password-btn" data-id="' . $row->primary_client_id . '">Edit Password</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $btn .= '<a href="' . route('admin.users.user_client_logs', ['id' => $row->primary_client_id]) . '" class="menu-link px-3">View Client Logs</a>';
                    $btn .= '</div>';
                    $btn .= '<div class="menu-item px-3">';
                    $status = 'active';
                    $statusText = 'Deactive';
                    if ($row->client_type == 1) {
                        $status = 'deactive';
                        $statusText = 'Active';
                    }
                    $btn .= '<a href="javascript:void(0);" class="menu-link px-3 toggleUserStatus" data-id="' . $row->primary_client_id . '" data-status="' . $status . '">' . $statusText . ' Account</a>';
                    $btn .= '</div>';
                    $btn .= '</div>';
                    // $btn = '<button class="btn edit-user-btn" data-id="'.$row->primary_client_id.'">c</button>';
                    return $btn;
                })
                ->rawColumns(['action', 'name', 'status', 'selectUser'])
                ->make(true);
        }

        $users = User::where(['type' => 'admin', 'website_id' => WEBSITE_ID])->get();

        return view('admin.managers.index', compact('users'));
    }


    public function create_manager(Request $request)
    {
        $postdata = $request->post();
        $validator = Validator::make($postdata, [
            'name' => 'required',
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
        $user->payments_access = "";
        $user->access = json_encode($postdata['manager_access']);
        $user->apikey = CreateApiKey(["email" => $postdata['email'], "username" => $postdata["username"]]);
        $user->affiliate_id = CreateAffiliateId($postdata);
        $user->register_date = date('Y-m-d H:i:s');
        $user->type = "admin";
        $user->save();
        return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
    }

    public function update_manager(Request $request)
    {
        try {
            $postdata = $request->post();

            $id = $postdata['id'];
            $validator = Validator::make($postdata, [
                'name' => 'required',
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
                $user->access = json_encode($postdata['manager_access']);
                $user->save();
                return response()->json(['status' => '1', 'message' => Lang::get('lang.success')]);
            }
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error'),'Hi']);
        } catch (Exception $e) {
            return response()->json(['status' => '0', 'message' => Lang::get('lang.error').'Hii']);
        }
    }
}
