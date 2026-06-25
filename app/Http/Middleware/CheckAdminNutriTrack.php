<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdminNutriTrack
{
    public function handle(Request $request, Closure $next): Response
    {
        if ($request->session()->get('rol') !== 'admin') {
            return redirect()->route('dashboard')->with('error', 'Esta seccion es solo para el administrador ejecutivo.');
        }

        return $next($request);
    }
}
