<?php
if(array_key_exists('delete_page_content', $_POST)){
	
	if($_POST['level'] == 1){
		mysql_query('DELETE FROM utility_level_one WHERE level_oneID = "'.$_POST['id'].'"') or die(mysql_error()); 
		if(mysql_affected_rows() > 0) {
			mysql_query('DELETE FROM page_content WHERE page_level = 1 AND page_linkID = "'.$_POST['id'].'"') or die(mysql_error());
			
			if(mysql_affected_rows() > 0) { 
				header("Location: index.php?display=page");
			}
      	}
	}
	elseif($_POST['level'] == 2){
		mysql_query('DELETE FROM utility_level_two WHERE level_twoID = "'.$_POST['id'].'"') or die(mysql_error());
		if(mysql_affected_rows() > 0) {
			mysql_query('DELETE FROM page_content WHERE page_level = 2 AND page_linkID = "'.$_POST['id'].'"') or die(mysql_error());
			
			if(mysql_affected_rows() > 0) {
				header("Location: index.php?display=page");
      		}
		}
	}
	elseif($_POST['level'] == 3){
		mysql_query('DELETE FROM utility_level_three WHERE level_threeID = "'.$_POST['id'].'"') or die(mysql_error());
		if(mysql_affected_rows() > 0) {
			mysql_query('DELETE FROM page_content WHERE page_level = 3 AND page_linkID = "'.$_POST['id'].'"') or die(mysql_error());
			
			if(mysql_affected_rows() > 0) {
				header("Location: index.php?display=page");
      		}
		}
	}
}
?>

