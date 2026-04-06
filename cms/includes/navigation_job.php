<div id="secondary_nav">
<table style="cursor: default;" align="right" width="50%">
	<thead>
    	<th colspan="2" align="left">Key</th>
    </thead>
    <tbody>
    <tr>
    	<td valign="middle" align="left" width="80%">Edit Job</td>
        <td valign="top" align="right" width="20%"><img src="images/page_content.png" alt="Edit Job" title="Edit Job" style="border: 0; width:24px; height: 24px;" /></td>
   </tr>
   <tr>
   		<td valign="middle" align="left" width="80%">Delete Job</td>
        <td valign="top" align="right" width="20%"><img src="images/page_delete.png" alt="Delete Job" title="Delete Job" style="border: 0; width:24px; height: 24px;" /></td>
    </tr>
    </tbody>
</table>
<br />
<br />
<br />
<br />
<br />
<h2>Jobs</h2>
			<ul>
				<?php
				
				$query  = "SELECT * FROM jobs ORDER BY jobID ASC";
				$result = mysql_query($query);
				
				while($row = mysql_fetch_assoc($result)){
					echo
					'<li>
					<table><tr>
					<td width="80%" align="left">'.ucwords($row['job_title']).'</td>
					<td width="10%" align="left"><a href="index.php?display=jobs&modify=edit_job_page&id='.$row['jobID'].'">
					<img src="images/page_content.png" alt="Edit Job" title="Edit Job" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=jobs&modify=delete_job_page&id='.$row['jobID'].'">
					<img src="images/page_delete.png" alt="Delete Job" title="Delete Job" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					</tr></table>
					</li>';
				}
				?>
            </ul>
</div>