// <?php
// namespace App\Http\Middleware;

// use Closure;
// use Illuminate\Http\Request;
// use Illuminate\Support\Facades\Log;

// class RedirectCallbackGet
// {
//     public function handle(Request $request, Closure $next)
//     {
//         if ($request->isMethod('get') && $request->is('addfunds/callback/*')) {
//             Log::warning("GET request received for callback route: {$request->path()}. Redirecting to addfunds.");
//             return redirect()->route('addfunds')->with('error', 'Invalid callback access. Please try again.');
//         }
//         return $next($request);
//     }
// }