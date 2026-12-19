<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use App\Models\Log;

class LogAdminActivity
{
    public function handle(Request $request, Closure $next)
    {
        // Only log GET requests that are not AJAX
            $guard = 'web';

            if (Auth::guard($guard)->check()) {
                $user = Auth::guard($guard)->user();

                // Use full URL or route name
                $currentRoute = \Route::current()?->getName() ?? $request->fullUrl();
                $lastRoute = Session::get('previous_logged_route');

                if ($currentRoute !== $lastRoute) {
                    // Save current route in session
                    Session::put('previous_logged_route', $currentRoute);

                    // Log it
                    Log::create([
                        'user_id' => $user->id,
                        'action' => [
                            'controller' => optional(\Route::current()?->controller) ? class_basename(\Route::current()->controller) : 'Unknown',
                            'method'     => \Route::current()?->getActionMethod(),
                            'route_name' => \Route::current()?->getName(),
                        ],
                        'url' => $request->path(),
                        'ip'  => $request->ip(),
                    ]);

                }
            }

        return $next($request);
    }
}
