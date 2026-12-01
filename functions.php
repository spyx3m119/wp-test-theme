<?php
/**
 * Theme functions
 */

function wp-test-theme_setup() {
    add_theme_support('title-tag');
    add_theme_support('post-thumbnails');
    add_theme_support('html5', ['search-form', 'comment-form', 'comment-list', 'gallery', 'caption']);
}
add_action('after_setup_theme', 'wp-test-theme_setup');

function wp-test-theme_scripts() {
    wp_enqueue_style('wp-test-theme-style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'wp-test-theme_scripts');
