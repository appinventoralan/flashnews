
<?php

function flashnews_theme_setup() {
    register_nav_menus(array(
        'primary' => __('FlashNews Main Menu', 'flashnews'),
    ));
}
add_action('after_setup_theme', 'flashnews_theme_setup');


function flashnews_enqueue_assets() {
    wp_enqueue_style(
        'flashnews-fonts',
        'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap',
        array(),
        null
    );

    wp_enqueue_style('flashnews-style', get_stylesheet_uri(), array(), '2.1');

    wp_enqueue_script(
        'flashnews-script',
        get_template_directory_uri() . '/script.js',
        array(),
        '2.1',
        true
    );

    $recent_posts = wp_get_recent_posts(array(
        'numberposts' => 3,
        'post_status' => 'publish'
    ));

    $formatted_posts = array();

    foreach ($recent_posts as $p) {
        $formatted_posts[] = array(
            'title' => $p['post_title'],
            'url'   => get_permalink($p['ID']),
        );
    }

    wp_localize_script('flashnews-script', 'flashNewsData', array(
        'searchUrl'   => home_url('/?s='),
        'siteName'    => get_bloginfo('name'),
        'recentPosts' => $formatted_posts,
    ));
}
add_action('wp_enqueue_scripts', 'flashnews_enqueue_assets');
