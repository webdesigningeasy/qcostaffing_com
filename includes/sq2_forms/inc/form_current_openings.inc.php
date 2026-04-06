<?php 
require($_SERVER['DOCUMENT_ROOT'].'/cms/includes/inc/db.php');

//----------- show Job -------------------------------------------- //
	
		$selected_careers = mysql_query('SELECT * FROM jobs WHERE show_job = "1" ORDER BY jobID ASC');
		
		
?>
