<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class EnsureNotBlocked
{
    /**
     * End active sessions immediately when an account is blocked.
     *
     * @param  Closure(Request): Response  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user !== null && $user->is_blocked) {
            Log::info('Blocked user session terminated', ['user_id' => $user->id]);

            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Your account has been blocked.'], 403);
            }

            return redirect()
                ->route('login')
                ->with('error', 'Your account has been blocked. Please contact an administrator.');
        }

        return $next($request);
    }
}
