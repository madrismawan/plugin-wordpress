<?php
/**
 * Plugin Name: My File Viewer
 * Description: Upload a file from admin and display it on the website with a shortcode [file_viewer].
 * Version: 1.0
 * Author: Your Name
 */

if (!defined('ABSPATH')) exit;

// 🔹 Add Admin Menu
add_action('admin_menu', function () {
    add_menu_page(
        'File Viewer',          // Page title
        'File Viewer',          // Menu title
        'manage_options',       // Capability
        'my-file-viewer',       // Menu slug
        'my_file_viewer_page',  // Callback
        'dashicons-media-document' // Icon
    );
});

// 🔹 Admin Page
function my_file_viewer_page() {
    // Handle file upload
    if (isset($_POST['submit']) && !empty($_FILES['my_file']['name'])) {
        $uploaded = wp_handle_upload($_FILES['my_file'], ['test_form' => false]);
        if (!isset($uploaded['error'])) {
            update_option('my_file_viewer_url', $uploaded['url']);
            echo '<div class="updated"><p>File uploaded successfully!</p></div>';
        } else {
            echo '<div class="error"><p>Error: ' . $uploaded['error'] . '</p></div>';
        }
    }

    $file_url = get_option('my_file_viewer_url', '');
    ?>
    <div class="wrap">
        <h1>Upload & View File</h1>
        <form method="post" enctype="multipart/form-data">
            <input type="file" name="my_file" required>
            <button type="submit" name="submit" class="button button-primary">Upload</button>
        </form>
        <?php if ($file_url): ?>
            <h2>Current File:</h2>
            <a href="<?php echo esc_url($file_url); ?>" target="_blank">View File</a>
        <?php endif; ?>
    </div>
    <?php
}

// 🔹 Shortcode to display file
add_shortcode('file_viewer', function () {
    $file_url = get_option('my_file_viewer_url', '');
    if ($file_url) {
        $ext = pathinfo($file_url, PATHINFO_EXTENSION);

        // If PDF, embed viewer
        if ($ext === 'pdf') {
            return '<embed src="' . esc_url($file_url) . '" type="application/pdf" width="100%" height="600px" />';
        }

        // If image
        if (in_array($ext, ['jpg','jpeg','png','gif','webp'])) {
            return '<img src="' . esc_url($file_url) . '" style="max-width:100%; height:auto;" />';
        }

        // Otherwise, just link
        return '<a href="' . esc_url($file_url) . '" target="_blank">Download File</a>';
    }
    return '<p>No file uploaded yet.</p>';
});
