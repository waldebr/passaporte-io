<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsOrganizer
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Faça login para acessar esta área.');
        }

        if (auth()->user()->role !== 'organizer') {
            abort(403, 'Acesso proibido.');
        }

        return $next($request);
    }
}
