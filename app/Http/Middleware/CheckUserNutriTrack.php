<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserNutriTrack
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('rol') === 'admin') {
            return redirect()->route('admin.dashboard')->with('error', 'El administrador solo puede ver indicadores ejecutivos.');
        }

        return $next($request);
    }
}
