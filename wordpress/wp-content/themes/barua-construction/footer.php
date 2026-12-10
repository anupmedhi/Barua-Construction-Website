<footer><div class="wrap">
<div class="foot-grid">
  <div><img width="165" loading="lazy" src="<?php echo esc_url(barua_image('barua-logo.jpg')); ?>" alt="Barua Constructions">
    <p>Guwahati-based real estate development grounded in quality, transparency, and long-term customer trust since 2004.</p>
    <a href="https://www.instagram.com/baruaconstructions/">Instagram</a> &middot;
    <a href="https://www.facebook.com/people/Barua-Construction/61570186719535/">Facebook</a>
  </div>
  <div><h2>Explore</h2><ul>
    <li><a href="<?php echo esc_url(home_url('/')); ?>">Home</a></li>
    <?php foreach (array('About'=>'about','Projects'=>'projects','Shri Bishnu'=>'projects/shri-bishnu','Blog'=>'blog','Contact'=>'contact') as $name=>$path) : ?>
    <li><a href="<?php echo esc_url(barua_page($path)); ?>"><?php echo esc_html($name); ?></a></li>
    <?php endforeach; ?></ul></div>
  <div><h2>Visit or contact us</h2><address>
    <p><b>Call us</b><a href="tel:+919101028103">+91 91010 28103</a></p>
    <p><b>Email us</b><a href="mailto:baruaconstructions@gmail.com">baruaconstructions@gmail.com</a></p>
    <p><b>Office address</b>H No. 1, Mother Teresa Road, Gitali Path, Gitanagar, Noonmati, Kamrup, GMC, Assam 781020, India</p>
  </address><p><b>Office hours</b>Monday - Saturday, 9:30 AM - 6:30 PM</p></div>
</div>
<div class="foot-base"><span>&copy; <?php echo esc_html(wp_date('Y')); ?> Barua Construction. All rights reserved.</span>
<?php if (get_privacy_policy_url()) : ?><a href="<?php echo esc_url(get_privacy_policy_url()); ?>">Privacy</a><?php endif; ?>
</div></div></footer>
<?php wp_footer(); ?></body></html>
