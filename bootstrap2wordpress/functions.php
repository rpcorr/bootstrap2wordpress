<?php

/*
Enqueue scripts and styles.
*/

function b2w_assets() {
    // Enqueue CSS files
    wp_enqueue_style( 'google-font', '//fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap', array(), '1.0', 'all');

    wp_enqueue_style( 'bootstrap', get_template_directory_uri() . '/assets/css/bootstrap.min.css', array(), 'v5.3.2', 'all' );

    wp_enqueue_style( 'flaticon', get_template_directory_uri() . '/assets/fonts/flaticon.css', array(), null, 'all' );

    // Main CSS file
    wp_enqueue_style( 'bootstrap2wordpress', get_stylesheet_uri(), array('bootstrap'), 'v1.0', 'all' );

    // Enqueue JS files
    // Don't enqueue jQuery files it'll be loaded from WordPress when required.
    
    wp_enqueue_script('bootstrap', get_theme_file_uri('/assets/js/bootstrap.min.js'), array(), 'v5.3.2', true);

    wp_enqueue_script('bootstrap2wordpress-js', get_theme_file_uri('/assets/js/main-script.js'), array('jquery', 'jquery-ui-core', 'jquery-ui-selectmenu'), '1.0', true);

    if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
        wp_enqueue_script( 'comment-reply' );
    }
}

add_action( 'wp_enqueue_scripts', 'b2w_assets' );

