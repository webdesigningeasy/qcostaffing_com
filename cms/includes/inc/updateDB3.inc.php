<?php
require("db.php");
$sync = mysql_real_escape_string($_POST['sync']); 

if ($sync == "update"){
	$secondary = mysql_real_escape_string($_POST['secondary']);
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_secondary = "'.$secondary.'" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
		
		$page_content  = "SELECT * FROM page_content WHERE page_secondary != ''";
		$page_results = mysql_query($page_content);
}
elseif($sync == "unset"){
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_secondary = "" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
}
?>