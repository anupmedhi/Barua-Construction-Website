<?php
$office = require __DIR__ . '/content/office.php';
$topics = array('Shri Bishnu', 'Other projects', 'Construction services', 'Partnership');
$fields = array_fill_keys(array('full_name', 'phone', 'email', 'interest', 'message'), '');
$error = '';
if ('POST' === $_SERVER['REQUEST_METHOD']) {
    foreach ($fields as $key => $unused) {
        $raw = isset($_POST[$key]) && is_string($_POST[$key]) ? wp_unslash($_POST[$key]) : '';
        $fields[$key] = 'message' === $key ? sanitize_textarea_field($raw) : sanitize_text_field($raw);
    }
    $nonce = isset($_POST['enquiry_nonce']) && is_string($_POST['enquiry_nonce']) ? sanitize_text_field(wp_unslash($_POST['enquiry_nonce'])) : '';
    $limit_key = 'barua_mail_' . wp_hash($_SERVER['REMOTE_ADDR'] ?? '');
    if (!wp_verify_nonce($nonce, 'barua_enquiry') || !empty($_POST['website'])) {
        $error = 'Please refresh the page and try again.';
    } elseif (!$fields['full_name'] || strlen($fields['full_name']) > 200 || !is_email($fields['email']) ||
        !preg_match('/^[+0-9 ()-]{7,24}$/D', $fields['phone']) || strlen(preg_replace('/\D/', '', $fields['phone'])) < 7 ||
        !in_array($fields['interest'], $topics, true) || strlen($fields['message']) > 10000) {
        $error = 'Check your name, phone, email and project interest before sending.';
    } elseif (get_transient($limit_key)) {
        $error = 'Please wait a minute before sending another enquiry.';
    } else {
        set_transient($limit_key, 1, MINUTE_IN_SECONDS);
        $body = sprintf("Name: %s\nPhone: %s\nEmail: %s\nInterest: %s\n\n%s", ...array_values($fields));
        if (wp_mail($office['email'], 'Website enquiry: ' . $fields['interest'], $body, array('Reply-To: ' . $fields['email']))) {
            wp_safe_redirect(add_query_arg('sent', '1', get_permalink()) . '#enquiry', 303);
            exit;
        }
        $error = 'We could not send your enquiry. Please call or email us directly.';
    }
}
get_header();
?>
<main id="content" class="wrap">
<section><small>Contact us</small><h1>Let's talk about what comes next.</h1>
<p>Looking for a home or a construction partner? Speak with our Guwahati team.</p></section>
<section class="contact-layout">
<div><small>Reach us directly</small><h2>Visit our office</h2>
<p><?php echo esc_html($office['address']); ?><br><a href="<?php echo esc_url('https://www.google.com/maps/search/?api=1&query=' . rawurlencode($office['address'])); ?>">Get directions</a></p>
<p><?php echo esc_html($office['hours']); ?></p>
<p><a href="tel:<?php echo esc_attr($office['tel']); ?>"><?php echo esc_html($office['phone']); ?></a><br>
<a href="mailto:<?php echo esc_attr($office['email']); ?>"><?php echo esc_html($office['email']); ?></a></p></div>
<div class="contact-panel" id="enquiry"><h2>Send an enquiry</h2>
<?php if ($error) : ?><p role="alert"><?php echo esc_html($error); ?></p>
<?php elseif (isset($_GET['sent']) && '1' === $_GET['sent']) : ?><p role="status">Thank you. Your enquiry has been sent.</p><?php endif; ?>
<form action="<?php echo esc_url(get_permalink() . '#enquiry'); ?>" method="post">
<?php wp_nonce_field('barua_enquiry', 'enquiry_nonce', false); ?>
<div hidden><label>Leave blank<input name="website" tabindex="-1" autocomplete="off"></label></div>
<?php foreach (array('full_name'=>array('Full name','text','name'), 'phone'=>array('Phone number','tel','tel'), 'email'=>array('Email address','email','email')) as $key=>$field) : ?>
<label><?php echo esc_html($field[0]); ?><input required name="<?php echo esc_attr($key); ?>" type="<?php echo esc_attr($field[1]); ?>" autocomplete="<?php echo esc_attr($field[2]); ?>" value="<?php echo esc_attr($fields[$key]); ?>"></label>
<?php endforeach; ?>
<label>Interested in<select required name="interest"><option value="">Select a topic</option>
<?php foreach ($topics as $topic) : ?><option <?php selected($fields['interest'], $topic); ?>><?php echo esc_html($topic); ?></option><?php endforeach; ?></select></label>
<label>Message (optional)<textarea name="message" rows="4" maxlength="2500"><?php echo esc_textarea($fields['message']); ?></textarea></label>
<button class="button" type="submit">Send enquiry</button></form></div></section></main>
<?php get_footer(); ?>
