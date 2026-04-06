<?php
require("db.php");
$sync = $_POST['sync']; 

if ($sync == "update"){
	$file = mysql_real_escape_string($_POST['file']);
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_image = "'.$file.'" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
		
		$page_content  = "SELECT * FROM page_content WHERE page_image != ''";
		$page_results = mysql_query($page_content);
		
		die('success');
}
elseif($sync == "unset"){
	$link = mysql_real_escape_string($_POST['link']);
	
		$query_page_content = 'UPDATE page_content SET page_image = "" WHERE page_link = "'.$link.'"';
		mysql_query($query_page_content) or die('Error, insert query failed');
		
		die('success');
}
elseif($sync == "delete"){
$delete_file = mysql_real_escape_string($_POST['file']);
$split_delete_file = explode('.', $delete_file);
$delete_small_file = $split_delete_file[0].'_small.'.$split_delete_file[1];
 
	$my_root = $_SERVER['DOCUMENT_ROOT'];
	$s_dirs = "/images/images/";
	$s_dirs2 = "/images/_thumbs/Images/";
	
	if(is_dir($my_root.$s_dirs)) {	
		if($dh = opendir($my_root.$s_dirs)) {
			while (($file = readdir($dh)) !== false) {
				if(filetype($my_root.$s_dirs.$file) != 'dir'){
					$filename = $file;
					
					if($filename == $delete_file){
						unlink($my_root.$s_dirs.$delete_file);	
						unlink($my_root.$s_dirs2.$delete_small_file);
					}
				}
			}
		}
		@closedir($dh);
	}
	
	$query_delete_image = 'UPDATE page_content SET page_image = "" WHERE page_image = "'.$delete_file.'"';
	mysql_query($query_delete_image) or die('Error, insert query failed');
	
	die('success');
}
?>