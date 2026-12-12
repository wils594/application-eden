<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class EnsureAdmin
{
    public function handle(Request $request, Closure $next): Response
{
    if (!Auth::guard('web')->check()) {
        abort(403, 'Session administrateur non reconnue.');
    }

    if (Auth::guard('web')->user()->role !== 'admin') {
        abort(403, 'Le compte connecté ne possède pas le rôle administrateur.');
    }

    return $next($request);
}
}
