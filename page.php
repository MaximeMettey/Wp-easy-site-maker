<?php
/**
 * The template for displaying all pages
 *
 * @package EasySite_Builder
 */

get_header();
?>

<?php
while (have_posts()) :
    the_post();

    // Check if this page uses the visual builder
    $blocks_data = get_post_meta(get_the_ID(), '_esb_blocks_data', true);

    if (!empty($blocks_data) && isset($_GET['esb_builder']) && current_user_can('edit_pages')) {
        // Builder mode - show editable interface
        esb_render_builder_interface();
    } elseif (!empty($blocks_data)) {
        // Front-end view - render blocks
        esb_render_blocks($blocks_data);
    } else {
        // Default WordPress content
        ?>
        <div class="container">
            <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
                <header class="entry-header">
                    <?php the_title('<h1 class="entry-title">', '</h1>'); ?>
                </header>

                <div class="entry-content">
                    <?php
                    the_content();

                    wp_link_pages(array(
                        'before' => '<div class="page-links">' . esc_html__('Pages:', 'easysite-builder'),
                        'after'  => '</div>',
                    ));
                    ?>
                </div>
            </article>
        </div>
        <?php
    }

    // If comments are open or we have at least one comment, load up the comment template.
    if (comments_open() || get_comments_number()) :
        comments_template();
    endif;

endwhile;
?>

<?php
get_footer();
