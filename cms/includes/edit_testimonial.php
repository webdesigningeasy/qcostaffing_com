<h2>Edit Testimonial</h2>
	<!-- This <div> holds alert messages to be display in the sample page. -->
	<div id="alerts">
		<noscript>
			<p>
				<strong>CKEditor requires JavaScript to run</strong>. In a browser with no JavaScript
				support, like yours, you should still see the contents (HTML data) and you should
				be able to edit it normally, without a rich editor interface.
			</p>
		</noscript>
	</div>
    <?php
	echo'
	<form action="index.php?display=testimonial&modify=edit_testimonial&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
	<input type="hidden" name="id" value="'.$nav_id.'" />'; ?>
		<div class="form_section">
    	<label>Testimonial Title:<span class="red">*</span></label><br />
    	<input type="text" name="title" id="title" style="width: 275px; padding: 5px;" value="<?php if(!$title){ echo $selected_row['testimonial_title'];}else{ echo $title; }?>"/>
        <br />
    	<div class="form_input_description">Use this title to describe this content</div>
		</div>
        
        <div class="form_section">
    	<label>Author Name:</label><br />
    	<input type="text" name="author_name" id="author_name" style="width: 275px; padding: 5px;" value="<?php if(!$author_name){ echo $selected_row['author_name'];}else{ echo $author_name; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' name</div>
		</div>
        
        <div class="form_section">
    	<label>Author Title:</label><br />
    	<input type="text" name="author_title" id="author_title" style="width: 275px; padding: 5px;" value="<?php if(!$author_title){ echo $selected_row['author_title'];}else{ echo $author_title; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' title</div>
		</div>
        
         <div class="form_section">
    	<label>Author Company:</label><br />
    	<input type="text" name="author_company" id="author_company" style="width: 275px; padding: 5px;" value="<?php if(!$author_company){ echo $selected_row['author_company'];}else{ echo $author_company; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' company</div>
		</div>
        
        <div class="form_section">
        <input type="checkbox" name="show_testimonial" value="1" <?php 
		if(!$show_testimonial){ if($selected_row['show_testimonial'] == 1){ echo 'checked="checked"'; } }else{if($show_testimonial == 1){echo 'checked="checked"';} } ?> />
        <label>Show Testimonial:</label>
        <br />
        <div class="form_input_description">Use this to add the testimonial to the list of rotating testimonials</div>        
        </div>

		<div class="form_section">
        <textarea cols="50" id="editor3" name="page_editor" rows="10"><?php if(!$page_editor){ echo $selected_row['testimonial'];}else{ echo stripslashes($page_editor);} ?></textarea>
			<script type="text/javascript">
			//<![CDATA[

				// This call can be placed at any point after the
				// <textarea>, or inside a <head><script> in a
				// window.onload event handler.

				// Replace the <textarea id="editor"> with an CKEditor
				// instance, using default configurations.
				CKEDITOR.replace( 'editor3',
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
			<input type="submit" name="update_testimonial" value="Save Changes" />
        </div>
	</form>