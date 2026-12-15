<?php

declare(strict_types=1);

namespace Tests\Feature;

use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class SeoMetadataTest extends TestCase
{
    #[DataProvider('seoPages')]
    public function test_pages_render_canonical_and_bilingual_alternates(
        string $path,
        string $canonicalPath,
        string $indonesianPath,
        string $englishPath,
    ): void {
        $response = $this->get($path);

        $response->assertOk();

        $html = (string) $response->getContent();

        $canonical = $this->canonicalUrl($html);

        $this->assertStringEndsWith($canonicalPath, $canonical);
        $this->assertStringContainsString(
            '<link rel="alternate" hreflang="id" href="'.$this->absolutePath($indonesianPath).'">',
            $html,
        );
        $this->assertStringContainsString(
            '<link rel="alternate" hreflang="en" href="'.$this->absolutePath($englishPath).'">',
            $html,
        );
        $this->assertStringContainsString(
            '<link rel="alternate" hreflang="x-default" href="'.$this->absolutePath($englishPath).'">',
            $html,
        );
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: string, 3: string}>
     */
    public static function seoPages(): array
    {
        return [
            'indonesian about' => [
                '/id/tentang-kami',
                '/id/tentang-kami',
                '/id/tentang-kami',
                '/en/about-us',
            ],
            'english about' => [
                '/en/about-us',
                '/en/about-us',
                '/id/tentang-kami',
                '/en/about-us',
            ],
            'english product detail' => [
                '/en/products/korintje-ka-aa',
                '/en/products/korintje-ka-aa',
                '/id/produk/korintje-ka-aa',
                '/en/products/korintje-ka-aa',
            ],
        ];
    }

    public function test_query_parameters_are_stripped_from_the_canonical_url(): void
    {
        $response = $this->get('/en/about-us?utm_source=linkedin&utm_medium=social');

        $response->assertOk();

        $html = (string) $response->getContent();
        $canonical = $this->canonicalUrl($html);

        $this->assertStringEndsWith('/en/about-us', $canonical);
        $this->assertStringNotContainsString('utm_source', $canonical);
        $this->assertStringNotContainsString('?', $canonical);
    }

    public function test_valid_organization_json_ld_is_rendered_in_the_head(): void
    {
        $response = $this->get('/en/about-us');

        $response->assertOk();

        $html = (string) $response->getContent();

        $this->assertMatchesRegularExpression(
            '/<head>.*<script type="application\/ld\+json">(.*?)<\/script>.*<\/head>/s',
            $html,
        );

        preg_match('/<script type="application\/ld\+json">(.*?)<\/script>/s', $html, $matches);

        $this->assertArrayHasKey(1, $matches);

        /** @var array<string, mixed>|null $jsonLd */
        $jsonLd = json_decode($matches[1], true, 512, JSON_THROW_ON_ERROR);

        $this->assertIsArray($jsonLd);
        $this->assertSame('https://schema.org', $jsonLd['@context'] ?? null);
        $this->assertSame('Organization', $jsonLd['@type'] ?? null);
        $this->assertSame('PT SEYRA', $jsonLd['name'] ?? null);
    }

    private function canonicalUrl(string $html): string
    {
        preg_match('/<link rel="canonical" href="([^"]+)">/', $html, $matches);

        return $matches[1] ?? '';
    }

    private function absolutePath(string $path): string
    {
        return rtrim(url('/'), '/').$path;
    }
}
