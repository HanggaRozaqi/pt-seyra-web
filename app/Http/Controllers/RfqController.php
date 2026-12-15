<?php

declare(strict_types=1);

namespace App\Http\Controllers;

use App\Services\SeoService;
use Illuminate\Http\Request;
use Illuminate\View\View;

final class RfqController extends Controller
{
    public function __construct(private readonly SeoService $seo) {}

    public function create(Request $request): View
    {
        return view('pages.rfq.create', [
            'seo' => $this->seo->forPage('rfq.create', $request),
        ]);
    }
}
