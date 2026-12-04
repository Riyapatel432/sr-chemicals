<?php

namespace App\Models;

use App\Models\Concerns\ResolvesAssetUrls;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SitePopup extends Model
{
    use HasFactory;
    use ResolvesAssetUrls;

    protected $fillable = [
        'title',
        'image',
        'link_url',
        'open_in_new_tab',
        'show_on',
        'frequency',
        'delay_ms',
        'is_active',
        'starts_at',
        'ends_at',
    ];

    protected $casts = [
        'open_in_new_tab' => 'boolean',
        'is_active' => 'boolean',
        'delay_ms' => 'integer',
        'starts_at' => 'date',
        'ends_at' => 'date',
    ];

    /**
     * Resolve popup banner image URL against the active host.
     */
    public function getImageUrlAttribute(): string
    {
        return static::resolveMediaUrl($this->image, 'assets/images/logo/logo.1.jpg', 'uploads/popups');
    }

    /**
     * Return the active popup eligible to show for the current request, if any.
     */
    public static function getActiveForRequest(): ?self
    {
        try {
            $today = now()->toDateString();
            $isHome = request()->is('/');

            return static::where('is_active', true)
                ->whereNotNull('image')
                ->where('image', '!=', '')
                ->where(function ($q) use ($today) {
                    $q->whereNull('starts_at')->orWhereDate('starts_at', '<=', $today);
                })
                ->where(function ($q) use ($today) {
                    $q->whereNull('ends_at')->orWhereDate('ends_at', '>=', $today);
                })
                ->when(!$isHome, function ($q) {
                    $q->where('show_on', 'all');
                })
                ->orderBy('updated_at', 'desc')
                ->orderBy('id', 'desc')
                ->first();
        } catch (\Throwable $e) {
            return null;
        }
    }
}
