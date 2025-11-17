<?php
/**
 * Template part for displaying posts
 *
 * @package EasySite_Builder
 */
?>

<article id="post-<?php the_ID(); ?>" <?php post_class(); ?> style="background: white; padding: 2rem; margin-bottom: 2rem; border-radius: 0.5rem; box-shadow: 0 1px 3px rgba(0,0,0,0.1);">
    <header class="entry-header">
        <?php
        if (is_singular()) :
            the_title('<h1 class="entry-title">', '</h1>');
        else :
            the_title('<h2 class="entry-title"><a href="' . esc_url(get_permalink()) . '" rel="bookmark">', '</a></h2>');
        endif;

        if ('post' === get_post_type()) :
            ?>
            <div class="entry-meta" style="color: #6b7280; font-size: 0.875rem; margin-bottom: 1rem;">
                <span class="posted-on">
                    <span class="dashicons dashicons-calendar" style="font-size: 14px;"></span>
                    <?php echo get_the_date(); ?>
                </span>
                <span class="byline" style="margin-left: 1rem;">
                    <span class="dashicons dashicons-admin-users" style="font-size: 14px;"></span>
                    <?php echo get_the_author(); ?>
                </span>
            </div>
            <?php
        endif;
        ?>
    </header>

    <?php if (has_post_thumbnail()) : ?>
        <div class="post-thumbnail" style="margin-bottom: 1.5rem;">
            <?php the_post_thumbnail('large', array('style' => 'border-radius: 0.5rem;')); ?>
        </div>
    <?php endif; ?>

    <div class="entry-content" style="line-height: 1.7;">
        <?php
        if (is_singular()) :
            the_content();

            wp_link_pages(array(
                'before' => '<div class="page-links">' . esc_html__('Pages:', 'easysite-builder'),
                'after'  => '</div>',
            ));
        else :
            the_excerpt();
            ?>
            <p>
                <a href="<?php the_permalink(); ?>" class="btn btn-primary">
                    <?php _e('Read More', 'easysite-builder'); ?> &rarr;
                </a>
            </p>
            <?php
        endif;
        ?>
    </div>

    <?php if (is_singular() && get_post_type() === 'post') : ?>
        <footer class="entry-footer" style="margin-top: 2rem; padding-top: 1.5rem; border-top: 1px solid #e5e7eb;">
            <?php
            $categories = get_the_category();
            if ($categories) :
                echo '<div style="margin-bottom: 0.5rem;"><strong>' . __('Categories:', 'easysite-builder') . '</strong> ';
                foreach ($categories as $category) {
                    echo '<a href="' . esc_url(get_category_link($category->term_id)) . '" style="margin-right: 0.5rem;">' . esc_html($category->name) . '</a>';
                }
                echo '</div>';
            endif;

            $tags = get_the_tags();
            if ($tags) :
                echo '<div><strong>' . __('Tags:', 'easysite-builder') . '</strong> ';
                foreach ($tags as $tag) {
                    echo '<a href="' . esc_url(get_tag_link($tag->term_id)) . '" style="margin-right: 0.5rem;">' . esc_html($tag->name) . '</a>';
                }
                echo '</div>';
            endif;
            ?>
        </footer>
    <?php endif; ?>
</article>
