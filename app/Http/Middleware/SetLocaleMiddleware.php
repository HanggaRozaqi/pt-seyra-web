<?php

declare(strict_types=1);

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cookie;
use Symfony\Component\HttpFoundation\Response;

final class SetLocaleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $locale = $request->segment(1);
        $locales = config('seyra.locales');

        if (! is_string($locale) || ! is_array($locales) || ! in_array($locale, $locales, true)) {
            abort(404);
        }

        app()->setLocale($locale);
        Carbon::setLocale($locale);

        Cookie::queue(
            Cookie::make(
                'seyra_locale',
                $locale,
                60 * 24 * 365,
                '/',
                null,
                $request->isSecure(),
                true,
                false,
                'lax',
            )
        );

        /** @var Response $response */
        $response = $next($request);

        $response->headers->set('Content-Language', $locale);

        return $response;
    }
}
