<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use PragmaRX\Google2FA\Google2FA;


class Google2FAController extends Controller
{
    // protected $googleAuthenticator;

    // public function __construct(GoogleAuthenticatorInterface $googleAuthenticator)
    // {
    //     $this->googleAuthenticator = $googleAuthenticator;
    // }

    // Step 1: Display the 2FA setup page with QR code
    // public function showSetupForm()
    // {
    //     $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();

    //     $google2fa = app('pragmarx.google2fa');
    //     // $registration_data = $request->all();
    //     $secret = $google2fa->generateSecretKey();

    //     $twoFa = new Google2FA();
    //     $key = $twoFa->generateSecretKey();
    //     $QR_Image = $twoFa->getQRCodeInline(
    //         $user->username,
    //         $user->email,
    //         $secret
    //     );

    //     // dd($QR_Image);


    //     $google2fa = new Google2FA();
    //     $secretKey = $google2fa->generateSecretKey();
    //     $user->google2fa_secret = $secretKey;
    //     $user->save();

    //     $qrCodeUrl = $google2fa->getQRCodeUrl(
    //         $user->username,
    //         $user->email,
    //         $user->google2fa_secret,
    //         200
    //     );

    //     $qrCodeImage = QrCode::size(200)->generate($qrCodeUrl);
    //     // $qrCode = new QrCode($qrCodeUrl);
    //     // $qrCode->setSize(200);
    //     // $qrCodeImage = $qrCode->writeDataUri();

    //     return view('admin.auth.two-factor', [
    //         'qrCode' => $qrCodeImage,
    //         'secret' => $secretKey,
    //     ]);
    // }
    // working code

    // Step 2: Verify the OTP entered by the user
    // public function verify(Request $request)
    // {
    //     $this->validate($request, [
    //         'one_time_password' => 'required|numeric',
    //         'secret' => 'required|string'
    //     ]);

    //     $data = $request->all();
    //     $otp = $request->input('one_time_password');
    //     $google2fa = new Google2FA();

    //     $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();
    //     $secret = $user->google2fa_secret; 
    //     $window = 24; 

    //     $secret = $request->input('secret');

    //     $secret = trim($request->input('secret'));
    //     $storedSecret = trim($user->google2fa_secret);

    //     // $valid = $google2fa->verifyKey($storedSecret, $secret);
    //     // $valid = $google2fa->verifyKey($secret, $data['one_time_password']);
    //     $valid = $google2fa->verifyKey($secret, $otp, $window);

    //     dd($valid);
    //     if ($valid) {
    //         // If the 2FA code is valid, proceed with the action
    //         // For example, you could log the user in or mark the 2FA as verified
    //         return redirect()->route('home')->with('status', '2FA verified successfully!');
    //     } else {
    //         // If the 2FA code is invalid, show an error
    //         return back()->withErrors(['secret' => 'Invalid 2FA code. Please try again.']);
    //     }
    // }


    public function showSetupForm()
    {
        $user = User::select('*')->where(['type' => 'admin', 'website_id' => WEBSITE_ID])->first();

        if($user->google2fa_secret != null){
            return view('admin.auth.two-factor', [
                'qrCode' => $user->qrCode,
                'secret' => $user->google2fa_secret,
            ]);
            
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

            return view('admin.auth.two-factor', [
                'qrCode' => $qrCodeImage,
                'secret' => $secretKey,
            ]);
        }

    }

    public function verify(Request $request)
    {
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
            return redirect()->route('home')->with('status', '2FA verified successfully!');
        } else {
            return back()->withErrors(['one_time_password' => 'Invalid 2FA code. Please try again.']);
        }
    }
}
