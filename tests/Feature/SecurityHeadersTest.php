<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class SecurityHeadersTest extends TestCase
{
    public function test_web_response_includes_enterprise_security_headers(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertHeader('X-Frame-Options', 'SAMEORIGIN');
        $response->assertHeader('X-Content-Type-Options', 'nosniff');
        $response->assertHeader('Referrer-Policy', 'strict-origin-when-cross-origin');
        $response->assertHeader('Permissions-Policy', 'camera=(), microphone=(), geolocation=()');
    }

    public function test_seyra_and_odoo_config_defaults_are_safe(): void
    {
        $this->assertSame('PT SEYRA', config('seyra.brand_name'));
        $this->assertSame(['en', 'id'], config('seyra.locales'));
        $this->assertSame('46319', config('seyra.primary_kbli'));
        $this->assertFalse(config('odoo.enabled'));
    }
}
