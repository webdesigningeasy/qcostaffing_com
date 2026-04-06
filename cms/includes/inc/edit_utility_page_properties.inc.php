<?php 
require("db.php");
//----------- Edit Page Properties -------------------------------------------- //
	if(!$_POST){
		if($nav_level == 1){
			$selected = mysql_query('SELECT * FROM utility_level_one WHERE level_oneID ="'.$nav_id.'"');
			$selected_row = mysql_fetch_assoc($selected);
			
			$page_name = $selected_row['level_oneText'];
			$page_title = $selected_row['level_oneTitle'];
			$page_keywords = $selected_row['level_oneKeywords'];
			$page_description = $selected_row['level_oneDescription'];
			$page_menu_display = $selected_row['level_oneDisplay'];				
		}
		elseif($nav_level == 2){
			$selected = mysql_query('SELECT * FROM utility_level_two WHERE level_twoID ="'.$nav_id.'"');
			$selected_row = mysql_fetch_assoc($selected);
			
			$page_name = $selected_row['level_twoText'];
			$page_title = $selected_row['level_twoTitle'];
			$page_keywords = $selected_row['level_twoKeywords'];
			$page_description = $selected_row['level_twoDescription'];
			$page_menu_display = $selected_row['level_twoDisplay'];	
		}
		elseif($nav_level == 3){
			$selected = mysql_query('SELECT * FROM utility_level_three WHERE level_threeID ="'.$nav_id.'"');
			$selected_row = mysql_fetch_assoc($selected);
			
			$page_name = $selected_row['level_threeText'];
			$page_title = $selected_row['level_threeTitle'];
			$page_keywords = $selected_row['level_threeKeywords'];
			$page_description = $selected_row['level_threeDescription'];
			$page_menu_display = $selected_row['level_threeDisplay'];	
		}
	}
	elseif(array_key_exists('update_page_properties', $_POST)){
		$required = array('page_name','page_title','level','id');
		$optional = array('page_keywords', 'page_description','page_menu_display');
		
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
			
			$page_replace = array(' ','\'','\'s', '.','?','!','&trade;','&','&amp;');
			$page_replaced = array('-','','','','','','','and','and');
			$page_link = str_replace($page_replace, $page_replaced, $page_name);	
			
			$page_name_replace = str_replace('™', '&trade;', $page_name);
			
			$safe_page_name = mysql_escape_string($page_name_replace);
			$safe_page_link = mysql_escape_string(strtolower($page_link));
			$safe_page_title = mysql_escape_string($page_title);
			$safe_page_keywords = mysql_escape_string($page_keywords);
			$safe_page_description = mysql_escape_string($page_description);
			$safe_page_display = mysql_escape_string($page_menu_display);
			
			if($level == 1){
				$update = mysql_query('UPDATE utility_level_one SET level_oneLink ="'.$safe_page_link.'", level_oneText="'.$safe_page_name.'", level_oneTitle="'.$safe_page_title.'", level_onekeywords="'.$safe_page_keywords.'", 
				level_oneDescription="'.$safe_page_description.'",level_oneDisplay="'.$safe_page_display.'" WHERE level_oneID = "'.$id.'"') or die(mysql_error());
				
				$update2 = mysql_query('UPDATE page_content SET page_Link ="'.$safe_page_link.'" WHERE page_linkID = "'.$id.'" AND page_level="1"') or die(mysql_error());					 
					 
				if(mysql_affected_rows() > 0) {
					header('Location: index.php?display=page&modify=edit_utility_page_properties&level='.$level.'&id='.$id.'');
      			}
			}
			elseif($level == 2){
				$update = mysql_query('UPDATE utility_level_two SET level_twoLink ="'.$safe_page_link.'", level_twoText="'.$safe_page_name.'", level_twoTitle="'.$safe_page_title.'", level_twokeywords="'.$safe_page_keywords.'", 
				level_twoDescription="'.$safe_page_description.'", level_twoDisplay="'.$safe_page_display.'" WHERE level_twoID = "'.$id.'"') or die(mysql_error());				 
				
				$update2 = mysql_query('UPDATE page_content SET page_Link ="'.$safe_page_link.'" WHERE page_linkID = "'.$id.'" AND page_level="2"') or die(mysql_error());	
					 
				if(mysql_affected_rows() > 0) {
					header('Location: index.php?display=page&modify=edit_utility_page_properties&level='.$level.'&id='.$id.'');
      			}
			}
			elseif($level == 3){
				$update = mysql_query('UPDATE utility_level_three SET level_threeLink ="'.$safe_page_link.'", level_threeText="'.$safe_page_name.'", level_threeTitle="'.$safe_page_title.'", level_threekeywords="'.$safe_page_keywords.'", 
				level_threeDescription="'.$safe_page_description.'", level_threeDisplay="'.$safe_page_display.'" WHERE level_threeID = "'.$id.'"') or die(mysql_error());				 
				
				$update2 = mysql_query('UPDATE page_content SET page_Link ="'.$safe_page_link.'" WHERE page_linkID = "'.$id.'" AND page_level="3"') or die(mysql_error());	
				
				if(mysql_affected_rows() > 0) {
					header('Location: index.php?display=page&modify=edit_utility_page_properties&level='.$level.'&id='.$id.'');
      			}
			}
		 }
	}
		
?>