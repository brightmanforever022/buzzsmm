<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\ClientReport;
use App\Models\PanelOrder;
use App\Models\Refill;
use App\Models\ServiceApi;
use App\Models\Setting;
use Illuminate\Support\Facades\Validator;
use DB;
use Illuminate\Support\Facades\DB as FacadesDB;
use Yajra\DataTables\Facades\DataTables;
use App\Services\EmailService; 

class AccountController extends Controller
{
    private EmailService $emailService;
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct(EmailService $emailService)
    {
        $this->middleware('auth');
        $this->emailService = $emailService;
    }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index(Request $request)
    {
		if(Auth::guard('web')->check()){
            
        $user =  Auth::guard('web')->user();
        $settings = Setting::where('website_id',WEBSITE_ID)->first();
        if($settings->site_theme){
            if($settings->site_theme == 'simple'){
                return view('accounts',compact('user','settings'));
            }
            return view($settings->site_theme.'.accounts',compact('user','settings'));
            }
        } else {
            return redirect('login');
        }
    }

    public function api(Request $request)
    {       
        $user = Auth::guard('web')->user();
        $panels = PanelOrder::where('cust_id', $user->client_id)->get();

        $insertArr = [
            'client_id'   => $user->client_id,
            'action'      => "API Key Registration",
            'report_ip'   => GetIP(),
            'report_date' => now(),
            'website_id'  => WEBSITE_ID,
        ];

        ClientReport::create($insertArr);

        $apikey = CreateApiKey([
            'email'    => $user->email,
            'username' => $user->username
    ]);

    $updateArr = ['apikey' => $apikey];

    User::where('client_id', $user->client_id)
        ->where('website_id', WEBSITE_ID)
        ->update($updateArr);

    foreach ($panels as $panel) {
        if ($panel->database_name) {
            $table = $panel->database_name . '.service_api';
            FacadesDB::table($table)->update(['api_key' => $apikey]);
        }
    }

    //  Send Email Notification after api generate
    $settings = Setting::where('website_id', WEBSITE_ID)->first();

    $data = [
        'email_to'       => $user->email,
        'from_email'     => $settings->smtp_user,
        'from_name'      => config('app.name'),
        'reply_to_email' => $settings->smtp_user,
        'reply_to_name'  => config('app.name'),
        'subject'        => 'API Key changed to account @' . $user->username,
        'email_template' => 'apiKeyNotification',
        'content'        => [
            'username'  => $user->username,
            'site_name' => config('app.name')
        ],
    ];

    $smtpConfig = [
        'host'       => $settings->smtp_server,
        'port'       => $settings->smtp_port,
        'username'   => $settings->smtp_user,
        'password'   => $settings->smtp_pass,
        'encryption' => $settings->smtp_protocol,
    ];

    // You must have EmailService injected into the controller to call this
    $this->emailService->sendEmail($data, $smtpConfig);

    return redirect()->route('account')->with('success', "API Key was successfully generated: " . $apikey);
}


    public function profile(Request $reqeust){
       
        $user =  Auth::guard('web')->user();
        $user = User::where("client_id",$user->client_id)->first();

        $user->name = isset($reqeust->name) ? $reqeust->name : null;
        $user->email = $reqeust->email;
        $user->telephone = isset($reqeust->telephone) ? $reqeust->telephone : null;;
        $user->timezone = $reqeust->timezone;
        $user->save();

        $user = User::where("client_id",$user->client_id)->first();

        return redirect()->route('account')->with('success', "Profile has been updated");
    }

    public function password_reset(Request $reqeust){

    }

}