<?php
add_action( 'after_setup_theme', function () {
    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
} );
add_action( 'wp_enqueue_scripts', function () {
    wp_enqueue_style( 'barua', get_stylesheet_uri(), array(), wp_get_theme()->get( 'Version' ) );
} );
function barua_image( $filename ) {
    return get_theme_file_uri( 'assets/' . $filename );
}
// Until the corresponding templates are ported, keep preview links useful.
function barua_page( $path ) {
    $page = get_page_by_path( $path );
    if ( $page && 'publish' === $page->post_status ) {
        return get_permalink( $page );
    }
    return 'https://baruaconstructions.in/' . trim( $path, '/' ) . '/';
}
