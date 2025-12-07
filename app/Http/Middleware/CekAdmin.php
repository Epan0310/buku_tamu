<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekAdmin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next)
    {
        // SOP SATPAM:
        // Cek dulu, dia bawa kartu "is_admin" gak?
        if (!session('is_admin')) {
            // Kalau gak punya, tendang balik ke halaman sapa
            return redirect('/sapa')->with('error', 'Eits, Anda bukan Admin! Minggir dulu ⛔');
        }

        // Kalau punya, silakan lanjut masuk ke dalam (Controller)
        return $next($request);
    }
}
