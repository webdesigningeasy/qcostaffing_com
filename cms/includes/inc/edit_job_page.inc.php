<?php 
require("db.php");
//----------- Edit Job -------------------------------------------- //
	if(!$_POST){
		$selected = mysql_query('SELECT * FROM jobs WHERE jobID ="'.$nav_id.'"');
		$selected_row = mysql_fetch_assoc($selected);
		
		$split = explode('|#|', $selected_row['post_date']);
		$month = $split[0];
		$day = $split[1];
		$year = $split[2];
		
		$show_job = $_POST['show_job'];
	}
	elseif(array_key_exists('update_job', $_POST)){
		$required = array('description', 'region', 'details','phone', 'month','day','year', 'id');
		$show_job = $_POST['show_job'];
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = trim(stripslashes($_POST[$req]));	
			}
			else{
				$new_req = str_replace('_', ' ', $req);
				$errors[] = 'Please enter the '.$new_req;	
			}
		}
		
		if($email){
			if(!eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email)) {
				$errors[] = "Invalid Email Address";
				$invalid_email = true;
			}
		}
		
		if(!$errors){
			$date_posted = $month.'|#|'.$day.'|#|'.$year;
			
			
			$safe_description = mysql_escape_string($description);
			$safe_region = mysql_escape_string($region);
			$safe_details = mysql_escape_string($details);
			$safe_email = mysql_escape_string($phone);
			$safe_date_posted = mysql_escape_string($date_posted);
			$safe_show_job = mysql_escape_string($show_job);
	
			
			$update = mysql_query('UPDATE jobs SET details ="'.$safe_details.'", job_title ="'.$safe_description.'", job_region ="'.$safe_region.'", apply_email ="'.$safe_email.'", post_date ="'.$safe_date_posted.'", show_job ="'.$safe_show_job.'" WHERE jobID= "'.$id.'"') or die(mysql_error());				 
					 
			if(mysql_affected_rows() > 0) {
				header('Location: index.php?display=jobs&modify=edit_job_page&id='.$id.'');
      		}
		}
	}
		
?>
