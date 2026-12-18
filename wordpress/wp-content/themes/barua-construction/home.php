<?php get_header(); ?>
<main id="content" class="wrap journal">
  <header class="journal-mast">
    <small>Barua Construction / Blog</small>
    <h1>The Barua Journal</h1>
    <p>Homes, neighbourhoods and the details worth noticing. Field notes and home-buying guides from Guwahati.</p>
  </header>
  <section aria-label="Published articles">
    <?php if (have_posts()) : ?>
      <div class="journal-grid">
      <?php while (have_posts()) : the_post(); ?>
        <?php global $wp_query; $lead = ! is_paged() && 0 === $wp_query->current_post; ?>
        <article class="journal-card<?php echo $lead ? ' lead-story' : ''; ?>">
          <?php if (has_post_thumbnail()) { the_post_thumbnail($lead ? 'large' : 'medium_large'); } ?>
          <div class="story-copy">
            <small><?php echo $lead ? 'Cover story' : 'From the journal'; ?> / <?php echo esc_html(implode(', ', wp_list_pluck(get_the_category(), 'name'))); ?></small>
            <time datetime="<?php echo esc_attr(get_the_date('c')); ?>"><?php echo esc_html(get_the_date()); ?></time>
            <h2><?php echo esc_html(get_the_title() ?: 'Untitled article'); ?></h2>
            <?php the_excerpt(); ?>
            <a href="<?php the_permalink(); ?>" aria-label="<?php echo esc_attr('Read: ' . get_the_title()); ?>">Read the story &rarr;</a>
          </div>
        </article>
      <?php endwhile; ?>
      </div>
      <?php the_posts_pagination(); ?>
    <?php else : ?>
      <h2>Our first article is on its way.</h2>
      <p>In the meantime, <a href="<?php echo esc_url(barua_page('projects')); ?>">explore our projects</a>.</p>
    <?php endif; ?>
  </section>
</main>
<?php get_footer(); ?>
