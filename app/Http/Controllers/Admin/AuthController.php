<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AdminUser;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use App\Models\Currency;
use App\Models\Clients;
use App\Models\Setting;
use App\Models\Order;
use App\Models\PanelOrder;
use App\Models\Payment;
use App\Models\{Tickets, User};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Calculation\DateTimeExcel\Current;
use GuzzleHttp\Client;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PragmaRX\Google2FA\Google2FA;
use App\Http\Helpers;
use App\Services\EmailService;


class AuthController extends Controller
{
        protected $emailService;
    
    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }
    //
   public function login()
    {
        $web_details = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
            }
        } catch (\Exception $e) {
            $web_details = null;
        }
        
        if ($web_details && $web_details->status == "renewal" && $web_details->suspension_date && $web_details->suspension_date <= date("Y-m-d")) {
            return redirect()->route('suspended');
        }
    
        $settings = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $settings = Setting::where('website_id', WEBSITE_ID)->first();
            }
        } catch (\Exception $e) {
            $settings = null;
        }
    
       if (Auth::guard('admin')->check()) {
        // check if OTP is verified in this session
        if (!session()->get('admin_otp_verified')) {
            // logout and redirect to login since OTP is not verified
            Auth::guard('admin')->logout();
            session()->invalidate(); 
            session()->regenerateToken(); 
            return redirect()->route('admin.login');
        }

    
            return redirect()->route('admin.dashboard');
        }
    
        return view('admin.auth.login', compact('settings'));
    }


    public function login_process(Request $request)
    {
        $postdata = $request->all();
        $email = $postdata['email'];
    
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember_me');
    
        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $login = Auth::guard('admin')->attempt($credentials, $remember);
        } else {
            $credentials['username'] = $credentials['email'];
            unset($credentials['email']);
            $login = Auth::guard('admin')->attempt($credentials, $remember);
        }
    
        if ($login) {
            $user = Auth::guard('admin')->user();
    
            // already OTP verified in session login directly
            if (session('admin_otp_verified')) {
                $this->handlePostLoginSession($user);
                return response()->json([
                    'status' => 1,
                    'message' => __('auth.login_success'),
                    'redirect' => route('admin.dashboard')
                ]);
            }
    
            //use OTP if it exists and not expired
            if ($user->email_verification_code && now()->lessThan($user->email_code_expires_at)) {
                // No need to generate or send new OTP
            } else {
                
                $otp = rand(100000, 999999);
                $user->email_verification_code = $otp;
                $user->email_code_expires_at = now()->addMinutes(10);
                $user->save();
    
                // send OTP via email
                $data = [
                    'email_to' => $user->email,
                    'from_email' => $settings->smtp_user,
                    'from_name' => config('app.name'),
                    'reply_to_email' => $settings->smtp_user,
                    'reply_to_name' => config('app.name'),
                    'subject' => 'Admin two-factor auth Login code',
                    'email_template' => 'otpVerify',
                    'content' => [
                        "otp" => $otp,
                        "username"  => $user->username,
                        "site_name" => config('app.name')
                    ],
                ];
    
                $smtpConfig = [
                    'host' => $settings->smtp_server,
                    'port' => $settings->smtp_port,
                    'username' => $settings->smtp_user,
                    'password' => $settings->smtp_pass,
                    'encryption' => $settings->smtp_protocol,
                ];
    
                $this->emailService->sendEmail($data, $smtpConfig);
            }
    
            return response()->json([
                'status' => 2,
                'message' => 'OTP sent to admin email. Please verify to continue.'
            ]);
        }
    
        //failed
        $request->session()->regenerateToken();
        return response()->json([
            'status' => 0,
            'message' => __('auth.failed'),
            'csrf_token' => csrf_token(),
        ], 200);
    }

        public function verifyOtpPost(Request $request)
    {
        $request->validate([
            'otp' => 'required|numeric|digits:6'
        ]);
    
        $user = Auth::guard('admin')->user();
    
        if (!$user || !$user->email_verification_code || !$user->email_code_expires_at) {
            return response()->json([
                'status' => 0,
                'message' => 'OTP not found. Please login again.',
                'redirect' => route('admin.login')
            ], 419); 
        }
    
        if (now()->greaterThan($user->email_code_expires_at)) {
            Auth::guard('admin')->logout();
            return response()->json([
                'status' => 0,
                'message' => 'OTP expired. Please login again.',
                'redirect' => route('admin.login')
            ], 419);
        }
    
        if ($request->otp != $user->email_verification_code) {
            return response()->json([
                'status' => 0,
                'message' => 'Incorrect OTP. Please try again.'
            ], 422);
        }
    
        // OTP is valid
        session()->put('admin_otp_verified', true);
    
        // Clear OTP from DB
        $user->email_verification_code = null;
        $user->email_code_expires_at = null;
        $user->save();
    
        $this->handlePostLoginSession($user);
    
        return response()->json([
            'status' => 1,
            'message' => 'OTP verified.',
            'redirect' => route('admin.dashboard')
        ]);
    }


    public function TwoFector() {
        $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();
        $secret = $user->google2fa_secret;
        return view('admin.auth.two-factor', compact('secret'));
    }

    public function TwoFectorPost(Request $request) {
        $this->validate($request, [
            'one_time_password' => 'required|numeric',
            'secret' => 'required|string'
        ]);

        $otp = $request->input('one_time_password');
        $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();
        $storedSecret = trim($user->google2fa_secret);

        $google2fa = new Google2FA();

        $valid = $google2fa->verifyKey($storedSecret, $otp);
       
        if ($valid) {
            return redirect()->route('admin.dashboard')->with('status', '2FA verified successfully!');
        } else {
            return back()->withErrors(['one_time_password' => 'Invalid 2FA code. Please try again.']);
        }
    }

    public function logout()
    {
        Auth::guard('admin')->logout();
        return redirect()->route('admin.login');
    }

    public function dashboard()
    {
        // $access = Session::get('access');
        // $access = json_decode($access);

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

    }

    public function dashboardView()
    {
        // $access = Session::get('access');
        // $access = json_decode($access);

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
        // return view('admin.dashboard-view', compact('totalUsers', 'totalOrders', 'failCount', 'completeCount', 'pendingCount', 'failPercent', 'completePercent', 'pendingPercent', 'partialPercent', 'partialCount', 'totalPayments', 'totalPendingTickets', 'conversionRate', 'latestPayments', 'latestUsers', 'recentUsers', 'recentAdminUsers', 'serviceApiLogs'));

    }

    
    public function SendMail() {
        $client = Clients::where('website_id', WEBSITE_ID)->first();
        $fromEmail = 'poojashingala1998@gmail.com';
        $fromName = 'Aula Rental';
        $template = 'mail.test';
        $data = [
            'first_name' => 'test name',
            'last_name' => 'test name',
        ];
        $to = 'poojashingala1498@gmail.com';
        $subject = 'mail testing';
        $currentBranch = 'poojashingala1998@gmail.com';
        $mail_send = Helpers::MailSending($fromEmail, $fromName, $template, $data, $to, $subject, $currentBranch);
        dd($mail_send);
    }

    public function getChartData(Request $request)
    {
        $interval = $request->input('interval', 'weeks');
        $date = now();
        $websiteId = WEBSITE_ID;

        $thisYear = date('Y'); // Replace with the actual year or use your existing logic to get the year
        // Get user values
        // $userValues = Clients::selectRaw('COUNT(client_id) AS total')
        //     ->where('website_id', $websiteId)
        //     ->where('type', 'user')
        //     ->where('register_date', '>=', "$thisYear-01-01")
        //     ->groupBy(DB::connection('mysql')->raw('YEAR(register_date), MONTH(register_date)'))
        //     // ->orderBy('register_date')
        //     ->get()
        //     ->pluck('total')
        //     ->toArray();
            $monthWiseData = \DB::table('clients')
    ->selectRaw('COUNT(client_id) AS total, YEAR(register_date) AS year, MONTH(register_date) AS month')
    ->where('website_id', $websiteId)
    ->where('type', 'user')
    ->where('register_date', '>=', "$thisYear-01-01")
    ->groupBy(DB::raw('YEAR(register_date), MONTH(register_date)'))
    ->get()->toArray();
     $monthArr = [];
     $monthArrTwo = [];
     for($month=0;$month<12;$month++)
    {
        $monthArr[$month]= 0;
         $monthArrTwo[$month]= 0;
    }

   foreach($monthWiseData as $data)
   {

     if($data->month){
         $monthArr[$data->month-1] = $data->total ?? 0;
     }



   }




        // Get order values
        // $orderValues = Order::selectRaw('COUNT(order_id) AS total')
        //     ->where('website_id', $websiteId)
        //     ->where('order_create', '>=', "$thisYear-01-01")
        //     ->groupBy(DB::connection('mysql')->raw('YEAR(order_create), MONTH(order_create)'))
        //     // ->orderBy('order_create')
        //     ->get()
        //     ->pluck('total')
        //     ->toArray();
 $orderValues = \DB::table('orders')
    ->selectRaw('COUNT(order_id) AS total, YEAR(order_create) AS year, MONTH(order_create) AS month')
    ->where('website_id', $websiteId)

    ->where('order_create', '>=', "$thisYear-01-01")
    ->groupBy(DB::raw('YEAR(order_create), MONTH(order_create)'))
    ->get()->toArray();
   foreach($orderValues as $data)
   {

     if($data->month){
         $monthArrTwo[$data->month-1] = $data->total ?? 0;
     }



   }
        $data = [
            'userData' => $monthArr,
            'orderData' => $monthArrTwo,
        ];
   // print_r($data);exit;
        return response()->json($data);
    }

    public function change_currency(Request $request)
    {
        $id = $request->id;
        // if (!empty($id)) {
        //     $currency = Currency::where(['currency_id' => $id, 'currency_status' => '1'])->first();
        //     if (!empty($currency)) {
        //         Session::put('current_currency_id', $id);
        //         PanelOrder::where("id", WEBSITE_ID)->update(["currency" => $currency->currency_get]);
        //     }
        // }
        // Session::put('current_currency_id', Auth::guard('admin')->user()->currency);
        currency_change($id);
        return redirect()->route('admin.dashboard');
    }

    public function updates(){
        return view('admin.updates');
    }
    
    private function handlePostLoginSession($user)
    {
        $admin = AdminUser::where('primary_client_id', $user->primary_client_id)->first();
        if ($admin) {
            $admin->login_date = now();
            $admin->save();
        }
    
        $website_details = PanelOrder::where("id", WEBSITE_ID)->first();
        $cur = Currency::where("currency_get", $website_details->currency)->first();
    
        Session::put('current_currency_id', $cur->currency_id);
        Session::put('access', $user->access);
        Session::put('type', $user->type);
    }

}
