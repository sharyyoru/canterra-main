<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;

class SanityService
{
    protected string $projectId;
    protected string $dataset;
    protected string $apiVersion;
    protected ?string $token;
    protected bool $useCdn;
    protected string $baseUrl;

    protected bool $configured = false;

    public function __construct(
        ?string $projectId,
        ?string $dataset,
        ?string $apiVersion,
        ?string $token = null,
        bool $useCdn = true
    ) {
        $this->projectId = $projectId ?? '';
        $this->dataset = $dataset ?? 'production';
        $this->apiVersion = $apiVersion ?? '2024-01-01';
        $this->token = $token;
        $this->useCdn = $useCdn;

        // Check if Sanity is properly configured
        if ($projectId && $projectId !== 'your-project-id') {
            $this->configured = true;
            $cdn = $useCdn ? 'cdn' : 'api';
            $this->baseUrl = "https://{$projectId}.{$cdn}.sanity.io/v{$apiVersion}/data/query/{$dataset}";
        } else {
            $this->baseUrl = '';
        }
    }

    public function isConfigured(): bool
    {
        return $this->configured;
    }

    /**
     * Execute a GROQ query against Sanity
     */
    public function query(string $query, array $params = [], bool $useCache = true): array
    {
        $cacheKey = 'sanity_' . md5($query . json_encode($params));

        if ($useCache && config('sanity.cache.enabled')) {
            return Cache::remember($cacheKey, config('sanity.cache.ttl', 3600), function () use ($query, $params) {
                return $this->executeQuery($query, $params);
            });
        }

        return $this->executeQuery($query, $params);
    }

    /**
     * Execute the actual HTTP request to Sanity
     */
    protected function executeQuery(string $query, array $params = []): array
    {
        if (!$this->configured) {
            return [];
        }

        try {
            $response = Http::withHeaders($this->getHeaders())
                ->timeout(10)
                ->get($this->baseUrl, [
                    'query' => $query,
                    ...$params,
                ]);

            if ($response->failed()) {
                \Log::warning('Sanity query failed: ' . $response->body());
                return [];
            }

            return $response->json('result', []);
        } catch (\Exception $e) {
            \Log::warning('Sanity query exception: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Get request headers
     */
    protected function getHeaders(): array
    {
        $headers = ['Content-Type' => 'application/json'];

        if ($this->token) {
            $headers['Authorization'] = "Bearer {$this->token}";
        }

        return $headers;
    }

    /**
     * Get all properties with optional filters
     */
    public function getProperties(array $filters = []): array
    {
        $query = '*[_type == "property"';

        // Apply filters
        if (!empty($filters['active'])) {
            $query .= ' && isActive == true';
        }
        if (!empty($filters['featured'])) {
            $query .= ' && isFeatured == true';
        }
        if (!empty($filters['type'])) {
            $query .= ' && propertyType == $type';
        }
        if (!empty($filters['minPrice'])) {
            $query .= ' && price >= $minPrice';
        }
        if (!empty($filters['maxPrice'])) {
            $query .= ' && price <= $maxPrice';
        }

        $query .= '] | order(';

        // Sorting
        $sortField = $filters['sort'] ?? 'createdAt';
        $sortOrder = ($filters['order'] ?? 'desc') === 'asc' ? 'asc' : 'desc';
        $query .= "{$sortField} {$sortOrder}";

        $query .= ') {
            _id,
            title,
            slug,
            propertyType,
            price,
            space,
            address,
            description,
            "mainImage": mainImage.asset->url,
            "gallery": gallery[].asset->url,
            amenities[]->{_id, name, icon},
            isActive,
            isFeatured,
            isSoldOut,
            isRented,
            location,
            createdAt
        }';

        return $this->query($query, array_filter([
            'type' => $filters['type'] ?? null,
            'minPrice' => $filters['minPrice'] ?? null,
            'maxPrice' => $filters['maxPrice'] ?? null,
        ]));
    }

    /**
     * Get single property by slug
     */
    public function getProperty(string $slug): ?array
    {
        $query = '*[_type == "property" && slug.current == $slug][0] {
            _id,
            title,
            slug,
            propertyType,
            price,
            space,
            address,
            description,
            "mainImage": mainImage.asset->url,
            "gallery": gallery[].asset->url,
            amenities[]->{_id, name, icon},
            isActive,
            isFeatured,
            isSoldOut,
            isRented,
            location,
            mapCoordinates,
            createdAt
        }';

        $result = $this->query($query, ['slug' => $slug]);

        return $result ?: null;
    }

    /**
     * Get all blog posts with optional category filter
     */
    public function getBlogs(string $category = null, int $limit = 10, int $offset = 0): array
    {
        $query = '*[_type == "blog"';

        if ($category) {
            $query .= ' && $category in categories[]';
        }

        $query .= '] | order(publishedAt desc) [$offset...$end] {
            _id,
            title,
            slug,
            excerpt,
            "mainImage": mainImage.asset->url,
            categories,
            author->{name, "image": image.asset->url},
            publishedAt
        }';

        return $this->query($query, [
            'category' => $category,
            'offset' => $offset,
            'end' => $offset + $limit,
        ]);
    }

