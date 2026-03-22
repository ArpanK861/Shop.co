<?php
function toposel_setup()
{
    // Connects style.css
    wp_enqueue_style('toposel-style', get_stylesheet_uri());

    //Featured Images for Products
    add_theme_support('post-thumbnails');
}
add_action('wp_enqueue_scripts', 'toposel_setup');

// Backup of fields in a folder
add_filter('acf/settings/save_json', 'my_acf_json_save_point');
function my_acf_json_save_point( $path ) {
    $path = get_stylesheet_directory() . '/acf-json';
    return $path;
}