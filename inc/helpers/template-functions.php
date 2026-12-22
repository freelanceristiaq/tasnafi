<?php
if (!defined('ABSPATH')) { exit; }

/**
 * Theme asset cache-busting helper.
 */

/* Expose the active theme version in a cache-busting-safe manner. */
function tasnafi_theme_asset_version($src) {
    if (strpos($src, get_template_directory_uri()) === 0) {
        // Strip any existing query string so file_exists() receives a real path.
        $relative = strtok(str_replace(get_template_directory_uri(), '', $src), '?');
        $path = get_template_directory() . $relative;
        if (file_exists($path)) {
            return add_query_arg('ver', filemtime($path), $src);
        }
    }
    return $src;
}
add_filter('style_loader_src', 'tasnafi_theme_asset_version', 20);
add_filter('script_loader_src', 'tasnafi_theme_asset_version', 20);


/**
 * Permalink of a published page by path (for example 'shipping-information').
 * Returns an empty string when the page does not exist or is not published, so
 * callers can omit the link instead of printing a broken URL.
 */
function tasnafi_get_page_url_by_path($path) {
    static $cache = array();
    $path = trim((string) $path, '/');
    if ($path === '') {
        return '';
    }
    if (!array_key_exists($path, $cache)) {
        $page = get_page_by_path($path, OBJECT, 'page');
        $cache[$path] = ($page && 'publish' === $page->post_status) ? (string) get_permalink($page) : '';
    }
    return $cache[$path];
}
