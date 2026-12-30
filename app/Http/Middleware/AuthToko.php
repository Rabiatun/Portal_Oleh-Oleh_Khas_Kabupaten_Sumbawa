<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuthToko
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('toko_logged_in')) {
            return redirect()->route('login')
                ->with('info', 'Silakan login terlebih dahulu untuk mengakses panel toko.');
        }

        return $next($request);
    }
}
