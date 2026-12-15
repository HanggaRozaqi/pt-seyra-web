<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_localized_web_response_includes_enterprise_security_headers(): void
    {
        $response = $this->get('/en');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
        $response->assertHeader('Content-Language', 'en');
        $response->assertHeader(
            'Content-Security-Policy',
            "default-src 'self'; script-src 'self' 'unsafe-inline' https://challenges.cloudflare.com; style-src 'self' 'unsafe-inline' https://fonts.bunny.net; font-src 'self' https://fonts.bunny.net data:; img-src 'self' data: https:; frame-src https://challenges.cloudflare.com; connect-src 'self'; base-uri 'self'; form-action 'self';"
        );
    }

    public function test_root_redirect_includes_enterprise_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertStatus(302);
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_mobile_navbar_uses_csp_safe_alpine_component(): void
    {
        $response = $this->get('/id/produk');

        $response->assertOk();
        $response->assertSee('x-data="navbar"', false);
        $response->assertSee('@click="toggle"', false);
        $response->assertSee('x-show="mobileMenuClosed"', false);
        $response->assertDontSee('x-data="{ mobileMenuOpen: false }"', false);
    }

    public function test_seyra_and_odoo_config_defaults_are_safe(): void
    {
        $this->assertSame('PT SEYRA', config('seyra.brand_name'));
        $this->assertSame(['en', 'id'], config('seyra.locales'));
        $this->assertSame('46319', config('seyra.primary_kbli'));
        $this->assertFalse(config('odoo.enabled'));
    }
}
