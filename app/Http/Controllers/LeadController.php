<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class LeadController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'nullable|string|max:50',
            'message' => 'nullable|string|max:2000',
        ]);

        // TODO: Save to Supabase when configured
        
        if ($request->wantsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thank you for your inquiry. We will contact you soon!',
            ]);
        }

        return back()->with('success', 'Thank you for your inquiry. We will contact you soon!');
    }
}
