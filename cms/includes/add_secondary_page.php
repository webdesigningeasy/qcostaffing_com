<h2>Add Side Bar</h2>
<form action="index.php?display=secondary&modify=add_secondary_page" method="post" name="form" onsubmit="validate(form)">
	<?php
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
	?>
	<div class="form_section">
  		<label>Title:<span class="red">*</span></label><br />
    	<input type="text" name="title" id="title" style="width: 275px; padding: 5px;" value="<?php if($errors && $title){ echo $title; }?>"/>
        <br />
    	<div class="form_input_description">Use this title to describe this content</div>
    </div>
	
	<div class="form_section">
        <textarea cols="50" id="editor3" name="page_editor" rows="10"><?php if(!$page_editor){ echo $selected_row['page_content'];}else{ echo $page_editor;} ?></textarea>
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
    <input type="submit" name="add_page_content" value="Save Changes"/>
    </div>
</form>


