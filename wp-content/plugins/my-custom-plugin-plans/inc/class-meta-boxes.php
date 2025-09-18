<?php
if ( ! defined( 'ABSPATH' ) ) 
{
    exit; // Exit if accessed directly
}


/**
 * Class Meta_Boxes
 *
 * Handles the registration, rendering, and saving of meta boxes
 * for the "Plan" custom post type.
 */
class Meta_Boxes 
{

    /**
     * Meta_Boxes constructor.
     * Hooks the meta box registration and saving into WordPress actions.
     */
    public function __construct() 
    {
        add_action('add_meta_boxes', [$this, 'add_plan_meta_boxes']);
        add_action('save_post', [$this, 'save_plan_meta'], 10, 2);
    }

    /**
     * Register meta boxes for the "Plan" CPT.
     *
     * @return void
     */
    public function add_plan_meta_boxes() 
    {
        add_meta_box(
            'plan_details',
            'Plan Details',
            [$this, 'render_plan_meta_box'],
            'plan',
            'normal',
            'default'
        );
    }

    /**
     * Render fields inside the meta box.
     *
     * @param WP_Post $post The post object being edited.
     *
     * @return void
     */
    public function render_plan_meta_box($post) 
    {
        wp_nonce_field('save_plan_meta', 'plan_meta_nonce');

        // Get saved meta values
        $price        = get_post_meta($post->ID, '_price', true);
        $custom_label = get_post_meta($post->ID, '_custom_price_label', true);
        $is_annual    = get_post_meta($post->ID, '_is_annual', true);
        $button_text  = get_post_meta($post->ID, '_button_text', true);
        $button_link  = get_post_meta($post->ID, '_button_link', true);
        $features     = get_post_meta($post->ID, '_features', true);
        $is_starred   = get_post_meta($post->ID, '_is_starred', true);
        $is_enabled   = get_post_meta($post->ID, '_is_enabled', true);

        ?>
        <p>
            <label>Price:</label><br>
            <input type="number" name="price" value="<?php echo esc_attr($price); ?>" step="0.01">
        </p>
        <p>
            <label>Custom Price Label:</label><br>
            <input type="text" name="custom_price_label" value="<?php echo esc_attr($custom_label); ?>">
        </p>
        <p>
            <label>Is Annual:</label>
            <input type="checkbox" name="is_annual" value="1" <?php checked($is_annual, '1'); ?>>
        </p>
        <p>
            <label>Button Text:</label><br>
            <input type="text" name="button_text" value="<?php echo esc_attr($button_text); ?>">
        </p>
        <p>
            <label>Button Link:</label><br>
            <input type="url" name="button_link" value="<?php echo esc_url($button_link); ?>">
        </p>
        <p>
            <label>Features (one per line):</label><br>
            <textarea name="features" rows="5" style="width:100%;"><?php 
                if(is_array($features)) echo esc_textarea(implode("\n", $features));
            ?></textarea>
        </p>
        <p>
            <label>Starred / Recommended:</label>
            <input type="checkbox" name="is_starred" value="1" <?php checked($is_starred, '1'); ?>>
        </p>
        <p>
            <label>Enabled:</label>
            <input type="checkbox" name="is_enabled" value="1" <?php checked($is_enabled, '1'); ?>>
        </p>
        <?php
    }

    /**
     * Save meta box data when the post is saved.
     *
     * @param int     $post_id The ID of the post being saved.
     * @param WP_Post $post    The post object.
     *
     * @return void
     */
    public function save_plan_meta($post_id, $post) 
    {
        if (!isset($_POST['plan_meta_nonce']) || !wp_verify_nonce($_POST['plan_meta_nonce'], 'save_plan_meta')) return;

        if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

        if ($post->post_type !== 'plan' || !current_user_can('edit_post', $post_id)) return;

        update_post_meta($post_id, '_price', isset($_POST['price']) ? floatval($_POST['price']) : '');
        update_post_meta($post_id, '_custom_price_label', sanitize_text_field($_POST['custom_price_label'] ?? ''));
        update_post_meta($post_id, '_is_annual', isset($_POST['is_annual']) ? '1' : '0');
        update_post_meta($post_id, '_button_text', sanitize_text_field($_POST['button_text'] ?? ''));
        update_post_meta($post_id, '_button_link', esc_url_raw($_POST['button_link'] ?? ''));
        
        $features = isset($_POST['features']) ? array_filter(array_map('sanitize_text_field', explode("\n", $_POST['features']))) : [];
        update_post_meta($post_id, '_features', $features);

        update_post_meta($post_id, '_is_starred', isset($_POST['is_starred']) ? '1' : '0');
        update_post_meta($post_id, '_is_enabled', isset($_POST['is_enabled']) ? '1' : '0');

        Plans_Cache::clear_all();
    }
}
