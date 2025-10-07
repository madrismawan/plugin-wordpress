<?php
/**
 * Plugin Name: React Hello JSX
 * Description: Simple WordPress plugin with React + JSX
 * Version: 1.0
 * Author: You
 */

if ( ! defined( 'ABSPATH' ) ) exit;

function rv_enqueue_scripts() {
    wp_enqueue_script(
        'react-viewer-script',
        plugin_dir_url(__FILE__) . 'dist/bundle.js',
        'tailwindcdn',
        'https://cdn.tailwindcss.com',
        ['wp-element'],
        '1.0.0',
        true
    );
}
add_action('wp_enqueue_scripts', 'rv_enqueue_scripts');

function rv_shortcode($atts) {
    $atts = shortcode_atts(array(
        'file' => '',
    ), $atts);

    // Pass attribute to React via data-attribute
    $html = '<div id="react-viewer-root" data-file="' . esc_attr($atts['file']) . '"></div>';
    return $html;
}

add_shortcode('react_viewer', 'rv_shortcode');
