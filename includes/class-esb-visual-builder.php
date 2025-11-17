<?php
/**
 * Visual Builder Core Class
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class ESB_Visual_Builder {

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
        add_action('wp_ajax_esb_save_blocks', array($this, 'save_blocks'));
        add_action('wp_ajax_esb_get_blocks', array($this, 'get_blocks'));
        add_action('wp_ajax_esb_add_block', array($this, 'add_block'));
        add_action('wp_ajax_esb_delete_block', array($this, 'delete_block'));
        add_action('wp_ajax_esb_update_block', array($this, 'update_block'));
        add_action('wp_ajax_esb_duplicate_block', array($this, 'duplicate_block'));
        add_action('wp_ajax_esb_reorder_blocks', array($this, 'reorder_blocks'));
        add_filter('body_class', array($this, 'add_builder_body_class'));
    }

    /**
     * Save blocks via AJAX
     */
    public function save_blocks() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $blocks_data = sanitize_text_field($_POST['blocks_data']);

        update_post_meta($post_id, '_esb_blocks_data', $blocks_data);

        wp_send_json_success(array('message' => __('Blocks saved successfully', 'easysite-builder')));
    }

    /**
     * Get blocks via AJAX
     */
    public function get_blocks() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);

        wp_send_json_success(array('blocks' => $blocks_data ? json_decode($blocks_data, true) : array()));
    }

    /**
     * Add block via AJAX
     */
    public function add_block() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $block_type = sanitize_text_field($_POST['block_type']);
        $position = isset($_POST['position']) ? intval($_POST['position']) : -1;

        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
        $blocks = $blocks_data ? json_decode($blocks_data, true) : array();

        $new_block = $this->create_default_block($block_type);

        if ($position === -1 || $position >= count($blocks)) {
            $blocks[] = $new_block;
        } else {
            array_splice($blocks, $position, 0, array($new_block));
        }

        update_post_meta($post_id, '_esb_blocks_data', json_encode($blocks));

        wp_send_json_success(array('block' => $new_block));
    }

    /**
     * Delete block via AJAX
     */
    public function delete_block() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $block_id = sanitize_text_field($_POST['block_id']);

        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
        $blocks = $blocks_data ? json_decode($blocks_data, true) : array();

        $blocks = array_filter($blocks, function($block) use ($block_id) {
            return $block['id'] !== $block_id;
        });

        update_post_meta($post_id, '_esb_blocks_data', json_encode(array_values($blocks)));

        wp_send_json_success(array('message' => __('Block deleted', 'easysite-builder')));
    }

    /**
     * Update block via AJAX
     */
    public function update_block() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $block_id = sanitize_text_field($_POST['block_id']);
        $block_data = json_decode(stripslashes($_POST['block_data']), true);

        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
        $blocks = $blocks_data ? json_decode($blocks_data, true) : array();

        foreach ($blocks as &$block) {
            if ($block['id'] === $block_id) {
                $block = array_merge($block, $block_data);
                break;
            }
        }

        update_post_meta($post_id, '_esb_blocks_data', json_encode($blocks));

        wp_send_json_success(array('message' => __('Block updated', 'easysite-builder')));
    }

    /**
     * Duplicate block via AJAX
     */
    public function duplicate_block() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $block_id = sanitize_text_field($_POST['block_id']);

        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
        $blocks = $blocks_data ? json_decode($blocks_data, true) : array();

        foreach ($blocks as $index => $block) {
            if ($block['id'] === $block_id) {
                $new_block = $block;
                $new_block['id'] = 'block_' . uniqid();
                array_splice($blocks, $index + 1, 0, array($new_block));
                break;
            }
        }

        update_post_meta($post_id, '_esb_blocks_data', json_encode($blocks));

        wp_send_json_success(array('block' => $new_block));
    }

    /**
     * Reorder blocks via AJAX
     */
    public function reorder_blocks() {
        check_ajax_referer('esb_builder_nonce', 'nonce');

        if (!current_user_can('edit_pages')) {
            wp_send_json_error(array('message' => __('Unauthorized', 'easysite-builder')));
        }

        $post_id = intval($_POST['post_id']);
        $order = json_decode(stripslashes($_POST['order']), true);

        $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
        $blocks = $blocks_data ? json_decode($blocks_data, true) : array();

        $reordered_blocks = array();
        foreach ($order as $block_id) {
            foreach ($blocks as $block) {
                if ($block['id'] === $block_id) {
                    $reordered_blocks[] = $block;
                    break;
                }
            }
        }

        update_post_meta($post_id, '_esb_blocks_data', json_encode($reordered_blocks));

        wp_send_json_success(array('message' => __('Blocks reordered', 'easysite-builder')));
    }

    /**
     * Create default block structure
     */
    private function create_default_block($type) {
        $block = array(
            'id'       => 'block_' . uniqid(),
            'type'     => $type,
            'settings' => array(),
        );

        // Set default content based on block type
        switch ($type) {
            case 'hero':
                $block['settings'] = array(
                    'title'       => 'Welcome to Our Business',
                    'subtitle'    => 'Professional services you can trust',
                    'buttonText'  => 'Get Started',
                    'buttonLink'  => '#',
                    'bgImage'     => '',
                    'bgColor'     => '#3b82f6',
                    'textColor'   => '#ffffff',
                    'height'      => '600px',
                    'alignment'   => 'center',
                );
                break;

            case 'features':
                $block['settings'] = array(
                    'title'    => 'Our Services',
                    'subtitle' => 'What we offer',
                    'columns'  => 3,
                    'items'    => array(
                        array('icon' => 'dashicons-star-filled', 'title' => 'Quality Service', 'text' => 'Top-notch professional service'),
                        array('icon' => 'dashicons-clock', 'title' => '24/7 Support', 'text' => 'Always here when you need us'),
                        array('icon' => 'dashicons-thumbs-up', 'title' => 'Satisfaction Guaranteed', 'text' => '100% customer satisfaction'),
                    ),
                );
                break;

            case 'gallery':
                $block['settings'] = array(
                    'title'   => 'Our Work',
                    'columns' => 3,
                    'images'  => array(),
                );
                break;

            case 'testimonials':
                $block['settings'] = array(
                    'title'        => 'What Our Clients Say',
                    'testimonials' => array(
                        array('text' => 'Excellent service!', 'author' => 'John Doe', 'rating' => 5),
                        array('text' => 'Highly recommended!', 'author' => 'Jane Smith', 'rating' => 5),
                    ),
                );
                break;

            case 'contact':
                $block['settings'] = array(
                    'title'   => 'Get In Touch',
                    'email'   => get_option('admin_email'),
                    'phone'   => '',
                    'address' => '',
                    'showMap' => false,
                );
                break;

            case 'text':
                $block['settings'] = array(
                    'content' => '<h2>Heading</h2><p>Your content here...</p>',
                );
                break;

            case 'pricing':
                $block['settings'] = array(
                    'title' => 'Our Pricing',
                    'plans' => array(
                        array('name' => 'Basic', 'price' => '$99', 'features' => array('Feature 1', 'Feature 2'), 'buttonText' => 'Choose Plan'),
                        array('name' => 'Pro', 'price' => '$199', 'features' => array('All Basic', 'Feature 3', 'Feature 4'), 'buttonText' => 'Choose Plan'),
                    ),
                );
                break;

            default:
                $block['settings'] = array('content' => '');
                break;
        }

        return $block;
    }

    /**
     * Add builder body class
     */
    public function add_builder_body_class($classes) {
        if (isset($_GET['esb_builder']) && current_user_can('edit_pages')) {
            $classes[] = 'esb-builder-mode';
        }
        return $classes;
    }
}
