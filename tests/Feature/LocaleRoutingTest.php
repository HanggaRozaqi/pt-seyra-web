<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class LocaleRoutingTest extends TestCase
{
    public function test_root_redirects_to_english_by_default_with_vary_header(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/en');

        $vary = (string) $response->headers->get('Vary');

        $this->assertStringContainsString('Accept-Language', $vary);
        $this->assertStringContainsString('Cookie', $vary);
    }

    public function test_root_uses_accept_language_when_available(): void
    {
        $response = $this->withHeader('Accept-Language', 'id-ID,id;q=0.9,en-US;q=0.8')->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/id');
    }

    public function test_root_uses_the_locale_cookie_when_available(): void
    {
        $response = $this->withCookie('seyra_locale', 'id')->get('/');

        $response->assertStatus(302);
        $response->assertRedirect('/id');
    }

    public function test_localized_response_queues_a_hardened_locale_cookie(): void
    {
        $response = $this->get('/id');

        $response->assertOk();

        $localeCookie = null;

        foreach ($response->headers->getCookies() as $cookie) {
            if ($cookie->getName() === 'seyra_locale') {
                $localeCookie = $cookie;

                break;
            }
        }

        $this->assertNotNull($localeCookie);
        $this->assertTrue($localeCookie->isHttpOnly());
        $this->assertSame('lax', $localeCookie->getSameSite());
        $this->assertSame('/', $localeCookie->getPath());
        $this->assertGreaterThan(time() + (364 * 24 * 60 * 60), $localeCookie->getExpiresTime());
    }

    #[DataProvider('localizedRoutes')]
    public function test_all_localized_routes_render_with_the_correct_language(
        string $path,
        string $locale,
    ): void {
        $response = $this->get($path);

        $response->assertOk();
        $response->assertHeader('Content-Language', $locale);
        $response->assertSee('<html lang="'.$locale.'"', false);
    }

    /**
     * @return array<string, array{0: string, 1: string}>
     */
    public static function localizedRoutes(): array
    {
        return [
            'id home' => ['/id', 'id'],
            'id about' => ['/id/tentang-kami', 'id'],
            'id products index' => ['/id/produk', 'id'],
            'id products show' => ['/id/produk/korintje-ka-aa', 'id'],
            'id quality' => ['/id/kualitas-dan-ekspor', 'id'],
            'id rfq' => ['/id/minta-penawaran', 'id'],
            'id privacy' => ['/id/kebijakan-privasi', 'id'],
            'id terms' => ['/id/syarat-ketentuan', 'id'],
            'en home' => ['/en', 'en'],
            'en about' => ['/en/about-us', 'en'],
            'en products index' => ['/en/products', 'en'],
            'en products show' => ['/en/products/korintje-ka-aa', 'en'],
            'en quality' => ['/en/quality-and-export', 'en'],
            'en rfq' => ['/en/request-quotation', 'en'],
            'en privacy' => ['/en/privacy-policy', 'en'],
            'en terms' => ['/en/terms-and-conditions', 'en'],
        ];
    }

    #[DataProvider('invalidPaths')]
    public function test_invalid_prefixes_and_cross_locale_slugs_return_not_found(string $path): void
    {
        $this->get($path)->assertNotFound();
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function invalidPaths(): array
    {
        return [
            'unsupported locale root' => ['/fr'],
            'unsupported locale about' => ['/de/about-us'],
            'english slug under indonesian prefix' => ['/id/about-us'],
            'indonesian slug under english prefix' => ['/en/tentang-kami'],
            'unknown product slug' => ['/en/products/unknown-grade'],
            'unknown indonesian product slug' => ['/id/produk/unknown-grade'],
        ];
    }

    public function test_language_switcher_maps_indonesian_about_to_english_about(): void
    {
        $response = $this->get('/id/tentang-kami');

        $response->assertOk();
        $response->assertSee('href="'.route('en.about').'"', false);
    }

    public function test_indonesian_pages_keep_internal_navigation_links_in_indonesian(): void
    {
        $response = $this->get('/id');

        $response->assertOk();
        $response->assertSee('href="'.route('id.about').'"', false);
        $response->assertSee('href="'.route('id.products.index').'"', false);
        $response->assertSee('href="'.route('id.quality').'"', false);
        $response->assertSee('href="'.route('id.rfq.create').'"', false);
    }
}
