<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Product extends Model
{
    use HasFactory;
    use ResolvesAssetUrls;

    protected $fillable = [
        'name',
        'section_heading',
        'slug',
        'category',
        'is_category',
        'chemical_name',
        'chemical_formula',
        'cas_number',
        'grade',
        'hero_tag',
        'hero_subtitle',
        'excerpt',
        'description',
        'specifications',
        'applications',
        'packaging',
        'quick_details',
        'spec_tabs',
        'related_tabs',
        'category_uses',
        'category_banner_image',
        'featured_image',
        'image_alt',
        'prod_pill',
        'blade_view',
        'status',
        'sort_order',
        'meta_title',
        'meta_description',
        'meta_keywords',
        'canonical_url',
        'og_title',
        'og_description',
        'og_url',
        'og_image',
        'schema_markup',
    ];

    protected $casts = [
        'is_category' => 'boolean',
        'quick_details' => 'array',
        'spec_tabs' => 'array',
        'related_tabs' => 'array',
        'category_uses' => 'array',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for published products.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for draft products.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Scope for subproducts (not category hubs).
     */
    public function scopeSubproducts($query)
    {
        return $query->where('is_category', false);
    }

    /**
     * Scope for category hubs.
     */
    public function scopeCategories($query)
    {
        return $query->where('is_category', true);
    }

    /**
     * Build deduplicated navigation categories and items from published products.
     */
    public static function getMenuCatalog(): array
    {
        $published = static::where('status', 'published')
            ->whereNotNull('category')
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $hubs = $published->where('is_category', true)->keyBy('category');
        $grouped = $published->where('is_category', false)->groupBy('category');

        $primaryOrder = ['Sodium Phosphate', 'Potassium Phosphate', 'Ammonium Phosphate'];
        $orderedNames = array_values(array_unique(array_merge(
            $primaryOrder,
            $hubs->keys()->all(),
            $grouped->keys()->all()
        )));

        $categories = [];
        foreach ($orderedNames as $catName) {
            $items = $grouped->get($catName, collect());
            $hub = $hubs->get($catName);
            if ($items->isEmpty() && !$hub) {
                continue;
            }
            $nameCounts = $items->countBy('name');
            $menuItems = $items->map(function (Product $item) use ($nameCounts) {
                $label = ($nameCounts->get($item->name, 0) > 1 && !empty($item->section_heading) && $item->section_heading !== $item->name)
                    ? $item->section_heading
                    : $item->name;
                return ['label' => $label, 'url' => url('/' . $item->slug), 'product' => $item];
            })->values()->all();

            $categories[] = [
                'name' => $catName,
                'url' => $hub ? url('/' . $hub->slug) : ($items->count() === 1 ? url('/' . $items->first()->slug) : route('our_products')),
                'count' => count($menuItems) ?: ($hub ? 1 : 0),
                'items' => $menuItems,
            ];
        }

        return [
            'categories' => $categories,
            'totalPublished' => $published->count(),
        ];
    }

    /**
     * Get clean URL for featured image.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->featured_image, 'assets/images/logo/logo.1.jpg', 'uploads/products');
    }

    /**
     * Get clean URL for category overview banner image.
     */
    public function getCategoryBannerImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->category_banner_image, 'assets/images/banners/1.jpg', 'uploads/products');
    }

    /**
     * Public URL of the product.
     */
    public function getUrlAttribute(): string
    {
        return url('/' . $this->slug);
    }
}
