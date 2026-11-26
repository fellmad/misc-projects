<?php
/*
 * You need to edit php.ini to use the ximailstop SMTP server.
 * However, these configurations only work for Windows. You may
 * consider the PEAR (http://pear.php.net/package/Mail) mail
 * package for *NIX platforms.
 *
 * Following is the relevant section in php.ini for Widnows:
 * [mail function]
 * ; For Win32 only.
 * SMTP = smtp.ximailstop.com
 * smtp_port = 8025
 *
 * ; For Win32 only.
 * sendmail_from = mailsender@ximailstop.com
 */
$to = "fellmad@gmail.com";
$from = "mailsender@ximailstop.com";
$from = "fellmad@gmail.com";
$subject = "Hi, how are you?";
$message = "message from dwight. using fellmad@gmail.com as the 'from' address.";
mail($to, $subject, $message, "From: $from");
print "Email has been sent";
?>

