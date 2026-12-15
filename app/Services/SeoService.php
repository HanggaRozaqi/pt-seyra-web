<?php

declare(strict_types=1);

namespace App\Services;

use App\DataTransferObjects\SeoMetaData;
use App\Support\LocalizedRoute;
use Illuminate\Http\Request;

final class SeoService
{
    public function forPage(string $page, Request $request): SeoMetaData
    {
        $brandName = $this->stringConfig('seyra.brand_name', 'PT SEYRA');
        $contact = config('seyra.contact');
        $contactEmail = is_array($contact) && is_string($contact['email'] ?? null)
            ? $contact['email']
            : 'export@ptseyra.com';
        $logoUrl = asset('images/brand/pt-seyra-logo.jpg');

        return new SeoMetaData(
            title: $this->translation('seo.'.$page.'.title', $brandName),
            description: $this->translation(
                'seo.'.$page.'.description',
                'PT SEYRA — Indonesian Cinnamomum burmannii cinnamon export and import partner.',
            ),
            canonicalUrl: $request->url(),
            alternates: LocalizedRoute::alternates($request),
            locale: app()->getLocale(),
            ogImage: $logoUrl,
            jsonLd: [
                '@context' => 'https://schema.org',
                '@type' => 'Organization',
                'name' => $brandName,
                'url' => url('/'),
                'logo' => $logoUrl,
                'description' => $this->translation(
                    'seo.organization.description',
                    'Indonesian export and import partner for Cinnamomum burmannii cinnamon.',
                ),
                'email' => $contactEmail,
                'areaServed' => 'Worldwide',
                'knowsAbout' => [
                    'Cinnamomum burmannii',
                    'Indonesian Korintje Cinnamon',
                    'Cassia Vera Export',
                ],
            ],
        );
    }

    private function translation(string $key, string $fallback): string
    {
        $value = __($key);

        return is_string($value) ? $value : $fallback;
    }

    private function stringConfig(string $key, string $fallback): string
    {
        $value = config($key);

        return is_string($value) ? $value : $fallback;
    }
}
