<?php
/**
 * Plugin Name: Secure PDF Popup
 * Description: Menampilkan PDF preview (halaman 1–3 jelas, sisanya blur dengan tombol “Subscribe”).
 * Version: 1.2
 * Author: Rismawan Developer
 */

if (!defined('ABSPATH')) exit;

// Load assets
add_action('wp_enqueue_scripts', function() {
    wp_enqueue_style('secure-pdf-popup-style', plugins_url('popup.css', __FILE__));
    wp_enqueue_script('pdfjs', 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/3.11.174/pdf.min.js', [], null, true);
    wp_enqueue_script('secure-pdf-popup-script', plugins_url('popup.js', __FILE__), [], false, true);
});

// Shortcode
add_shortcode('secure_pdf', function($atts) {
    $atts = shortcode_atts([
        'file' => '',
        'link' => '',
    ], $atts);

    if (empty($atts['file'])) return '<p>No file provided.</p>';

    $file_url = esc_url($atts['file']);
    $file_name = esc_html(basename($file_url));
    $redirect = esc_url($atts['link']);
    $uid = uniqid('pdf_');

    ob_start(); ?>
    <a href="javascript:void(0);" class="pdf-link" 
       data-file="<?php echo $file_url; ?>" 
       data-uid="<?php echo $uid; ?>" 
       data-redirect="<?php echo $redirect; ?>">
        <?php echo $file_name; ?>
    </a>

    <div id="<?php echo $uid; ?>" class="pdf-backdrop">
        <div class="pdf-popup">
            <span class="pdf-close">&times;</span>
            <div class="pdf-container"></div>
            <div class="pdf-locked">
                <div class="pdf-locked-content">
                    <h3>Subscribe to view the full document</h3>
                    <?php if ($redirect): ?>
                        <a href="<?php echo $redirect; ?>" class="pdf-action">Go to Page</a>
                    <?php else: ?>
                        <button class="pdf-action">Learn More</button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
    <?php
    return ob_get_clean();
});
