<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $role): Response
    {
        // User Login Check
        if(!$request->user())
        {
            return redirect('/login');
        }

        // Role Check
        if($request->user()->role != $role)
        {
            abort(403, 'Unauthorized Access');
        }

        return $next($request);
    }
}