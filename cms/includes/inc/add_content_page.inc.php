<?php 
require("db.php");


//----------- Add New Page -------------------------------------------- //
	
	if(array_key_exists('add_page_content', $_POST)){
		$required = array('page_name','page_title', 'page_parent');
		$optional = array('page_keywords', 'page_description');
		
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
			 foreach($optional as $option){
				if($_POST[$option]){
					${$option} = stripslashes($_POST[$option]);	
				}
			}
			
			$page_replace = array(' ','\'','\'s', '.','?','!','&trade;','™','&','&amp;');
			$page_replaced = array('-','','','','','','','','and','and');
			$page_link = str_replace($page_replace, $page_replaced, $page_name);	
			
			$page_name_replace = str_replace('™', '&trade;', $page_name);
			
			$safe_page_name = mysql_escape_string($page_name_replace);
			$safe_page_link = mysql_escape_string(strtolower($page_link));
			$safe_page_title = mysql_escape_string($page_title);
			$safe_page_keywords = mysql_escape_string($page_keywords);
			$safe_page_description = mysql_escape_string($page_description);
			
			$explode = explode('|#|', $page_parent);
				$which_nav = $explode[0];
				$level = $explode[1];
				$parent_id = $explode[2];
					
				if($which_nav == 'main'){
					if($level == 'root'){
						$insert = mysql_query('INSERT INTO nav_level_one (level_oneLink, level_oneText, level_oneTitle, level_oneKeywords, level_oneDescription) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'")') or die(mysql_error());  
				
						$new_id = mysql_insert_id();
				
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","1","0")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}
					}
					elseif($level == 1){
						$insert = mysql_query('INSERT INTO nav_level_two (level_twoLink, level_twoText, level_twoTitle, level_twoKeywords, level_twoDescription, level_oneID) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'","'.$parent_id.'")') or die(mysql_error());  
						
						$new_id = mysql_insert_id();
						
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","2","0")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}  
					}
					elseif($level == 2){
						$insert = mysql_query('INSERT INTO nav_level_three (level_threeLink, level_threeText, level_threeTitle, level_threeKeywords, level_threeDescription, level_twoID) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'","'.$parent_id.'")') or die(mysql_error());
						
						$new_id = mysql_insert_id();
						
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","3","0")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}  
					
					}
				}
				elseif($which_nav == 'utility'){
					if($level == 'root'){
						$insert = mysql_query('INSERT INTO utility_level_one (level_oneLink, level_oneText, level_oneTitle, level_oneKeywords, level_oneDescription) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'")') or die(mysql_error());  
				
						$new_id = mysql_insert_id();
				
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","1","1")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}
					}
					elseif($level == 1){
						$insert = mysql_query('INSERT INTO utility_level_two (level_twoLink, level_twoText, level_twoTitle, level_twoKeywords, level_twoDescription, level_oneID) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'","'.$parent_id.'")') or die(mysql_error());  
						
						$new_id = mysql_insert_id();
						
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","2","1")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}  
					}
					elseif($level == 2){
						$insert = mysql_query('INSERT INTO utility_level_three (level_threeLink, level_threeText, level_threeTitle, level_threeKeywords, level_threeDescription, level_twoID) 
						VALUES ("'.$safe_page_link.'","'.$safe_page_name.'","'.$safe_page_title.'","'.$safe_page_keywords.'","'.$safe_page_description.'","'.$parent_id.'")') or die(mysql_error());
						
						$new_id = mysql_insert_id();
						
						$insert2 = mysql_query('INSERT INTO page_content(page_linkID, page_link, page_level, page_utility) VALUES ("'.$new_id.'","'.$safe_page_link.'","3","1")') or die(mysql_error());
						
						if($new_id){
							header("Location: index.php?display=page");
      					}  
					
					}
				}
		 }
	}
?>