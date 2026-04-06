<?php
//mail("webdesigningeasy@gmail.com", "My Subject", "Line 1\nLine 2\nLine 3");

?>

<?php
/* recipients */
$to  = "webdesigningeasy@gmail.com,abhinavrastogi@gmail.com";

/* subject */
$subject = "Quality Care Options Newsletter";

/* message */
$message = file_get_contents('newsletter/Volume5_Issue_2.html');

/* To send HTML mail, you can set the Content-type header. */
$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";

/* additional headers */
$headers .= "To: $to\r\n";
$headers .= "From: $to\r\n";

/* and now mail it */
mail($to, $subject, $message, $headers);
echo "mail has been sent.";
?>
