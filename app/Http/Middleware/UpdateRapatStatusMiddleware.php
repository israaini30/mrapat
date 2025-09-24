<?php

namespace App\Http\Middleware;

use App\Models\rapat;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateRapatStatusMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
         // Ambil rapat yang masih berstatus 'proses'
         $rapat = rapat::where('status', 'proses')->get();

         // Perbarui status rapat jika waktu selesai sudah terlewati
         foreach ($rapat as $r) {
             if ($r->waktu_selesai <= now()) {
                 $r->status = 'selesai';
                 $r->save();
             }
         }
        return $next($request);
    }
}
