<?php 
require("db.php");

//----------- Add New Page -------------------------------------------- //
	
	if(array_key_exists('add_testimonial', $_POST)){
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
			
			$safe_show_testimonial = mysql_escape_string($_POST['show_testimonial']);
			$safe_author_name = mysql_escape_string($_POST['author_name']);
			$safe_author_title = mysql_escape_string($_POST['author_title']);
			$safe_author_company = mysql_escape_string($_POST['author_company']);
			
			$safe_editor = mysql_escape_string($page_editor);
			
				$insert = mysql_query('INSERT INTO testimonials (testimonial_title, testimonial, author_name, author_title, author_company, show_testimonial) 
				VALUES ("'.$safe_title.'","'.$safe_editor.'","'.$safe_author_name.'","'.$safe_author_title.'","'.$safe_author_company.'","'.$safe_show_testimonial.'")') or die(mysql_error());  
				
					$new_id = mysql_insert_id();
					if($new_id){
						header("Location: index.php?display=testimonial");
      				}
		 }
	}
?>