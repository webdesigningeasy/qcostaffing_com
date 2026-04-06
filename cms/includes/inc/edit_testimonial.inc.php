<?php 
require("db.php");
//----------- Edit Testimonial -------------------------------------------- //
	if(!$_POST){
		$selected = mysql_query('SELECT * FROM testimonials WHERE testimonialID ="'.$nav_id.'"');
		$selected_row = mysql_fetch_assoc($selected);

	}
	elseif(array_key_exists('update_testimonial', $_POST)){
		$required = array('title','page_editor','id');
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = stripslashes($_POST[$req]);	
			}
		}
		
		$safe_page_title = mysql_escape_string(trim($title));
		$safe_testimonial = mysql_escape_string(trim($page_editor));
		$safe_show_testimonial = mysql_escape_string($_POST['show_testimonial']);
		
		$safe_author_name = mysql_escape_string($_POST['author_name']);
		$safe_author_title = mysql_escape_string($_POST['author_title']);
		$safe_author_company = mysql_escape_string($_POST['author_company']);
	
			
		$update = mysql_query('UPDATE testimonials SET testimonial ="'.$safe_testimonial.'", author_name ="'.$safe_author_name.'", author_title ="'.$safe_author_title.'", author_company ="'.$safe_author_company.'", show_testimonial ="'.$safe_show_testimonial.'" WHERE testimonialID= "'.$id.'"') or die(mysql_error());				 
					 
			if(mysql_affected_rows() > 0) {
				header('Location: index.php?display=testimonial&modify=edit_testimonial&id='.$id.'');
      		}
	}
		
?>