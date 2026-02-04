<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();

        if ($role === 'admin' && !$user->isAdmin()) {
            return redirect()->route('login')->with('error', 'Akses ditolak. Anda tidak memiliki akses admin.');
        }

        if ($role === 'kasir' && !$user->isKasir()) {
            return redirect()->route('login')->with('error', 'Akses ditolak. Anda tidak memiliki akses kasir.');
        }

        if ($role === 'user' && !$user->isUser()) {
            return redirect()->route('login')->with('error', 'Akses ditolak. Anda tidak memiliki akses user.');
        }

        return $next($request);
    }
}
