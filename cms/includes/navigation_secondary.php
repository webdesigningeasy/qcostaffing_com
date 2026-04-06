<div id="secondary_nav">
<table style="cursor: default;" align="right" width="50%">
	<thead>
    	<th colspan="2" align="left">Key</th>
    </thead>
    <tbody>
    <tr>
    	<td valign="middle" align="left" width="80%">Page Content</td>
        <td valign="top" align="right" width="20%"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px;" /></td>
   </tr>
   <tr>
   		<td valign="middle" align="left" width="80%">Page Delete</td>
        <td valign="top" align="right" width="20%"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px;" /></td>
    </tr>
    </tbody>
</table>
<br />
<br />
<br />
<br />
<br />
<h2>Side Bars</h2>
			<ul>
				<?php
				
				$query  = "SELECT * FROM page_secondary ORDER BY page_secondary_title";
				$result = mysql_query($query);
				
				while($row = mysql_fetch_assoc($result)){
					echo
					'<li>
					<table><tr>
					<td width="80%" align="left">'.ucwords($row['page_secondary_title']).'</td>
					<td width="10%" align="left"><a href="index.php?display=secondary&modify=edit_secondary_page&id='.$row['page_secondaryID'].'">
					<img src="images/page_content.png" alt="Edit Secondary Content" title="Edit Secondary Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=secondary&modify=delete_secondary_page&id='.$row['page_secondaryID'].'">
					<img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					</tr></table>
					</li>';
				}
				?>
            </ul>
</div>