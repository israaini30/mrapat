<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckRole
{
    // public function handle(Request $request, Closure $next, string $role)
    // {
    //     if (Auth::check() == 1) {
    //         if ($role == 'admin' && auth()->user()->role_id == 1) {
    //             return $next($request);
    //         } elseif ($role == 'pimpinan' && auth()->user()->role_id == 2) {
    //             return $next($request);
    //         } elseif ($role == 'bendahara' && auth()->user()->role_id == 3) {
    //             return $next($request);
    //         } elseif ($role == 'peserta' && auth()->user()->role_id == 4) {
    //             return $next($request);
    //         } else {
    //             return abort(403);
    //         }
    //     } else {
    //         return abort(403);
    //     }
    //     return $next($request);
    // }

    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (Auth::check()) {
            // Ambil role_id user yang sedang login
            $userRole = auth()->user()->role_id;

            // Cek apakah user memiliki salah satu role yang diizinkan
            if (in_array($userRole, $roles)) {
                return $next($request);
            } else {
                return abort(403); // Forbidden
            }
        } else {
            return redirect('/login'); // Redirect ke halaman login
        }
    }
}
