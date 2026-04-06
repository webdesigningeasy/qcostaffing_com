<?php
echo'
<h2>Delete Page</h2>
<form action="index.php?display=secondary&modify=delete_secondary_page&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
<input type="hidden" name="id" value="'.$nav_id.'" />
';
	$select_delete_query  = 'SELECT * FROM page_secondary WHERE page_secondaryID ="'.$nav_id.'"';
	$select_delete_result = mysql_query($select_delete_query);
	$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
		echo'
		<p>Are you sure you want to delete this secondary page?</p>
		<p><strong class="red">'.ucwords($select_delete_row['page_secondary_title']).'</strong></p>';
	?>
    <div class="form_section">
    <input type="submit" name="delete_page_content" value="Delete"/>
    </div>
</form>


