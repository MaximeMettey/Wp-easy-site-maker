<?php
/**
 * EasySite Builder Theme Functions
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Theme Constants
define('ESB_VERSION', '1.0.0');
define('ESB_THEME_DIR', get_template_directory());
define('ESB_THEME_URI', get_template_directory_uri());
define('ESB_INCLUDES_DIR', ESB_THEME_DIR . '/includes');
define('ESB_ASSETS_URI', ESB_THEME_URI . '/assets');

/**
 * Theme Setup
 */
function easysite_builder_setup() {
    // Add default posts and comments RSS feed links to head
    add_theme_support('automatic-feed-links');

    // Let WordPress manage the document title
    add_theme_support('title-tag');

    // Enable support for Post Thumbnails
    add_theme_support('post-thumbnails');
    set_post_thumbnail_size(1200, 675, true);

    // Add custom image sizes
    add_image_size('esb-hero', 1920, 1080, true);
    add_image_size('esb-featured', 800, 600, true);
    add_image_size('esb-thumbnail', 400, 300, true);

    // Register navigation menus
    register_nav_menus(array(
        'primary' => __('Primary Menu', 'easysite-builder'),
        'footer' => __('Footer Menu', 'easysite-builder'),
    ));

    // Switch default core markup to output valid HTML5
    add_theme_support('html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ));

    // Add theme support for selective refresh for widgets
    add_theme_support('customize-selective-refresh-widgets');

    // Add support for custom logo
    add_theme_support('custom-logo', array(
        'height'      => 100,
        'width'       => 400,
        'flex-height' => true,
        'flex-width'  => true,
    ));

    // Add support for editor styles
    add_theme_support('editor-styles');
    add_editor_style('assets/css/editor-style.css');

    // Add support for wide and full alignment
    add_theme_support('align-wide');

    // Add support for responsive embeds
    add_theme_support('responsive-embeds');

    // WooCommerce support
    add_theme_support('woocommerce');
    add_theme_support('wc-product-gallery-zoom');
    add_theme_support('wc-product-gallery-lightbox');
    add_theme_support('wc-product-gallery-slider');
}
add_action('after_setup_theme', 'easysite_builder_setup');

/**
 * Set the content width in pixels
 */
function easysite_builder_content_width() {
    $GLOBALS['content_width'] = apply_filters('easysite_builder_content_width', 1200);
}
add_action('after_setup_theme', 'easysite_builder_content_width', 0);

/**
 * Register widget areas
 */
function easysite_builder_widgets_init() {
    register_sidebar(array(
        'name'          => __('Sidebar', 'easysite-builder'),
        'id'            => 'sidebar-1',
        'description'   => __('Add widgets here to appear in your sidebar.', 'easysite-builder'),
        'before_widget' => '<section id="%1$s" class="widget %2$s">',
        'after_widget'  => '</section>',
        'before_title'  => '<h2 class="widget-title">',
        'after_title'   => '</h2>',
    ));

    // Footer widget areas
    for ($i = 1; $i <= 4; $i++) {
        register_sidebar(array(
            'name'          => sprintf(__('Footer %d', 'easysite-builder'), $i),
            'id'            => 'footer-' . $i,
            'description'   => sprintf(__('Footer widget area %d', 'easysite-builder'), $i),
            'before_widget' => '<div id="%1$s" class="widget %2$s">',
            'after_widget'  => '</div>',
            'before_title'  => '<h3 class="widget-title">',
            'after_title'   => '</h3>',
        ));
    }
}
add_action('widgets_init', 'easysite_builder_widgets_init');

/**
 * Enqueue scripts and styles
 */
function easysite_builder_scripts() {
    // Main stylesheet
    wp_enqueue_style('easysite-builder-style', get_stylesheet_uri(), array(), ESB_VERSION);

    // Visual Builder styles (only in builder mode)
    if (isset($_GET['esb_builder']) || is_customize_preview()) {
        wp_enqueue_style('esb-builder', ESB_ASSETS_URI . '/css/builder.css', array(), ESB_VERSION);
    }

    // Main JavaScript
    wp_enqueue_script('easysite-builder-main', ESB_ASSETS_URI . '/js/main.js', array('jquery'), ESB_VERSION, true);

    // Visual Builder scripts (only in builder mode)
    if (isset($_GET['esb_builder']) && current_user_can('edit_pages')) {
        wp_enqueue_script('esb-sortable', ESB_ASSETS_URI . '/js/sortable.min.js', array(), ESB_VERSION, true);
        wp_enqueue_script('esb-builder', ESB_ASSETS_URI . '/js/builder.js', array('jquery', 'esb-sortable'), ESB_VERSION, true);

        wp_localize_script('esb-builder', 'esbBuilder', array(
            'ajaxUrl' => admin_url('admin-ajax.php'),
            'nonce'   => wp_create_nonce('esb_builder_nonce'),
            'postId'  => get_the_ID(),
            'strings' => array(
                'saved'       => __('Changes saved!', 'easysite-builder'),
                'error'       => __('Error saving changes', 'easysite-builder'),
                'addBlock'    => __('Add Block', 'easysite-builder'),
                'editBlock'   => __('Edit Block', 'easysite-builder'),
                'deleteBlock' => __('Delete Block', 'easysite-builder'),
            ),
        ));
    }

    // Comment reply script
    if (is_singular() && comments_open() && get_option('thread_comments')) {
        wp_enqueue_script('comment-reply');
    }
}
add_action('wp_enqueue_scripts', 'easysite_builder_scripts');

/**
 * Enqueue admin scripts
 */
function easysite_builder_admin_scripts($hook) {
    if ('post.php' === $hook || 'post-new.php' === $hook) {
        wp_enqueue_style('esb-admin', ESB_ASSETS_URI . '/css/admin.css', array(), ESB_VERSION);
        wp_enqueue_script('esb-admin', ESB_ASSETS_URI . '/js/admin.js', array('jquery'), ESB_VERSION, true);
    }
}
add_action('admin_enqueue_scripts', 'easysite_builder_admin_scripts');

/**
 * Include required files
 */
require_once ESB_INCLUDES_DIR . '/class-esb-visual-builder.php';
require_once ESB_INCLUDES_DIR . '/class-esb-blocks.php';
require_once ESB_INCLUDES_DIR . '/class-esb-presets.php';
require_once ESB_INCLUDES_DIR . '/class-esb-customizer.php';
require_once ESB_INCLUDES_DIR . '/class-esb-woocommerce.php';
require_once ESB_INCLUDES_DIR . '/template-functions.php';
require_once ESB_INCLUDES_DIR . '/ajax-handlers.php';

/**
 * Initialize Visual Builder
 */
function easysite_builder_init() {
    // Initialize classes
    ESB_Visual_Builder::get_instance();
    ESB_Blocks::get_instance();
    ESB_Presets::get_instance();
    ESB_Customizer::get_instance();

    // Initialize WooCommerce integration if active
    if (class_exists('WooCommerce')) {
        ESB_WooCommerce::get_instance();
    }
}
add_action('init', 'easysite_builder_init');

/**
 * Add builder button to admin bar
 */
function easysite_builder_admin_bar($wp_admin_bar) {
    if (!current_user_can('edit_pages') || is_admin()) {
        return;
    }

    $current_url = (is_ssl() ? 'https://' : 'http://') . $_SERVER['HTTP_HOST'] . $_SERVER['REQUEST_URI'];
    $builder_url = add_query_arg('esb_builder', '1', $current_url);

    $wp_admin_bar->add_node(array(
        'id'    => 'esb-builder',
        'title' => '<span class="ab-icon dashicons dashicons-edit"></span>' . __('Visual Builder', 'easysite-builder'),
        'href'  => $builder_url,
        'meta'  => array(
            'class' => 'esb-builder-link',
        ),
    ));
}
add_action('admin_bar_menu', 'easysite_builder_admin_bar', 100);

/**
 * Add custom post meta for builder data
 */
function easysite_builder_register_meta() {
    register_post_meta('page', '_esb_blocks_data', array(
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() {
            return current_user_can('edit_posts');
        },
    ));

    register_post_meta('page', '_esb_preset', array(
        'type'              => 'string',
        'single'            => true,
        'show_in_rest'      => true,
        'sanitize_callback' => 'sanitize_text_field',
        'auth_callback'     => function() {
            return current_user_can('edit_posts');
        },
    ));
}
add_action('init', 'easysite_builder_register_meta');

/**
 * Custom excerpt length
 */
function easysite_builder_excerpt_length($length) {
    return 30;
}
add_filter('excerpt_length', 'easysite_builder_excerpt_length');

/**
 * Custom excerpt more string
 */
function easysite_builder_excerpt_more($more) {
    return '...';
}
add_filter('excerpt_more', 'easysite_builder_excerpt_more');

/**
 * Add body classes
 */
function easysite_builder_body_classes($classes) {
    if (isset($_GET['esb_builder']) && current_user_can('edit_pages')) {
        $classes[] = 'esb-builder-active';
    }

    if (class_exists('WooCommerce') && is_woocommerce()) {
        $classes[] = 'woocommerce-page';
    }

    return $classes;
}
add_filter('body_class', 'easysite_builder_body_classes');
