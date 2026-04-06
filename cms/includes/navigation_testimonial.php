<div id="secondary_nav">
<table style="cursor: default;" align="right" width="50%">
	<thead>
    	<th colspan="2" align="left">Key</th>
    </thead>
    <tbody>
    <tr>
    	<td valign="middle" align="left" width="80%">Edit Testimonial</td>
        <td valign="top" align="right" width="20%"><img src="images/page_content.png" alt="Edit Testimonial" title="Edit Testimonial" style="border: 0; width:24px; height: 24px;" /></td>
   </tr>
   <tr>
   		<td valign="middle" align="left" width="80%">Delete Testimonial</td>
        <td valign="top" align="right" width="20%"><img src="images/page_delete.png" alt="Delete Testimonial" title="Delete Testimonial" style="border: 0; width:24px; height: 24px;" /></td>
    </tr>
    </tbody>
</table>
<br />
<br />
<br />
<br />
<br />
<h2>Testimonials</h2>
			<ul>
				<?php
				
				$query  = "SELECT * FROM testimonials ORDER BY testimonial_title";
				$result = mysql_query($query);
				
				while($row = mysql_fetch_assoc($result)){
					echo
					'<li>
					<table><tr>
					<td width="80%" align="left">'.ucwords($row['testimonial_title']).'</td>
					<td width="10%" align="left"><a href="index.php?display=testimonial&modify=edit_testimonial&id='.$row['testimonialID'].'">
					<img src="images/page_content.png" alt="Edit Testimonial" title="Edit Testimonial" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=testimonial&modify=delete_testimonial&id='.$row['testimonialID'].'">
					<img src="images/page_delete.png" alt="Delete Testimonial" title="Delete Testimonial" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					</tr></table>
					</li>';
				}
				?>
            </ul>
</div>