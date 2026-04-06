<div id="main_nav">
<table style="cursor: default;" align="right" width="50%">
	<thead>
    	<th colspan="2" align="left">Key</th>
    </thead>
    <tbody>
	<tr>
    	<td valign="middle" align="left" width="80%">Page Properties</td>
    	<td valign="top" align="right" width="20%"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0;width:24px; height: 24px;" /></td>
    </tr>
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
<h2>Main Navigation</h2>
			<ul id="navigation">
				<?php
				
				$query  = "SELECT * FROM nav_level_one ORDER BY level_oneListingID ASC";
				$result = mysql_query($query);
				
				while($row = mysql_fetch_assoc($result)){
					echo
					'<li id="levelOne_'.$row['level_oneID'].'">
					<table><tr>
					<td width="70%" align="left">'.ucwords($row['level_oneText']).'</td>
					<td width="10%" align="right"><a href="index.php?display=page&modify=edit_content_page_properties&level=1&id='.$row['level_oneID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0;width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=page&modify=edit_content_page&level=1&id='.$row['level_oneID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=page&modify=delete_content_page&level=1&id='.$row['level_oneID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					</tr></table>
					'; 
						$query_two  = 'SELECT * FROM nav_level_two WHERE level_oneID = '.$row['level_oneID'].' ORDER BY level_twoListingID ASC';
						$result_two = mysql_query($query_two);
					
						if(mysql_num_rows($result_two)){
							echo '<ul class="levelTwo">';
							while($row_two = mysql_fetch_assoc($result_two)){
								echo
								'<li id="levelTwo_'.$row_two['level_twoID'].'">
								<table><tr>
								<td width="70%" align="left">'.ucwords($row_two['level_twoText']).'</td>
								<td width="10%" align="right"><a href="index.php?display=page&modify=edit_content_page_properties&level=2&id='.$row_two['level_twoID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								<td width="10%" align="left"><a href="index.php?display=page&modify=edit_content_page&level=2&id='.$row_two['level_twoID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								<td width="10%" align="left"><a href="index.php?display=page&modify=delete_content_page&level=2&id='.$row_two['level_twoID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								</tr></table>
								';
									$query_three  = 'SELECT * FROM nav_level_three WHERE level_twoID = '.$row_two['level_twoID'].' ORDER BY level_threeListingID ASC';
									$result_three = mysql_query($query_three);
									
									if(mysql_num_rows($result_three)){
										echo '<ul class="levelThree">';
										while($row_three = mysql_fetch_assoc($result_three)){
											echo
											'<li id="levelThree_'.$row_three['level_threeID'].'">
											<table><tr>
											<td width="70%" align="left">'.ucwords($row_three['level_threeText']).'</td>
											<td width="10%" align="right"><a href="index.php?display=page&modify=edit_content_page_properties&level=3&id='.$row_three['level_threeID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0;width:24px; height: 24px; cursor:pointer;" /></a></td>
											<td width="10%" align="left"><a href="index.php?display=page&modify=edit_content_page&level=3&id='.$row_three['level_threeID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
											<td width="10%" align="left"><a href="index.php?display=page&modify=delete_content_page&level=3&id='.$row_three['level_threeID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
											</tr></table>
											';
										}
										echo '</ul>';
									}
								echo '</li>';
							}
							echo '</ul>';
						}
					echo'</li>';
				}
				?>
            </ul>
</div>

<h2>Utility Navigation</h2>
<div id="utility_nav">

			<ul id="utility">
				<?php
				
				$query_utility  = "SELECT * FROM utility_level_one ORDER BY level_oneListingID ASC";
				$result_utility = mysql_query($query_utility);
				
				while($row_utility = mysql_fetch_assoc($result_utility)){
					echo
					'<li id="UtilitylevelOne_'.$row_utility['level_oneID'].'">
					<table><tr>
					<td width="70%" align="left">'.ucwords($row_utility['level_oneText']).'</td>
					<td width="10%" align="right"><a href="index.php?display=page&modify=edit_utility_page_properties&level=1&id='.$row_utility['level_oneID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0;width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=page&modify=edit_utility_page&level=1&id='.$row_utility['level_oneID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					<td width="10%" align="left"><a href="index.php?display=page&modify=delete_utility_page&level=1&id='.$row_utility['level_oneID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
					</tr></table>
					'; 
						$query_utility_two  = 'SELECT * FROM utility_level_two WHERE level_oneID = '.$row_utility['level_oneID'].' ORDER BY level_twoListingID ASC';
						$result_utility_two = mysql_query($query_utility_two);
					
						if(mysql_num_rows($result_utility_two)){
							echo '<ul class="UtilitylevelTwo">';
							while($row_utility_two = mysql_fetch_assoc($result_utility_two)){
								echo
								'<li id="UtilitylevelTwo_'.$row_utility_two['level_twoID'].'">
								<table><tr>
								<td width="70%" align="left">'.ucwords($row_utility_two['level_twoText']).'</td>
								<td width="10%" align="right"><a href="index.php?display=page&modify=edit_utility_page_properties&level=2&id='.$row_utility_two['level_twoID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								<td width="10%" align="left"><a href="index.php?display=page&modify=edit_utility_page&level=2&id='.$row_utility_two['level_twoID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								<td width="10%" align="left"><a href="index.php?display=page&modify=delete_utility_page&level=2&id='.$row_utility_two['level_twoID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
								</tr></table>
								';
									$query_utility_three  = 'SELECT * FROM utility_level_three WHERE level_twoID = '.$row_utility_two['level_twoID'].' ORDER BY level_threeListingID ASC';
									$result_utility_three = mysql_query($query_utility_three);
									
									if(mysql_num_rows($result_utility_three)){
										echo '<ul class="UtilitylevelThree">';
										while($row_utility_three = mysql_fetch_assoc($result_utility_three)){
											echo
											'<li id="UtilitylevelThree_'.$row_utility_three['level_threeID'].'">
											<table><tr>
											<td width="70%" align="left">'.ucwords($row_utility_three['level_threeText']).'</td>
											<td width="10%" align="right"><a href="index.php?display=page&modify=edit_utility_page_properties&level=3&id='.$row_utility_three['level_threeID'].'"><img src="images/page_properties.png" alt="Edit Page Properties" title="Edit Page Properties" style="border: 0;width:24px; height: 24px; cursor:pointer;" /></a></td>
											<td width="10%" align="left"><a href="index.php?display=page&modify=edit_utility_page&level=3&id='.$row_utility_three['level_threeID'].'"><img src="images/page_content.png" alt="Edit Page Content" title="Edit Page Content" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
											<td width="10%" align="left"><a href="index.php?display=page&modify=delete_utility_page&level=3&id='.$row_utility_three['level_threeID'].'"><img src="images/page_delete.png" alt="Delete Page" title="Delete Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td>
											</tr></table>
											';
										}
										echo '</ul>';
									}
								echo '</li>';
							}
							echo '</ul>';
						}
					echo'</li>';
				}
				?>
            </ul>
</div>