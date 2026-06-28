<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SuperAdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
   public function handle(Request $request, Closure $next): Response
{
    // Sesuaikan logika cek super admin Anda
    if (!auth()->check() || !auth()->user()->isSuperAdmin()) {
        abort(403, 'AKSES DITOLAK: Hanya Super Admin yang boleh masuk.');
    }

    return $next($request);
}
}
