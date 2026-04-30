<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureJury
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! $request->user() || ! $request->user()->isJury()) {
            abort(403, 'Bu sayfaya yalnızca jüri üyeleri erişebilir.');
        }

        return $next($request);
    }
}
