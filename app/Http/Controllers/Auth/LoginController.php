<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Currency;
use App\Models\Pages;
use App\Models\User;
use App\Models\Setting;
use App\Providers\RouteServiceProvider;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Lang;
use Illuminate\Support\Facades\Session;
use PhpOffice\PhpSpreadsheet\Calculation\DateTimeExcel\Current;
use DB;
use GuzzleHttp\Client;


class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = RouteServiceProvider::HOME;

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }


    public function login(Request $request)
    {
		$web_details = null;
		try {
			if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
				$web_details = DB::connection('primary')->table(PANEL_ORDER_TABLE)->where('id', WEBSITE_ID)->first();
			}
		} catch (\Exception $e) {
			$web_details = null;
		}
		
		if($web_details && $web_details->status == "renewal" && $web_details->suspension_date && $web_details->suspension_date <= date("Y-m-d")){
			return redirect()->route('suspended');
		}

        if (Auth::guard('web')->check()) {
            return redirect()->route('neworder');
        }
        
        $pageContent = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                    ->where('pages.page_get', "auth")
                    ->where('pages_content.website_id', WEBSITE_ID)
                    ->first();
            }
        } catch (\Exception $e) {
            $pageContent = null;
        }
        
        $settings = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $settings = Setting::where('website_id', WEBSITE_ID)->first();
            }
        } catch (\Exception $e) {
            $settings = null;
        }

        $referralId = $request->session()->get('referral_id');

        if(!empty($referralId)){
            return redirect('/signup');
        }
        
        if($settings && $settings->site_theme){
            return view($settings->site_theme.'.auth.login',compact('pageContent','settings'));
        }else{
            return view('auth.login',compact('pageContent','settings'));
        }
    }

    public function login_process(Request $request)
    {
        $data_ = $request->all();
        $postdata = $request->all();
        $email = $postdata['email'];

        if(isset($data_['g-recaptcha-response'])){
            $recaptchaResponse = $request->input('g-recaptcha-response');
            $secret = config('services.recaptcha.secret'); 
            $client = new Client();
    
            $response = $client->post('https://www.google.com/recaptcha/api/siteverify', [
                'form_params' => [
                    'secret'   => $secret,
                    'response' => $recaptchaResponse,
                    'remoteip' => $request->ip(),
                ]
            ]);
    
            $responseData = json_decode($response->getBody()->getContents());
    
            if($responseData->success == false ){
                $csrf_token = csrf_token(); 
                return response()->json(['status' => 0, 'message' =>'Please Complete the Recaptcha to proceed', 'csrf_token' => $csrf_token], 200);
            }
        }


        $credentials = $request->only('email', 'password');
        $remember = $request->has('remember_me') ? true : false;

        if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $login = Auth::guard('web')->attempt($credentials, $remember);
        } else {
            $credentials['username'] = $credentials['email'];
            unset($credentials['email']);
            $login = Auth::guard('web')->attempt($credentials, $remember);
        }

        if ($login) {
            $user = Auth::guard('web')->user();

            User::where("client_id",$user->client_id)->update(['login_date' => date("Y-m-d H:i:s"), 'login_ip' => GetIP() ]);

            if ($user->client_type == 1) {
                Auth::guard('web')->logout();
                $request->session()->regenerateToken();
                $csrf_token = csrf_token();
                return response()->json(['status' => 0, 'message' => Lang::get('auth.user_inactive_account'), 'csrf_token' => $csrf_token], 200);
            }

            if($user->type == 'admin'){
                Auth::guard('web')->logout();
                $request->session()->regenerateToken();
                $csrf_token = csrf_token();
                return response()->json(['status' => 0, 'message' => Lang::get('auth.failed'), 'csrf_token' => $csrf_token], 200);
            }

            // Session::put('current_currency_id', 1);
            return response()->json(['status' => 1, 'message' => Lang::get('auth.login_success')], 200);
        }else{
            return response()->json(['status' => 0, 'message' => 'Invalid', 'errors' => [['Credentials Wrong']]], 200);
        }

        // return back()->withErrors([
        //     'email' => 'The provided credentials do not match our records.',
        // ]);

        $request->session()->regenerateToken();
        $csrf_token = csrf_token();
        return response()->json(['status' => 0, 'message' => Lang::get('auth.failed'), 'csrf_token' => $csrf_token], 200);
    }


    public function logout()
    {
        Auth::guard('web')->logout();
        return redirect()->route('login');
    }

    public function dashboard()
    {
        return view('web.dashboard');
    }

    public function change_currency(Request $request)
    {
        $id = $request->id;
        if (!empty($id)) {
            $currency = Currency::where(['currency_id' => $id, 'currency_status' => '1'])->first();
            if (!empty($currency)) {
                Session::put('current_currency_id', $id);
            }
        }
        return redirect()->route('neworder');
    }

    public function username()
    {
        return 'username';
    }

    public function terms()
    {
        $pageContent = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
                    ->where('pages.page_get', "terms")
                    ->where('pages_content.website_id', WEBSITE_ID)
                    ->first();
            }
        } catch (\Exception $e) {
            $pageContent = null;
        }
			
		$settingModel = null;
        try {
            if (defined('WEBSITE_ID') && WEBSITE_ID !== '') {
                $settingModel = Setting::where('website_id', WEBSITE_ID)->first();
            }
        } catch (\Exception $e) {
            $settingModel = null;
        }
        
        if($settingModel && $settingModel->site_theme){
            return view($settingModel->site_theme.'.auth.terms',compact('pageContent','settingModel'));
        }else{
            return view('auth.terms',compact('pageContent','settingModel'));
        }
    }
}