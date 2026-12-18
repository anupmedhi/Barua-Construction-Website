<!doctype html>
<html <?php language_attributes(); ?>>
<head><meta charset="<?php bloginfo( 'charset' ); ?>"><meta name="viewport" content="width=device-width, initial-scale=1"><?php wp_head(); ?></head>
<body <?php body_class(); ?>><?php wp_body_open(); ?>
<a class="skip" href="#content">Skip to content</a>
<header class="bar"><div class="wrap bar-inner">
<a href="<?php echo esc_url( home_url('/') ); ?>"><img width="128" src="<?php echo esc_url( barua_image('barua-logo.jpg') ); ?>" alt="Barua Construction home"></a>
<?php $links = array('About'=>'about','Projects'=>'projects','Blog'=>'blog','Contact'=>'contact'); ?>
<nav class="desktop-nav" aria-label="Main navigation"><?php foreach ($links as $name=>$slug) : ?>
<a href="<?php echo esc_url( barua_page($slug) ); ?>"><?php echo esc_html($name); ?></a>
<?php endforeach; ?></nav>
<button class="mobile-toggle" type="button" popovertarget="mobile-navigation" aria-label="Navigation menu">
<svg aria-hidden="true" width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 6h16M4 12h16M4 18h16"/></svg>
</button>
<div id="mobile-navigation" popover>
<div class="menu-heading"><a href="<?php echo esc_url(home_url('/')); ?>"><img width="140" src="<?php echo esc_url(barua_image('barua-logo.jpg')); ?>" alt="Barua Construction home"></a><button class="mobile-toggle" type="button" popovertarget="mobile-navigation" popovertargetaction="hide" aria-label="Close navigation">&times;</button></div>
<div class="menu-body"><small>Explore</small>
<nav aria-label="Mobile navigation">
<?php
$items = array(
    'Home'=>array('', 'Start here', 'M3 10l9-7 9 7v11h-7v-7h-4v7H3z'),
    'About'=>array('about', 'Our story and values', 'M12 12a4 4 0 1 0 0-8 4 4 0 0 0 0 8z M4 21a8 8 0 0 1 16 0'),
    'Projects'=>array('projects', 'Browse all developments', 'M3 6h6l2 3h10v11H3z'),
    'Shri Bishnu'=>array('projects/shri-bishnu', 'Explore our flagship project', 'M4 21h16 M6 21V3h12v18 M9 7h6 M9 11h6 M9 15h6'),
    'Blog'=>array('blog', 'Read our latest stories', 'M4 3h16v18H4z M7 7h10 M7 11h10 M7 15h6'),
    'Contact'=>array('contact', 'Talk to our team', 'M3 5h18v14H3z M3 6l9 7 9-7'),
);
foreach ($items as $name=>list($slug,$detail,$icon)) :
    $active = $slug === '' ? is_front_page() : ($slug === 'blog' ? is_home() : is_page(basename($slug)));
?>
<a href="<?php echo esc_url($slug ? barua_page($slug) : home_url('/')); ?>"<?php if ($active) echo ' aria-current="page"'; ?>>
<span class="menu-icon"><svg aria-hidden="true" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linejoin="round"><path d="<?php echo esc_attr($icon); ?>"/></svg></span>
<span><?php echo esc_html($name); ?><span class="menu-detail"><?php echo esc_html($detail); ?></span></span><span aria-hidden="true">&nearr;</span></a>
<?php endforeach; ?></nav>
<?php $office = require __DIR__ . '/content/office.php'; ?>
<div class="menu-contact"><small>Looking for a home?</small><p>Let's find the right project for you.</p><div><a href="tel:<?php echo esc_attr($office['tel']); ?>">Call us</a><a href="<?php echo esc_url(barua_page('contact')); ?>">Enquire &nearr;</a></div></div>
<span class="menu-hours"><?php echo esc_html($office['hours']); ?></span></div></div></div></header>
