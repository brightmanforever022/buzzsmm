<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use App\Services\EmailService;
use Illuminate\Foundation\Auth\SendsPasswordResetEmails;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;
use Redirect;
use Carbon\Carbon;

class ForgotPasswordController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Password Reset Controller
    |--------------------------------------------------------------------------
    |
    | This controller is responsible for handling password reset emails and
    | includes a trait which assists in sending these notifications from
    | your application to your users. Feel free to explore this trait.
    |
    */

    use SendsPasswordResetEmails;

    protected  $emailService;

    public function __construct(EmailService $emailService)
    {
        $this->emailService = $emailService;
    }

    public function index()
    {
        $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
        if($generalSettings->resetpass_page == 1) {
            return redirect()->route('login');
        }
        if($generalSettings->site_theme){
        return view($generalSettings->site_theme.'.auth.forgotPassword',compact('generalSettings'));
        }else{
            return view('auth.forgotPassword',compact('generalSettings'));
        }
    }

    public function forgotPass(Request $request)
    {
        $user =  User::where("username", $request->username)->first();

        if (!empty($user)) {
            $pass = rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9) . rand(0, 9);

            User::where("username", $request->username)->update(["password" => Hash::make($pass)]);

            $generalSettings = Setting::where('website_id', WEBSITE_ID)->first();
            $msg = "Your new password is: " . $pass;

            if ($generalSettings->resetpass_email == 2) {
                // send forgot password mail
               $data = [
                    'email_to'       => $user->email,
                    'from_email'     => $generalSettings->smtp_user,
                    'from_name'      => config('app.name'),
                    'reply_to_email' => $generalSettings->smtp_user,
                    'reply_to_name'  => config('app.name'),
                    'subject'        => 'New Password',
                    'email_template' => 'forgotPassword',
                    'content'        => [
                        'message'    => $msg,
                        'date'       => Carbon::now()->format('Y-m-d H:i:s'),
                        'site_name'  =>  config('app.name'),
                        'username'   => $user->username
                    ]
                ];

                $smtpConfig = [
                    "host"  => $generalSettings->smtp_server,
                    "port"  => $generalSettings->smtp_port,
                    "username"  => $generalSettings->smtp_user,
                    "password"  => $generalSettings->smtp_pass,
                    "encryption" => $generalSettings->smtp_protocol,
                ];
                // print_r($smtpConfig);exit;
                $this->emailService->sendEmail($data, $smtpConfig);
            }

            if($generalSettings->resetpass_sms == 2) {
                // send forgot password sms
                sendSMSToAdmin($user->telephone, $msg);
            }

            return redirect()->back()->with(['msg' => 'New Password has been send to your Email']);
        } else {
            return redirect()->back()->withErrors(['msg' => 'User does not exist']);
        }
    }
}
