<?php get_header(); ?>
<main id="content" class="wrap">
  <section>
    <small>Error 404</small>
    <h1>Page not found</h1>
    <p>This address may have changed. You can return home or browse our projects.</p>
    <a class="button" href="<?php echo esc_url(home_url('/')); ?>">Return home</a>
    <a href="<?php echo esc_url(barua_page('projects')); ?>">Browse projects</a>
  </section>
</main>
<?php get_footer(); ?>
