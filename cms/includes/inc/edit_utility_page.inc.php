<?php 
require("db.php");
//----------- Edit Page Content -------------------------------------------- //
	if(!$_POST){
		$selected = mysql_query('SELECT * FROM page_content WHERE page_level ="'.$nav_level.'" AND page_linkID ="'.$nav_id.'" AND page_utility ="1"');
		$selected_row = mysql_fetch_assoc($selected);
	}
	elseif(array_key_exists('update_page_content', $_POST)){
		$required = array('page_editor','level','id');
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = stripslashes($_POST[$req]);	
			}
		}
		
		$safe_page_content = mysql_escape_string(trim($page_editor));
	
			
		$update = mysql_query('UPDATE page_content SET page_content ="'.$safe_page_content.'" WHERE page_level = "'.$level.'" AND page_linkID= "'.$id.'" AND page_utility ="1"') or die(mysql_error());				 
					 
			if(mysql_affected_rows() > 0) {
				header('Location: index.php?display=page&modify=edit_utility_page&level='.$level.'&id='.$id.'');
      		}
	}
		
?>