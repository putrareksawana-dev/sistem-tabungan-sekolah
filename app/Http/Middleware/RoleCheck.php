<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleCheck
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        // Cek apakah role user yang login SESUAI dengan yang diminta route
        if ($request->user()->role !== $role) { // Jika tidak sesuai
            abort(403, 'Anda tidak punya akses ke halaman ini !'); // Tampilkan error 403 Forbidden
        }
        return $next($request); // Lanjutkan request jika sesuai
    }
}
