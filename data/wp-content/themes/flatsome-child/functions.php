<?php
/**
 * Flatsome Child Theme functions and definitions
 *
 * @package Flatsome_Child
 */

// Enqueue parent and child theme stylesheets.
add_action( 'wp_enqueue_scripts', function () {
    // Parent theme stylesheet.
    wp_enqueue_style( 'flatsome-style', get_template_directory_uri() . '/style.css', array(), wp_get_theme( 'flatsome' )->get( 'Version' ) );

    // Child theme stylesheet.
    wp_enqueue_style( 'flatsome-child-style', get_stylesheet_directory_uri() . '/style.css', array( 'flatsome-style' ), wp_get_theme()->get( 'Version' ) );
});
