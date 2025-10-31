<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;

class VerifyAdminOtp
{
    public function handle($request, Closure $next)
    {
        $user = Auth::guard('admin')->user();

        if ($user && !session()->has('admin_otp_verified')) {
            $isAllowedRoute = $request->routeIs('admin.login') ||
                              $request->routeIs('admin.login_post') ||
                              $request->routeIs('admin.verifyOtpPost');

            // Allow access to login/otp routes only if OTP is still valid
            if ($isAllowedRoute && $user->email_code_expires_at && now()->lessThan($user->email_code_expires_at)) {
                return $next($request);
            }

            // OTP expired → logout and redirect to login
            Auth::guard('admin')->logout();
            session()->forget('admin_otp_verified');

            return redirect()->route('admin.login')->withErrors([
                'otp' => 'Your session expired. Please login again.'
            ]);
        }

        return $next($request);
    }
}
