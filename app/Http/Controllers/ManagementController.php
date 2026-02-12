<?php

namespace App\Http\Controllers;

use App\Services\SanityService;
use Inertia\Inertia;

class ManagementController extends Controller
{
    public function __construct(protected SanityService $sanity)
    {
    }

    public function index()
    {
        return Inertia::render('Management/Index', [
            'services' => array_slice($this->sanity->getServices(), 0, 6),
            'projects' => array_slice($this->sanity->getProjects(), 0, 4),
            'recentBlogs' => $this->sanity->getBlogs('management', 3),
        ]);
    }

    public function about()
    {
        $settings = $this->sanity->getSiteSettings();
        
        return Inertia::render('Management/About', [
            'page' => $this->sanity->getPage('management-about'),
            'aboutUs' => $settings['aboutUs'] ?? null,
        ]);
    }

    public function contact()
    {
        $settings = $this->sanity->getSiteSettings();
        
        return Inertia::render('Management/Contact', [
            'page' => $this->sanity->getPage('management-contact'),
            'contactInfo' => $settings['contactInfo'] ?? null,
        ]);
    }

    public function services()
    {
        return Inertia::render('Management/Services/Index', [
            'services' => $this->sanity->getServices(),
        ]);
    }

    public function showService(string $slug)
    {
        $service = $this->sanity->query(
            '*[_type == "service" && slug.current == $slug][0] {
                _id, title, slug, description, body,
                "icon": icon.asset->url,
                "image": image.asset->url,
                features
            }',
            ['slug' => $slug]
        );

        if (!$service) {
            abort(404);
        }

        $otherServices = array_filter(
            $this->sanity->getServices(),
            fn($s) => ($s['slug']['current'] ?? $s['slug']) !== $slug
        );

        return Inertia::render('Management/Services/Show', [
            'service' => $service,
            'otherServices' => array_slice(array_values($otherServices), 0, 3),
        ]);
    }

    public function projects()
    {
        return Inertia::render('Management/Projects/Index', [
            'projects' => $this->sanity->getProjects(),
        ]);
    }

    public function showProject(string $slug)
    {
        $project = $this->sanity->getProject($slug);

        if (!$project) {
            abort(404);
        }

        $otherProjects = array_filter(
            $this->sanity->getProjects(),
            fn($p) => ($p['slug']['current'] ?? $p['slug']) !== $slug
        );

        return Inertia::render('Management/Projects/Show', [
            'project' => $project,
            'otherProjects' => array_slice(array_values($otherProjects), 0, 3),
        ]);
    }

    public function blogs()
    {
        $page = request()->get('page', 1);
        $perPage = 9;
        $offset = ($page - 1) * $perPage;

        $blogs = $this->sanity->getBlogs('management', $perPage + 1, $offset);
        $hasMore = count($blogs) > $perPage;
        
        if ($hasMore) {
            array_pop($blogs);
        }

        return Inertia::render('Management/Blogs/Index', [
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
            $this->sanity->getBlogs('management', 4),
            fn($b) => ($b['slug']['current'] ?? $b['slug']) !== $slug
        );

        return Inertia::render('Management/Blogs/Show', [
            'blog' => $blog,
            'relatedBlogs' => array_slice(array_values($relatedBlogs), 0, 3),
        ]);
    }
}
