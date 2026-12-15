<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class ProductController extends Controller
{
    /**
     * @var list<string>
     */
    private const SLUGS = [
        'korintje-ka-aa',
        'korintje-kb-a',
        'korintje-broken-kabc',
        'korintje-powder',
    ];

    public function __construct(private readonly SeoService $seo) {}

    public function index(Request $request): View
    {
        return view('pages.products.index', [
            'seo' => $this->seo->forPage('products.index', $request),
        ]);
    }

    public function show(Request $request, string $slug): View
    {
        if (! in_array($slug, self::SLUGS, true)) {
            abort(404);
        }

        return view('pages.products.show', [
            'seo' => $this->seo->forPage('products.show', $request),
            'slug' => $slug,
        ]);
    }
}
