<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureDivisi
{
    public function handle(Request $request, Closure $next, string ...$divisis): Response
    {
        $user = Auth::user();

        if (! $user || ! in_array($user->divisi, $divisis, true)) {
            abort(403, 'Akses ditolak untuk divisi Anda.');
        }

        return $next($request);
    }
}
