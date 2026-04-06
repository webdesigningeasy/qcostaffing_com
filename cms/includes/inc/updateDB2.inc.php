<?php
require("db.php");
$sync = mysql_real_escape_string($_POST['sync']); 

if ($sync == "update"){
	$testimonial = mysql_real_escape_string($_POST['testimonial']);
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_testimonial = "'.$testimonial.'" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
		
		$page_content  = "SELECT * FROM page_content WHERE page_testimonial != ''";
		$page_results = mysql_query($page_content);
}
elseif($sync == "unset"){
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_testimonial = "" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
}
?>