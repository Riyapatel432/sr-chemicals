<?php

namespace App\Http\Controllers;

use App\Models\Location;

class LocationFrontendController extends Controller
{
    /**
     * Display a dynamic export location page by slug.
     */
    public function show(string $slug)
    {
        $location = Location::where('slug', $slug)->first();

        if (!$location) {
            abort(404);
        }

        // Only authenticated admins can preview inactive locations
        if (!$location->is_active && !auth()->check()) {
            abort(404);
        }

        return view('location_single', compact('location'));
    }
}
