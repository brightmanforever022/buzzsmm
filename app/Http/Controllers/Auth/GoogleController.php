<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Laravel\Socialite\Facades\Socialite;
use App\Models\Clients;
use App\Models\Setting;
use App\Models\User;
use App\Models\ClientReport;
use App\Models\PanelOrder;
use App\Models\Currency;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;

class GoogleController extends Controller
{
    /**
     * Redirect to Google (mode = login | signup)
     */
    public function redirect(Request $request)
    {
        $mode = $request->get('mode', 'login');
        session(['google_oauth_mode' => $mode]);

        $settings = Setting::where('website_id', WEBSITE_ID)->first();
        if (!$settings || $settings->google_login_enabled != 1) {
            abort(403, 'Google login not enabled.');
        }

        return Socialite::buildProvider(\Laravel\Socialite\Two\GoogleProvider::class, [
            'client_id'     => $settings->google_client_id,
            'client_secret' => $settings->google_client_secret,
            'redirect'      => url('/confirm_signup'),
        ])->redirect();
    }

    /**
     * Handle callback from Google
     */
    public function callback(Request $request)
    {
        $mode = session('google_oauth_mode', 'login');
        $settings = Setting::where('website_id', WEBSITE_ID)->first();

        if (!$settings || $settings->google_login_enabled != 1) {
            abort(403, 'Google login not enabled.');
        }

        try {
            $googleUser = Socialite::buildProvider(\Laravel\Socialite\Two\GoogleProvider::class, [
                'client_id'     => $settings->google_client_id,
                'client_secret' => $settings->google_client_secret,
                'redirect'      => url('/confirm_signup'),
            ])->stateless()->user();
        } catch (\Exception $e) {
            return redirect()->route('login')
                ->withErrors(['msg' => 'Google authentication failed, please try again.']);
        }

        $email = $googleUser->getEmail();

        // Always search by EMAIL only
        $client = Clients::where('email', $email)
            ->where('website_id', WEBSITE_ID)
            ->first();

        // ---------------- FLOW 1: LOGIN ----------------
        if ($mode === 'login') {
            if (!$client) {
                return redirect()->route('login')
                    ->withErrors(['msg' => 'No account found for this email. Please sign up.'])
                    ->with('google_email', $email);
            }
            
        // Block admin type
            if ($client->type !== 'user') {
                return redirect()->route('login')
                    ->withErrors(['msg' => 'This account is not allowed to log in with Google.']);
            }

            // Update login details only
            $client->update([
                'login_date' => now(),
                'login_ip'   => $request->ip(),
            ]);

            Auth::login($client, true);
            return redirect()->route('neworder');
        }

        // ---------------- FLOW 2: SIGNUP ----------------
        if ($mode === 'signup') {
            if ($client) {
                
                if ($client->type !== 'user') {
                    return redirect()->route('login')
                        ->withErrors(['msg' => 'This account is not allowed to log in with Google.']);
                }
                
                // If already exists, just login
                $client->update([
                    'login_date' => now(),
                    'login_ip'   => $request->ip(),
                ]);
                Auth::login($client, true);
                return redirect()->route('neworder');
            }

            DB::beginTransaction();
            try {
                // Get last client_id
                $lastUserRow = User::where("website_id", WEBSITE_ID)
                    ->orderBy("client_id", "DESC")
                    ->first();
                $nowClientId = $lastUserRow ? $lastUserRow->client_id + 1 : 1;

                // Generate API key + affiliate id
                $apiKey      = md5($email . rand(9999, 2324332));
                $affiliateId = md5($email . rand(9999, 2324332));

                // Default payment access
                $paymentAccess = '{"paypal":"1","coinpayments":"1","paytm":"1","razorpay":"1","paytmqr":"1","perfectmoney":"1"}';

                // Unique username from email
                $baseUsername = explode('@', $email)[0];
                $username     = $baseUsername;
                $count        = 1;
                while (User::where('username', $username)
                        ->where('website_id', WEBSITE_ID)
                        ->exists()) {
                    $username = $baseUsername . $count;
                    $count++;
                }

                // Currency mapping
                $admin = PanelOrder::where('id', WEBSITE_ID)->first();
                $siteCurrencyCode = $admin->currency; // e.g. "USD"

                $currencyRow = Currency::on('primary')
                    ->where('currency_get', $siteCurrencyCode)
                    ->first();
                $currencyId = $currencyRow ? $currencyRow->currency_id : $siteCurrencyCode;

                // Create new user
                $user = User::create([
                    'name'            => $googleUser->getName(),
                    'email'           => $email,
                    'username'        => $username,
                    'client_id'       => $nowClientId,
                    'password'        => bcrypt(Str::random(16)),
                    'website_id'      => WEBSITE_ID,
                    'apikey'          => $apiKey,
                    'affiliate_id'    => $affiliateId,
                    'payments_access' => $paymentAccess,
                    'register_date'   => now(),
                    'login_date'      => now(),
                    'login_ip'        => $request->ip(),
                    'avatar'          => $googleUser->getAvatar(),
                    'first_last_name' => $googleUser->getName(),
                    'currency'        => $currencyId,
                ]);

                // Log report
                ClientReport::create([
                    'client_id'   => $user->client_id,
                    'action'      => 'User Signed Up (Google)',
                    'report_ip'   => $request->ip(),
                    'report_date' => now(),
                    'website_id'  => WEBSITE_ID,
                ]);

                DB::commit();
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->route('signup')
                    ->withErrors(['msg' => 'Unable to create account. Please try again.']);
            }

            Auth::login($user, true);
            return redirect()->route('neworder');
        }

        return redirect()->route('login')
            ->withErrors(['msg' => 'Invalid Google login mode.']);
    }
}
