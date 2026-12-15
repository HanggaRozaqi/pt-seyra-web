<?php

declare(strict_types=1);

namespace App\DataTransferObjects;

final readonly class SeoMetaData
{
    /**
     * @param  array<string, string>  $alternates
     * @param  array<string, mixed>  $jsonLd
     */
    public function __construct(
        public string $title,
        public string $description,
        public string $canonicalUrl,
        public array $alternates,
        public string $locale,
        public string $ogType = 'website',
        public ?string $ogImage = null,
        public array $jsonLd = [],
    ) {}
}
