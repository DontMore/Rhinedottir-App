<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class StaffAccess
{
    private const ALLOWED_ROLES = ['Admin', 'superadmin', 'PIC'];

    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || !in_array(auth()->user()->role, self::ALLOWED_ROLES, true)) {
            abort(403);
        }

        return $next($request);
    }
}
