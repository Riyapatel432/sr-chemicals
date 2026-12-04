<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Post extends Model
{
    use HasFactory;
    use ResolvesAssetUrls;

    protected $fillable = [
        'title',
        'card_title',
        'slug',
        'category',
        'card_badge',
        'author',
        'read_time',
        'published_date',
        'featured_image',
        'image_alt',
        'hero_bg_image',
        'breadcrumb_label',
        'excerpt',
        'content',
        'sidebar_html',
        'related_html',
        'blade_view',
        'is_migrated',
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
        'published_date' => 'date',
        'is_migrated' => 'boolean',
        'sort_order' => 'integer',
    ];

    /**
     * Scope for published posts.
     */
    public function scopePublished($query)
    {
        return $query->where('status', 'published');
    }

    /**
     * Scope for draft posts.
     */
    public function scopeDraft($query)
    {
        return $query->where('status', 'draft');
    }

    /**
     * Get clean URL for featured image.
     */
    public function getFeaturedImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->featured_image, 'assets/images/blog/inorganic-chemicals-manufacturer.png', 'uploads/blog');
    }

    /**
     * Get clean URL for hero background image.
     */
    public function getHeroBgImageUrlAttribute(): string
    {
        if (empty($this->hero_bg_image)) {
            return $this->featured_image_url;
        }

        return static::resolveMediaUrl($this->hero_bg_image, 'assets/images/blog/single/1.jpg', 'uploads/blog');
    }

    /**
     * Public URL of the post.
     */
    public function getUrlAttribute(): string
    {
        return url('/blog/' . $this->slug);
    }
}
