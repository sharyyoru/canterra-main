<?php

namespace App\Http\Controllers;

use App\Services\SanityService;
use Inertia\Inertia;

class LandingController extends Controller
{
    public function __construct(protected SanityService $sanity)
    {
    }

    public function index()
    {
        $settings = $this->sanity->getSiteSettings();
        
        return Inertia::render('Landing/Index', [
            'siteSettings' => $settings,
            'featuredProperties' => $this->sanity->getProperties(['featured' => true, 'active' => true]),
            'recentProjects' => array_slice($this->sanity->getProjects(), 0, 6),
        ]);
    }

    public function about()
    {
        $settings = $this->sanity->getSiteSettings();
        
        return Inertia::render('Landing/About', [
            'page' => $this->sanity->getPage('about'),
            'aboutUs' => $settings['aboutUs'] ?? null,
            'vision' => $settings['vision'] ?? null,
        ]);
    }

    public function contact()
    {
        $settings = $this->sanity->getSiteSettings();
        
        return Inertia::render('Landing/Contact', [
            'page' => $this->sanity->getPage('contact'),
            'contactInfo' => $settings['contactInfo'] ?? null,
        ]);
    }
}
