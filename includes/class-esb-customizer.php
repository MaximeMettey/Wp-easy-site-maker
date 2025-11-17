<?php
/**
 * Theme Customizer Class
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

class ESB_Customizer {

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
        add_action('customize_register', array($this, 'register_customizer'));
        add_action('wp_head', array($this, 'customizer_css'));
    }

    /**
     * Register customizer settings
     */
    public function register_customizer($wp_customize) {
        // Color Settings
        $wp_customize->add_section('esb_colors', array(
            'title'    => __('Theme Colors', 'easysite-builder'),
            'priority' => 30,
        ));

        // Primary Color
        $wp_customize->add_setting('esb_primary_color', array(
            'default'           => '#3b82f6',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'esb_primary_color', array(
            'label'    => __('Primary Color', 'easysite-builder'),
            'section'  => 'esb_colors',
            'settings' => 'esb_primary_color',
        )));

        // Secondary Color
        $wp_customize->add_setting('esb_secondary_color', array(
            'default'           => '#8b5cf6',
            'sanitize_callback' => 'sanitize_hex_color',
            'transport'         => 'postMessage',
        ));

        $wp_customize->add_control(new WP_Customize_Color_Control($wp_customize, 'esb_secondary_color', array(
            'label'    => __('Secondary Color', 'easysite-builder'),
            'section'  => 'esb_colors',
            'settings' => 'esb_secondary_color',
        )));

        // Typography Settings
        $wp_customize->add_section('esb_typography', array(
            'title'    => __('Typography', 'easysite-builder'),
            'priority' => 35,
        ));

        // Body Font
        $wp_customize->add_setting('esb_body_font', array(
            'default'           => 'system',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control('esb_body_font', array(
            'label'    => __('Body Font', 'easysite-builder'),
            'section'  => 'esb_typography',
            'type'     => 'select',
            'choices'  => array(
                'system'  => 'System Font',
                'roboto'  => 'Roboto',
                'opensans'=> 'Open Sans',
                'lato'    => 'Lato',
                'montserrat' => 'Montserrat',
            ),
        ));

        // Heading Font
        $wp_customize->add_setting('esb_heading_font', array(
            'default'           => 'system',
            'sanitize_callback' => 'sanitize_text_field',
        ));

        $wp_customize->add_control('esb_heading_font', array(
            'label'    => __('Heading Font', 'easysite-builder'),
            'section'  => 'esb_typography',
            'type'     => 'select',
            'choices'  => array(
                'system'  => 'System Font',
                'roboto'  => 'Roboto',
                'opensans'=> 'Open Sans',
                'lato'    => 'Lato',
                'montserrat' => 'Montserrat',
                'playfair' => 'Playfair Display',
            ),
        ));

        // Layout Settings
        $wp_customize->add_section('esb_layout', array(
            'title'    => __('Layout Options', 'easysite-builder'),
            'priority' => 40,
        ));

        // Container Width
        $wp_customize->add_setting('esb_container_width', array(
            'default'           => '1200',
            'sanitize_callback' => 'absint',
        ));

        $wp_customize->add_control('esb_container_width', array(
            'label'       => __('Container Width (px)', 'easysite-builder'),
            'section'     => 'esb_layout',
            'type'        => 'number',
            'input_attrs' => array(
                'min'  => 960,
                'max'  => 1920,
                'step' => 10,
            ),
        ));
    }

    /**
     * Output customizer CSS
     */
    public function customizer_css() {
        $primary_color = get_theme_mod('esb_primary_color', '#3b82f6');
        $secondary_color = get_theme_mod('esb_secondary_color', '#8b5cf6');
        $container_width = get_theme_mod('esb_container_width', '1200');
        $body_font = get_theme_mod('esb_body_font', 'system');
        $heading_font = get_theme_mod('esb_heading_font', 'system');

        // Font URLs
        $fonts = array();
        if ($body_font !== 'system' && !in_array($body_font, $fonts)) {
            $fonts[] = $body_font;
        }
        if ($heading_font !== 'system' && !in_array($heading_font, $fonts)) {
            $fonts[] = $heading_font;
        }

        if (!empty($fonts)) {
            $font_url = 'https://fonts.googleapis.com/css2?family=' . implode('&family=', array_map(function($font) {
                return ucfirst($font) . ':wght@400;500;600;700';
            }, $fonts));
            echo '<link rel="stylesheet" href="' . esc_url($font_url) . '">';
        }

        $font_family_map = array(
            'roboto'     => 'Roboto, sans-serif',
            'opensans'   => '"Open Sans", sans-serif',
            'lato'       => 'Lato, sans-serif',
            'montserrat' => 'Montserrat, sans-serif',
            'playfair'   => '"Playfair Display", serif',
        );

        ?>
        <style type="text/css">
            :root {
                --primary-color: <?php echo esc_attr($primary_color); ?>;
                --secondary-color: <?php echo esc_attr($secondary_color); ?>;
                <?php if ($body_font !== 'system' && isset($font_family_map[$body_font])) : ?>
                --font-body: <?php echo esc_attr($font_family_map[$body_font]); ?>;
                <?php endif; ?>
                <?php if ($heading_font !== 'system' && isset($font_family_map[$heading_font])) : ?>
                --font-heading: <?php echo esc_attr($font_family_map[$heading_font]); ?>;
                <?php endif; ?>
            }

            .container {
                max-width: <?php echo esc_attr($container_width); ?>px;
            }

            .btn-primary {
                background-color: <?php echo esc_attr($primary_color); ?>;
            }

            .btn-primary:hover {
                background-color: <?php echo esc_attr($secondary_color); ?>;
            }

            .btn-secondary {
                background-color: <?php echo esc_attr($secondary_color); ?>;
            }

            a {
                color: <?php echo esc_attr($primary_color); ?>;
            }

            a:hover {
                color: <?php echo esc_attr($secondary_color); ?>;
            }
        </style>
        <?php
    }
}
