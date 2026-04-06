<table width="550" id="job_table" cellpadding="5" cellspacing="5" border="0">
	<tr>
    	<td id="table_header" valign="top" align="center" colspan="3">Current Jobs</td>
    </tr>
    <tr>
    	<td valign="top" align="left"><strong>Job Description</strong></td>
		<td valign="top" align="left"><strong>Region</strong></td>
		<td valign="top"></td>
	</tr>
<?php
	while($selected_row = mysql_fetch_assoc($selected_careers)){
		$id = $selected_row['jobID'];
		
		$ids[] = $id;
		
		$description = $selected_row['job_title'];
		$region = $selected_row['job_region'];
		$details = $selected_row['details'];
		$email = $selected_row['apply_email'];
		
		
		$split = explode('|#|', $selected_row['post_date']);
		$month = $split[0];
		$day = $split[1];
		$year = $split[2];	
		
		echo'
		<tr>
			<td valign="top">'.$description.'</td>
			<td valign="top">'.$region.'</td>
			<td valign="top" align="right" class="button"><a href="#" onclick="showDetails'.$id.'();">Job Details</a></td>
		</tr>
		<tr>
			<td valign="top" colspan="3">
				<div id="show'.$id.'" class="job_details">
				<strong>Job ID:</strong> '.$id.' <br />
				<strong>Dated:</strong>  '.$month.'/'.$day.'/'.$year.' <br />
				<strong>Description of Job:</strong> '.$description.' <br />
				<br />
				<strong>Details:</strong> <br />
				'.$details.'
				<br />
				<br />
				<strong>Call to Apply:</strong> '.$email.'
				<br />
				<br />
				<a href="#" onclick="closeDetails'.$id.'();">x Close</a>
				</div>
			</td>
		</tr>
		';
	}
	
	
?>
</table>
		
<script type="text/javascript">
<?php
	foreach($ids as $id){
	echo"
		function showDetails$id () {
        	$('#show$id').css('display','block');
        }
        function closeDetails$id () {
        	$('#show$id').css('display','none');
        }
		
		$('#show$id').css('display','none');
		
	";
	}
?>
</script>        