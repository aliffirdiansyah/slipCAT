<?php

namespace App\Http\Middleware;

use Carbon\Carbon;
use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleTimeLimitMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle($request, Closure $next)
    {
        $user = Auth::user();

        // Cek role tertentu (misalnya "user")
        if ($user && $user->hasRole('demo')) {
            $loginTime = $user->login_at;

            if ($loginTime && Carbon::parse($loginTime)->addHour()->isPast()) {
                Auth::logout();
                return redirect()->route('login')->withErrors(['message' => 'Waktu akses Anda telah habis.']);
            }
        }

        return $next($request);
    }
}
