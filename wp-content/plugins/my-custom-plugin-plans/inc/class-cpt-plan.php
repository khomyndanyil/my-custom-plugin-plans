<?php

if ( ! defined( 'ABSPATH' ) ) 
{
    exit;
}

/**
 * Class CPT_Plan
 *
 * Registers the "Plan" custom post type.
 */
class CPT_Plan {

    /**
     * CPT_Plan constructor.
     * Adds the registration to the 'init' hook
     */
    public function __construct()
    {
        add_action('init', [$this, 'register_cpt']);
    }

    /**
     * Register the Plan custom post type
     *
     * @return void
     */
    public function register_cpt() 
    {
        $labels = [
            'name'               => 'Plans',
            'singular_name'      => 'Plan',
            'menu_name'          => 'Plans',
            'add_new'            => 'Add New',
            'add_new_item'       => 'Add New Plan',
            'edit_item'          => 'Edit Plan',
            'new_item'           => 'New Plan',
            'view_item'          => 'View Plan',
            'search_items'       => 'Search Plans',
            'not_found'          => 'No plans found',
            'not_found_in_trash' => 'No plans found in Trash',
        ];
        
        $args = [
            'labels'             => $labels,
            'public'             => false,
            'show_ui'            => true,
            'show_in_menu'       => true,
            'menu_icon'          => 'dashicons-list-view',
            'supports'           => ['title'],
            'has_archive'        => false,
            'rewrite'            => false,
            'capability_type'    => 'post',
        ];

        register_post_type('plan', $args);
    }
}