    /**
     * Get single blog post by slug
     */
    public function getBlog(string $slug): ?array
    {
        $query = '*[_type == "blog" && slug.current == $slug][0] {
            _id,
            title,
            slug,
            body,
            excerpt,
            "mainImage": mainImage.asset->url,
            categories,
            author->{name, bio, "image": image.asset->url},
            publishedAt,
            _updatedAt
        }';

        $result = $this->query($query, ['slug' => $slug]);

        return $result ?: null;
    }

    /**
     * Get all services
     */
    public function getServices(): array
    {
        $query = '*[_type == "service"] | order(order asc) {
            _id,
            title,
            slug,
            description,
            "icon": icon.asset->url,
            "image": image.asset->url,
            features
        }';

        return $this->query($query);
    }

    /**
     * Get all projects
     */
    public function getProjects(): array
    {
        $query = '*[_type == "project"] | order(completedAt desc) {
            _id,
            title,
            slug,
            description,
            "mainImage": mainImage.asset->url,
            "gallery": gallery[].asset->url,
            client,
            location,
            completedAt,
            projectType
        }';

        return $this->query($query);
    }

    /**
     * Get single project by slug
     */
    public function getProject(string $slug): ?array
    {
        $query = '*[_type == "project" && slug.current == $slug][0] {
            _id,
            title,
            slug,
            description,
            body,
            "mainImage": mainImage.asset->url,
            "gallery": gallery[].asset->url,
            client,
            location,
            completedAt,
            projectType
        }';

        $result = $this->query($query, ['slug' => $slug]);

        return $result ?: null;
    }

    /**
     * Get all amenities
     */
    public function getAmenities(): array
    {
        $query = '*[_type == "amenity"] | order(name asc) {
            _id,
            name,
            icon
        }';

        return $this->query($query);
    }

    /**
     * Get site settings
     */
    public function getSiteSettings(): ?array
    {
        $query = '*[_type == "siteSettings"][0] {
            siteName,
            siteDescription,
            logo,
            favicon,
            socialLinks,
            contactInfo,
            aboutUs,
            vision
        }';

        $result = $this->query($query);

        return $result ?: null;
    }

    /**
     * Get page content by slug
     */
    public function getPage(string $slug): ?array
    {
        $query = '*[_type == "page" && slug.current == $slug][0] {
            _id,
            title,
            slug,
            body,
            "mainImage": mainImage.asset->url,
            seo
        }';

        $result = $this->query($query, ['slug' => $slug]);

        return $result ?: null;
    }

    /**
     * Clear cache for a specific query or all Sanity cache
     */
    public function clearCache(?string $query = null, array $params = []): void
    {
        if ($query) {
            $cacheKey = 'sanity_' . md5($query . json_encode($params));
            Cache::forget($cacheKey);
        } else {
            // Clear all Sanity cache (requires cache tagging or pattern matching)
            Cache::flush();
        }
    }

    /**
     * Build image URL from Sanity image reference
     */
    public function imageUrl(string $ref, array $options = []): string
    {
        $baseUrl = "https://cdn.sanity.io/images/{$this->projectId}/{$this->dataset}/";

        // Extract image ID from reference
        $imageId = str_replace('image-', '', $ref);
        $imageId = preg_replace('/-(\w+)$/', '.$1', $imageId);

        $url = $baseUrl . $imageId;

        // Apply transformations
        if (!empty($options)) {
            $params = [];
            if (isset($options['width'])) $params[] = "w={$options['width']}";
            if (isset($options['height'])) $params[] = "h={$options['height']}";
            if (isset($options['quality'])) $params[] = "q={$options['quality']}";
            if (isset($options['format'])) $params[] = "fm={$options['format']}";

            if (!empty($params)) {
                $url .= '?' . implode('&', $params);
            }
        }

        return $url;
    }
}
