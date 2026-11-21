<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AdminOnly
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->user()?->role !== 'admin') {
            return redirect()
                ->route('dashboard')
                ->with('error', 'Anda hanya dapat melihat data. Fitur ini khusus admin.');
        }

        return $next($request);
    }
}