<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SoloCelular
{
    public function handle(Request $request, Closure $next): Response
    {
        $userAgent = $request->header('User-Agent', '');
        $esCelular = preg_match('/Mobile|Android|iPhone|iPad|Windows Phone/i', $userAgent);

        if ($esCelular) {
            return redirect('/movil');
        }

        return $next($request);
    }
}
