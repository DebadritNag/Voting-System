<?php

namespace App\Http\Controllers;

class FeatureController extends Controller
{
    /**
     * Display a specific feature detail page.
     */
    public function show($feature)
    {
        // List of valid features
        $validFeatures = ['security', 'analytics', 'insights', 'multilingual', 'themes', 'assistant'];
        
        // Validate feature exists
        if (!in_array($feature, $validFeatures)) {
            abort(404, 'Feature not found');
        }
        
        return view("features.$feature");
    }
}
