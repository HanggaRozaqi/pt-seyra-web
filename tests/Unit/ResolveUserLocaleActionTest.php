<?php

declare(strict_types=1);

namespace Tests\Unit;

use App\Actions\ResolveUserLocaleAction;
use Illuminate\Http\Request;
use Tests\TestCase;

class ResolveUserLocaleActionTest extends TestCase
{
    private ResolveUserLocaleAction $action;

    protected function setUp(): void
    {
        parent::setUp();

        $this->action = new ResolveUserLocaleAction;
    }

    public function test_resolves_indonesian_from_accept_language(): void
    {
        $request = Request::create('/');
        $request->headers->set('Accept-Language', 'id-ID,id;q=0.9,en-US;q=0.8');

        $this->assertSame('id', $this->action->execute($request));
    }

    public function test_resolves_english_from_accept_language(): void
    {
        $request = Request::create('/');
        $request->headers->set('Accept-Language', 'en-US,en;q=0.9');

        $this->assertSame('en', $this->action->execute($request));
    }

    public function test_unsupported_or_missing_accept_language_falls_back_to_english(): void
    {
        $german = Request::create('/');
        $german->headers->set('Accept-Language', 'de-DE,de;q=0.9');

        $this->assertSame('en', $this->action->execute($german));

        $french = Request::create('/');
        $french->headers->set('Accept-Language', 'fr-FR,fr;q=0.8');

        $this->assertSame('en', $this->action->execute($french));

        $missing = Request::create('/');

        $this->assertSame('en', $this->action->execute($missing));
    }

    public function test_valid_cookie_takes_priority_over_accept_language(): void
    {
        $request = Request::create('/', 'GET', [], ['seyra_locale' => 'id']);
        $request->headers->set('Accept-Language', 'en-US,en;q=0.9');

        $this->assertSame('id', $this->action->execute($request));
    }

    public function test_tampered_cookie_is_ignored_safely(): void
    {
        $request = Request::create('/', 'GET', [], ['seyra_locale' => '../../etc']);
        $request->headers->set('Accept-Language', 'en-US,en;q=0.9');

        $this->assertSame('en', $this->action->execute($request));
    }

    public function test_accept_language_quality_values_are_respected(): void
    {
        $request = Request::create('/');
        $request->headers->set('Accept-Language', 'en;q=0.4,id;q=0.9');

        $this->assertSame('id', $this->action->execute($request));
    }
}
