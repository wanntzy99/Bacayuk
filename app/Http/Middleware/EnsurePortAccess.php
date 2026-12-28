<?php

namespace App\Http\Middleware;

use App\Support\AppPort;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePortAccess
{
    /**
     * Restrict routes to the designated port mode ('customer' on 8000, 'admin' on 8001).
     */
    public function handle(Request $request, Closure $next, string $requiredMode): Response
    {
        $currentMode = AppPort::mode($request);

        if ($currentMode === AppPort::MODE_UNIFIED || $currentMode === $requiredMode) {
            return $next($request);
        }

        abort(404);
    }
}
