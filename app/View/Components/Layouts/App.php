<?php

declare(strict_types=1);

namespace App\View\Components\Layouts;

use App\DataTransferObjects\SeoMetaData;
use Illuminate\View\Component;
use Illuminate\View\View;

final class App extends Component
{
    public function __construct(public readonly SeoMetaData $seo) {}

    public function render(): View
    {
        return view('layouts.app');
    }
}
