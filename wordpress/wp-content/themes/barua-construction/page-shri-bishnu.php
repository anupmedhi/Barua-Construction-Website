<?php
$project = require get_theme_file_path('content/shri-bishnu.php');
$brochure = get_theme_file_uri('assets/shri-bishnu-brochure-summary.pdf');
$whatsapp = 'https://wa.me/message/474FUGBX7ZDFC1';
get_header();
?>
<main id="content" class="wrap bishnu">
  <section class="hero"><picture><source media="(max-width:767px)" srcset="<?php echo esc_url(barua_image('home-hero-mobile.jpg')); ?>"><img src="<?php echo esc_url(barua_image('hero-road-view.jpg')); ?>" fetchpriority="high" alt="Shri Bishnu premium residential development"></picture>
    <div class="hero-copy"><small>Premium residential apartments</small><h1>Shri Bishnu</h1><p>Where life flourishes, surrounded by nature, comfort, and a place to truly call home.</p>
    <a class="button" href="<?php echo esc_url($whatsapp); ?>">Chat on WhatsApp</a>
    <a class="button light" href="<?php echo esc_url($brochure); ?>" download>Download brochure</a></div>
  </section>
  <section id="overview"><small>Project overview</small><h2>A new expression of modern living.</h2>
    <p>Shri Bishnu Barua Housing Complex is a premium residential apartment complex located at <?php echo esc_html($project['overviewFacts'][0]['value']); ?>.</p>
    <p>Ideally situated next to Sanskriti The Gurukul School and just off NH 715, the project offers easy access to ISBT, Balaji Temple, Royal Global University, Unity Mall, and essential healthcare.</p>
    <div class="categories"><?php foreach ($project['overviewFacts'] as $fact) : ?><div class="tile"><small><?php echo esc_html($fact['label']); ?></small><strong><?php echo esc_html($fact['value']); ?></strong></div><?php endforeach; ?></div>
  </section>
  <section><small>Gallery</small><h2>Designed to be experienced.</h2><p>Architectural 3D rendered views</p>
    <div class="grid gallery"><?php foreach ($project['galleryImages'] as $image) : ?>
      <figure><img loading="lazy" src="<?php echo esc_url(barua_image($image['src'])); ?>" alt="<?php echo esc_attr($image['alt']); ?>"><figcaption><?php echo esc_html($image['title']); ?></figcaption></figure>
    <?php endforeach; ?></div>
  </section>
  <section><small>Nearby facilities</small><h2>Everyday essentials within quick reach.</h2><div class="grid"><?php foreach ($project['amenities'] as $item) : ?><div class="tile"><?php echo esc_html($item['label']); ?></div><?php endforeach; ?></div></section>
  <section id="floor-plans"><small>Floor plans</small><h2>Well-planned from the inside out.</h2><p>Select a plan to view the full-size drawing.</p>
    <div class="about-pair plans"><?php foreach ($project['floorPlanImages'] as $plan) : $url = barua_image($plan['src']); ?>
      <a class="card" href="<?php echo esc_url($url); ?>"><img loading="lazy" src="<?php echo esc_url($url); ?>" alt=""><div><?php echo esc_html($plan['title']); ?></div></a>
    <?php endforeach; ?></div>
  </section>
  <section id="location"><small>Location</small><h2>Connected to what matters.</h2>
    <div class="about-pair"><img class="location-map" loading="lazy" src="<?php echo esc_url(barua_image('location-map.jpg')); ?>" alt="Shri Bishnu location map">
    <div class="tile"><strong><?php echo esc_html($project['overviewFacts'][0]['value']); ?></strong><p>Next to Sanskriti The Gurukul School and just off NH 715.</p>
    <small>Approximate drive time</small><dl><?php foreach ($project['nearbyPlaces'] as [$place,$time]) : ?><div class="fact-row"><dt><?php echo esc_html($place); ?></dt><dd><?php echo esc_html($time); ?></dd></div><?php endforeach; ?></dl></div></div>
  </section>
  <section><small>Unit areas</small><h2>Apartment area references.</h2><p>Saleable and carpet areas from the brochure. Confirm final availability with the sales team.</p>
    <div class="grid"><?php foreach ($project['unitAreas'] as $unit) : ?><article class="tile"><small><?php echo esc_html($unit['group']); ?></small><h3><?php echo esc_html($unit['unit']); ?></h3><p>Saleable: <?php echo esc_html($unit['saleable']); ?><br>Carpet: <?php echo esc_html($unit['carpet']); ?></p></article><?php endforeach; ?></div>
  </section>
  <section class="about-pair"><div><small>Specifications</small><h2>Quality you can see and feel.</h2><ul><?php foreach ($project['specifications'] as $spec) : ?><li><?php echo esc_html($spec); ?></li><?php endforeach; ?></ul><p>Reconfirm specifications with the project team before booking.</p></div>
    <div class="tile payment"><small>Payment schedule &amp; brochure</small><h2>Plan your next step with clarity.</h2><dl><?php foreach ($project['paymentSchedule'] as [$stage,$percent]) : ?><div class="fact-row"><dt><?php echo esc_html($stage); ?></dt><dd><?php echo esc_html($percent); ?></dd></div><?php endforeach; ?></dl>
    <p>Confirm the complete payment schedule with the team.</p><a class="button light" href="<?php echo esc_url($brochure); ?>" download>Download brochure</a></div>
  </section>
  <section><small>Project status</small><h2>Follow the journey.</h2><div class="grid"><?php foreach (['Brochure released','Enquiries open','Construction updates pending'] as $phase) : ?><strong class="tile"><?php echo esc_html($phase); ?></strong><?php endforeach; ?></div></section>
  <section id="enquire" class="promise"><small>Register your interest</small><h2>Be among the first to know.</h2><p>Ask the project team about pricing, availability or a site visit.</p><a class="button" href="<?php echo esc_url($whatsapp); ?>">Enquire on WhatsApp</a></section>
  <section><small>Frequently asked</small><h2>Helpful answers, clearly stated.</h2>
    <?php foreach ($project['faqs'] as $faq) : ?><details><summary><?php echo esc_html($faq['question']); ?></summary><p><?php echo esc_html($faq['answer']); ?></p></details><?php endforeach; ?>
    <p><a href="<?php echo esc_url(barua_page('projects')); ?>">All projects &rarr;</a></p>
  </section>
</main>
<?php get_footer(); ?>
