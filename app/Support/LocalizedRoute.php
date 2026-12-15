<?php

declare(strict_types=1);

namespace App\Support;

use Illuminate\Http\Request;
use InvalidArgumentException;

final class LocalizedRoute
{
    /**
     * @var list<string>
     */
    private const LOGICAL_ROUTES = [
        'home',
        'about',
        'products.index',
        'products.show',
        'quality',
        'rfq.create',
        'legal.privacy',
        'legal.terms',
    ];

    /**
     * @param  array<string, mixed>  $parameters
     */
    public static function url(string $logicalName, array $parameters = [], ?string $locale = null): string
    {
        if (! in_array($logicalName, self::LOGICAL_ROUTES, true)) {
            throw new InvalidArgumentException("Unsupported logical route [{$logicalName}].");
        }

        $targetLocale = $locale !== null
            ? self::normalizeLocale($locale)
            : self::activeLocale();

        return route($targetLocale.'.'.$logicalName, $parameters);
    }

    public static function logicalNameFromRoute(?string $routeName): ?string
    {
        if ($routeName === null) {
            return null;
        }

        foreach (self::supportedLocales() as $locale) {
            $prefix = $locale.'.';

            if (! str_starts_with($routeName, $prefix)) {
                continue;
            }

            $logicalName = substr($routeName, strlen($prefix));

            return in_array($logicalName, self::LOGICAL_ROUTES, true) ? $logicalName : null;
        }

        return null;
    }

    public static function switchUrl(Request $request, string $targetLocale): string
    {
        $route = $request->route();

        if ($route !== null) {
            $logicalName = self::logicalNameFromRoute($route->getName());

            if ($logicalName !== null) {
                return self::url($logicalName, $route->parameters(), $targetLocale);
            }
        }

        return self::url('home', [], $targetLocale);
    }

    /**
     * @return array<string, string>
     */
    public static function alternates(Request $request): array
    {
        $alternates = [];
        $locales = self::supportedLocales();

        foreach (['id', 'en'] as $preferredLocale) {
            if (in_array($preferredLocale, $locales, true)) {
                $alternates[$preferredLocale] = self::switchUrl($request, $preferredLocale);
            }
        }

        foreach ($locales as $locale) {
            if (! array_key_exists($locale, $alternates)) {
                $alternates[$locale] = self::switchUrl($request, $locale);
            }
        }

        $defaultLocale = self::defaultLocale();

        $alternates['x-default'] = $alternates[$defaultLocale]
            ?? self::url('home', [], $defaultLocale);

        return $alternates;
    }

    private static function activeLocale(): string
    {
        return self::normalizeLocale(app()->getLocale());
    }

    private static function defaultLocale(): string
    {
        $supported = self::supportedLocales();
        $configured = config('seyra.default_locale');

        if (is_string($configured) && in_array($configured, $supported, true)) {
            return $configured;
        }

        return $supported[0] ?? 'en';
    }

    private static function normalizeLocale(?string $locale): string
    {
        $supported = self::supportedLocales();

        if (is_string($locale) && in_array($locale, $supported, true)) {
            return $locale;
        }

        return self::defaultLocale();
    }

    /**
     * @return list<string>
     */
    private static function supportedLocales(): array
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
}
