<?php
echo'
<h2>Delete Page</h2>
<form action="index.php?display=page&modify=delete_utility_page&level='.$nav_level.'&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
<input type="hidden" name="level" value="'.$nav_level.'" />
<input type="hidden" name="id" value="'.$nav_id.'" />
';
		if($nav_level == 1){
			$select_delete_query  = 'SELECT * FROM utility_level_one WHERE level_oneID ="'.$nav_id.'"';
			$select_delete_result = mysql_query($select_delete_query);
			$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
			echo'
			<p>Are you sure you want to delete this page?</p>
			<p><strong class="red">'.ucwords($select_delete_row['level_oneText']).'</strong></p>';
		}
		elseif($nav_level == 2){
			$select_delete_query  = 'SELECT * FROM utility_level_two WHERE level_twoID ="'.$nav_id.'"';
			$select_delete_result = mysql_query($select_delete_query);
			$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
			echo'
			<p>Are you sure you want to delete this page?</p>
			<p><strong class="red">'.ucwords($select_delete_row['level_twoText']).'</strong></p>';
		}
		elseif($nav_level == 3){
			$select_delete_query  = 'SELECT * FROM utility_level_three WHERE level_threeID ="'.$nav_id.'"';
			$select_delete_result = mysql_query($select_delete_query);
			$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
			echo'
			<p>Are you sure you want to delete this page?</p>
			<p><strong class="red">'.ucwords($select_delete_row['level_threeText']).'</strong></p>';
		}
	?>
    <div class="form_section">
    <input type="submit" name="delete_page_content" value="Delete"/>
    </div>
</form>


