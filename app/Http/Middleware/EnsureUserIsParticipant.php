<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureUserIsParticipant
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login')->with('error', 'Faça login para se inscrever.');
        }

        if (auth()->user()->role !== 'participant') {
            abort(403, 'Apenas participantes podem realizar esta ação.');
        }

        return $next($request);
    }
}
