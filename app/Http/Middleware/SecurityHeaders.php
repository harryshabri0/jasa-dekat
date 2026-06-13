<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        /** @var Response $response */
        $response = $next($request);

        if (! config('security.headers.enabled', true)) {
            return $response;
        }

        $headers = [
            'X-Frame-Options' => 'SAMEORIGIN',
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
        ];

        if (config('security.headers.csp.enabled', true)) {
            $headers['Content-Security-Policy'] = config('security.headers.csp.value');
        }

        if ($request->isSecure() && config('security.headers.hsts.enabled', false)) {
            $headers['Strict-Transport-Security'] = config('security.headers.hsts.value');
        }

        foreach ($headers as $name => $value) {
            if (filled($value) && ! $response->headers->has($name)) {
                $response->headers->set($name, $value);
            }
        }

        return $response;
    }
}
