<h1>Add/Edit Job</h1>
<?php

if(stristr($display, 'jobs')){
	echo '<div id="new_page_button"><a href="index.php?display=jobs&modify=add_job_page">Add Job</a></div>
	<div id="ContentLeft">';
	include('navigation_job.php');
	echo '</div><!--ContentLeft-->'; 
}
?>

<div id="ContentRight">
<?php
if(!$modify){
	echo'<p style="margin-top: 0;">
	&larr; Click on a page icon to edit
	</p>';
}
elseif($modify == 'add_job_page'){
	include('add_job_page.php');
}
elseif($modify == 'edit_job_page'){
	include('edit_job_page.php');
}
elseif($modify == 'delete_job_page'){
	include('delete_job_page.php');
}
?>
</div><!--ContentRight-->