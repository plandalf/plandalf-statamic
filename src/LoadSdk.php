<?php

namespace Plandalf\Statamic;

use Closure;
use Illuminate\Support\Facades\Vite;
use Symfony\Component\HttpFoundation\Response;

class LoadSdk
{
    public function handle($request, Closure $next): Response
    {
        $response = $next($request);
        if ($response->isSuccessful() && str_starts_with((string) $response->headers->get('Content-Type'), 'text/html') && is_string($html = $response->getContent()) && $html !== '') {
            $updated = app(Elements::class)->inject($html, Vite::cspNonce());
            if ($updated !== $html) {
                $response->setContent($updated);
                $response->headers->remove('Content-Length');
            }
        }

        return $response;
    }
}
