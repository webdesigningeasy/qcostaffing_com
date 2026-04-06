<?php 
require("db.php");

//----------- Add New Page -------------------------------------------- //
	
	if(array_key_exists('add_page_content', $_POST)){
		$required = array('title', 'page_editor');
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = trim(stripslashes($_POST[$req]));	
			}
			else{
				$new_req = str_replace('_', ' ', $req);
				$errors[] = 'Please enter the '.$new_req;	
			}
		}
		
		if(!$errors){
			$safe_title = mysql_escape_string($title);
			$safe_editor = mysql_escape_string($page_editor);
			
				$insert = mysql_query('INSERT INTO page_secondary (page_secondary_title, page_secondary_content) 
				VALUES ("'.$safe_title.'", "'.$safe_editor.'")') or die(mysql_error());  
				
					$new_id = mysql_insert_id();
					if($new_id){
						header("Location: index.php?display=secondary");
      				}
		 }
	}
?>