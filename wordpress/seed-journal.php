<?php
// Optional fixture for the local Docker preview. Never include in a theme release.
if (PHP_SAPI !== 'cli' || getenv('WORDPRESS_DB_PASSWORD') !== 'local-preview-only') {
    exit(1);
}
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/taxonomy.php';
require_once ABSPATH . 'wp-admin/includes/media.php';
require_once ABSPATH . 'wp-admin/includes/file.php';
require_once ABSPATH . 'wp-admin/includes/image.php';
$slug = 'what-to-notice-on-a-home-visit';
if (get_page_by_path($slug, OBJECT, 'post')) {
    exit("Sample already exists; no changes made.\n");
}
$body = <<<'HTML'
<!-- wp:paragraph -->
<p><em>Sample article for the Barua Journal preview.</em></p>
<!-- /wp:paragraph -->
<!-- wp:paragraph -->
<p>On a first visit, it is easy to remember the balcony view and forget whether there was room for your dining table. Before you leave home, write down three things your current space makes difficult. Use those as your starting point when you walk through the next one.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Follow an ordinary morning</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Start at the front door with an imaginary bag of groceries. Where would you put it down? Walk to the kitchen, then towards the bedrooms. Picture someone opening a cupboard while another person passes. A floor plan gives you dimensions; walking the route tells you how those dimensions feel.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Give the room a quiet minute</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Stand where you would put your favourite chair. Notice which windows bring in daylight and what you can hear with them open and closed. Ask how the light changes in the afternoon. If a quiet workspace matters to you, a second visit at a different time can tell you more than another photograph.</p>
<!-- /wp:paragraph -->
<!-- wp:heading -->
<h2 class="wp-block-heading">Take one useful note home</h2>
<!-- /wp:heading -->
<!-- wp:paragraph -->
<p>Before visiting another home, jot down one thing that worked, one compromise and one unanswered question. A note like “measure the wall beside the kitchen for our table” is easier to act on than “the dining area felt small”. Bring that short list to your next conversation with the project team.</p>
<!-- /wp:paragraph -->
HTML;
$id = wp_insert_post(array(
    'post_title' => 'What to notice on a home visit',
    'post_name' => $slug, 'post_type' => 'post', 'post_status' => 'draft',
    'post_excerpt' => 'Look past the first impression. Three simple ways to tell whether a home fits the way you actually live.',
    'post_content' => $body, 'post_category' => array(wp_create_category('Home-buying guides')),
), true);
if (is_wp_error($id)) { fwrite(STDERR, $id->get_error_message()); exit(1); }
$tmp = wp_tempnam('shri-bishnu.jpg');
if (!copy(get_theme_file_path('assets/hero-road-view.jpg'), $tmp)) { exit(1); }
$image = media_handle_sideload(array('name'=>'shri-bishnu.jpg','tmp_name'=>$tmp), $id);
if (is_wp_error($image)) { fwrite(STDERR, $image->get_error_message()); exit(1); }
update_post_meta($image, '_wp_attachment_image_alt', 'Road-facing view of Shri Bishnu in Guwahati');
set_post_thumbnail($id, $image);
wp_publish_post($id);
echo get_permalink($id) . "\n";
