<h2>Add New Job</h2>
<form action="index.php?display=jobs&modify=add_job_page" method="post" name="form" onsubmit="validate(form)">
	<?php
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
	?>  
    <div class="form_section">
    	<label>Job Description:<span class="red">*</span></label><br />
    	<input type="text" name="description" id="description" style="width: 275px; padding: 5px;" value="<?php if($errors && $description){ echo $description; }?>"/>
        <br />
        <div class="form_input_description">Use this to add the jobs description</div>
    </div>
    
    <div class="form_section">
    	<label>Job Region:<span class="red">*</span></label><br />
    	<input type="text" name="region" id="region" style="width: 275px; padding: 5px;" value="<?php if($errors && $region){ echo $region; }?>"/>
        <br />
        <div class="form_input_description">Use this to list the location of the job</div>
    </div>
    
    <div class="form_section">
    	<label>Apply to Phone Number:<span class="red">*</span></label><br />
    	<input type="text" name="phone" id="phone" style="width: 275px; padding: 5px;"  value="<?php if($errors && $phone){ echo $phone;}?>" />
        <br />
        <div class="form_input_description">Use this to add the phone number for whoever will recieve these applications</div>
    </div>
    
     <div class="form_section">
     <table cellpadding="0" cellspacing="0" border="0">
     	<tr>
        	<td valign="top" align="left" colspan="3">
            <label>Date Posted:<span class="red">*</span></label>
            </td>
         </tr>
         <tr>
         	<td valign="top">
            <select name="month" id="month" style="width: 110px; padding: 5px;">
                <option value="">--Month--</option>
                <?php
                    $num = 1;
					if(strlen($month) < 2){
						$month = '0'.$month;
					}
                        while($num < 13){
                            if($num < 10){
								if($num == $month){
                                	echo'<option value="0'.$num.'" selected="selected">0'.$num.'</option>';
								} 
								else{
									echo'<option value="0'.$num.'">0'.$num.'</option>';
								}
                            }else{
								if($num == $month){
                                	echo'<option value="'.$num.'" selected="selected">'.$num.'</option>';
								} 
								else{
									echo'<option value="'.$num.'">'.$num.'</option>';
								}
							}
                                            
                            $num = $num + 1;
                        }
                ?>
            </select>
        	</td>
            <td valign="top">
            <select name="day" id="day" style="width: 100px; padding: 5px;">
                <option value="">--Day--</option>
                <?php
                    $num = 1;
					if(strlen($day) < 2){
						$day = '0'.$day;
					}
                        while($num < 32){
                            if($num < 10){
								if($num == $day){
                                	echo'<option value="0'.$num.'" selected="selected">0'.$num.'</option>';
								}else{
									echo'<option value="0'.$num.'">0'.$num.'</option>';	
								}
                            }else{
								if($num == $day){
                                	echo'<option value="'.$num.'" selected="selected">'.$num.'</option>';
								}else{
									echo'<option value="'.$num.'">'.$num.'</option>';	
								}
							}
                                            
                            $num = $num + 1;
                        }
                ?>
            </select>
        	</td>
            <td valign="top">
            <select name="year" id="year" style="width: 100px; padding: 5px;">
                <option value="">--Year--</option>
                <?php
                    $num = 2011;
                        while($num < 2021){
							if($year == $num){
                            	echo'<option value="'.$num.'" selected="selected">'.$num.'</option>';
							}
							else{
								echo'<option value="'.$num.'">'.$num.'</option>';
							}
                                $num = $num + 1;
                        }
                ?>
            </select>
            </td>
         </tr>
         <tr>
         	<td valign="top" colspan="3">
        	<div class="form_input_description">Use this to add the date this job was posted</div>
            </td>
         </tr>
     </table>
    </div>
    
    <div class="form_section">
    	<input type="checkbox" name="show_job" value="1" <?php if($errors && $show_job == 1){ echo 'checked="checked"'; }?> />
        <label>Show Job:</label>
        <br />
        <div class="form_input_description">Use this to add this job to the list of currently open jobs</div>
    </div>
    <div class="form_section">
    	<label>Job Details:<span class="red">*</span></label><br />
        <textarea cols="50" id="editor4" name="details" rows="10"><?php if(!$details){ echo $selected_row['details'];}else{ echo $details;} ?></textarea>
			<script type="text/javascript">
			//<![CDATA[

				// This call can be placed at any point after the
				// <textarea>, or inside a <head><script> in a
				// window.onload event handler.

				// Replace the <textarea id="editor"> with an CKEditor
				// instance, using default configurations.
				CKEDITOR.replace( 'editor4',
				{
        			toolbar : 'MyToolbar',
        			uiColor : '#ccc',
					skin : 'v2',
					height: '350px',
					width: '600px',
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
    </div>

    <div class="form_section">
    <input type="submit" name="add_job_content" value="Save Changes"/>
    </div>
</form>


