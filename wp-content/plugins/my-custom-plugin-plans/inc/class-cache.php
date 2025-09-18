<?php
if ( ! defined( 'ABSPATH' ) ) 
{
    exit; // Exit if accessed directly
}

class Plans_Cache 
{
    /**
     * Get cached HTML for plans by key
     *
     * @param string $key Cache key
     * @return string|false Cached HTML or false if not exists
     */
    public static function get($key) {
        return get_transient($key);
    }

    /**
     * Set cached HTML for plans
     *
     * @param string $key Cache key
     * @param string $value HTML content to cache
     * @param int $ttl Time to live in seconds (default 12 hours)
     */
    public static function set($key, $value, $ttl = 12 * HOUR_IN_SECONDS) {
        set_transient($key, $value, $ttl);
    }

    /**
     * Delete cached HTML by key
     *
     * @param string $key Cache key
     */
    public static function delete($key) {
        delete_transient($key);
    }

    /**
     * Clear all plan-related cache
     * Call this when a plan is saved/updated
     */
    public static function clear_all() {
        delete_transient('plans_html_monthly');
        delete_transient('plans_html_annual');
    }
}
