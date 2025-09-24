<?php

namespace App\Http\Middleware;

use Auth;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOrPimpinan
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        // Pengecekan apakah user memiliki role admin atau pimpinan
        if (Auth::check() && (Auth::user()->hasRole('admin') || Auth::user()->hasRole('pimpinan'))) {
            return $next($request);
        }

        // Jika user tidak punya role admin atau pimpinan, maka akses ditolak (403)
        abort(403, 'Akses tidak diizinkan.');
    }
}
