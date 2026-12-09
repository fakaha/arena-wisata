<?php
function load_asset() {
    wp_enqueue_style('fc-style', get_stylesheet_uri());
    wp_enqueue_style('fc-main', get_template_directory_uri() . '/assets/css/main.css');
    wp_enqueue_script('fc-script', get_template_directory_uri() . '/assets/js/main.js', [], '1.0', true);
}
add_action('wp_enqueue_scripts', 'load_asset');