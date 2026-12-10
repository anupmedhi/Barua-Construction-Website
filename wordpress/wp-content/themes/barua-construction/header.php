<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#content">Skip to content</a>
<header class="bar"><div class="wrap bar-inner">
<a href="<?php echo esc_url( home_url('/') ); ?>"><img width="128" src="<?php echo esc_url( barua_image('barua-logo.jpg') ); ?>" alt="Barua Construction home"></a>
<nav aria-label="Main navigation"><?php foreach (array('About'=>'about','Projects'=>'projects','Blog'=>'blog','Contact'=>'contact') as $name=>$slug) : ?>
<a href="<?php echo esc_url( barua_page($slug) ); ?>"><?php echo esc_html($name); ?></a>
<?php endforeach; ?></nav></div></header>
