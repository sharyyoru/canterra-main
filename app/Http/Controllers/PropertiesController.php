<?php

namespace App\Http\Controllers;

use App\Services\SanityService;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PropertiesController extends Controller
{
    public function __construct(protected SanityService $sanity)
    {
    }

    public function index()
    {
        return Inertia::render('Properties/Index', [
            'featuredProperties' => $this->sanity->getProperties(['featured' => true, 'active' => true]),
            'recentBlogs' => $this->sanity->getBlogs('properties', 3),
        ]);
    }

    public function listings(Request $request)
    {
        $filters = ['active' => true];

        if ($request->filled('type')) {
            $filters['type'] = $request->input('type');
        }
        if ($request->filled('min_price')) {
            $filters['minPrice'] = (int) $request->input('min_price');
        }
        if ($request->filled('max_price')) {
            $filters['maxPrice'] = (int) $request->input('max_price');
        }
        if ($request->filled('featured')) {
            $filters['featured'] = $request->boolean('featured');
        }

        $sortMap = [
            'price_asc' => ['sort' => 'price', 'order' => 'asc'],
            'price_desc' => ['sort' => 'price', 'order' => 'desc'],
            'featured' => ['sort' => 'isFeatured', 'order' => 'desc'],
            'newest' => ['sort' => 'createdAt', 'order' => 'desc'],
        ];

        $sortOption = $request->input('sort', 'newest');
        if (isset($sortMap[$sortOption])) {
            $filters = array_merge($filters, $sortMap[$sortOption]);
        }

        $properties = $this->sanity->getProperties($filters);

        // Client-side filtering for address search
        if ($request->filled('address')) {
            $searchTerm = strtolower($request->input('address'));
            $properties = array_filter($properties, function ($property) use ($searchTerm) {
                return str_contains(strtolower($property['address'] ?? ''), $searchTerm) ||
                       str_contains(strtolower($property['title'] ?? ''), $searchTerm);
            });
            $properties = array_values($properties);
        }

        // Client-side filtering for space range
        if ($request->filled('min_space') || $request->filled('max_space')) {
            $minSpace = $request->input('min_space', 0);
            $maxSpace = $request->input('max_space', PHP_INT_MAX);
            $properties = array_filter($properties, function ($property) use ($minSpace, $maxSpace) {
                $space = $property['space'] ?? 0;
                return $space >= $minSpace && $space <= $maxSpace;
            });
            $properties = array_values($properties);
        }

        return Inertia::render('Properties/Listings', [
            'properties' => $properties,
            'amenities' => $this->sanity->getAmenities(),
            'filters' => [
                'type' => $request->input('type'),
                'address' => $request->input('address'),
                'min_price' => $request->input('min_price'),
                'max_price' => $request->input('max_price'),
                'min_space' => $request->input('min_space'),
                'max_space' => $request->input('max_space'),
                'amenities' => $request->input('amenities'),
                'featured' => $request->input('featured'),
                'sort' => $sortOption,
            ],
            'propertyTypes' => [
                ['value' => 'residential', 'label' => 'Residential'],
                ['value' => 'commercial', 'label' => 'Commercial'],
            ],
        ]);
    }

    public function show(string $slug)
    {
        $property = $this->sanity->getProperty($slug);

        if (!$property) {
            abort(404);
        }

        $similarProperties = array_filter(
            $this->sanity->getProperties([
                'active' => true,
                'type' => $property['propertyType'] ?? null,
            ]),
            fn($p) => ($p['slug']['current'] ?? $p['slug']) !== $slug
        );

        return Inertia::render('Properties/Show', [
            'property' => $property,
            'similarProperties' => array_slice(array_values($similarProperties), 0, 3),
        ]);
    }

    public function blogs()
    {
        $page = request()->get('page', 1);
        $perPage = 9;
        $offset = ($page - 1) * $perPage;

        $blogs = $this->sanity->getBlogs('properties', $perPage + 1, $offset);
        $hasMore = count($blogs) > $perPage;
        
        if ($hasMore) {
            array_pop($blogs);
        }

        return Inertia::render('Properties/Blogs/Index', [
            'blogs' => $blogs,
            'pagination' => [
                'currentPage' => (int) $page,
                'hasMore' => $hasMore,
                'perPage' => $perPage,
            ],
        ]);
    }

    public function showBlog(string $slug)
    {
        $blog = $this->sanity->getBlog($slug);

        if (!$blog) {
            abort(404);
        }

        $relatedBlogs = array_filter(
            $this->sanity->getBlogs('properties', 4),
            fn($b) => ($b['slug']['current'] ?? $b['slug']) !== $slug
        );

        return Inertia::render('Properties/Blogs/Show', [
            'blog' => $blog,
            'relatedBlogs' => array_slice(array_values($relatedBlogs), 0, 3),
        ]);
    }
}
