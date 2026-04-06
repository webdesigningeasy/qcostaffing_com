<ul class="sf-menu">
	<?php
	require("cms/includes/inc/db.php");
	
	$navigation_query = "Select * FROM nav_level_one WHERE level_oneDisplay=1 ORDER BY level_oneListingID ASC";
	$navigation_results = mysql_query($navigation_query) or die('Error, insert query failed');
	
	if(mysql_num_rows($navigation_results)){
		$count = mysql_num_rows($navigation_results);
    	$num = 1;
		
		while($level_one = mysql_fetch_assoc($navigation_results)){
			if($num == $count){$no_border = ' no_border';}else{$no_border = "";}
			
			
			$level_oneID = $level_one['level_oneID'];
			$level_oneLink = $level_one['level_oneLink'];
			$level_oneText = $level_one['level_oneText'];
			
			$navigation_two_query = 'Select * FROM nav_level_two WHERE level_oneID ="'.$level_oneID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
			$navigation_two_results = mysql_query($navigation_two_query) or die('Error, insert query failed');
			
			if(mysql_num_rows($navigation_two_results)){
				if($page == $level_oneLink){
				echo '<li><a class="sf-with-ul active '.$no_border.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a>';
				}
				else{
					$active = '';
					$navigation_twob_query = 'Select * FROM nav_level_two WHERE level_oneID ="'.$level_oneID.'" AND level_twoDisplay=1 ORDER BY level_twoListingID ASC';
					$navigation_twob_results = mysql_query($navigation_twob_query) or die('Error, insert query failed');
					while($level_two_active = mysql_fetch_assoc($navigation_twob_results)){
						$ltl = $level_two_active['level_twoLink'];
						$ltID = $level_two_active['level_twoID'];
						if($page == $ltl){
							$active = 'active';
						}else{
							//test if level three is active
							$navigation_threeb_query = 'Select * FROM nav_level_three WHERE level_twoID ="'.$ltID.'" AND level_threeDisplay=1 ORDER BY level_threeListingID ASC';
							$navigation_threeb_results = mysql_query($navigation_threeb_query) or die('Error, insert query failed');
							while($level_three_active = mysql_fetch_assoc($navigation_threeb_results)){
								$lttl = $level_three_active['level_threeLink'];
								if($page == $lttl){
									$active = 'active';
								}
							}
						}
					}
					
					echo '<li class="'.$no_border.'"><a class="sf-with-ul '.$active.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a>';
				}
				$sub_count = mysql_num_rows($navigation_two_results);
                $sub_num = 1;
				
				echo '<ul>';
				while($level_two = mysql_fetch_assoc($navigation_two_results)){
					if($sub_num == 1){$no_sub_border = ' no_border_top';}else{$no_sub_border = "";}
					
					$level_twoID = $level_two['level_twoID'];
					$level_twoLink = $level_two['level_twoLink'];
					$level_twoText = $level_two['level_twoText'];
					
					$navigation_three_query = 'Select * FROM nav_level_three WHERE level_twoID ="'.$level_twoID.'" AND level_threeDisplay=1 ORDER BY level_threeListingID ASC';
					$navigation_three_results = mysql_query($navigation_three_query) or die('Error, insert query failed');
					
					if(mysql_num_rows($navigation_three_results)){
						echo '<li class="'.$no_sub_border.'"><a class="sf-with-ul" href="index.php?page='.strtolower($level_twoLink).'">'.$level_twoText.'</a>';
						$sub_sub_count = mysql_num_rows($navigation_three_results);
                		$sub_sub_num = 1;
				
						echo '<ul>';
						while($level_three = mysql_fetch_assoc($navigation_three_results)){
							if($sub_sub_num == 1){$no_sub_sub_border = ' no_border';}else{$no_sub_sub_border = "";}
							
							$level_threeID = $level_three['level_threeID'];
							$level_threeLink = $level_three['level_threeLink'];
							$level_threeText = $level_three['level_threeText'];
							
							echo '<li class="'.$no_sub_sub_border.'"><a class="'.$no_sub_sub_border.'" href="index.php?page='.strtolower($level_threeLink).'">'.$level_threeText.'</a></li>';
							$sub_sub_num = $sub_sub_num + 1;
						}
						echo '</ul>';
					}
					else{
						echo '<li class="'.$no_sub_border.'"><a class="'.$no_sub_border.'" href="index.php?page='.strtolower($level_twoLink).'">'.$level_twoText.'</a>';
					}
					echo '</li>';
					$sub_num = $sub_num + 1;
				}
				echo '</ul>';
			}
			else{
				if($page == $level_oneLink){
				echo '<li><a class="active '.$no_border.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a>';
				}
				else{
				echo '<li><a class="'.$no_border.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a>';
				}
			}
			echo '</li>';
			
			$num = $num + 1;
		}
	}
	?>
	</ul>