<?php

// app/Http/Middleware/DisableCsrf.php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class DisableCsrf
{
    public function handle(Request $request, $next)
    {
        // Esto "desactiva" CSRF solo para APIs
        return $next($request);
    }
}
