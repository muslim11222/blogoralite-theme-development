<?php
// Theme setup
function blogoralite_setup() {
    // Post thumbnails / Featured image
    add_theme_support( 'post-thumbnails' );

    add_theme_support( 'title-tag' );  
    add_theme_support( "responsive-embeds" );
    // Add default posts and comments RSS feed links to head
    add_theme_support( 'automatic-feed-links' );
    add_theme_support('wp-block-styles');
    add_editor_style('editor-style.css');

    add_theme_support( "custom-logo");
    add_theme_support( "custom-header");
    add_theme_support( "custom-background");
    add_theme_support( "align-wide" );
      add_theme_support( 'html5', array(
        'search-form',
        'comment-form',
        'comment-list',
        'gallery',
        'caption',
        'style',
        'script',
    ) );


    // Menu support
    register_nav_menus( array(
        'primary_menu' => __( 'Primary Menu', 'blogoralite' ),
    ) );

    // Search form support automatic (get_search_form)
}
add_action( 'after_setup_theme', 'blogoralite_setup' );


//enqueue_styles
function blogoralite_enqueue_styles() {
    // Main stylesheet
    wp_enqueue_style(
        'blogoralite-style',
        get_template_directory_uri() . '/assets/style.css',
        array(),
        wp_get_theme()->get('Version')
    );



    wp_enqueue_style(
        'blogoralite-style-page',
        get_template_directory_uri() . '/assets/page-style.css',
        array(),
        wp_get_theme()->get('Version')
    );
}
add_action( 'wp_enqueue_scripts', 'blogoralite_enqueue_styles' );



function blogoralite_enqueue_comment_reply() {
    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}
add_action( 'wp_enqueue_scripts', 'blogoralite_enqueue_comment_reply' );


