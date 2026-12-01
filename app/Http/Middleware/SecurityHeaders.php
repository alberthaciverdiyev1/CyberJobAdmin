<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Admin panel üçün təhlükəsizlik başlıqları.
 *
 * Script/style mənbələrini məhdudlaşdıran tam CSP burada qəsdən yoxdur:
 * Filament/Livewire/Alpine inline skriptlərdən geniş istifadə edir və sərt
 * siyasət paneli sındırar. Bunun əvəzinə skriptlərə təsir etməyən,
 * framing/embedding risklərini bağlayan minimal CSP göndərilir.
 */
class SecurityHeaders
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->headers->set('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->headers->set(
            'Content-Security-Policy',
            "frame-ancestors 'none'; object-src 'none'; base-uri 'self'; form-action 'self'"
        );

        return $response;
    }
}
