<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\View;
use Symfony\Component\HttpFoundation\Response;

class CheckMaintenanceMode
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        try {
            $generalSettings = View::shared('generalSettings');
            
            if ($generalSettings && isset($generalSettings->site_maintenance) && $generalSettings->site_maintenance == 1 && !Route::is('admin.*')) {
                return response()->view('maintenance');
            }
        } catch (\Exception $e) {
            // Ignore errors during bootstrap - allow request to continue
        }

        return $next($request);
    }
}
