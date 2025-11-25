<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class LoginAttemptMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        if ($request->isMethod('post') && $request->route()->getName() === 'login') {
            $blockedUntil = $request->session()->get('login_blocked_until');
            
            if ($blockedUntil && now()->lt($blockedUntil)) {
                $remainingMinutes = now()->diffInMinutes($blockedUntil);
                return back()->withErrors([
                    'email' => "Login diblokir. Coba lagi dalam {$remainingMinutes} menit.",
                ])->withInput($request->except('password'));
            }
            
            // Reset attempts on successful access
            if ($blockedUntil && now()->gte($blockedUntil)) {
                $request->session()->forget(['login_attempts', 'login_blocked_until']);
            }
        }
        
        return $next($request);
    }
}