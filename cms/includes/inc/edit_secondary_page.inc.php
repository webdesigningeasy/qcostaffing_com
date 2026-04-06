<?php 
require("db.php");
//----------- Edit Page Content -------------------------------------------- //
	if(!$_POST){
		$selected = mysql_query('SELECT * FROM page_secondary WHERE page_secondaryID ="'.$nav_id.'"');
		$selected_row = mysql_fetch_assoc($selected);

	}
	elseif(array_key_exists('update_page_content', $_POST)){
		$required = array('title','page_editor','id');
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = stripslashes($_POST[$req]);	
			}
		}
		
		$safe_page_title = mysql_escape_string(trim($title));
		$safe_page_content = mysql_escape_string(trim($page_editor));
	
			
		$update = mysql_query('UPDATE page_secondary SET page_secondary_content ="'.$safe_page_content.'" WHERE page_secondaryID= "'.$id.'"') or die(mysql_error());				 
					 
			if(mysql_affected_rows() > 0) {
				header('Location: index.php?display=secondary&modify=edit_secondary_page&id='.$id.'');
      		}
	}
		
?>