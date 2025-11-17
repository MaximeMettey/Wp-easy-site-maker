<?php
/**
 * Template Helper Functions
 *
 * @package EasySite_Builder
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Render blocks for frontend
 */
function esb_render_blocks($blocks_data) {
    if (is_string($blocks_data)) {
        $blocks = json_decode($blocks_data, true);
    } else {
        $blocks = $blocks_data;
    }

    if (empty($blocks)) {
        return;
    }

    $block_renderer = ESB_Blocks::get_instance();

    foreach ($blocks as $block) {
        echo $block_renderer->render_block($block, false);
    }
}

/**
 * Render builder interface
 */
function esb_render_builder_interface() {
    $post_id = get_the_ID();
    $blocks_data = get_post_meta($post_id, '_esb_blocks_data', true);
    $blocks = $blocks_data ? json_decode($blocks_data, true) : array();
    $block_renderer = ESB_Blocks::get_instance();
    ?>
    <div class="esb-builder-interface">
        <!-- Builder Toolbar -->
        <div class="esb-builder-toolbar">
            <div class="esb-toolbar-left">
                <button class="esb-btn esb-add-block-btn" id="esb-add-block">
                    <span class="dashicons dashicons-plus-alt"></span>
                    <?php _e('Add Block', 'easysite-builder'); ?>
                </button>
                <button class="esb-btn esb-apply-preset-btn" id="esb-apply-preset">
                    <span class="dashicons dashicons-admin-appearance"></span>
                    <?php _e('Apply Preset', 'easysite-builder'); ?>
                </button>
            </div>
            <div class="esb-toolbar-right">
                <button class="esb-btn esb-save-btn" id="esb-save-changes">
                    <span class="dashicons dashicons-saved"></span>
                    <?php _e('Save Changes', 'easysite-builder'); ?>
                </button>
                <a href="<?php echo get_permalink(); ?>" class="esb-btn esb-preview-btn">
                    <span class="dashicons dashicons-visibility"></span>
                    <?php _e('Preview', 'easysite-builder'); ?>
                </a>
                <a href="<?php echo get_edit_post_link(); ?>" class="esb-btn esb-exit-btn">
                    <span class="dashicons dashicons-no-alt"></span>
                    <?php _e('Exit Builder', 'easysite-builder'); ?>
                </a>
            </div>
        </div>

        <!-- Builder Canvas -->
        <div class="esb-builder-canvas" id="esb-canvas">
            <div class="esb-blocks-container" id="esb-blocks-container">
                <?php
                if (!empty($blocks)) {
                    foreach ($blocks as $block) {
                        echo '<div class="esb-block-wrapper" data-block-id="' . esc_attr($block['id']) . '">';
                        echo '<div class="esb-block-controls">';
                        echo '<button class="esb-block-control esb-edit-block" title="' . __('Edit', 'easysite-builder') . '"><span class="dashicons dashicons-edit"></span></button>';
                        echo '<button class="esb-block-control esb-duplicate-block" title="' . __('Duplicate', 'easysite-builder') . '"><span class="dashicons dashicons-admin-page"></span></button>';
                        echo '<button class="esb-block-control esb-delete-block" title="' . __('Delete', 'easysite-builder') . '"><span class="dashicons dashicons-trash"></span></button>';
                        echo '<button class="esb-block-control esb-move-block" title="' . __('Move', 'easysite-builder') . '"><span class="dashicons dashicons-move"></span></button>';
                        echo '</div>';
                        echo $block_renderer->render_block($block, true);
                        echo '</div>';
                    }
                } else {
                    echo '<div class="esb-empty-state">';
                    echo '<p>' . __('No blocks yet. Click "Add Block" or "Apply Preset" to get started!', 'easysite-builder') . '</p>';
                    echo '</div>';
                }
                ?>
            </div>
        </div>

        <!-- Block Selector Modal -->
        <div class="esb-modal" id="esb-block-selector-modal" style="display: none;">
            <div class="esb-modal-content">
                <div class="esb-modal-header">
                    <h2><?php _e('Select a Block Type', 'easysite-builder'); ?></h2>
                    <button class="esb-modal-close">&times;</button>
                </div>
                <div class="esb-modal-body">
                    <div class="esb-block-types-grid">
                        <?php
                        $block_types = $block_renderer->get_block_types();
                        foreach ($block_types as $key => $type) :
                        ?>
                            <div class="esb-block-type" data-block-type="<?php echo esc_attr($key); ?>">
                                <span class="dashicons <?php echo esc_attr($type['icon']); ?>"></span>
                                <span><?php echo esc_html($type['label']); ?></span>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Preset Selector Modal -->
        <div class="esb-modal" id="esb-preset-selector-modal" style="display: none;">
            <div class="esb-modal-content">
                <div class="esb-modal-header">
                    <h2><?php _e('Choose a Preset Template', 'easysite-builder'); ?></h2>
                    <button class="esb-modal-close">&times;</button>
                </div>
                <div class="esb-modal-body">
                    <div class="esb-presets-grid">
                        <?php
                        $presets_manager = ESB_Presets::get_instance();
                        $presets = $presets_manager->get_available_presets();
                        foreach ($presets as $key => $preset) :
                        ?>
                            <div class="esb-preset-option" data-preset="<?php echo esc_attr($key); ?>">
                                <h3><?php echo esc_html($preset['name']); ?></h3>
                                <p><?php echo esc_html($preset['description']); ?></p>
                                <button class="esb-btn esb-btn-primary esb-apply-preset-option"><?php _e('Apply', 'easysite-builder'); ?></button>
                            </div>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <?php
}

/**
 * Get block icon
 */
function esb_get_block_icon($type) {
    $icons = array(
        'hero'         => 'dashicons-format-image',
        'features'     => 'dashicons-star-filled',
        'gallery'      => 'dashicons-format-gallery',
        'testimonials' => 'dashicons-testimonial',
        'contact'      => 'dashicons-email',
        'text'         => 'dashicons-text',
        'pricing'      => 'dashicons-money-alt',
    );

    return isset($icons[$type]) ? $icons[$type] : 'dashicons-layout';
}
