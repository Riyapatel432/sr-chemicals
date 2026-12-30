<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Location extends Model
{
    use HasFactory;
    use ResolvesAssetUrls;

    protected $fillable = [
        'name',
        'slug',
        'badge_text',
        'badge_icon',
        'title',
        'description',
        'hubs',
        'button_label',
        'page_url',
        'image',
        'sort_order',
        'is_active',
        // Hero
        'hero_badge',
        'hero_title',
        'hero_subtitle',
        'hero_bg_image',
        'hero_card_label',
        'hero_card_title',
        'hero_card_subtitle',
        'breadcrumb_label',
        'show_locations_breadcrumb',
        // Banner & Meta bar
        'banner_image',
        'banner_alt',
        'meta_factory',
        'meta_sailings',
        'meta_corridor',
        // Intro & Port Badges
        'intro_heading',
        'intro_paragraphs',
        'port_badges',
        // Industries
        'industries_heading',
        'industries_subtitle',
        'industries',
        // Product Portfolio Table
        'portfolio_heading',
        'portfolio_subtitle',
        'portfolio_col_grade',
        'portfolio_col_app',
        'portfolio_rows',
        // USPs
        'usps_heading',
        'usps_subtitle',
        'usps',
        // CTA
        'cta_heading',
        'cta_description',
        'cta_phone',
        'cta_phone_url',
        'cta_email',
        'cta_address',
        'cta_hours',
        'cta_button_label',
        'cta_button_url',
        // Tags
        'tags',
        // Sidebar
        'sidebar_desk_title',
        'sidebar_phone',
        'sidebar_email',
        'sidebar_location',
        'sidebar_hubs_title',
        'sidebar_hubs',
        'sidebar_products',
        'sidebar_about_text',
        // Related Products band
        'related_subheading',
        'related_heading',
        'related_subtitle',
        // SEO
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
        'hubs' => 'array',
        'intro_paragraphs' => 'array',
        'port_badges' => 'array',
        'industries' => 'array',
        'portfolio_rows' => 'array',
        'usps' => 'array',
        'tags' => 'array',
        'sidebar_hubs' => 'array',
        'sidebar_products' => 'array',
        'sort_order' => 'integer',
        'is_active' => 'boolean',
        'show_locations_breadcrumb' => 'boolean',
    ];

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order', 'asc')->orderBy('id', 'asc');
    }

    public function getImageUrlAttribute(): ?string
    {
        if (empty($this->image)) {
            return null;
        }
        return static::resolveMediaUrl($this->image, 'assets/images/logo/logo.1.jpg', 'uploads/locations');
    }

    public function getHeroBgImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->hero_bg_image ?: $this->image, 'assets/images/banners/1.jpg', 'uploads/locations');
    }

    public function getBannerImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->banner_image ?: $this->image, 'assets/images/banners/1.jpg', 'uploads/locations');
    }

    public function getOgImageUrlAttribute(): string
    {
        $raw = trim((string) ($this->og_image ?: 'assets/images/logo/logo.1.jpg'));
        if (Str::startsWith($raw, ['http://', 'https://'])) {
            return $raw;
        }
        return asset(ltrim($raw, '/'));
    }

    public function getResolvedUrlAttribute(): string
    {
        $url = trim((string) $this->page_url);
        if ($url === '' && !empty($this->slug)) {
            $url = '/' . ltrim($this->slug, '/');
        }
        if ($url === '') {
            return '#';
        }
        if (Str::startsWith($url, ['http://', 'https://'])) {
            return $url;
        }
        return url('/' . ltrim($url, '/'));
    }

    public function getHubsListAttribute(): array
    {
        if (is_array($this->hubs)) {
            return array_values(array_filter(array_map('trim', $this->hubs)));
        }
        return [];
    }

    public function getHubsTextAttribute(): string
    {
        return implode(', ', $this->hubs_list);
    }

    /**
     * Resolve a link URL stored inside a JSON array item (supports relative paths & full URLs).
     */
    public static function resolveLink(?string $url): string
    {
        $u = trim((string) $url);
        if ($u === '') {
            return '#';
        }
        if (Str::startsWith($u, ['http://', 'https://', 'mailto:', 'tel:', '#'])) {
            return $u;
        }
        return url('/' . ltrim($u, '/'));
    }
}
