<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Sanity CMS Configuration
    |--------------------------------------------------------------------------
    |
    | Configure your Sanity.io headless CMS connection for managing:
    | - Properties listings
    | - Blog articles
    | - Services
    | - Projects
    | - Amenities
    |
    */

    'project_id' => env('SANITY_PROJECT_ID'),
    'dataset' => env('SANITY_DATASET', 'production'),
    'api_version' => env('SANITY_API_VERSION', '2024-01-01'),
    'token' => env('SANITY_TOKEN'),
    'use_cdn' => env('SANITY_USE_CDN', true),

    /*
    |--------------------------------------------------------------------------
    | Content Types
    |--------------------------------------------------------------------------
    |
    | Define the document types managed in Sanity
    |
    */

    'types' => [
        'property' => 'property',
        'blog' => 'blog',
        'service' => 'service',
        'project' => 'project',
        'amenity' => 'amenity',
        'page' => 'page',
        'siteSettings' => 'siteSettings',
    ],

    /*
    |--------------------------------------------------------------------------
    | Cache Configuration
    |--------------------------------------------------------------------------
    |
    | Configure caching for Sanity content
    |
    */

    'cache' => [
        'enabled' => true,
        'ttl' => 3600, // 1 hour
        'prefix' => 'sanity_',
    ],
];
