<?php
// Enqueue styles
function demo_theme_enqueue_styles() {
    wp_enqueue_style('style', get_stylesheet_uri());
}
add_action('wp_enqueue_scripts', 'demo_theme_enqueue_styles');
?>
