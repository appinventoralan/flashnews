<?php
$slider_query = new WP_Query(array(
    'posts_per_page'      => 4,
    'ignore_sticky_posts' => true,
));
if ($slider_query->have_posts()) :
?>
<section class="hero-slider" id="heroSlider" aria-label="Featured News">
    <div class="slider-track">
        <?php
        $slide_index = 0;
        while ($slider_query->have_posts()) : $slider_query->the_post();
            $cats = get_the_category();
            $cat_name = $cats ? $cats[0]->name : 'Featured';
        ?>
            <div class="slide-item <?php echo ($slide_index === 0) ? 'active' : ''; ?>">
                <?php if (has_post_thumbnail()) : ?>
                    <?php the_post_thumbnail('full', array('class' => 'slide-bg')); ?>
                <?php else : ?>
                    <div class="slide-fallback"></div>
                <?php endif; ?>
                <div class="slide-overlay">
                    <span class="slide-badge"><?php echo esc_html($cat_name); ?></span>
                    <h2 class="slide-title"><?php the_title(); ?></h2>
                    <div class="slide-meta"><?php echo get_the_date(); ?> &middot; <?php the_author(); ?></div>
                    <a href="<?php the_permalink(); ?>" class="slide-cta">Read story &rsaquo;</a>
                </div>
            </div>
        <?php
            $slide_index++;
        endwhile;
        wp_reset_postdata();
        ?>
    </div>

    <button class="slider-btn slider-prev" id="sliderPrev" aria-label="Previous slide">&#8249;</button>
    <button class="slider-btn slider-next" id="sliderNext" aria-label="Next slide">&#8250;</button>

    <div class="slider-dots" id="sliderDots">
        <?php for ($d = 0; $d < $slide_index; $d++) : ?>
            <button class="slider-dot <?php echo ($d === 0) ? 'active' : ''; ?>" data-slide="<?php echo $d; ?>" aria-label="Go to slide <?php echo $d + 1; ?>"></button>
        <?php endfor; ?>
    </div>
</section>
<?php endif; ?>
