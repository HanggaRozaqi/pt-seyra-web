<?php

declare(strict_types=1);

namespace App\View\Components;

use App\DataTransferObjects\SeoMetaData;
use Illuminate\View\Component;
use Illuminate\View\View;

final class SeoHead extends Component
{
    public function __construct(public readonly SeoMetaData $meta) {}

    public function render(): View
    {
        return view('components.seo-head');
    }
}
