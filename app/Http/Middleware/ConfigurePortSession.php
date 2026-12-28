<?php

namespace App\Http\Middleware;

use App\Support\AppPort;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ConfigurePortSession
{
    /**
     * Switch the session cookie name dynamically by port before StartSession runs.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $cookieName = AppPort::sessionCookieName($request);

        if ($cookieName !== null) {
            config(['session.cookie' => $cookieName]);
        }

        return $next($request);
    }
}
