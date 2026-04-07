<?php
$name = $_POST['Name'];
$email = $_POST['Email'];
$message = $_POST['Message'];

$email_from= 'info@gmail.com';

$email_subject= 'new form submission';

$email_body="user name"$name \n "user message"$message;

$to = "fatimatufail7069@gmail.com";

$headers= "from" $email_from \r\n;
$headers .="reply to" $email \r\n;

mail($to,$email_subject,$email_body,$headers);
header("Location: contact.html");


?>