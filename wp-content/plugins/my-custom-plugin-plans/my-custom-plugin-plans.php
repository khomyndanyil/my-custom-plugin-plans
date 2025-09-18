<?php
/*
Plugin Name: My custom plugin plans
Description: CPT Plans + Shortcode [plans]
Version: 1.0
Author: Danyil Khomyn
*/

if ( ! defined( 'ABSPATH' ) ) 
{
    exit; // Exit if accessed directly
}

/**
 * Absolute path to plugin folder
 */
define('MCP_PLUGIN_DIR', plugin_dir_path(__FILE__));

/**
 * URL to plugin folder (for enqueueing scripts/styles)
 */
define('MCP_PLUGIN_URL', plugin_dir_url(__FILE__));

/**
 * Plugin version (useful for cache-busting scripts/styles)
 */
define('MCP_PLUGIN_VERSION', '1.0');

/**
 * Include PHP classes
 */
require_once MCP_PLUGIN_DIR . 'inc/class-cpt-plan.php';
require_once MCP_PLUGIN_DIR . 'inc/class-meta-boxes.php';
require_once MCP_PLUGIN_DIR . 'inc/class-shortcode.php';
require_once MCP_PLUGIN_DIR . 'inc/class-cache.php';

/**
 * Instantiate classes
 */
new CPT_Plan();
new Meta_Boxes();
new Plans_Shortcode();

/**
 * Enqueue frontend scripts and styles
 *
 * @return void
 */
function mcp_enqueue_assets() {
    // Enqueue CSS for frontend
    wp_enqueue_style(
        'plans-frontend', 
        MCP_PLUGIN_URL . 'assets/css/frontend.css', 
        [], 
        MCP_PLUGIN_VERSION
    );

    // Enqueue JS for frontend
    wp_enqueue_script(
        'plans-frontend', 
        MCP_PLUGIN_URL . 'assets/js/frontend.js', 
        [], 
        MCP_PLUGIN_VERSION, 
        true
    );
}
add_action('wp_enqueue_scripts', 'mcp_enqueue_assets');