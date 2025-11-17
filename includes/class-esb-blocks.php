<?php
/**
 * Blocks Rendering Class
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class ESB_Blocks {

    /**
     * Instance of this class
     */
    private static $instance = null;

    /**
     * Get singleton instance
     */
    public static function get_instance() {
        if (null === self::$instance) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    /**
     * Constructor
     */
    private function __construct() {
        // Block types
        add_filter('esb_block_types', array($this, 'register_block_types'));
    }

    /**
     * Register available block types
     */
    public function register_block_types($types) {
        return array(
            'hero'         => array('label' => __('Hero Section', 'easysite-builder'), 'icon' => 'dashicons-format-image'),
            'features'     => array('label' => __('Features', 'easysite-builder'), 'icon' => 'dashicons-star-filled'),
            'gallery'      => array('label' => __('Gallery', 'easysite-builder'), 'icon' => 'dashicons-format-gallery'),
            'testimonials' => array('label' => __('Testimonials', 'easysite-builder'), 'icon' => 'dashicons-testimonial'),
            'contact'      => array('label' => __('Contact Form', 'easysite-builder'), 'icon' => 'dashicons-email'),
            'text'         => array('label' => __('Text/Content', 'easysite-builder'), 'icon' => 'dashicons-text'),
            'pricing'      => array('label' => __('Pricing Table', 'easysite-builder'), 'icon' => 'dashicons-money-alt'),
            'team'         => array('label' => __('Team Members', 'easysite-builder'), 'icon' => 'dashicons-groups'),
            'stats'        => array('label' => __('Stats/Numbers', 'easysite-builder'), 'icon' => 'dashicons-chart-line'),
            'cta'          => array('label' => __('Call to Action', 'easysite-builder'), 'icon' => 'dashicons-megaphone'),
            'faq'          => array('label' => __('FAQ', 'easysite-builder'), 'icon' => 'dashicons-editor-help'),
        );
    }

    /**
     * Render a block
     */
    public function render_block($block, $is_builder = false) {
        if (!isset($block['type'])) {
            return '';
        }

        $type = $block['type'];
        $settings = isset($block['settings']) ? $block['settings'] : array();
        $block_id = isset($block['id']) ? $block['id'] : '';

        $method_name = 'render_' . $type . '_block';

        if (method_exists($this, $method_name)) {
            return $this->$method_name($settings, $block_id, $is_builder);
        }

        return '';
    }

    /**
     * Render Hero Block
     */
    private function render_hero_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'       => 'Welcome',
            'subtitle'    => 'Subtitle',
            'buttonText'  => 'Learn More',
            'buttonLink'  => '#',
            'bgImage'     => '',
            'bgColor'     => '#3b82f6',
            'textColor'   => '#ffffff',
            'height'      => '600px',
            'alignment'   => 'center',
        );

        $s = wp_parse_args($settings, $defaults);

        $bg_style = $s['bgImage'] ? "background-image: url('{$s['bgImage']}'); background-size: cover; background-position: center;" : "background-color: {$s['bgColor']};";

        ob_start();
        ?>
        <section class="esb-block esb-hero-block" id="<?php echo esc_attr($block_id); ?>" style="<?php echo esc_attr($bg_style); ?> min-height: <?php echo esc_attr($s['height']); ?>; color: <?php echo esc_attr($s['textColor']); ?>;" data-block-type="hero">
            <div class="esb-hero-overlay" style="background: rgba(0,0,0,0.3); min-height: <?php echo esc_attr($s['height']); ?>; display: flex; align-items: center; justify-content: center;">
                <div class="container">
                    <div class="esb-hero-content" style="text-align: <?php echo esc_attr($s['alignment']); ?>;">
                        <h1 class="esb-hero-title" style="font-size: 3rem; margin-bottom: 1rem; color: inherit;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h1>
                        <p class="esb-hero-subtitle" style="font-size: 1.5rem; margin-bottom: 2rem; color: inherit;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['subtitle']); ?></p>
                        <a href="<?php echo esc_url($s['buttonLink']); ?>" class="btn btn-primary btn-lg" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['buttonText']); ?></a>
                    </div>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Features Block
     */
    private function render_features_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'    => 'Our Services',
            'subtitle' => '',
            'columns'  => 3,
            'items'    => array(),
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-features-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="features" style="padding: 4rem 0; background: #f9fafb;">
            <div class="container">
                <?php if ($s['title']) : ?>
                    <h2 class="text-center" style="margin-bottom: 0.5rem; font-size: 2.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>
                <?php if ($s['subtitle']) : ?>
                    <p class="text-center" style="color: #6b7280; margin-bottom: 3rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['subtitle']); ?></p>
                <?php endif; ?>

                <div class="esb-features-grid" style="display: grid; grid-template-columns: repeat(<?php echo intval($s['columns']); ?>, 1fr); gap: 2rem;">
                    <?php foreach ($s['items'] as $item) : ?>
                        <div class="esb-feature-item" style="text-align: center; padding: 2rem; background: white; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <span class="dashicons <?php echo esc_attr($item['icon']); ?>" style="font-size: 3rem; color: #3b82f6; margin-bottom: 1rem;"></span>
                            <h3 style="margin-bottom: 0.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($item['title']); ?></h3>
                            <p style="color: #6b7280;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($item['text']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Gallery Block
     */
    private function render_gallery_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'   => 'Gallery',
            'columns' => 3,
            'images'  => array(),
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-gallery-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="gallery" style="padding: 4rem 0;">
            <div class="container">
                <?php if ($s['title']) : ?>
                    <h2 class="text-center" style="margin-bottom: 3rem; font-size: 2.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>

                <div class="esb-gallery-grid" style="display: grid; grid-template-columns: repeat(<?php echo intval($s['columns']); ?>, 1fr); gap: 1rem;">
                    <?php if (!empty($s['images'])) : ?>
                        <?php foreach ($s['images'] as $image) : ?>
                            <div class="esb-gallery-item" style="aspect-ratio: 1; overflow: hidden; border-radius: 0.5rem;">
                                <img src="<?php echo esc_url($image['url']); ?>" alt="<?php echo esc_attr($image['alt']); ?>" style="width: 100%; height: 100%; object-fit: cover; transition: transform 0.3s;">
                            </div>
                        <?php endforeach; ?>
                    <?php else : ?>
                        <p class="text-center" style="grid-column: 1 / -1; color: #6b7280;">No images added yet.</p>
                    <?php endif; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Testimonials Block
     */
    private function render_testimonials_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'        => 'Testimonials',
            'testimonials' => array(),
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-testimonials-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="testimonials" style="padding: 4rem 0; background: #f9fafb;">
            <div class="container">
                <?php if ($s['title']) : ?>
                    <h2 class="text-center" style="margin-bottom: 3rem; font-size: 2.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>

                <div class="esb-testimonials-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem;">
                    <?php foreach ($s['testimonials'] as $testimonial) : ?>
                        <div class="esb-testimonial-item" style="background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
                            <div class="esb-testimonial-rating" style="color: #f59e0b; margin-bottom: 1rem;">
                                <?php for ($i = 0; $i < $testimonial['rating']; $i++) : ?>
                                    <span class="dashicons dashicons-star-filled"></span>
                                <?php endfor; ?>
                            </div>
                            <p style="font-style: italic; margin-bottom: 1rem; color: #374151;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>>"<?php echo esc_html($testimonial['text']); ?>"</p>
                            <p style="font-weight: 600; color: #1f2937;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>>- <?php echo esc_html($testimonial['author']); ?></p>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Contact Block
     */
    private function render_contact_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'   => 'Contact Us',
            'email'   => get_option('admin_email'),
            'phone'   => '',
            'address' => '',
            'showMap' => false,
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-contact-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="contact" style="padding: 4rem 0;">
            <div class="container">
                <?php if ($s['title']) : ?>
                    <h2 class="text-center" style="margin-bottom: 3rem; font-size: 2.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>

                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 3rem;">
                    <div class="esb-contact-info">
                        <h3>Get In Touch</h3>
                        <?php if ($s['email']) : ?>
                            <p><span class="dashicons dashicons-email"></span> <a href="mailto:<?php echo esc_attr($s['email']); ?>"><?php echo esc_html($s['email']); ?></a></p>
                        <?php endif; ?>
                        <?php if ($s['phone']) : ?>
                            <p><span class="dashicons dashicons-phone"></span> <a href="tel:<?php echo esc_attr($s['phone']); ?>"><?php echo esc_html($s['phone']); ?></a></p>
                        <?php endif; ?>
                        <?php if ($s['address']) : ?>
                            <p><span class="dashicons dashicons-location"></span> <?php echo esc_html($s['address']); ?></p>
                        <?php endif; ?>
                    </div>

                    <div class="esb-contact-form">
                        <form class="esb-form" method="post">
                            <div style="margin-bottom: 1rem;">
                                <input type="text" name="name" placeholder="Your Name" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <input type="email" name="email" placeholder="Your Email" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;">
                            </div>
                            <div style="margin-bottom: 1rem;">
                                <textarea name="message" placeholder="Your Message" rows="5" required style="width: 100%; padding: 0.75rem; border: 1px solid #e5e7eb; border-radius: 0.375rem;"></textarea>
                            </div>
                            <button type="submit" class="btn btn-primary">Send Message</button>
                        </form>
                    </div>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Text Block
     */
    private function render_text_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'content' => '<p>Add your content here...</p>',
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-text-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="text" style="padding: 4rem 0;">
            <div class="container">
                <div class="esb-text-content" <?php if ($is_builder) echo 'contenteditable="true"'; ?>>
                    <?php echo wp_kses_post($s['content']); ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render Pricing Block
     */
    private function render_pricing_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title' => 'Pricing Plans',
            'plans' => array(),
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-pricing-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="pricing" style="padding: 4rem 0; background: #f9fafb;">
            <div class="container">
                <?php if ($s['title']) : ?>
                    <h2 class="text-center" style="margin-bottom: 3rem; font-size: 2.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <?php endif; ?>

                <div class="esb-pricing-grid" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 2rem; max-width: 1000px; margin: 0 auto;">
                    <?php foreach ($s['plans'] as $plan) : ?>
                        <div class="esb-pricing-card" style="background: white; padding: 2rem; border-radius: 0.5rem; box-shadow: 0 4px 6px rgba(0,0,0,0.1); text-align: center;">
                            <h3 style="margin-bottom: 1rem; font-size: 1.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($plan['name']); ?></h3>
                            <div style="font-size: 3rem; font-weight: 700; color: #3b82f6; margin-bottom: 1.5rem;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($plan['price']); ?></div>
                            <ul style="list-style: none; margin-bottom: 2rem; text-align: left;">
                                <?php foreach ($plan['features'] as $feature) : ?>
                                    <li style="padding: 0.5rem 0; border-bottom: 1px solid #e5e7eb;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><span class="dashicons dashicons-yes" style="color: #10b981;"></span> <?php echo esc_html($feature); ?></li>
                                <?php endforeach; ?>
                            </ul>
                            <a href="#" class="btn btn-primary" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($plan['buttonText']); ?></a>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Render CTA Block
     */
    private function render_cta_block($settings, $block_id, $is_builder) {
        $defaults = array(
            'title'      => 'Ready to Get Started?',
            'subtitle'   => 'Contact us today for a free consultation',
            'buttonText' => 'Contact Us Now',
            'buttonLink' => '#contact',
            'bgColor'    => '#3b82f6',
        );

        $s = wp_parse_args($settings, $defaults);

        ob_start();
        ?>
        <section class="esb-block esb-cta-block" id="<?php echo esc_attr($block_id); ?>" data-block-type="cta" style="padding: 4rem 0; background: <?php echo esc_attr($s['bgColor']); ?>; color: white; text-align: center;">
            <div class="container">
                <h2 style="font-size: 2.5rem; margin-bottom: 1rem; color: inherit;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['title']); ?></h2>
                <p style="font-size: 1.25rem; margin-bottom: 2rem; color: inherit;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['subtitle']); ?></p>
                <a href="<?php echo esc_url($s['buttonLink']); ?>" class="btn btn-lg" style="background: white; color: <?php echo esc_attr($s['bgColor']); ?>;" <?php if ($is_builder) echo 'contenteditable="true"'; ?>><?php echo esc_html($s['buttonText']); ?></a>
            </div>
        </section>
        <?php
        return ob_get_clean();
    }

    /**
     * Get all available block types
     */
    public function get_block_types() {
        return apply_filters('esb_block_types', array());
    }
}
