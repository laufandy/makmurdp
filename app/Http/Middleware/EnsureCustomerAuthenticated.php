<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureCustomerAuthenticated
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! session('customer_id')) {
            return redirect('/login-user')->with('error', 'Silakan login untuk melanjutkan.');
        }

        return $next($request);
    }
}
