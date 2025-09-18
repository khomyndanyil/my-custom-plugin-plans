<?php
if ( ! defined( 'ABSPATH' ) ) 
{
    exit; // Exit if accessed directly
}

/**
 * Class Plans_Shortcode
 *
 * Handles the [plans] shortcode: fetches plans, separates them into tabs,
 * renders plan cards, and caches HTML output.
 */
class Plans_Shortcode 
{

    /**
     * Constructor.
     * Registers the [plans] shortcode.
     */
    public function __construct() 
    {
        add_shortcode('plans', [$this, 'render_plans_shortcode']);
    }

    /**
     * Render the [plans] shortcode.
     *
     * Retrieves enabled plans from the database, separates them into
     * Monthly and Annual tabs, generates HTML, caches it per tab, and returns it.
     *
     * @param array $atts Shortcode attributes (not used yet)
     * @return string HTML output for the plans
     */
    public function render_plans_shortcode($atts = []) 
    {
        $cached_html_monthly = Plans_Cache::get('plans_html_monthly');
        $cached_html_annual  = Plans_Cache::get('plans_html_annual');

        $args = [
            'post_type'      => 'plan',
            'posts_per_page' => -1,
            'meta_key'       => '_is_enabled',
            'meta_value'     => '1',
        ];
        $plans_query = new WP_Query($args);

        if (!$plans_query->have_posts()) {
            return '<p>No plans available.</p>';
        }

        $monthly_plans = [];
        $annual_plans  = [];

        while ($plans_query->have_posts()) {
            $plans_query->the_post();
            $plan_id = get_the_ID();

            $plan_data = [
                'title'       => get_the_title(),
                'price'       => get_post_meta($plan_id, '_price', true),
                'custom_label'=> get_post_meta($plan_id, '_custom_price_label', true),
                'is_annual'   => get_post_meta($plan_id, '_is_annual', true),
                'button_text' => get_post_meta($plan_id, '_button_text', true),
                'button_link' => get_post_meta($plan_id, '_button_link', true),
                'features'    => get_post_meta($plan_id, '_features', true),
                'is_starred'  => get_post_meta($plan_id, '_is_starred', true),
            ];

            if ($plan_data['is_annual'] == '1') {
                $annual_plans[] = $plan_data;
            } else {
                $monthly_plans[] = $plan_data;
            }
        }

        wp_reset_postdata();

        if (!$cached_html_monthly) {
            $cached_html_monthly = $this->render_plan_cards($monthly_plans);
            Plans_Cache::set('plans_html_monthly', $cached_html_monthly);
        }

        if (!$cached_html_annual) {
            $cached_html_annual = $this->render_plan_cards($annual_plans);
            Plans_Cache::set('plans_html_annual', $cached_html_annual);
        }

        ob_start();
        ?>
        <div class="plans-tabs">
            <div class="plans-tab-btn active" data-tab="monthly">Monthly</div>
            <div class="plans-tab-btn" data-tab="annual">Annual</div>
        </div>

        <div class="plans-content">
            <div class="plans-tab monthly active">
                <?php echo $cached_html_monthly; ?>
            </div>
            <div class="plans-tab annual">
                <?php echo $cached_html_annual; ?>
            </div>
        </div>
        <?php
        return ob_get_clean();
    }

    /**
     * Render plan cards HTML
     *
     * @param array $plans Array of plan data
     * @return string HTML output for the plan cards
     */
    private function render_plan_cards($plans) {
        if (empty($plans)) {
            return '<p>No plans in this tab.</p>';
        }

        ob_start();
        echo '<div class="plans-block">';
        foreach ($plans as $plan) {
            ?>
            <div class="plan-card <?php echo $plan['is_starred'] ? 'starred' : ''; ?>">
                <?php if($plan['is_starred']) : ?>
                    <div class="plan-star">Recommended</div>
                <?php endif; ?>
                <h3><?php echo esc_html($plan['title']); ?></h3>
                <p class="plan-price">
                    <?php 
                        echo $plan['custom_label'] ? esc_html($plan['custom_label']) : '$' . esc_html($plan['price']); 
                    ?>
                </p>
                <?php if(!empty($plan['features']) && is_array($plan['features'])) : ?>
                    <ul class="plan-features">
                        <?php foreach($plan['features'] as $feature) : ?>
                            <li><?php echo esc_html($feature); ?></li>
                        <?php endforeach; ?>
                    </ul>
                <?php endif; ?>
                <?php if($plan['button_link'] && $plan['button_text']) : ?>
                    <a href="<?php echo esc_url($plan['button_link']); ?>" class="plan-btn">
                        <?php echo esc_html($plan['button_text']); ?>
                    </a>
                <?php endif; ?>
            </div>
            <?php
        }
        echo '</div>';
        return ob_get_clean();
    }
}

