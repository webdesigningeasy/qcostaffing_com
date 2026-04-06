<ul>
	<?php
	require("cms/includes/inc/db.php");
	
	$footer_query = "Select * FROM nav_level_one WHERE level_oneDisplay=1 ORDER BY level_oneListingID ASC";
	$footer_results = mysql_query($footer_query) or die('Error, insert query failed');
	
	if(mysql_num_rows($footer_results)){
		$count = mysql_num_rows($footer_results);
    	$num = 1;
		
		while($level_one = mysql_fetch_assoc($footer_results)){
			if($num == $count){$no_border = ' no_border';}else{$no_border = "";}
			
			$level_oneID = $level_one['level_oneID'];
			$level_oneLink = $level_one['level_oneLink'];
			$level_oneText = $level_one['level_oneText'];
			
				if($level_oneLink == 'home' && $page == 'home'){	
				echo '<li class="current"><a class="active" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
				}
				elseif($page == $level_oneLink){
				echo '<li class="current"><a class="active" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
				}
				else{
				echo '<li class="current"><a href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
				}
				
				$num = $num + 1;
		}
	}
		
	$footer_query_utility = "Select * FROM utility_level_one WHERE level_oneDisplay=1 ORDER BY level_oneListingID ASC";
	$footer_results_utility = mysql_query($footer_query_utility) or die('Error, insert query failed');
	
		if(mysql_num_rows($footer_results_utility)){
			$count_utility = mysql_num_rows($footer_results_utility);
			$num = 1;
			
			while($level_one = mysql_fetch_assoc($footer_results_utility)){
				if($num == $count_utility){$no_border_utility = ' no_border';}else{$no_border_utility = "";}
				
				$level_oneID = $level_one['level_oneID'];
				$level_oneLink = $level_one['level_oneLink'];
				$level_oneText = $level_one['level_oneText'];
				
				if(stristr($level_oneLink, 'https:')){
					echo '<li class="current"><a class="'.$no_border_utility.'" href="'.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
				}
				else{
					if($page == $level_oneLink){
					echo '<li class="current"><a class="active '.$no_border_utility.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
					}
					else{
					echo '<li class="current"><a class="'.$no_border_utility.'" href="index.php?page='.strtolower($level_oneLink).'">'.$level_oneText.'</a></li>';
					}
				}
					$num = $num + 1;
			}
		}
	?>
</ul>