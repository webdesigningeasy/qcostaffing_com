<?php
if(array_key_exists('delete_testimonial', $_POST)){
	
	mysql_query('DELETE FROM testimonials WHERE testimonialID = "'.$_POST['id'].'"') or die(mysql_error());  
		
		if(mysql_affected_rows() > 0) {
			header("Location: index.php?display=testimonial");
      	}
}
?>

