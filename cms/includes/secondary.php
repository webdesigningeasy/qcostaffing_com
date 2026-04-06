<h1>Add/Edit Side Bars</h1>
<?php
if(stristr($display, 'secondary')){
 	echo '<div id="new_page_button"><a href="index.php?display=secondary&modify=add_secondary_page">Add Side Bar</a></div>
	<div id="ContentLeft">';
	include('navigation_secondary.php');
	echo '</div><!--ContentLeft-->'; 
}
?>

<div id="ContentRight">
<?php
if(!$modify){
	echo'<p style="margin-top: 0;">
	&larr; Click on a page icon to edit
	</p>
	
	<div id="errors"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0" id="secondary_table">
<thead>
<th align="left">Title</th>
<th align="right">Add/Update Assignments</th>
</thead>
<tbody>';

$num = 1;
$class = 0;
$selected = mysql_query('SELECT * FROM page_secondary');

if(mysql_num_rows($selected)) {
	while ($selected_row = mysql_fetch_assoc($selected)) {
		$id = $selected_row['page_secondaryID'];
		$title = $selected_row['page_secondary_title'];
		$table_id = str_replace(' ','_', $title);
				
			$class++ % 2 ? $even = 'class="even"' : $even = '';
			$choosen_link = array();
			$jquery = array();
					
				foreach($secondary as $sec){
					$split_secondary = explode('|???|', $sec);
					$second = $split_secondary[0];
					$secondary_display_link = $split_secondary[1];
					$secondary_level = $split_secondary[2];
					$secondary_level_id = $split_secondary[3];
						
					if($second == $id){	
						$choosen_link[] = $secondary_display_link;
					}	
				}
						
					echo'
					<tr '.$even.'>
					<td valign="top" width="39%">'.$title.'</td>
					<td valign="top" align="right" width="61%">
					<select name="sync" class="target'.$num.'">
					<option value="">Assign Page</option>
					'.$page_list.'
					</select>
					<br />';
					
					$link_count = count($choosen_link);
					$link_test = 1;
					if($link_count){
						echo'<u>Assigned to Page(s):</u><br /><div class="assigned">
						<table id="'.strtolower($table_id).'">
						';
						
						foreach($choosen_link as $choosen){
							echo '<tr><td valign=top">'.$choosen.'</td><td valign="top"><a class="unset'.$link_test.'" href="index.php?display=secondary"><img src="images/page_delete.png" alt="Remove Page" title="remove Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td></tr>';
							
							$link_test = $link_test + 1;
							$jquery[] = $choosen.'|JQ|'.$id;
						}
						echo '</table></div><br />';
					}
					echo'
					</td>
					</tr>
					<script type="text/javascript">
					$(document).ready(function() {
						$("#ContentRight .target'.$num.'").change(function (a) {
						a.preventDefault();
						
						var str = "";
						var singleValues = $(".target'.$num.'").val();
						str += \'link=\'+singleValues + \'&sync=update\' + \'&secondary='.$id.'\';
						
							$.post("includes/inc/updateDB3.inc.php", str, function(theResponse){
								location.reload();
							});
						});
					});
					</script>
					';
					
					$jqc = 1;
					
					if($link_count){
					foreach($jquery as  $jq){
						$split_jql = explode('|JQ|', $jq);
						$jql = $split_jql[0];
						$jqf = $split_jql[1];
						
						echo'
						<script type="text/javascript">
						$(document).ready(function(){
							$("#ContentRight #'.strtolower($table_id).' .unset'.$jqc.'").click(function(e){
								e.preventDefault();
	
								var str = "";
								str += \'link='.$jql.'\' + \'&sync=unset\' + \'&secondary='.$jqf.'\';
				
								$.post("includes/inc/updateDB3.inc.php", str, function(theResponse){
								location.reload();
								});
							});
						 });
						 ';
						 $jqc = $jqc + 1;
						 
						 echo '</script>';
					}
					}
				$num = $num + 1;
			}
	echo'
	</tbody>
	</table>';	
}else{
	echo '
	<tr class="even">
	<td valign="top" colspan="4" width="100%" align="center">Please Add a Side Bar.</td>
	</tr>
	</tbody>
	</table>';	
}
}
if($modify == 'add_secondary_page'){
	include('add_secondary_page.php');
}
elseif($modify == 'edit_secondary_page'){
	include('edit_secondary_page.php');
}
elseif($modify == 'delete_secondary_page'){
	include('delete_secondary_page.php');
}
?>
</div><!--ContentRight-->