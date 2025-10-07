<?php
/**
 * Plugin Name: Download File Plugin
 * Plugin URI:  https://example.com
 * Description: A very simple WordPress plugin example.
 * Version:     1.0
 * Author:      Made Rismawan
 * Author URI:  https://maderismawan.tech
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}
function download_file_shortcode($atts) {
    $atts = shortcode_atts(['file' => ''], $atts);
    if (empty($atts['file'])) return '<p>No file specified.</p>';

    $file_url = esc_url($atts['file']);
    $file_name = basename($file_url);

    // Add container style to center the content
    $output  = '<div style="display:flex;justify-content:center;align-items:center;height:100%;">';
    $output .= '<a href="' . $file_url . '" download class="btn-download">⬇️ ' . esc_html($file_name) . '</a>';
    $output .= '</div>';

    return $output;
}
add_shortcode('download_file', 'download_file_shortcode');
