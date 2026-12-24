<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
    <meta charset="<?php bloginfo('charset'); ?>">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<header class="site-header">
    <div class="container header-inner">
        <a href="<?php echo esc_url(home_url('/')); ?>" class="brand">
            <span class="brand-dot"></span>
            <span>FlashNews</span>
        </a>

        <nav class="main-nav">
            <?php
            if (has_nav_menu('primary')) {
                wp_nav_menu(array(
                    'theme_location' => 'primary',
                    'container'      => false,
                ));
            } else {
                echo '<ul><li><a href="' . esc_url(home_url('/')) . '">News</a></li><li><a href="' . esc_url(home_url('/')) . '">Latest</a></li></ul>';
            }
            ?>
        </nav>

        <?php get_search_form(); ?>
    </div>
</header>
