<?php

namespace App\Models\Concerns;

use Illuminate\Support\Str;

trait ResolvesAssetUrls
{
    /**
     * Resolve a stored image path or legacy srchems.com asset URL against the active host.
     */
    public static function resolveMediaUrl(?string $path, string $fallbackAsset, string $uploadSubdir): string
    {
        if (empty($path)) {
            return asset($fallbackAsset);
        }

        $trimmed = trim($path);
        if (preg_match('#^https?://(?:www\.)?srchems\.com/((?:assets|uploads)/.+)$#i', $trimmed, $m)) {
            return asset($m[1]);
        }

        if (Str::startsWith($trimmed, ['http://', 'https://'])) {
            return $trimmed;
        }

        $relative = ltrim($trimmed, '/');
        if (Str::startsWith($relative, ['assets/', 'uploads/'])) {
            return asset($relative);
        }

        return asset(rtrim($uploadSubdir, '/') . '/' . $relative);
    }

    /**
     * Rewrite hardcoded srchems.com asset/upload URLs inside stored HTML fragments to the active host.
     */
    public static function localizeHtmlAssets(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        return preg_replace_callback(
            '#https?://(?:www\.)?srchems\.com/((?:assets|uploads)/[^"\'\s<>()]+)#i',
            fn (array $m) => asset($m[1]),
            $html
        );
    }
}
