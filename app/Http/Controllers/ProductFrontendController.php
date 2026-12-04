<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ProductFrontendController extends Controller
{
    /**
     * Display a product or category page dynamically.
     */
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->first();

        if (!$product) {
            abort(404);
        }

        // Only allow authenticated users to preview drafts
        if ($product->status !== 'published' && !auth()->check()) {
            abort(404);
        }

        // Category Hub pages keep their specialized showroom layout while reading SEO/content from $product
        if ($product->is_category) {
            $categoryViewMap = [
                'sodium-phosphate' => 'sodium_phosphate',
                'potassium-phosphate' => 'potassium_phosphate',
                'ammonium-phosphate' => 'ammonium_phosphate',
            ];
            if (isset($categoryViewMap[$product->slug]) && view()->exists($categoryViewMap[$product->slug])) {
                return view($categoryViewMap[$product->slug], compact('product'));
            }
        }

        // If a custom blade view is explicitly set and exists, render it
        if ($product->blade_view && view()->exists($product->blade_view)) {
            return view($product->blade_view, compact('product'));
        }

        // Render the dynamic product template
        return view('product_single', compact('product'));
    }
}
