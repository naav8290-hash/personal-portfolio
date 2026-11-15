<?php

if (! function_exists('site_asset')) {
    /**
     * Build an asset URL.
     *
     * Normal hosting keeps absolute URLs. During a static export the URL is
     * root-relative so the same build works on any domain (including
     * *.pages.dev previews and a custom domain).
     */
    function site_asset(string $path): string
    {
        $path = ltrim($path, '/');

        if (config('portfolio.static_export', false)) {
            return '/'.$path;
        }

        return asset($path);
    }
}

if (! function_exists('versioned_asset')) {
    /**
     * Build an asset URL with a file modification timestamp as cache buster.
     */
    function versioned_asset(string $path): string
    {
        $absolute = public_path($path);
        $version = is_file($absolute) ? filemtime($absolute) : null;

        return site_asset($path).($version ? '?v='.$version : '');
    }
}
