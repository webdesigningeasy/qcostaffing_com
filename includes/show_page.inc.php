<?php 
require("cms/includes/inc/db.php");
//----------- Edit Page Content -------------------------------------------- //
		$safe_page = mysql_escape_string($page);
		
		$selected = mysql_query('SELECT * FROM page_content WHERE page_link ="'.$safe_page.'"');
		$selected_page = mysql_fetch_assoc($selected);
			$selected_page_linkID = $selected_page['page_linkID'];
			$selected_page_level = $selected_page['page_level'];
			$selected_image = $selected_page['page_image'];
			$select_secondary = $selected_page['page_secondary'];
			$select_testimonial = $selected_page['page_testimonial'];
		
			if($selected_page_level == 1){
				$selected = mysql_query('SELECT * FROM nav_level_one WHERE level_oneID ="'.$selected_page_linkID.'"');
				$selected_row = mysql_fetch_assoc($selected);
				
				$page_title = $selected_row['level_oneTitle'];
				$page_keywords = $selected_row['level_oneKeywords'];
				$page_description = $selected_row['level_oneDescription'];			
			}
			elseif($selected_page_level == 2){
				$selected = mysql_query('SELECT * FROM nav_level_two WHERE level_twoID ="'.$selected_page_linkID.'"');
				$selected_row = mysql_fetch_assoc($selected);

				$page_title = $selected_row['level_twoTitle'];
				$page_keywords = $selected_row['level_twoKeywords'];
				$page_description = $selected_row['level_twoDescription'];
			}
			elseif($selected_page_level == 3){
				$selected = mysql_query('SELECT * FROM nav_level_three WHERE level_threeID ="'.$selected_page_linkID.'"');
				$selected_row = mysql_fetch_assoc($selected);
				
				$page_title = $selected_row['level_threeTitle'];
				$page_keywords = $selected_row['level_threeKeywords'];
				$page_description = $selected_row['level_threeDescription'];
			}
		
		$secondary = mysql_query('SELECT * FROM page_secondary WHERE page_secondaryID ="'.$select_secondary.'"');
		$selected_secondary = mysql_fetch_assoc($secondary);
		
		if($select_testimonial != 0){
			$select_test = mysql_query('SELECT * FROM testimonials WHERE testimonialID = "'.$select_testimonial.'" AND show_testimonial = "1"');
			$selected_testimonial = mysql_fetch_assoc($select_test);
				
				if($selected_testimonial['author_name']){
					$author_name = $selected_testimonial['author_name'].', <br /> ';	
				}
				else{
					$author_name = "";	
				}
				if($selected_testimonial['author_title']){
					$author_title = $selected_testimonial['author_title'].', ';	
				}
				else{
					$author_title ="";	
				}
				if($selected_testimonial['author_company']){
					$author_company = $selected_testimonial['author_company'];	
				}
				else{
					$author_company ="";	
				}
				
				$full_testimonial = $selected_testimonial['testimonial'];
				$full_testimonial_author = $author_name.$author_title.$author_company;
		}
		else{
			$testimonials = array();
		
			$select_testimonial = mysql_query('SELECT * FROM testimonials WHERE show_testimonial = "1"');
				while($selected_testimonial = mysql_fetch_assoc($select_testimonial)){
				
					if($selected_testimonial['author_name']){
						$author_name = $selected_testimonial['author_name'].', <br /> ';	
					}
					else{
						$author_name = "";	
					}
					if($selected_testimonial['author_title']){
						$author_title = $selected_testimonial['author_title'].', ';	
					}
					else{
						$author_title ="";	
					}
					if($selected_testimonial['author_company']){
						$author_company = $selected_testimonial['author_company'];	
					}
					else{
						$author_company ="";	
					}
					
					$testimonials[] = $selected_testimonial['testimonial'].'|#|'.$author_name.$author_title.$author_company;
				}
					
				$count_testimonial = count($testimonials) - 1;
				$random_testimonial = rand(0, $count_testimonial);
				
				$split_testimonial = explode('|#|', $testimonials[$random_testimonial]);	
				
				$full_testimonial = $split_testimonial[0];
				$full_testimonial_author = $split_testimonial[1];	
		}
		
?>