<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SubscribedMiddleware
{
    public function handle(
        Request $request,
        Closure $next
    ): Response
    {
        if(!auth()->check())
        {
            return redirect('/login');
        }

        if(!auth()->user()->isSubscribed())
        {
            return redirect('/')
                ->with(
                    'error',
                    'Premium Subscription Required'
                );
        }

        return $next($request);
    }
}