<?php get_header(); ?>
<main id="content" class="wrap">
<section class="hero"><picture><source media="(max-width: 767px)" srcset="<?php echo esc_url(barua_image('home-hero-mobile.jpg')); ?>"><img src="<?php echo esc_url(barua_image('hero-road-view.jpg')); ?>" fetchpriority="high" alt="Shri Bishnu residential development"></picture>
<div class="hero-copy"><small>Trusted homes in Guwahati</small><h1>Find a home made for the way you live.</h1><p>Thoughtfully planned residences, reliable construction, and a team that stays with you from enquiry to handover.</p><a class="button light" href="#projects">Explore projects</a></div></section>
<div class="discovery"><?php foreach (array(
array('Location','Guwahati, Assam','projects'),array('Project status','Ongoing and upcoming','projects'),array('Looking for','A home or investment','contact')
) as list($label,$value,$path)) : ?><a href="<?php echo esc_url(barua_page($path)); ?>"><small><?php echo esc_html($label); ?></small><?php echo esc_html($value); ?></a><?php endforeach; ?></div>
<section class="categories" aria-label="Discover Barua Construction"><?php foreach (array(
array('Residences','Premium homes','Designed for everyday comfort','projects'),array('In the pipeline','Upcoming projects','New developments taking shape','projects'),array('Completed','Ready homes','Projects delivered with care','projects'),array('Our experience','20+ years','Building trust since 2004','about')
) as list($label,$title,$detail,$path)) : ?><a class="tile" href="<?php echo esc_url(barua_page($path)); ?>"><small><?php echo esc_html($label); ?></small><strong><?php echo esc_html($title); ?></strong><?php echo esc_html($detail); ?></a><?php endforeach; ?></section>
<section id="projects"><small>Explore our portfolio</small><h2>Homes and spaces worth discovering.</h2>
<p>Browse current, upcoming, and completed developments across Guwahati. <a href="<?php echo esc_url(barua_page('projects')); ?>">Show all</a></p>
<div class="grid"><?php foreach (require get_theme_file_path('content/projects.php') as $project) {
    if (!empty($project['featured'])) {
        get_template_part('template-parts/project-card', null, $project);
    }
} ?></div></section>
<section class="promise"><small>The Barua promise</small><h2>A better home-buying experience starts with trust.</h2><p>Clear information, dependable construction, and thoughtful design at every stage.</p><a href="<?php echo esc_url(barua_page('about')); ?>">Meet Barua Construction &rarr;</a>
<p><strong>Since 2004</strong> &middot; Five completed developments</p>
<h3>Why Barua Construction</h3>
<div class="grid"><?php foreach(array('Transparent from day one'=>'Straightforward conversations and verified project information.','Designed around real life'=>'Practical layouts, generous light, and spaces that feel good to live in.','Here for the long term'=>'A local team with a reputation built over years, not campaigns.') as $title=>$detail) : ?><div class="tile"><strong><?php echo esc_html($title); ?></strong><?php echo esc_html($detail); ?></div><?php endforeach; ?></div></section>
<section><small>Built on measurable trust</small><h2>Experience you can count on.</h2><p>Every number reflects years of consistent work, thoughtful planning, and relationships that continue long after handover.</p>
<dl class="grid"><?php foreach(array(array('Years in real estate','20+','A Guwahati-based legacy since 2004'),array('Completed projects','5','A consistent record of delivery'),array('Homes delivered','109','Across five residential developments')) as list($label,$value,$detail)) : ?><div><dt><?php echo esc_html($label); ?></dt><dd><?php echo esc_html($value); ?></dd><dd class="stat-detail"><?php echo esc_html($detail); ?></dd></div><?php endforeach; ?></dl></section>
<section><small>Ready when you are</small><h2>Tell us what kind of space you are looking for.</h2><a class="button" href="https://wa.me/message/474FUGBX7ZDFC1">Chat on WhatsApp</a></section></main>
<?php get_footer(); ?>
