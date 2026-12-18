<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AdminIdleTimeout
{
    /**
     * Handle an incoming request and log out inactive or deactivated admins.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        if (Auth::check()) {
            $user = Auth::user();

            if ($user && $user->is_active === false) {
                return $this->forceLogout($request, 'Your account has been deactivated.');
            }

            $timeoutSeconds = max(60, (int) config('session.idle_timeout_minutes', 15) * 60);
            $lastActivity = session('admin_last_activity');

            if ($lastActivity !== null && (now()->timestamp - (int) $lastActivity) >= $timeoutSeconds) {
                return $this->forceLogout($request, 'Session expired due to inactivity. Please login again.');
            }

            session(['admin_last_activity' => now()->timestamp]);
        }

        return $next($request);
    }

    /**
     * Terminate the current authenticated session and redirect to admin login.
     */
    protected function forceLogout(Request $request, string $message)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($request->expectsJson()) {
            return response()->json(['message' => $message], 401);
        }

        return redirect()->route('admin.login')->with('error', $message);
    }
}
