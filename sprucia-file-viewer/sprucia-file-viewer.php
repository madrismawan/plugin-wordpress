<?php
/**
 * Plugin Name: My Simple Plugin
 * Plugin URI:  https://example.com
 * Description: A very simple WordPress plugin example.
 * Version:     1.0
 * Author:      Your Name
 * Author URI:  https://example.com
 */

// Exit if accessed directly
if (!defined('ABSPATH')) {
    exit;
}

// Enqueue CSS and JS for the modal popup
add_action('wp_enqueue_scripts', function () {
    wp_register_style('doc-viewer-style', plugins_url('style.css', __FILE__));
    wp_enqueue_style('doc-viewer-style');

    wp_register_script('doc-viewer-script', plugins_url('script.js', __FILE__), array(), false, true);
    wp_enqueue_script('doc-viewer-script');
});

// Shortcode: [file_viewer file="https://example.com/file.pdf"]
function msp_file_viewer_shortcode($atts) {
    $atts = shortcode_atts(
        array(
            'file' => '', // default empty
        ),
        $atts
    );

    if (empty($atts['file'])) {
        return "<p>No file provided.</p>";
    }

    // sanitize and prepare
    $file_url  = esc_url($atts['file']);
    $file_name = esc_html( basename( $atts['file'] ) );

    // unique ID so multiple shortcodes can exist on same page
    $uid = uniqid('msp_file_');

    // simple file SVG icon
    $svg = '<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" width="18" height="18" aria-hidden="true" focusable="false">
        <rect x="3" y="3" width="14" height="18" rx="2" ry="2" fill="none" stroke="currentColor" stroke-width="1.5"/>
        <path d="M17 3v5h5" fill="none" stroke="currentColor" stroke-width="1.5" />
        <line x1="6" y1="9" x2="12" y2="9" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
        <line x1="6" y1="13" x2="15" y2="13" stroke="currentColor" stroke-width="1.2" stroke-linecap="round"/>
    </svg>';

    // output (file link + modal)
    $html  = '<div class="msp-file-item" style="display:flex;align-items:center;gap:8px;margin:6px 0;">';
    $html .= '<span class="msp-file-icon" style="display:inline-flex;align-items:center;justify-content:center;color:#333;">' . $svg . '</span>';
    $html .= '<a href="javascript:void(0);" class="msp-file-link" onclick="document.getElementById(\''.$uid.'\').style.display=\'flex\'">' . $file_name . '</a>';
    $html .= '</div>';

    $html .= '
    <div id="'.$uid.'" class="msp-modal" 
        style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;
               background:rgba(0,0,0,0.9);z-index:9999;display:flex;align-items:center;justify-content:center;">
        <span onclick="document.getElementById(\''.$uid.'\').style.display=\'none\'"
              style="position:absolute;top:20px;right:30px;font-size:40px;font-weight:bold;color:#fff;cursor:pointer;z-index:1000;">&times;</span>
        <iframe src="'.$file_url.'" 
                style="width:80vw;height:80vh;max-width:95vw;max-height:95vh;border:none;border-radius:6px;background:#fff;box-shadow:0 2px 16px rgba(0,0,0,0.2);"></iframe>
    </div>';

    return $html;
}
add_shortcode('rismawan', 'msp_file_viewer_shortcode');
