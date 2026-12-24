<aside class="sidebar reveal">
    <div class="widget-card">
        <div class="tabs-header">
            <button class="tab-btn active" data-tab="recent">Recent</button>
            <button class="tab-btn" data-tab="popular">Popular</button>
        </div>

        <div class="tab-panel active" id="tab-recent">
            <?php
            $recent = new WP_Query(array('posts_per_page' => 5, 'ignore_sticky_posts' => true));
            $i = 1;
            if ($recent->have_posts()) :
                while ($recent->have_posts()) : $recent->the_post(); ?>
                    <div class="recent-item">
                        <span class="recent-num"><?php echo $i++; ?></span>
                        <div class="recent-info">
                            <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                            <span><?php echo get_the_date(); ?></span>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            else : ?>
                <p style="font-size:0.88rem; color:var(--subtle);">No recent posts yet.</p>
            <?php endif; ?>
        </div>

        <div class="tab-panel" id="tab-popular">
            <?php
            $popular = new WP_Query(array('posts_per_page' => 5, 'orderby' => 'comment_count', 'ignore_sticky_posts' => true));
            $j = 1;
            if ($popular->have_posts()) :
                while ($popular->have_posts()) : $popular->the_post(); ?>
                    <div class="recent-item">
                        <span class="recent-num"><?php echo $j++; ?></span>
                        <div class="recent-info">
                            <h4><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h4>
                            <span><?php comments_number('0 comments', '1 comment', '% comments'); ?></span>
                        </div>
                    </div>
                <?php endwhile;
                wp_reset_postdata();
            else : ?>
                <p style="font-size:0.88rem; color:var(--subtle);">No popular posts yet.</p>
            <?php endif; ?>
        </div>
    </div>
</aside>
