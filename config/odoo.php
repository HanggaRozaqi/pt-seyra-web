<?php

declare(strict_types=1);

return [

    /*
    |--------------------------------------------------------------------------
    | Odoo CRM Integration Toggle
    |--------------------------------------------------------------------------
    |
    | When disabled, the application binds NullOdooClient so RFQ submissions
    | persist safely in the local database without blocking on Odoo downtime.
    |
    */
    'enabled' => (bool) env('ODOO_ENABLED', false),

    /*
    |--------------------------------------------------------------------------
    | Connection Credentials
    |--------------------------------------------------------------------------
    */
    'url' => rtrim((string) env('ODOO_URL', ''), '/'),
    'database' => (string) env('ODOO_DB', ''),
    'username' => (string) env('ODOO_USERNAME', ''),
    'api_key' => (string) env('ODOO_API_KEY', ''),

    /*
    |--------------------------------------------------------------------------
    | CRM Lead Defaults & Timeouts
    |--------------------------------------------------------------------------
    */
    'default_team_id' => env('ODOO_DEFAULT_TEAM_ID') !== null
        ? (int) env('ODOO_DEFAULT_TEAM_ID')
        : null,

    'timeout_seconds' => (int) env('ODOO_TIMEOUT_SECONDS', 10),

];
