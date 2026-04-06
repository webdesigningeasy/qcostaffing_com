<h2>Edit Side Bar Content</h2>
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
	<form action="index.php?display=secondary&modify=edit_secondary_page&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
	<input type="hidden" name="id" value="'.$nav_id.'" />'; ?>
		<div class="form_section">
    	<label>Title:<span class="red">*</span></label><br />
    	<input type="text" name="title" id="title" style="width: 275px; padding: 5px;" value="<?php if(!$title){ echo $selected_row['page_secondary_title'];}else{ echo $title; }?>"/>
        <br />
    	<div class="form_input_description">Use this title to describe this content</div>
		</div>
        
        
		<div class="form_section">
        <textarea cols="50" id="editor3" name="page_editor" rows="10"><?php if(!$page_editor){ echo $selected_row['page_secondary_content'];}else{ echo stripslashes($page_editor);} ?></textarea>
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
			<input type="submit" name="update_page_content" value="Save Changes" />
        </div>
	</form>