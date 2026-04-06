<?php 
require("db.php");

//----------- Add New Page -------------------------------------------- //
	
	if(array_key_exists('add_job_content', $_POST)){
		$required = array('description', 'region', 'details','phone', 'month','day','year');
		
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
			$show_job = $_POST['show_job'];
			
			$safe_description = mysql_escape_string($description);
			$safe_region = mysql_escape_string($region);
			$safe_details = mysql_escape_string($details);
			$safe_email = mysql_escape_string($phone);
			$safe_date_posted = mysql_escape_string($date_posted);
			$safe_show_job = mysql_escape_string($show_job);
			
			
				$insert = mysql_query('INSERT INTO jobs (job_title, job_region, details, apply_email, post_date, show_job) 
				VALUES ("'.$safe_description.'","'.$safe_region.'","'.$safe_details.'","'.$safe_email.'","'.$safe_date_posted.'","'.$safe_show_job.'")') or die(mysql_error());  
				
					$new_id = mysql_insert_id();
					if($new_id){
						header("Location: index.php?display=jobs");
      				}
		 }
	}
?>