<?php
/* Remove line breaks so visitors can't inject extra email headers */
function clean_line($value) {
    return trim(str_replace(["\r", "\n"], '', $value));
}

$name          = clean_line($_POST['name'] ?? '');    /* the name attribute values of the html form */
$visitor_email = clean_line($_POST['email'] ?? '');
$subject       = clean_line($_POST['subject'] ?? '');
$message       = trim($_POST['message'] ?? '');

$email_from    = 'info@example.com';
$email_subject = 'New Form Submission';

$email_body = "User Name: $name\n" .
              "User Email: $visitor_email\n" .
              "Subject: $subject\n" .
              "Message: $message\n";

$to = "your-email@example.com"; /* replace with the address that should receive messages */

$headers = "From: $email_from\r\n";
if (filter_var($visitor_email, FILTER_VALIDATE_EMAIL)) {
    $headers .= "Reply-To: $visitor_email\r\n";
}

mail($to, $email_subject, $email_body, $headers); /* send all the information to the email address */

header("Location: Contact.html"); /* redirect the user back to the contact page after submitting */
exit;
