<?php
echo'
<h2>Edit Page Properties</h2>
<form action="index.php?display=page&modify=edit_utility_page_properties&level='.$nav_level.'&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
<input type="hidden" name="level" value="'.$nav_level.'" />
<input type="hidden" name="id" value="'.$nav_id.'" />
';
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
	?>
    <div class="form_section">
    	<label>Page Name:<span class="red">*</span></label><br />
    	<input type="text" name="page_name" id="page_name" style="width: 275px; padding: 5px;" value="<?php echo $page_name; ?>"/>
        <br />
    	<div class="form_input_description">This is the name that shows up in the navigation menu.</div>
    </div>
    
    <div class="form_section">
    	<label>Page Title:<span class="red">*</span></label><br />
    	<input type="text" name="page_title" id="page_title" style="width: 275px; padding: 5px;" value="<?php echo $page_title; ?>"/>
        <br />
    	<div class="form_input_description">Appears at the top of the browser and when displayed in search results.</div>
    </div>
    
    <div class="form_section">
    	<label>Meta Keywords:</label><br />
    	<textarea name="page_keywords" id="page_keywords" style="width: 275px; padding: 5px;"><?php echo $page_keywords; ?></textarea>
        <br />
    	<div class="form_input_description">These are hidden words associated with the page that help search engines know what the page is about. Separate keywords with commas.</div>
    </div>
    
    <div class="form_section">
    	<label>Meta Description:</label><br />
    	<textarea name="page_description" id="page_description" style="width: 275px; padding: 5px;"><?php echo $page_description; ?></textarea>
        <br />
    	<div class="form_input_description">This description shown when your site appears in search engines and directories.</div>
    </div>
    <div class="form_section">
    	<input type="checkbox" name="page_menu_display" value="1"  <?php if($page_menu_display == 1){echo 'checked="checked"';} ?> />
        <label>Display In Menu?</label>
        <br />
    	<div class="form_input_description">If not checked, the page can only be viewed via following a direct link. It won't appear in the menu.</div>
    </div>
    
    <div class="form_section">
    <input type="submit" name="update_page_properties" value="Save Changes"/>
    </div>
</form>