<?php

declare(strict_types=1);

namespace App\Actions;

use Illuminate\Http\Request;

final class ResolveUserLocaleAction
{
    public function execute(Request $request): string
    {
        $supported = $this->supportedLocales();
        $fallback = $this->defaultLocale($supported);

        $cookie = $request->cookie('seyra_locale');

        if (is_string($cookie) && in_array($cookie, $supported, true)) {
            return $cookie;
        }

        return $this->resolveFromAcceptLanguage($request, $supported, $fallback);
    }

    /**
     * @return list<string>
     */
    private function supportedLocales(): array
    {
        $configured = config('seyra.locales');

        if (! is_array($configured)) {
            return ['en'];
        }

        $locales = [];

        foreach ($configured as $locale) {
            if (is_string($locale) && $locale !== '' && ! in_array($locale, $locales, true)) {
                $locales[] = $locale;
            }
        }

        return $locales === [] ? ['en'] : $locales;
    }

    /**
     * @param  list<string>  $supported
     */
    private function defaultLocale(array $supported): string
    {
        $configured = config('seyra.default_locale');

        if (is_string($configured) && in_array($configured, $supported, true)) {
            return $configured;
        }

        return $supported[0] ?? 'en';
    }

    /**
     * @param  list<string>  $supported
     */
    private function resolveFromAcceptLanguage(
        Request $request,
        array $supported,
        string $fallback,
    ): string {
        $header = $request->header('Accept-Language');

        if (! is_string($header) || trim($header) === '') {
            return $fallback;
        }

        $bestLocale = null;
        $bestQuality = -1.0;
        $bestOrder = PHP_INT_MAX;
        $order = 0;

        foreach (explode(',', $header) as $entry) {
            $parts = explode(';', $entry);
            $languageTag = strtolower(trim($parts[0]));

            if ($languageTag === '' || $languageTag === '*') {
                $order++;

                continue;
            }

            $primary = explode('-', str_replace('_', '-', $languageTag))[0];

            if (! in_array($primary, $supported, true)) {
                $order++;

                continue;
            }

            $quality = 1.0;

            foreach (array_slice($parts, 1) as $parameter) {
                $parameter = trim($parameter);

                if (! str_starts_with($parameter, 'q=')) {
                    continue;
                }

                $qualityValue = substr($parameter, 2);

                if (is_numeric($qualityValue)) {
                    $quality = max(0.0, min(1.0, (float) $qualityValue));
                }
            }

            if ($quality > 0.0 && ($quality > $bestQuality || ($quality === $bestQuality && $order < $bestOrder))) {
                $bestLocale = $primary;
                $bestQuality = $quality;
                $bestOrder = $order;
            }

            $order++;
        }

        return $bestLocale ?? $fallback;
    }
}
