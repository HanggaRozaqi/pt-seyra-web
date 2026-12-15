<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Corporate Identity
    |--------------------------------------------------------------------------
    */
    'brand_name' => 'PT SEYRA',
    'tagline' => 'Export & Import Partner',
    'primary_kbli' => '46319',
    'legal_entity_name' => env('SEYRA_LEGAL_NAME', 'PT SEYRA'),

    /*
    |--------------------------------------------------------------------------
    | Supported Locales
    |--------------------------------------------------------------------------
    */
    'locales' => ['en', 'id'],
    'default_locale' => 'en',

    /*
    |--------------------------------------------------------------------------
    | Contact & Notification Channels
    |--------------------------------------------------------------------------
    */
    'rfq_recipient_email' => env('SEYRA_RFQ_RECIPIENT_EMAIL', 'export@ptseyra.com'),

    'contact' => [
        'email' => env('SEYRA_CONTACT_EMAIL', env('SEYRA_RFQ_RECIPIENT_EMAIL', 'export@ptseyra.com')),
        'phone' => env('SEYRA_CONTACT_PHONE', '+62 812-0000-0000'),
        'domicile_city' => env('SEYRA_DOMICILE_CITY', 'Indonesia'),
        'domicile_address' => env('SEYRA_DOMICILE_ADDRESS', 'Indonesia'),
        'operational_corridor' => env('SEYRA_OPERATIONAL_CORRIDOR', 'Kerinci (Jambi) – West Sumatra, Indonesia'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Corporate Legal Governance (GOV-001)
    |--------------------------------------------------------------------------
    |
    | Status values map to App\Enums\LegalStatus. They intentionally default to
    | "in_progress" so the public site never overclaims unissued documents
    | before the Milestone 4 database migration and admin workflow exist.
    |
    */
    'legal_governance' => [
        'akta_pendirian' => [
            'status' => env('SEYRA_LEGAL_AKTA_PENDIRIAN_STATUS', 'in_progress'),
        ],
        'sk_kemenkumham' => [
            'status' => env('SEYRA_LEGAL_SK_KEMENKUMHAM_STATUS', 'in_progress'),
        ],
        'nib_oss' => [
            'status' => env('SEYRA_LEGAL_NIB_OSS_STATUS', 'in_progress'),
        ],
        'npwp_badan' => [
            'status' => env('SEYRA_LEGAL_NPWP_BADAN_STATUS', 'in_progress'),
        ],
    ],

];
