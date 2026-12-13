<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PlayerMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Memastikan pengguna sudah login
        if (!$request->user()) {
            return redirect()->route('login');
        }

        // Memastikan pengguna memiliki role player
        if ($request->user()->role !== 'player') {
            abort(403, 'Halaman ini hanya dapat diakses oleh Player.');
        }

        return $next($request);
    }
}
