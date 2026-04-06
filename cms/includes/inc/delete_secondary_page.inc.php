<?php
if(array_key_exists('delete_page_content', $_POST)){
	
	mysql_query('DELETE FROM page_secondary WHERE page_secondaryID = "'.$_POST['id'].'"') or die(mysql_error());  
		
		if(mysql_affected_rows() > 0) {
			header("Location: index.php?display=secondary");
      	}
}
?>

