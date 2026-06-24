<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;

class AdController extends Controller
{
    /**
     * Get active ads for layout placement (Public)
     */
    public function getActive()
    {
        $ads = Ad::where('is_active', true)->get();
        return response()->json([
            'success' => true,
            'data' => $ads
        ]);
    }

    /**
     * Store new Ad unit (Admin)
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string',
            'position' => 'required|in:header,sidebar,article_top,article_bottom',
            'type' => 'required|in:banner,script',
            'content' => 'required|string',
        ]);

        $ad = Ad::create($request->all());

        return response()->json([
            'success' => true,
            'data' => $ad,
            'message' => 'Ad unit created successfully'
        ]);
    }
}
