<?php
$to = $email;
$subject = "Verify Your Handcrafted Jewelry Account";
$verification_link = "http://localhost/project/verify.php?token=" . $verification_token;

$message = "
Hello,<br><br>
Thank you for signing up. Please verify your email by clicking the link below:<br>
<a href='$verification_link'>$verification_link</a><br><br>
If you did not sign up, ignore this email.
";

$headers = "MIME-Version: 1.0" . "\r\n";
$headers .= "Content-type:text/html;charset=UTF-8" . "\r\n";
$headers .= "From: no-reply@yourdomain.com";

mail($to, $subject, $message, $headers);
?>
