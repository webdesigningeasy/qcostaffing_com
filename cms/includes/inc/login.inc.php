<?php
require("db.php");
//----------- Login -------------------------------------------- //
	
	if(array_key_exists('login', $_POST)){
		$required = array('username','password');
		
		foreach($required as $req){
			if($_POST[$req]){
				${$req} = stripslashes($_POST[$req]);	
			}
			else{
				$errors[] = 'Please enter your '.$req;	
			}
		}
		 if(!$errors){
			
			$safe_username = mysql_escape_string($username);
			$safe_password = mysql_escape_string($password);
			
			$finished_password = sha1($safe_password);
			
			$select = mysql_query('SELECT * FROM cms_admin WHERE admin_username="'.$safe_username.'" and admin_password="'.$finished_password.'"');
			
				if(mysql_num_rows($select)){
					$results = mysql_fetch_array($select);
						$id = $results['admin_id'];
						
						setcookie("loggedIn", $id, time()+3600);
						
						$_SESSION['IsAuthorized'] = TRUE;
						
						header("Location: index.php?display=page");
				}else{
					$errors[] = 'Your Username and Password do not match';	
				}
		 }
	}
?>