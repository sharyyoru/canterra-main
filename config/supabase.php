<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Supabase Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your Supabase connection for:
    | - Lead management (CRM)
    | - User authentication
    | - Session management
    |
    */

    'url' => env('SUPABASE_URL'),
    'key' => env('SUPABASE_KEY'),
    'service_key' => env('SUPABASE_SERVICE_KEY'),

    /*
    |--------------------------------------------------------------------------
    | Tables Configuration
    |--------------------------------------------------------------------------
    |
    | Define the table names used in Supabase
    |
    */

    'tables' => [
        'leads' => 'leads',
        'users' => 'users',
        'sessions' => 'sessions',
        'lead_notes' => 'lead_notes',
    ],

    /*
    |--------------------------------------------------------------------------
    | Lead Sources
    |--------------------------------------------------------------------------
    |
    | Define possible lead sources for tracking
    |
    */

    'lead_sources' => [
        'landing' => 'Central Landing Page',
        'management' => 'Canterra Management',
        'properties' => 'Canterra Properties',
        'property_detail' => 'Property Detail Page',
    ],

    /*
    |--------------------------------------------------------------------------
    | Lead Statuses
    |--------------------------------------------------------------------------
    |
    | Define possible lead statuses for CRM
    |
    */

    'lead_statuses' => [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'converted' => 'Converted',
        'lost' => 'Lost',
    ],
];
