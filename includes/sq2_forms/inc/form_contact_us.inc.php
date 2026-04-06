<?php

if(array_key_exists('contact', $_POST)){
	$info = array("required" => array("name","zip","email"), "extra" => array("company","address","city","state","phone","referral","comments"));
		
		foreach($info as $key => $value){
			if($key == "required"){
				foreach($value as $inf){
					if($_POST[$inf]){
						${$inf} = $_POST[$inf];	
					}else{
						$errors[] = $inf;	
					}
				}
			}
			elseif($key == "extra"){
				foreach($value as $inf){
					if($_POST[$inf]){
						${$inf} = $_POST[$inf];	
					}
				}
			}
		}
		if($email){
			if(!eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email)) {
				$errors[] = "Invalid Email Address";
				$invalid_email = true;
			}
		}
		
		if(!$errors){
			$to = "QCOe_web@QCOstaffing.com, mcteam@square2marketing.com";
			$subject = 'Contact From Quality Care Options Website';
			
			$message = "
Name: $name \n
Company: $company \n
Address: $address \n
City: $city \n
State: $state \n
Zip: $zip \n
Email: $email \n
Phone: $phone \n
How Did You Learn About Quality Care Options?: $referral \n
Questions/Comments: $comments 			
";
			
			if(mail($to,$subject,$message,"From: qco@square2marketing.com\n")) {
				header('Location: index.php?page=contact-us&thanks=1');
			}else{
				$errors[] = "There was a problem with your form. Please push your browser's back button and try again.";
			}
		}
	}
?>