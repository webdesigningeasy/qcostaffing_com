<?php
	$testimonials = array();
	
	$query  = "SELECT * FROM nav_level_one ORDER BY level_oneListingID ASC";
	$result = mysql_query($query);
	
	$UTILITY_query  = "SELECT * FROM utility_level_one ORDER BY level_oneListingID ASC";
	$UTILITY_result = mysql_query($UTILITY_query);
	
	ob_start();
	echo '<option disabled="disabled" value="">-------- Main Navigation --------</option>';
		while($row = mysql_fetch_assoc($result)){
			echo '<option value="'.$row['level_oneLink'].'">'.ucwords($row['level_oneText']).'</option>';
				
				$query_two  = 'SELECT * FROM nav_level_two WHERE level_oneID = '.$row['level_oneID'].' ORDER BY level_twoListingID ASC';
				$result_two = mysql_query($query_two);
					
					if(mysql_num_rows($result_two)){
						while($row_two = mysql_fetch_assoc($result_two)){
							echo '<option value="'.$row_two['level_twoLink'].'">-- '.ucwords($row_two['level_twoText']).'</option>';
									$query_three  = 'SELECT * FROM nav_level_three WHERE level_twoID = '.$row_two['level_twoID'].' ORDER BY level_threeListingID ASC';
									$result_three = mysql_query($query_three);
									
									if(mysql_num_rows($result_three)){
										while($row_three = mysql_fetch_assoc($result_three)){
											echo '<option value="'.$row_three['level_threeLink'].'">---- '.ucwords($row_three['level_threeText']).'</option>';
										}
									}
							}
						}
		}
		echo '<option disabled="disabled" value="">-------- Utility Navigation --------</option>';
		while($UTILITY_row = mysql_fetch_assoc($UTILITY_result)){
			echo '<option value="'.$UTILITY_row['level_oneLink'].'">'.ucwords($UTILITY_row['level_oneText']).'</option>';
				
				$UTILITY_query_two  = 'SELECT * FROM utility_level_two WHERE level_oneID = '.$UTILITY_row['level_oneID'].' ORDER BY level_twoListingID ASC';
				$UTILITY_result_two = mysql_query($UTILITY_query_two);
					
					if(mysql_num_rows($UTILITY_result_two)){
						while($UTILITY_row_two = mysql_fetch_assoc($UTILITY_result_two)){
							echo '<option value="'.$UTILITY_row_two['level_twoLink'].'">-- '.ucwords($UTILITY_row_two['level_twoText']).'</option>';
									$UTILITY_query_three  = 'SELECT * FROM utility_level_three WHERE level_twoID = '.$UTILITY_row_two['level_twoID'].' ORDER BY level_threeListingID ASC';
									$UTILITY_result_three = mysql_query($UTILITY_query_three);
									
									if(mysql_num_rows($UTILITY_result_three)){
										while($UTILITY_row_three = mysql_fetch_assoc($UTILITY_result_three)){
											echo '<option value="'.$UTILITY_row_three['level_threeLink'].'">---- '.ucwords($UTILITY_row_three['level_threeText']).'</option>';
										}
									}
							}
						}
		}
	$page_list = ob_get_contents();
	ob_end_clean();
	
	$page_content  = "SELECT * FROM page_content WHERE page_testimonial != ''";
	$page_results = mysql_query($page_content);
	while($page_selected = mysql_fetch_assoc($page_results)){
		$testimonials[] = $page_selected['page_testimonial'].'|???|'.$page_selected['page_link'].'|???|'.$page_selected['page_level'].'|???|'.$page_selected['page_levelID'];
	}
?>