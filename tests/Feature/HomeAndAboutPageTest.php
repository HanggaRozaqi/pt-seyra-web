<?php

declare(strict_types=1);

namespace Tests\Feature;

use Tests\TestCase;

class HomeAndAboutPageTest extends TestCase
{
    public function test_home_pages_render_the_full_corporate_sections(): void
    {
        foreach (['/en', '/id'] as $path) {
            $response = $this->get($path);

            $response->assertOk();
            $response->assertSee('Cinnamomum burmannii');
            $response->assertSee('Cinnamomum burmannii (Korintje / Cassia Vera)');
            $response->assertDontSee('C. burmannii');
            $response->assertSee('KA / Vera AA-AAA');
            $response->assertSee('12.0%');
            $response->assertSee('46319');
            $response->assertSee('pt-seyra-logo.jpg');
            $response->assertSee('hero-korintje-cinnamon.jpg');
            $response->assertSee('cinnamon-grades-assortment.jpg');
            $response->assertSee('kerinci-highland-origin.jpg');
            $response->assertDontSee("Let's get started");
        }
    }

    public function test_english_about_page_renders_governance_and_trade_compliance(): void
    {
        $response = $this->get('/en/about-us');

        $response->assertOk();
        $response->assertSee('46319');
        $response->assertSee('In Progress');
        $response->assertSee('T/T');
        $response->assertSee('L/C');
        $response->assertSee('PEB');
        $response->assertSee('Barantin');
        $response->assertSee('kerinci-highland-origin.jpg');
        $response->assertSee('export-quality-inspection.jpg');
        $response->assertDontSee('ISO 9001');
        $response->assertDontSee('HACCP Certified');
        $response->assertDontSee('config/seyra.php');
        $response->assertDontSee('Milestone 4');
        $response->assertDontSee('GOV-001');
    }

    public function test_indonesian_about_page_renders_governance_and_trade_compliance(): void
    {
        $response = $this->get('/id/tentang-kami');

        $response->assertOk();
        $response->assertSee('46319');
        $response->assertSee('Sedang Diproses');
        $response->assertSee('T/T');
        $response->assertSee('L/C');
        $response->assertSee('PEB');
        $response->assertSee('Barantin');
        $response->assertSee('kerinci-highland-origin.jpg');
        $response->assertSee('export-quality-inspection.jpg');
        $response->assertDontSee('ISO 9001');
        $response->assertDontSee('HACCP Certified');
        $response->assertDontSee('config/seyra.php');
        $response->assertDontSee('Milestone 4');
        $response->assertDontSee('GOV-001');
    }
}
