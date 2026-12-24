<?php get_header(); ?>

<?php
if (is_home() || is_front_page()) {
    get_template_part('slider');
}
?>

<main class="container layout-grid">
    <section class="content-area">
        <?php if (is_singular()) : ?>
            <?php while (have_posts()) : the_post(); ?>
                <article class="single-article">
                    <div class="post-meta">
                        <?php the_category(', '); ?> &middot; <?php echo get_the_date(); ?>
                    </div>
                    <h1><?php the_title(); ?></h1>
                    <?php if (has_post_thumbnail()) : ?>
                        <div class="post-thumb" style="border-radius:16px; margin-bottom:28px; height:380px;">
                            <?php the_post_thumbnail('large'); ?>
                        </div>
                    <?php endif; ?>
                    <div class="post-body">
                        <?php the_content(); ?>
                    </div>
                </article>
            <?php endwhile; ?>
        <?php else : ?>
            <h2 class="section-title reveal">
                <?php
                if (is_search()) {
                    echo 'Results for &ldquo;' . esc_html(get_search_query()) . '&rdquo;';
                } elseif (is_category()) {
                    single_cat_title();
                } else {
                    echo 'Latest News';
                }
                ?>
            </h2>

            <?php if (have_posts()) : ?>
                <div class="posts-grid">
                    <?php while (have_posts()) : the_post(); ?>
                        <article class="post-card reveal">
                            <a href="<?php the_permalink(); ?>" class="post-thumb">
                                <?php if (has_post_thumbnail()) : ?>
                                    <?php the_post_thumbnail('medium_large'); ?>
                                <?php endif; ?>
                            </a>
                            <div class="post-content">
                                <div class="post-meta">
                                    <?php
                                    $cats = get_the_category();
                                    echo $cats ? esc_html($cats[0]->name) : 'News';
                                    ?>
                                </div>
                                <h3 class="post-title">
                                    <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
                                </h3>
                                <p class="post-excerpt"><?php echo wp_trim_words(get_the_excerpt(), 18); ?></p>
                                <div class="post-footer">
                                    <span><?php echo get_the_date(); ?></span>
                                    <a href="<?php the_permalink(); ?>" class="read-more-link">Learn more &rsaquo;</a>
                                </div>
                            </div>
                        </article>
                    <?php endwhile; ?>
                </div>

                <div class="pagination reveal">
                    <?php echo paginate_links(); ?>
                </div>
            <?php else : ?>
                <div class="single-article">
                    <p>No articles matched your search. Try another keyword or ask the FlashNews Assistant in the bottom-right corner.</p>
                </div>
            <?php endif; ?>
        <?php endif; ?>
    </section>

    <?php get_sidebar('recent-posts'); ?>
</main>

<?php get_footer(); ?>
