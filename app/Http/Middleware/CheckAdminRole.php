<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure(\Illuminate\Http\Request): (\Illuminate\Http\Response|\Illuminate\Http\RedirectResponse)  $next
     * @return \Illuminate\Http\Response|\Illuminate\Http\RedirectResponse
     */
    public function handle(Request $request, Closure $next)
    {
        // Cek apakah user sudah login dan memiliki role admin
        if (Auth::check()) {
            /** @var \App\Models\User|null */
            $user = Auth::user();
            if ($user->isAdmin()) {
                return $next($request);
            }
        }

        // Jika bukan admin, redirect dengan pesan error
        return redirect('/')->with('error', 'Anda tidak memiliki akses ke halaman ini');
    }
}
