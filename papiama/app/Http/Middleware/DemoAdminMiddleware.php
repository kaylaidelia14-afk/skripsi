<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class DemoAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = session('papiama_user');

        if (! $user || ($user['role'] ?? null) !== 'admin') {
            abort(403, 'Akses ditolak. Halaman ini hanya dapat diakses oleh Admin.');
        }

        return $next($request);
    }
}
