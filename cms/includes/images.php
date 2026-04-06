<h1>Images</h1>

<div id="ContentLeft">
<h3>Upload New Image</h3>
	<div id="upload_image">
	<form action="index.php?display=images" method="post" enctype="multipart/form-data">
            <?php
             if($errors){
                foreach($errors	as $error){
                    echo "* <span class='red'>".$error."</span><br />";	
                }
             }
             ?>
               <label>Send it to the server<span class="red">*</span></label>
               <input type="file" name="picture" /><br /><br />
               <table>
               <tr>
               <td valign="top">
               <input type="submit" name="add_image" value="Send To Server" />
               </td>
               <td valign="top">
               <input type="submit" onclick="CKEDITOR.tools.callFunction(3, this); return false;" value="Browse Server" />
        </td>
        </tr>
        </table>
        </form>
	</div>
	
    <div id="editor2"></div>
		<script type="text/javascript">
			//<![CDATA[

				// This call can be placed at any point after the
				// <textarea>, or inside a <head><script> in a
				// window.onload event handler.

				// Replace the <textarea id="editor"> with an CKEditor
				// instance, using default configurations.
				CKEDITOR.replace( 'editor2',
				{
        			toolbar : 'MyToolbar2',
        			uiColor : '#ccc',
					skin : 'v2',
					height: '0px',
					enterMode		: Number(2),
					shiftEnterMode	: Number(1),
					
					filebrowserBrowseUrl : 'ckfinder/ckfinder.html',
					filebrowserImageBrowseUrl : 'ckfinder/ckfinder.html?type=Images',
					filebrowserFlashBrowseUrl : 'ckfinder/ckfinder.html?type=Flash',
					filebrowserUploadUrl : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Files',
					filebrowserImageUploadUrl : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Images',
					filebrowserFlashUploadUrl : 'ckfinder/core/connector/php/connector.php?command=QuickUpload&type=Flash',
					filebrowserWindowWidth : '1000',
					filebrowserWindowHeight : '700'

    			});

			//]]>
		</script>
</div><!--ContentLeft-->

<div id="ContentRight">
<div id="errors"></div>
<table width="100%" border="0" cellpadding="0" cellspacing="0" id="image_table">
<thead>
<th align="left">Filename</th>
<th align="left">View</th>
<th align="left">Delete</th>
<th align="right">Add/Update Assignments</th>
</thead>
<tbody>
<?php

$num = 1;
$class = 0;
if(is_dir($my_root.$s_dirs)) {
	if($dh = opendir($my_root.$s_dirs)) {
		while (($file = readdir($dh)) !== false) {
			if(filetype($my_root.$s_dirs.$file) != 'dir'){
				$filename = $file;
				$class++ % 2 ? $even = 'class="even"' : $even = '';
				$choosen_link = array();
				$jquery = array();
				
					
					foreach($images as $image){
						$split_image = explode('|???|', $image);
						$image = $split_image[0];
						$image_display_link = $split_image[1];
						$image_level = $split_image[2];
						$image_level_id = $split_image[3];
						
						if($image == $filename){	
							$choosen_link[] = $image_display_link;
						}
					}
						
					echo'
					<tr '.$even.'>
					<td valign="top" width="25%">'.$filename.'</td>
					<td valign="top" width="12%"><a href="'.$s_dirs.$filename.'" rel="view" title="//'.$filename.'">View</a></td>
					<td valign="top" width="12%"><a class="delete'.$num.'" href="index.php?display=images">Delete</a></td>
					<td valign="top" align="right" width="41%">
					<select name="sync" class="target'.$num.'">
					<option value="">Assign Page</option>
					'.$page_list.'
					</select>
					<br />';
					
					$link_count = count($choosen_link);
					$link_test = 1;
					if($link_count){
						echo'<u>Assigned to Page(s):</u><br /><div class="assigned">
						<table id="image_'.$num.'">
						';
						
						foreach($choosen_link as $choosen){
							echo '<tr><td valign=top">'.$choosen.'</td><td valign="top"><a class="unset'.$link_test.'" href="index.php?display=images"><img src="images/page_delete.png" alt="Remove Page" title="remove Page" style="border: 0; width:24px; height: 24px; cursor:pointer;" /></a></td></tr>';
							
							$link_test = $link_test + 1;
							$jquery[] = $choosen.'|JQ|'.$filename;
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
						str += \'link=\'+singleValues + \'&sync=update\' + \'&file='.$filename.'\';
							
							$.post("includes/inc/update_images_db.inc.php", str, function(theResponse){
							location.reload();
							});
						});
					});
					</script>
					
					<script type="text/javascript">
					$(document).ready(function() {
						$("#ContentRight .delete'.$num.'").click(function(e) {
							e.preventDefault();
							CheckAlert();
							jAlert("confirm", "Are you sure you want to delete the file " + "'.$filename.'" + "", "Confirm", function(r) {
								if (r == true) {                                                       
									var str = "";
									str += \'link='.$num.'\' + \'&sync=delete\' + \'&file='.$filename.'\';
									
									$.post("includes/inc/update_images_db.inc.php", str, function(theResponse){
									location.reload();
									});
								}
							});
						});
							
							function CheckAlert() {
								var alertData = $("#HiddenFieldAlert");
					
								if (alertData.val()) {
									var alertDataArray = alertData.val().split(";")
									jAlert(alertDataArray[0], alertDataArray[1], alertDataArray[2], null);
									alertData.val();
								}
							}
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
							$("#ContentRight #image_'.$num.' .unset'.$jqc.'").click(function(b){
								b.preventDefault();
	
								var str = "";
								str += \'link='.$jql.'\' + \'&sync=unset\' + \'&file='.$jqf.'\';
				
								$.post("includes/inc/update_images_db.inc.php", str, function(theResponse){
								location.reload();
								});
							});
						 });
						 ';
						 $jqc = $jqc + 1;
						 
						 echo '</script>';
					}
					}
					
				}
				$num = $num + 1;
			}
			if($num < 4){
				echo '
				<tr class="even">
					<td valign="top" colspan="4" width="100%" align="center">Please Upload an Image.</td>
				</tr>';	
			}
	}
	@closedir($dh);
	
}
?>
</tbody>
</table>
</div><!--ContentRight-->