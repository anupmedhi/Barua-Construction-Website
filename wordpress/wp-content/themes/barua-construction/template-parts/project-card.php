<a class="card" href="<?php echo esc_url(barua_page($args['path'])); ?>">
    <img loading="lazy" alt="" src="<?php echo esc_url(barua_image($args['image'])); ?>">
    <div>
        <small><?php echo esc_html($args['status'] . ' / ' . $args['type']); ?></small>
        <h3><?php echo esc_html($args['name']); ?></h3>
        <p><?php echo esc_html($args['location']); ?></p>
        <p><?php echo esc_html($args['description']); ?></p>
        <strong><?php echo $args['path'] === 'contact' ? 'Request project details' : 'Explore project'; ?> &rarr;</strong>
    </div>
</a>
