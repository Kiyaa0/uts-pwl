<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckStaff
{
    public function handle(Request $request, Closure $next): Response
    {
        // Jika user login dan rolenya 'admin', izinkan lewat
        if (auth()->check() && auth()->user()->role === 'admin') {
            return $next($request);
        }

        // Jika bukan admin, tendang ke halaman pembelian
        return redirect()->route('sales.create')->with('error', 'Akses dilarang! Anda bukan Admin.');
    }
}