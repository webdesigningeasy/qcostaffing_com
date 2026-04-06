<?php
	require("cms/includes/inc/db.php");
	
	$navigation_query = 'Select * FROM nav_level_one WHERE level_oneLink = "'.$page.'" AND level_oneDisplay=1 ORDER BY level_oneListingID ASC';
	$navigation_results = mysql_query($navigation_query) or die('Error, insert query failed');
	
	if(mysql_num_rows($navigation_results)){
		while($level_one = mysql_fetch_assoc($navigation_results)){
			$level_oneID = $level_one['level_oneID'];
			
			$navigation_two_query = 'Select * FROM nav_level_two WHERE level_oneID ="'.$level_oneID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
			$navigation_two_results = mysql_query($navigation_two_query) or die('Error, insert query failed');
			
			if(mysql_num_rows($navigation_two_results)){
				echo '<ul>';
				while($level_two = mysql_fetch_assoc($navigation_two_results)){
					
					$level_twoID = $level_two['level_twoID'];
					$level_twoLink = $level_two['level_twoLink'];
					$level_twoText = $level_two['level_twoText'];
					
					echo '<li><a href="index.php?page='.strtolower($level_twoLink).'">'.$level_twoText.'</a></li>';
				}
				echo '</ul>';
			}
		}
	}
	else{
		$navigation_two_query = 'Select * FROM nav_level_two WHERE level_twoLink = "'.$page.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
		$navigation_two_results = mysql_query($navigation_two_query) or die('Error, insert query failed');
		$level_2 = mysql_fetch_assoc($navigation_two_results);
		
		$level_oneID = $level_2['level_oneID'];
		
		$navigation_2_query = 'Select * FROM nav_level_two WHERE level_oneID ="'.$level_oneID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
		$navigation_2_results = mysql_query($navigation_2_query) or die('Error, insert query failed');
		
		if(mysql_num_rows($navigation_2_results)){
				echo '<ul>';
				while($level_two = mysql_fetch_assoc($navigation_2_results)){
					
					$level_twoLink = $level_two['level_twoLink'];
					$level_twoText = $level_two['level_twoText'];
					
					echo '<li><a href="index.php?page='.strtolower($level_twoLink).'">'.$level_twoText.'</a></li>';
				}
				echo '</ul>';
		}
		else{
			$navigation_three_query = 'Select * FROM nav_level_three WHERE level_threeLink = "'.$page.'" ORDER BY level_threeListingID ASC';
			$navigation_three_results = mysql_query($navigation_three_query) or die('Error, insert query failed');
			$level_3 = mysql_fetch_assoc($navigation_three_results);
				
				$level_twoID = $level_3['level_twoID'];
					
					$navigation_2_query = 'Select * FROM nav_level_two WHERE level_twoID ="'.$level_twoID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
					$navigation_2_results = mysql_query($navigation_2_query) or die('Error, insert query failed');
					
						if(mysql_num_rows($navigation_2_results)){
							while($level_two = mysql_fetch_assoc($navigation_2_results)){
								$level_oneID = $level_two['level_oneID'];
								
								$navigation_two_query = 'Select * FROM nav_level_two WHERE level_oneID ="'.$level_oneID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
								$navigation_two_results = mysql_query($navigation_two_query) or die('Error, insert query failed');
							
								if(mysql_num_rows($navigation_two_results)){
									echo '<ul>';
									while($level_two = mysql_fetch_assoc($navigation_two_results)){
										
										$level_twoID = $level_two['level_twoID'];
										$level_twoLink = $level_two['level_twoLink'];
										$level_twoText = $level_two['level_twoText'];
										
										echo '<li><a href="index.php?page='.strtolower($level_twoLink).'">'.$level_twoText.'</a></li>';
									}
									echo '</ul>';
								}
							}
						}
		}
	}
	?>