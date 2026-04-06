<?php
if(array_key_exists('delete_job', $_POST)){
	
	mysql_query('DELETE FROM jobs WHERE jobID = "'.$_POST['id'].'"') or die(mysql_error());  
		
		if(mysql_affected_rows() > 0) {
			header("Location: index.php?display=jobs");
      	}
}
?>

