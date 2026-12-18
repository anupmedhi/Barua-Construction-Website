<?php
$projects = require get_theme_file_path('content/projects.php');
$filters = array('all'=>'All','ongoing'=>'Ongoing','completed'=>'Completed','upcoming'=>'Upcoming');
$status = isset($_GET['project_status']) && is_string($_GET['project_status'])
    ? sanitize_key(wp_unslash($_GET['project_status'])) : 'all';
$status = isset($filters[$status]) ? $status : 'all';
$visible = $status === 'all' ? $projects : wp_list_filter($projects, array('status'=>$filters[$status]));
get_header();
?>
<main id="content" class="wrap">
    <section class="promise"><small>Our portfolio</small>
        <h1>Thoughtful spaces. Enduring addresses.</h1>
        <p>Explore our ongoing and completed residential developments across Guwahati.</p>
    </section>
    <section id="portfolio"><h2>Our projects</h2>
        <nav class="portfolio-filters" aria-label="Filter projects by status">
            <?php foreach ($filters as $key=>$label) :
                $url = $key === 'all' ? get_permalink() : add_query_arg('project_status', $key, get_permalink());
            ?><a href="<?php echo esc_url($url . '#portfolio'); ?>" <?php if ($key === $status) { echo 'aria-current="true"'; } ?>><?php echo esc_html($label); ?></a>
            <?php endforeach; ?>
        </nav>
        <?php if ($visible) : ?>
            <div class="grid"><?php foreach ($visible as $project) { get_template_part('template-parts/project-card', null, $project); } ?></div>
        <?php else : ?>
            <p>No <?php echo esc_html($status); ?> projects are listed at the moment. <a href="<?php the_permalink(); ?>#portfolio">View all projects</a>.</p>
        <?php endif; ?>
    </section>
</main>
<?php get_footer(); ?>
