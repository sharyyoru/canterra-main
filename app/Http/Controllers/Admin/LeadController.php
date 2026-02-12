<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;

class LeadController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Leads/Index', [
            'leads' => [],
            'filters' => [
                'status' => $request->input('status'),
                'source' => $request->input('source'),
            ],
            'statuses' => [
                'new' => 'New',
                'contacted' => 'Contacted',
                'qualified' => 'Qualified',
                'converted' => 'Converted',
                'lost' => 'Lost',
            ],
            'sources' => [
                'landing' => 'Landing Page',
                'management' => 'Management',
                'properties' => 'Properties',
                'property_detail' => 'Property Detail',
            ],
        ]);
    }

    public function show(string $id)
    {
        return Inertia::render('Admin/Leads/Show', [
            'lead' => [
                'id' => $id,
                'name' => 'Sample Lead',
                'email' => 'sample@example.com',
                'phone' => '',
                'source' => 'landing',
                'status' => 'new',
                'message' => '',
                'created_at' => now()->toISOString(),
                'updated_at' => now()->toISOString(),
            ],
            'notes' => [],
            'statuses' => [
                'new' => 'New',
                'contacted' => 'Contacted',
                'qualified' => 'Qualified',
                'converted' => 'Converted',
                'lost' => 'Lost',
            ],
        ]);
    }

    public function updateStatus(Request $request, string $id)
    {
        return back()->with('success', 'Lead status updated successfully.');
    }

    public function addNote(Request $request, string $id)
    {
        return back()->with('success', 'Note added successfully.');
    }

    public function export(Request $request)
    {
        return response()->streamDownload(function () {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, ['ID', 'Name', 'Email', 'Phone', 'Source', 'Status', 'Property', 'Message', 'Created At']);
            fclose($handle);
        }, 'leads-' . date('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv',
        ]);
    }
}
