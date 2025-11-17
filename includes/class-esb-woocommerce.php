<?php
/**
 * WooCommerce Integration Class
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class ESB_WooCommerce {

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
        // WooCommerce hooks
        add_action('after_setup_theme', array($this, 'setup_woocommerce'));
        add_filter('woocommerce_enqueue_styles', array($this, 'dequeue_styles'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_woocommerce_styles'));

        // Customize WooCommerce layout
        remove_action('woocommerce_before_main_content', 'woocommerce_output_content_wrapper', 10);
        remove_action('woocommerce_after_main_content', 'woocommerce_output_content_wrapper_end', 10);
        add_action('woocommerce_before_main_content', array($this, 'wrapper_start'), 10);
        add_action('woocommerce_after_main_content', array($this, 'wrapper_end'), 10);

        // Product display customizations
        add_filter('loop_shop_columns', array($this, 'loop_columns'));
        add_filter('woocommerce_output_related_products_args', array($this, 'related_products_args'));
    }

    /**
     * Setup WooCommerce support
     */
    public function setup_woocommerce() {
        add_theme_support('woocommerce', array(
            'thumbnail_image_width' => 400,
            'single_image_width'    => 600,
            'product_grid'          => array(
                'default_rows'    => 3,
                'min_rows'        => 2,
                'max_rows'        => 8,
                'default_columns' => 3,
                'min_columns'     => 2,
                'max_columns'     => 5,
            ),
        ));

        add_theme_support('wc-product-gallery-zoom');
        add_theme_support('wc-product-gallery-lightbox');
        add_theme_support('wc-product-gallery-slider');
    }

    /**
     * Dequeue default WooCommerce styles
     */
    public function dequeue_styles($enqueue_styles) {
        unset($enqueue_styles['woocommerce-general']);
        unset($enqueue_styles['woocommerce-layout']);
        return $enqueue_styles;
    }

    /**
     * Enqueue custom WooCommerce styles
     */
    public function enqueue_woocommerce_styles() {
        if (class_exists('WooCommerce')) {
            wp_enqueue_style('esb-woocommerce', ESB_ASSETS_URI . '/css/woocommerce.css', array(), ESB_VERSION);
        }
    }

    /**
     * WooCommerce wrapper start
     */
    public function wrapper_start() {
        echo '<div class="container woocommerce-container"><div id="primary" class="content-area">';
    }

    /**
     * WooCommerce wrapper end
     */
    public function wrapper_end() {
        echo '</div></div>';
    }

    /**
     * Set number of products per row
     */
    public function loop_columns() {
        return 3;
    }

    /**
     * Related products args
     */
    public function related_products_args($args) {
        $args['posts_per_page'] = 3;
        $args['columns'] = 3;
        return $args;
    }
}
