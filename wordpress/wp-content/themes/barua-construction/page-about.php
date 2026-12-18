<?php
$about = require get_theme_file_path( 'content/about.php' );
get_header();
?>
<main id="content" class="wrap about">
  <section class="promise">
    <small>About Barua Constructions</small>
    <h1>Local roots. A legacy of trust.</h1>
    <p>For more than two decades, we have built residential developments around quality, transparency, and lasting customer confidence.</p>
  </section>
  <section>
    <small>Our story</small>
    <h2>Building in Guwahati since 2004.</h2>
    <p>Barua Constructions was founded in 2004 by Nripendra Baruah. From its Guwahati roots, the company has grown through a steady record of residential development and a close understanding of the local market.</p>
    <p>Five completed projects and 109 delivered homes reflect a practical approach: plan responsibly, maintain dependable standards, and build relationships grounded in transparency. Today, two generations of leadership carry that commitment forward.</p>
    <dl class="grid"><?php foreach ( array('Founded in Guwahati'=>'2004', 'Completed projects'=>'5', 'Homes delivered'=>'109') as $label=>$value ) : ?>
      <div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd></div>
    <?php endforeach; ?></dl>
  </section>
  <section class="about-pair" aria-label="Vision and mission">
    <div class="tile"><h2>Our vision</h2><p>To be counted among Assam’s most trusted real estate companies by protecting quality, acting with integrity, and creating lasting confidence for every customer.</p></div>
    <div class="tile"><h2>Our mission</h2><p>To grow thoughtfully through new developments while preserving the transparent relationships, dependable execution, and quality standards that define our work.</p></div>
  </section>
  <section>
    <small>Leadership</small><h2>Two generations. One shared commitment.</h2>
    <p>A combination of long-standing real estate experience and a modern, customer-focused outlook.</p>
    <div class="about-pair"><?php foreach ($about['founders'] as $person) : ?>
      <article class="tile"><img class="portrait" loading="lazy" src="<?php echo esc_url(barua_image($person['image'])); ?>" alt="<?php echo esc_attr($person['name']); ?>">
        <small><?php echo esc_html($person['role']); ?></small><h3><?php echo esc_html($person['name']); ?></h3><p><?php echo esc_html($person['bio']); ?></p></article>
    <?php endforeach; ?></div>
  </section>
  <section><small>What guides us</small><h2>Trust made visible in the work.</h2>
    <div class="about-pair"><?php foreach ($about['values'] as $value) : ?>
      <article class="tile"><h3><?php echo esc_html($value['title']); ?></h3><p><?php echo esc_html($value['text']); ?></p></article>
    <?php endforeach; ?></div>
  </section>
  <section class="promise"><small>Our track record</small><h2>Five developments, built one commitment at a time.</h2>
    <ol class="timeline"><?php foreach ($about['milestones'] as $item) : ?>
      <li><small><?php echo esc_html($item['year']); ?></small><h3><?php echo esc_html($item['title']); ?></h3><p><?php echo esc_html($item['text']); ?></p></li>
    <?php endforeach; ?></ol>
  </section>
  <section><h2>Quality earns attention. Integrity earns trust.</h2><p>That principle has guided Barua Constructions since 2004 and continues to shape every customer relationship.</p>
    <a class="button" href="<?php echo esc_url(barua_page('contact')); ?>">Talk to our team</a>
  </section>
</main>
<?php get_footer(); ?>
