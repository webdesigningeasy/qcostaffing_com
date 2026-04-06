<h2>Add Testimonial</h2>
<form action="index.php?display=testimonial&modify=add_testimonial" method="post" name="form" onsubmit="validate(form)">
	<?php
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
	?>
	<div class="form_section">
  		<label>Testimonial Title:<span class="red">*</span></label><br />
    	<input type="text" name="title" id="title" style="width: 275px; padding: 5px;" value="<?php if($errors && $title){ echo $title; }?>"/>
        <br />
    	<div class="form_input_description">Use this title to describe this content</div>
    </div>
    
    <div class="form_section">
  		<label>Author Name:</label><br />
    	<input type="text" name="author_name" id="author_name" style="width: 275px; padding: 5px;" value="<?php if($errors && $author_name){ echo $author_name; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' name</div>
    </div>
    
    <div class="form_section">
  		<label>Author Title:</label><br />
    	<input type="text" name="author_title" id="author_title" style="width: 275px; padding: 5px;" value="<?php if($errors && $author_title){ echo $author_title; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' title</div>
    </div>
    
    <div class="form_section">
  		<label>Author Company:</label><br />
    	<input type="text" name="author_company" id="author_company" style="width: 275px; padding: 5px;" value="<?php if($errors && $author_company){ echo $author_company; }?>"/>
        <br />
    	<div class="form_input_description">Use this to add the authors' company</div>
    </div>
    
    <div class="form_section">
    	<input type="checkbox" name="show_testimonial" value="1" <?php if($errors && $show_testimonial == 1){ echo 'checked="checked"'; }?> />
        <label>Show Testimonial:</label>
        <br />
        <div class="form_input_description">Use this to add the testimonial to the list of rotating testimonials</div>
    </div>
	
	<div class="form_section">
        <textarea cols="50" id="editor3" name="page_editor" rows="10"><?php if(!$page_editor){ echo $selected_row['testimonial'];}else{ echo $page_editor;} ?></textarea>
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
    <input type="submit" name="add_testimonial" value="Save Changes"/>
    </div>
</form>


