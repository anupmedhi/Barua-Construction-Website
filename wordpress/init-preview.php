<?php
// Run only via CLI inside the local compose service, never as a web endpoint.
if ( PHP_SAPI !== 'cli' || getenv('WORDPRESS_DB_PASSWORD') !== 'local-preview-only' ) {
    exit(1);
}
define('WP_INSTALLING', true);
$_SERVER['HTTP_HOST'] = '127.0.0.1:8084';
$_SERVER['REQUEST_URI'] = '/';
require '/var/www/html/wp-load.php';
require_once ABSPATH . 'wp-admin/includes/upgrade.php';
if ( ! is_blog_installed() ) {
    $password = wp_generate_password(24);
    wp_install('Barua Construction', 'preview', 'preview@example.invalid', false, '', $password);
    file_put_contents('/tmp/barua-preview-login', "preview\n" . $password . "\n");
    chmod('/tmp/barua-preview-login', 0600);
}
update_option('siteurl', 'http://127.0.0.1:8084');
update_option('home', 'http://127.0.0.1:8084');
switch_theme('barua-construction');
foreach ( array('about'=>'About Us', 'home'=>'Home', 'blog'=>'Blog', 'projects'=>'Projects', 'contact'=>'Contact') as $slug=>$title ) {
    $page = get_page_by_path($slug);
    $id = $page ? $page->ID : wp_insert_post(array('post_type'=>'page', 'post_status'=>'publish', 'post_name'=>$slug, 'post_title'=>$title), true);
    if ( is_wp_error($id) ) {
        fwrite(STDERR, $id->get_error_message());
        exit(1);
    }
    $pages[$slug] = $id;
}
update_option('show_on_front', 'page');
if (!get_page_by_path('projects/shri-bishnu')) {
    $id = wp_insert_post(array('post_type'=>'page', 'post_status'=>'publish', 'post_parent'=>$pages['projects'], 'post_name'=>'shri-bishnu', 'post_title'=>'Shri Bishnu'), true);
    if (is_wp_error($id)) { fwrite(STDERR, $id->get_error_message()); exit(1); }
}
update_option('page_on_front', $pages['home']);
update_option('page_for_posts', $pages['blog']);
$wp_rewrite->set_permalink_structure('/blog/%postname%/');
$wp_rewrite->flush_rules(false);
echo "Barua preview ready.\n";
