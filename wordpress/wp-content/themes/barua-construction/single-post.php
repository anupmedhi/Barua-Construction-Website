<?php get_header(); ?>
<main id="content" class="wrap journal">
  <?php while (have_posts()) : the_post(); ?>
    <article class="article-body">
      <a href="<?php echo esc_url(barua_page('blog')); ?>">&larr; All articles</a>
      <p><small>The Barua Journal / <?php echo esc_html(implode(', ', wp_list_pluck(get_the_category(), 'name'))); ?></small></p>
      <h1><?php the_title(); ?></h1>
      <?php if (has_excerpt() && ! post_password_required()) : ?><p class="article-deck"><?php echo esc_html(get_the_excerpt()); ?></p><?php endif; ?>
      <p><time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time></p>
      <?php if (has_post_thumbnail()) { the_post_thumbnail('large'); } ?>
      <?php the_content(); wp_link_pages(); ?>
      <footer class="article-end"><strong>More from Barua Construction</strong><a href="<?php echo esc_url(barua_page('blog')); ?>">Browse the journal &rarr;</a></footer>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
