<?

$to  = "webdesigningeasy@gmail.com"; //,abhinavrastogi@gmail.com


$subject = "Quality Care Options Newsletter";

$file = (isset($_REQUEST["file"]) && $_REQUEST["file"]!="") ? $_REQUEST["file"] : "Volume5_Issue_3.html";
$message = file_get_contents($file);


$headers  = "MIME-Version: 1.0\r\n";
$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";


$headers .= "To: $to\r\n";
$headers .= "From: $to\r\n";


mail($to, $subject, $message, $headers);
echo "mail has been sent.";
?>