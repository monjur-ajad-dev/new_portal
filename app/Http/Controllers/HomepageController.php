<?php

namespace App\Http\Controllers;

use App\Models\HomepageLayout;
use Illuminate\Http\Request;

class HomepageController extends Controller
{
    /**
     * Get Active Homepage Layout
     */
    public function getActive()
    {
        $layout = HomepageLayout::where('is_active', true)->first();
        return response()->json([
            'success' => true,
            'data' => $layout ? json_decode($layout->layout_json) : [],
        ]);
    }

    /**
     * Store new Layout (JSON)
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'layout_json' => 'required|array', // frontend sends JSON as array
        ]);

        // Deactivate older true
        if ($request->is_active) {
            HomepageLayout::where('is_active', true)->update(['is_active' => false]);
        }

        $layout = HomepageLayout::create([
            'name' => $request->name,
            'layout_json' => json_encode($request->layout_json),
            'is_active' => $request->is_active ?? false,
        ]);

        return response()->json([
            'success' => true,
            'data' => $layout,
        ]);
    }
}
