<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Inertia\Inertia;

class DashboardController extends Controller
{
    public function index()
    {
        return Inertia::render('Admin/Dashboard', [
            'stats' => [
                'total' => 0,
                'by_status' => ['new' => 0, 'contacted' => 0, 'qualified' => 0, 'converted' => 0],
                'by_source' => [],
                'recent' => [],
            ],
        ]);
    }
}
