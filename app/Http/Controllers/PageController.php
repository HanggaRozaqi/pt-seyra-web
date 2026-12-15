<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class PageController extends Controller
{
    public function __construct(private readonly SeoService $seo) {}

    public function home(Request $request): View
    {
        return view('pages.home', [
            'seo' => $this->seo->forPage('home', $request),
        ]);
    }

    public function about(Request $request): View
    {
        return view('pages.about', [
            'seo' => $this->seo->forPage('about', $request),
        ]);
    }

    public function quality(Request $request): View
    {
        return view('pages.quality', [
            'seo' => $this->seo->forPage('quality', $request),
        ]);
    }

    public function privacy(Request $request): View
    {
        return view('pages.legal.privacy', [
            'seo' => $this->seo->forPage('legal.privacy', $request),
        ]);
    }

    public function terms(Request $request): View
    {
        return view('pages.legal.terms', [
            'seo' => $this->seo->forPage('legal.terms', $request),
        ]);
    }
}
