<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Providers\RouteServiceProvider;
use App\Models\User;
use App\Models\ClientReport;
use App\Models\Pages;
use App\Models\{Setting, SignupSocialFields};
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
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
        $this->middleware('guest');
    }

    public function index(Request $request)
    {
        if (Auth::guard('web')->check()) {
            return redirect()->route('neworder');
        }

        $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
        if ($generalSettings->register_page == 1) {
            return redirect()->route('login');
        }
        $pageContent = Pages::join('pages_content', 'pages_content.page_id', '=', 'pages.page_id')
            ->where('pages.page_get', "signup")
            ->where('pages_content.website_id', WEBSITE_ID)
            ->first();

        $social_platform = SignupSocialFields::where('website_id', WEBSITE_ID)->orderBy('series_no', 'ASC')->get();

        $referralId = $request->session()->get('referral_id');
        if($generalSettings->site_theme){
            return view($generalSettings->site_theme.'.auth.register', compact('pageContent', 'referralId','generalSettings', 'social_platform'));
        }else{
            return view('auth.register', compact('pageContent', 'referralId','generalSettings'));
        }
    }

    public function store(Request $request)
    {          
        $required_fields_get = SignupSocialFields::where('website_id', WEBSITE_ID)->where('required', 'yes')->get()->pluck('name');
        $dynamicFields = collect($required_fields_get);

        $rules = [
            'email' => 'required|email|unique:clients,email',
            'username' => 'required|unique:clients,username',
            'password' => 'required|confirmed|min:6',
        ];

        foreach ($dynamicFields as $field) {
            $rules[$field] = 'required';
        }

        $validatedData = $request->validate($rules);
        
        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        $googlesecret = $settings->recaptcha_secret;


        if ($settings->recaptcha == 2 && !empty($googlesecret)) {
            $rules['g-recaptcha-response'] = ['required', function ($attribute, $value, $fail) use ($googlesecret) {
                $response = Http::asForm()->post('https://www.google.com/recaptcha/api/siteverify', [
                    'secret' => $googlesecret,
                    'response' => $value,
                ]);

                $result = json_decode($response->body());

                if (!$result->success) {
                    $fail('reCAPTCHA verification failed. Please try again.');
                }
            }];
        }

        $validator = Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }
        
        $apikey = $this->CreateApiKey($request->all());
        $affiliate = $this->CreateAffiliateId($request->all());
        $referral = $request->referral;
        $aff = [];
        $aff['pending_referrals'] = 0;

        if ($referral != null) {
            if (!($this->userdata_check("affiliate_id", $referral))) {
                return redirect()->back()->with('error', "Referral code is not valid");
            } else {
                $aff = User::where("affiliate_id", $referral)->where("website_id", WEBSITE_ID)->first()->toArray();
                if (empty($aff)) {
                    return redirect()->back()->with('error', "Referral code is not valid");
                }
            }
        }

        $last_user = 1;
        $last_user_row = User::where("website_id", WEBSITE_ID)->orderby("client_id", "DESC")->first();

        if (!empty($last_user_row)) {
            $last_user = $last_user_row->client_id;
        }

        $now_client_id = $last_user + 1;

        $payment_access = '{"paypal":"1","coinpayments":"1","paytm":"1","razorpay":"1","paytmqr":"1","perfectmoney":"1"}';
        $data = $request->all();
        
        $admin = \App\Models\PanelOrder::where('id', WEBSITE_ID)->first();
        $siteCurrencyCode = $admin->currency; 
        
        $currencyRow = \App\Models\Currency::on('primary')
            ->where('currency_get', $siteCurrencyCode)
            ->first();
        
        $currencyId = $currencyRow ? $currencyRow->currency_id : 1; 
        
        $insertArr = [
            'name' => isset($data['name']) ? $data['name'] : null,
            'email' => $data['email'],
            'username' => $data['username'],
            'client_id' => $now_client_id,
            'password' => Hash::make($data['password']),
            'telephone' => $data['telephone'] ?? null,
            'register_date' => date("Y-m-d H:i:s"),
            'login_date'      => now(),   // added new 
            'login_ip'  => $request->ip(),// added new 
            'apikey' => $apikey,
            'affiliate_id' => $affiliate,
            'referral_id' => $referral,
            'payments_access' => $payment_access,
            'website_id' => WEBSITE_ID,
            'whatsapp' => isset($data['whatsApp']) ? $data['whatsApp'] : null,
            'skype' => isset($data['skype']) ? $data['skype'] : null,
            'website' => isset($data['website']) ? $data['website'] : null,
            'first_last_name' => isset($data['first_last_name']) ? $data['first_last_name'] : null,
            'phone' => isset($data['phone']) ? $data['phone'] : null,
            'telegram' => isset($data['telegram']) ? $data['telegram'] : null,
            'currency'        => $currencyId,
        ];

        $user = User::create($insertArr);

        ClientReport::create([
            'client_id' => $user->client_id,
            'action' => 'User Signed Up',
            'report_ip' => $request->ip(), //GetIP(), before
            'report_date' => date("Y-m-d H:i:s"),
            'website_id' => WEBSITE_ID
        ]);

        User::where("affiliate_id", $referral)->where("website_id", WEBSITE_ID)->update(['pending_referrals' => $aff['pending_referrals'] + 1]);

        auth()->login($user);

        $request->session()->forget('referral_id');

        return redirect()->to('neworder');
    }


    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:clients'],
            'username' => ['required', 'string', 'username', 'max:255', 'unique:clients'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    protected function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
        ]);
    }

    public function CreateApiKey($userData)
    {
        $data = md5($userData["email"] . $userData["username"] . rand(9999, 2324332));

        $clientData = User::where("apikey", $data)->where("website_id", WEBSITE_ID)->first();

        if (!empty($clientData)) {
            CreateApiKey($userData);
        } else {
            return $data;
        }
    }

    public function CreateAffiliateId($userData)
    {
        $data = md5($userData["username"] . rand(9999, 2324332));
        $clientData = User::where("affiliate_id", $data)->where("website_id", WEBSITE_ID)->first();

        if (!empty($clientData)) {
            CreateAffiliateId($userData);
        } else {
            return $data;
        }
    }

    public function userdata_check($where, $data)
    {
        $clientData = User::where($where, $data)->where("website_id", WEBSITE_ID)->first();
        if ($clientData != null) {
            return true;
        }
        return false;
    }
}
