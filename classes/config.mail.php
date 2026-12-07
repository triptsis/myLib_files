<?php 
require 'class.phpmailer.php';
require 'class.smtp.php';
$mail = new PHPMailer();
$mail->isSMTP();
$mail->Host = MAIL_HOST;
$mail->SMTPAuth = TRUE;
$mail->Username = MAIL_USER;
$mail->Password = MAIL_PASS;
$mail->CharSet = 'utf-8';
$mail->setFrom(MAIL_EMAIL,'Βιβλιοθήκη '.APP_SCHOOL);
$mail->isHTML(true);
?> 