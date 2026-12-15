<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Actions\ResolveUserLocaleAction;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

final class LocaleRedirectController extends Controller
{
    public function __invoke(
        Request $request,
        ResolveUserLocaleAction $resolveUserLocale,
    ): RedirectResponse {
        $locale = $resolveUserLocale->execute($request);

        return redirect()
            ->to('/'.$locale, 302)
            ->header('Vary', 'Accept-Language, Cookie');
    }
}
