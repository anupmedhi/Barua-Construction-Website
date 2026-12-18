<?php
// Mounted only by local Compose. Never package with the theme.
add_action('phpmailer_init', static function ($mail) {
    $mail->isSMTP();
    $mail->Host = 'mail';
    $mail->Port = 1025;
    $mail->SMTPAuth = false;
    $mail->SMTPAutoTLS = false;
    $mail->setFrom('preview@example.test', 'Barua preview');
});
