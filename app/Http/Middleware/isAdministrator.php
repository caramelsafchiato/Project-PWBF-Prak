<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

// PERBAIKAN: Gunakan 'IsAdministrator' (Huruf I Besar)
class IsAdministrator
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // 1. Cek apakah sudah login
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Silakan login terlebih dahulu.');
        }

        // 2. Ambil role dari session (sesuai LoginController kamu)
        $userRole = session('user_role');

        // 3. Cek apakah role-nya 1 (Administrator)
        // Gunakan '==' biar aman (jaga-jaga kalau datanya string "1" atau integer 1)
        if ($userRole == 1) {
            return $next($request); 
        } 
        
        // 4. Kalau bukan admin, lempar ke Home
        else {
            return redirect()->route('site.home')->with('error', 'Anda tidak memiliki akses ke halaman tersebut.');
        }   
    }
}