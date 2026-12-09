
<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Theme asset cache-busting helper.
 */

/* Expose the active theme version in a cache-busting-safe manner. */
function tasnafi_theme_asset_version($src) {
    if (strpos($src, get_template_directory_uri()) === 0) {
        $path = get_template_directory() . str_replace(get_template_directory_uri(), '', $src);
        if (file_exists($path)) {
            return add_query_arg('ver', filemtime($path), $src);
        }
    }
    return $src;
}
add_filter('style_loader_src', 'tasnafi_theme_asset_version', 20);
add_filter('script_loader_src', 'tasnafi_theme_asset_version', 20);
