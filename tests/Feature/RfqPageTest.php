<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class RfqPageTest extends TestCase
{
    public function test_indonesian_rfq_page_renders_two_tab_composer_without_internal_jargon(): void
    {
        $response = $this->get('/id/minta-penawaran');

        $response->assertOk();
        $response->assertSee('Calon Buyer');
        $response->assertSee('Mitra Pemasok');
        $response->assertSee('Kirim via Email');
        $response->assertSee('Salin Pesan');
        $response->assertDontSee('Korporat & KYC');
        $response->assertDontSee('Milestone 5');
        $response->assertDontSee('Odoo CRM');
        $response->assertDontSee('database platform');
        $mainHtml = $this->extractMain($response->getContent());
        $this->assertStringNotContainsString('+62 812-0000-0000', $mainHtml);
    }

    public function test_english_rfq_page_renders_two_tab_composer_without_internal_jargon(): void
    {
        $response = $this->get('/en/request-quotation');

        $response->assertOk();
        $response->assertSee('Prospective Buyer');
        $response->assertSee('Supply Partner');
        $response->assertSee('Open Formatted Email');
        $response->assertSee('Copy Message');
        $response->assertDontSee('Corporate & KYC');
        $response->assertDontSee('Milestone 5');
        $response->assertDontSee('Odoo CRM');
        $response->assertDontSee('database platform');
        $mainHtml = $this->extractMain($response->getContent());
        $this->assertStringNotContainsString('+62 812-0000-0000', $mainHtml);
    }

    private function extractMain(string|false $html): string
    {
        if (! is_string($html)) {
            return '';
        }

        preg_match('/<main[^>]*>(.*?)<\/main>/s', $html, $matches);

        return $matches[1] ?? '';
    }
}
