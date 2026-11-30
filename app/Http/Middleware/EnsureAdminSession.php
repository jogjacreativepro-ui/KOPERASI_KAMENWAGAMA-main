<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAdminSession
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->session()->get('is_admin')) {
            if (auth()->check() && auth()->user()->isAdmin()) {
                $request->session()->put('is_admin', true);

                return $next($request);
            }

            if (auth()->check() && ! auth()->user()->isAdmin()) {
                return redirect()->route('home')->with('error', 'Akses ditolak: Akun customer tidak memiliki izin untuk mengakses area Administrator.');
            }

            return redirect()->route('admin.login');
        }

        return $next($request);
    }
}
