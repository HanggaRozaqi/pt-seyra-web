<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Support\LocalizedRoute;
use Tests\TestCase;

class LocalizedRouteTest extends TestCase
{
    public function test_maps_logical_routes_across_locales(): void
    {
        $this->assertSame('/id/tentang-kami', $this->path(LocalizedRoute::url('about', [], 'id')));
        $this->assertSame('/en/about-us', $this->path(LocalizedRoute::url('about', [], 'en')));
    }

    public function test_preserves_route_parameters(): void
    {
        $this->assertSame(
            '/id/produk/korintje-ka-aa',
            $this->path(LocalizedRoute::url('products.show', ['slug' => 'korintje-ka-aa'], 'id')),
        );

        $this->assertSame(
            '/en/products/korintje-ka-aa',
            $this->path(LocalizedRoute::url('products.show', ['slug' => 'korintje-ka-aa'], 'en')),
        );
    }

    public function test_extracts_the_logical_route_name_from_a_localized_route_name(): void
    {
        $this->assertSame('about', LocalizedRoute::logicalNameFromRoute('id.about'));
        $this->assertSame('products.show', LocalizedRoute::logicalNameFromRoute('en.products.show'));
        $this->assertNull(LocalizedRoute::logicalNameFromRoute('root.redirect'));
        $this->assertNull(LocalizedRoute::logicalNameFromRoute(null));
    }

    public function test_uses_active_app_locale_when_locale_argument_is_omitted(): void
    {
        app()->setLocale('id');
        $this->assertSame('/id/tentang-kami', $this->path(LocalizedRoute::url('about')));

        app()->setLocale('en');
        $this->assertSame('/en/about-us', $this->path(LocalizedRoute::url('about')));
    }

    private function path(string $url): string
    {
        $path = parse_url($url, PHP_URL_PATH);

        return is_string($path) ? $path : '';
    }
}
