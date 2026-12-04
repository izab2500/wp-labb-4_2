
<?php
/**
 * Theme functions.
 *
 * @package Laboration_4_2
 */

if (!defined('ABSPATH')) {
    exit;
}

/**
 * Set up theme features and navigation menus.
 */
function laboration_4_2_setup() {

    // Let WordPress manage the document title.
    add_theme_support('title-tag');

    // Enable featured images for posts and pages.
    add_theme_support('post-thumbnails');

    // Enable HTML5 markup.
    add_theme_support(
        'html5',
        array(
            'search-form',
            'comment-form',
            'comment-list',
            'gallery',
            'caption',
            'style',
            'script',
        )
    );

    // Register the main navigation menu.
    register_nav_menus(
        array(
            'primary' => __('Huvudmeny', 'laboration-4-2'),
        )
    );
}
add_action('after_setup_theme', 'laboration_4_2_setup');


/**
 * Load theme styles and scripts.
 */
function laboration_4_2_enqueue_assets() {

    // Theme stylesheet.
    wp_enqueue_style(
        'laboration-4-2-style',
        get_stylesheet_uri(),
        array(),
        '1.0.0'
    );

    // Main website stylesheet.
    wp_enqueue_style(
        'laboration-4-2-main-style',
        get_template_directory_uri() . '/assets/css/style.css',
        array('laboration-4-2-style'),
        '1.0.0'
    );

    // Main JavaScript file.
    wp_enqueue_script(
        'laboration-4-2-main',
        get_template_directory_uri() . '/assets/js/main.js',
        array(),
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'laboration_4_2_enqueue_assets');


/**
 * Register widget areas.
 */
function laboration_4_2_widgets_init() {

    register_sidebar(
        array(
            'name'          => __('Sidfot', 'laboration-4-2'),
            'id'            => 'footer-widgets',
            'description'   => __('Widgetområde i webbplatsens sidfot.', 'laboration-4-2'),
            'before_widget' => '<section id="%1$s" class="widget %2$s">',
            'after_widget'  => '</section>',
            'before_title'  => '<h2 class="widget-title">',
            'after_title'   => '</h2>',
        )
    );
}
add_action('widgets_init', 'laboration_4_2_widgets_init');
