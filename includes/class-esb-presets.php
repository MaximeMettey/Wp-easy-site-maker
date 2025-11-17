<?php
/**
 * Industry Presets Class
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class ESB_Presets {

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
        add_action('wp_ajax_esb_apply_preset', array($this, 'apply_preset'));
        add_action('admin_menu', array($this, 'add_preset_page'));
    }

    /**
     * Add preset selection page
     */
    public function add_preset_page() {
        add_submenu_page(
            'themes.php',
            __('EasySite Presets', 'easysite-builder'),
            __('Site Presets', 'easysite-builder'),
            'manage_options',
            'esb-presets',
            array($this, 'render_preset_page')
        );
    }

    /**
     * Render preset selection page
     */
    public function render_preset_page() {
        $presets = $this->get_available_presets();
        ?>
        <div class="wrap">
            <h1><?php _e('Choose Your Industry Preset', 'easysite-builder'); ?></h1>
            <p><?php _e('Select a preset template to quickly set up your website with industry-specific content and design.', 'easysite-builder'); ?></p>

            <div class="esb-presets-grid" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(300px, 1fr)); gap: 2rem; margin-top: 2rem;">
                <?php foreach ($presets as $key => $preset) : ?>
                    <div class="esb-preset-card" style="border: 1px solid #ddd; padding: 1.5rem; border-radius: 8px; background: white;">
                        <h3><?php echo esc_html($preset['name']); ?></h3>
                        <p><?php echo esc_html($preset['description']); ?></p>
                        <button class="button button-primary esb-apply-preset" data-preset="<?php echo esc_attr($key); ?>">
                            <?php _e('Apply This Preset', 'easysite-builder'); ?>
                        </button>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>

        <script>
        jQuery(document).ready(function($) {
            $('.esb-apply-preset').on('click', function() {
                var preset = $(this).data('preset');
                if (confirm('This will create a new page with the selected preset. Continue?')) {
                    window.location.href = '<?php echo admin_url('post-new.php?post_type=page'); ?>&esb_preset=' + preset;
                }
            });
        });
        </script>
        <?php
    }

    /**
     * Get all available presets
     */
    public function get_available_presets() {
        return array(
            'plumber' => array(
                'name'        => __('Plumber', 'easysite-builder'),
                'description' => __('Professional plumbing services website with emergency contact, service areas, and testimonials.', 'easysite-builder'),
                'blocks'      => $this->get_plumber_preset(),
            ),
            'repair' => array(
                'name'        => __('Repair Service', 'easysite-builder'),
                'description' => __('General repair and maintenance service website with service catalog and booking system.', 'easysite-builder'),
                'blocks'      => $this->get_repair_preset(),
            ),
            'garage' => array(
                'name'        => __('Auto Garage', 'easysite-builder'),
                'description' => __('Auto repair and maintenance garage with services, pricing, and customer reviews.', 'easysite-builder'),
                'blocks'      => $this->get_garage_preset(),
            ),
            'ecommerce' => array(
                'name'        => __('E-Commerce', 'easysite-builder'),
                'description' => __('Online store with product showcase, features, and shopping integration.', 'easysite-builder'),
                'blocks'      => $this->get_ecommerce_preset(),
            ),
            'taxi' => array(
                'name'        => __('Taxi Service', 'easysite-builder'),
                'description' => __('Taxi and transportation service with booking, service areas, and pricing.', 'easysite-builder'),
                'blocks'      => $this->get_taxi_preset(),
            ),
            'restaurant' => array(
                'name'        => __('Restaurant', 'easysite-builder'),
                'description' => __('Restaurant website with menu, gallery, reservations, and location.', 'easysite-builder'),
                'blocks'      => $this->get_restaurant_preset(),
            ),
        );
    }

    /**
     * Plumber Preset
     */
    private function get_plumber_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Professional Plumbing Services',
                    'subtitle'    => '24/7 Emergency Service - Licensed & Insured',
                    'buttonText'  => 'Call Now',
                    'buttonLink'  => 'tel:555-123-4567',
                    'bgColor'     => '#1e40af',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'Our Plumbing Services',
                    'subtitle' => 'Expert solutions for all your plumbing needs',
                    'columns'  => 3,
                    'items'    => array(
                        array('icon' => 'dashicons-admin-tools', 'title' => 'Emergency Repairs', 'text' => '24/7 emergency plumbing service available'),
                        array('icon' => 'dashicons-admin-home', 'title' => 'Residential Plumbing', 'text' => 'Complete home plumbing solutions'),
                        array('icon' => 'dashicons-building', 'title' => 'Commercial Plumbing', 'text' => 'Professional commercial services'),
                        array('icon' => 'dashicons-filter', 'title' => 'Drain Cleaning', 'text' => 'Fast and effective drain cleaning'),
                        array('icon' => 'dashicons-performance', 'title' => 'Water Heaters', 'text' => 'Installation and repair services'),
                        array('icon' => 'dashicons-yes-alt', 'title' => 'Licensed & Insured', 'text' => 'Fully certified professionals'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'testimonials',
                'settings' => array(
                    'title'        => 'What Our Customers Say',
                    'testimonials' => array(
                        array('text' => 'Quick response and excellent service! Fixed our burst pipe in no time.', 'author' => 'John Smith', 'rating' => 5),
                        array('text' => 'Professional and reliable. Highly recommend for any plumbing needs.', 'author' => 'Sarah Johnson', 'rating' => 5),
                        array('text' => 'Fair pricing and quality work. Our go-to plumber now!', 'author' => 'Mike Davis', 'rating' => 5),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'cta',
                'settings' => array(
                    'title'      => 'Need a Plumber Right Now?',
                    'subtitle'   => '24/7 Emergency Service Available - Call Us Today!',
                    'buttonText' => 'Call (555) 123-4567',
                    'buttonLink' => 'tel:555-123-4567',
                    'bgColor'    => '#dc2626',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'contact',
                'settings' => array(
                    'title'   => 'Get In Touch',
                    'email'   => 'info@plumbing.com',
                    'phone'   => '(555) 123-4567',
                    'address' => '123 Main Street, Your City, ST 12345',
                ),
            ),
        );
    }

    /**
     * Repair Service Preset
     */
    private function get_repair_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Expert Repair Services',
                    'subtitle'    => 'Fast, Reliable, Affordable - We Fix It All',
                    'buttonText'  => 'Request Service',
                    'buttonLink'  => '#contact',
                    'bgColor'     => '#7c3aed',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'What We Repair',
                    'subtitle' => 'Professional repair services for your home and business',
                    'columns'  => 3,
                    'items'    => array(
                        array('icon' => 'dashicons-admin-tools', 'title' => 'Appliance Repair', 'text' => 'All major appliances repaired'),
                        array('icon' => 'dashicons-building', 'title' => 'Property Maintenance', 'text' => 'Complete maintenance services'),
                        array('icon' => 'dashicons-admin-home', 'title' => 'Home Repairs', 'text' => 'General home repair solutions'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'pricing',
                'settings' => array(
                    'title' => 'Service Packages',
                    'plans' => array(
                        array('name' => 'Basic Service', 'price' => '$79', 'features' => array('Diagnostic', 'Basic Repair', 'Same Day Service'), 'buttonText' => 'Book Now'),
                        array('name' => 'Premium Service', 'price' => '$149', 'features' => array('Complete Diagnostic', 'Full Repair', 'Priority Service', '30-Day Warranty'), 'buttonText' => 'Book Now'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'contact',
                'settings' => array(
                    'title'   => 'Schedule a Repair',
                    'email'   => 'service@repairs.com',
                    'phone'   => '(555) 987-6543',
                    'address' => '456 Service Ave, Your City, ST 12345',
                ),
            ),
        );
    }

    /**
     * Garage/Auto Repair Preset
     */
    private function get_garage_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Your Trusted Auto Repair Shop',
                    'subtitle'    => 'Expert Mechanics - Quality Parts - Fair Prices',
                    'buttonText'  => 'Book Appointment',
                    'buttonLink'  => '#contact',
                    'bgColor'     => '#171717',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'Auto Services',
                    'subtitle' => 'Complete car care and maintenance',
                    'columns'  => 4,
                    'items'    => array(
                        array('icon' => 'dashicons-admin-tools', 'title' => 'Oil Changes', 'text' => 'Quick and affordable oil changes'),
                        array('icon' => 'dashicons-superhero', 'title' => 'Brake Service', 'text' => 'Complete brake repair and replacement'),
                        array('icon' => 'dashicons-controls-repeat', 'title' => 'Engine Repair', 'text' => 'Expert engine diagnostics and repair'),
                        array('icon' => 'dashicons-performance', 'title' => 'Tire Service', 'text' => 'Tire rotation, alignment, and replacement'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'testimonials',
                'settings' => array(
                    'title'        => 'Customer Reviews',
                    'testimonials' => array(
                        array('text' => 'Honest mechanics who explain everything. Great service!', 'author' => 'Tom Wilson', 'rating' => 5),
                        array('text' => 'Best auto shop in town. Fair prices and quality work.', 'author' => 'Lisa Brown', 'rating' => 5),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'cta',
                'settings' => array(
                    'title'      => 'Need Car Repairs?',
                    'subtitle'   => 'Book your appointment today - Free diagnostics with repair',
                    'buttonText' => 'Schedule Now',
                    'buttonLink' => '#contact',
                    'bgColor'    => '#ea580c',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'contact',
                'settings' => array(
                    'title'   => 'Visit Our Shop',
                    'email'   => 'info@autogarage.com',
                    'phone'   => '(555) 456-7890',
                    'address' => '789 Auto Lane, Your City, ST 12345',
                ),
            ),
        );
    }

    /**
     * E-Commerce Preset
     */
    private function get_ecommerce_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Shop Our Collection',
                    'subtitle'    => 'Premium Products - Fast Shipping - Great Prices',
                    'buttonText'  => 'Shop Now',
                    'buttonLink'  => '/shop',
                    'bgColor'     => '#0891b2',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'Why Shop With Us',
                    'subtitle' => 'Your satisfaction is our priority',
                    'columns'  => 4,
                    'items'    => array(
                        array('icon' => 'dashicons-products', 'title' => 'Quality Products', 'text' => 'Carefully curated selection'),
                        array('icon' => 'dashicons-cart', 'title' => 'Easy Shopping', 'text' => 'Simple checkout process'),
                        array('icon' => 'dashicons-superhero', 'title' => 'Fast Shipping', 'text' => 'Quick and reliable delivery'),
                        array('icon' => 'dashicons-yes-alt', 'title' => 'Secure Payment', 'text' => '100% secure transactions'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'text',
                'settings' => array(
                    'content' => '<div style="text-align: center;"><h2>Featured Products</h2><p>Check out our latest arrivals and bestsellers. <a href="/shop">Browse all products &rarr;</a></p></div>',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'testimonials',
                'settings' => array(
                    'title'        => 'Customer Reviews',
                    'testimonials' => array(
                        array('text' => 'Great quality products and fast shipping. Will order again!', 'author' => 'Emily Chen', 'rating' => 5),
                        array('text' => 'Love the customer service. Highly recommend!', 'author' => 'David Martinez', 'rating' => 5),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'cta',
                'settings' => array(
                    'title'      => 'Ready to Shop?',
                    'subtitle'   => 'Join thousands of happy customers today',
                    'buttonText' => 'Start Shopping',
                    'buttonLink' => '/shop',
                    'bgColor'    => '#059669',
                ),
            ),
        );
    }

    /**
     * Taxi Service Preset
     */
    private function get_taxi_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Reliable Taxi Service',
                    'subtitle'    => 'Safe, Fast, and Affordable Rides - 24/7 Availability',
                    'buttonText'  => 'Book a Ride',
                    'buttonLink'  => 'tel:555-TAXI-NOW',
                    'bgColor'     => '#eab308',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'Our Services',
                    'subtitle' => 'Professional transportation for every need',
                    'columns'  => 3,
                    'items'    => array(
                        array('icon' => 'dashicons-location', 'title' => 'Local Rides', 'text' => 'Quick pickup anywhere in the city'),
                        array('icon' => 'dashicons-airplane', 'title' => 'Airport Transfer', 'text' => 'Reliable airport transportation'),
                        array('icon' => 'dashicons-clock', 'title' => '24/7 Service', 'text' => 'Available anytime, day or night'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'pricing',
                'settings' => array(
                    'title' => 'Our Rates',
                    'plans' => array(
                        array('name' => 'Standard Taxi', 'price' => '$2.50/mi', 'features' => array('4 Passengers', 'Clean Vehicles', 'Professional Drivers'), 'buttonText' => 'Book Now'),
                        array('name' => 'Premium Service', 'price' => '$4.00/mi', 'features' => array('Luxury Vehicles', 'Extra Space', 'VIP Treatment', 'Airport Priority'), 'buttonText' => 'Book Now'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'cta',
                'settings' => array(
                    'title'      => 'Need a Ride Now?',
                    'subtitle'   => 'Call us for immediate pickup',
                    'buttonText' => 'Call (555) TAXI-NOW',
                    'buttonLink' => 'tel:555-824-9669',
                    'bgColor'    => '#059669',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'contact',
                'settings' => array(
                    'title'   => 'Contact Us',
                    'email'   => 'info@taxiservice.com',
                    'phone'   => '(555) TAXI-NOW',
                    'address' => '321 Taxi Plaza, Your City, ST 12345',
                ),
            ),
        );
    }

    /**
     * Restaurant Preset
     */
    private function get_restaurant_preset() {
        return array(
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'hero',
                'settings' => array(
                    'title'       => 'Welcome to Our Restaurant',
                    'subtitle'    => 'Authentic Cuisine - Fresh Ingredients - Unforgettable Experience',
                    'buttonText'  => 'View Menu',
                    'buttonLink'  => '#menu',
                    'bgColor'     => '#be123c',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'features',
                'settings' => array(
                    'title'    => 'Why Dine With Us',
                    'subtitle' => 'An exceptional dining experience',
                    'columns'  => 3,
                    'items'    => array(
                        array('icon' => 'dashicons-food', 'title' => 'Fresh Ingredients', 'text' => 'Locally sourced, always fresh'),
                        array('icon' => 'dashicons-awards', 'title' => 'Award Winning', 'text' => 'Recognized for culinary excellence'),
                        array('icon' => 'dashicons-heart', 'title' => 'Family Friendly', 'text' => 'Warm and welcoming atmosphere'),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'text',
                'settings' => array(
                    'content' => '<div style="text-align: center; padding: 2rem;"><h2 id="menu">Our Menu</h2><p style="font-size: 1.2rem;">Explore our delicious selection of appetizers, entrees, and desserts.</p><p><a href="/menu" class="btn btn-primary">Download Full Menu (PDF)</a></p></div>',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'gallery',
                'settings' => array(
                    'title'   => 'Gallery',
                    'columns' => 3,
                    'images'  => array(),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'testimonials',
                'settings' => array(
                    'title'        => 'Guest Reviews',
                    'testimonials' => array(
                        array('text' => 'The best dining experience! Food was exceptional and service was outstanding.', 'author' => 'Rachel Green', 'rating' => 5),
                        array('text' => 'Amazing atmosphere and delicious food. Will definitely return!', 'author' => 'James Cooper', 'rating' => 5),
                    ),
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'cta',
                'settings' => array(
                    'title'      => 'Make a Reservation',
                    'subtitle'   => 'Book your table today',
                    'buttonText' => 'Reserve Now',
                    'buttonLink' => '#contact',
                    'bgColor'    => '#be123c',
                ),
            ),
            array(
                'id'       => 'block_' . uniqid(),
                'type'     => 'contact',
                'settings' => array(
                    'title'   => 'Visit Us',
                    'email'   => 'reservations@restaurant.com',
                    'phone'   => '(555) 234-5678',
                    'address' => '100 Dining Street, Your City, ST 12345',
                ),
            ),
        );
    }

    /**
     * Apply preset via AJAX
     */
    public function apply_preset() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $preset_key = sanitize_text_field($_POST['preset']);
        $post_id = intval($_POST['post_id']);

        $presets = $this->get_available_presets();

        if (!isset($presets[$preset_key])) {
            wp_send_json_error(array('message' => __('Invalid preset', 'easysite-builder')));
        }

        $blocks = $presets[$preset_key]['blocks'];
        update_post_meta($post_id, '_esb_blocks_data', json_encode($blocks));
        update_post_meta($post_id, '_esb_preset', $preset_key);

        wp_send_json_success(array(
            'message' => __('Preset applied successfully', 'easysite-builder'),
            'blocks'  => $blocks,
        ));
    }
}
