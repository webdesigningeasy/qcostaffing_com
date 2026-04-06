<?php
echo'
<h2>Delete Job</h2>
<form action="index.php?display=jobs&modify=delete_job_page&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
<input type="hidden" name="id" value="'.$nav_id.'" />
';
	$select_delete_query  = 'SELECT * FROM jobs WHERE jobID ="'.$nav_id.'"';
	$select_delete_result = mysql_query($select_delete_query);
	$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
		echo'
		<p>Are you sure you want to delete this job?</p>
		<p><strong class="red">'.ucwords($select_delete_row['job_title']).'</strong></p>';
	?>
    <div class="form_section">
    <input type="submit" name="delete_job" value="Delete"/>
    </div>
</form>


