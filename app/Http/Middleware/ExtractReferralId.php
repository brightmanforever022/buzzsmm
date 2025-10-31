<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\User;

class ExtractReferralId
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $referralId = $request->query('referral');

        if ($referralId != null) {
            $request->session()->put('referral_id', $referralId);
             $user = User::where("affiliate_id", $referralId)->first();
             if(!empty($user)) {
                 User::where("affiliate_id", $referralId)->update(['total_visits' => $user->total_visits + 1]);
               
             }
        
        }

        return $next($request);
    }
}
