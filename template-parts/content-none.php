<?php
/**
 * Template part for displaying a message when no content is found
 *
 * @package EasySite_Builder
 */
?>

<section class="no-results not-found" style="background: white; padding: 3rem; text-align: center; border-radius: 0.5rem;">
    <header class="page-header">
        <h1 class="page-title"><?php esc_html_e('Nothing Found', 'easysite-builder'); ?></h1>
    </header>

    <div class="page-content">
        <?php if (is_search()) : ?>
            <p><?php esc_html_e('Sorry, but nothing matched your search terms. Please try again with different keywords.', 'easysite-builder'); ?></p>
            <?php get_search_form(); ?>
        else : ?>
            <p><?php esc_html_e('It seems we can\'t find what you\'re looking for. Perhaps searching can help.', 'easysite-builder'); ?></p>
            <?php get_search_form(); ?>
        <?php endif; ?>
    </div>
</section>
