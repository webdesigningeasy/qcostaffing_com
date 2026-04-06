<h2>Add New Page</h2>
<form action="index.php?display=page&modify=add_content_page" method="post" name="form" onsubmit="validate(form)">
	<?php
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
	?>
    <div class="form_section">
    	<label>Page Name:<span class="red">*</span></label><br />
    	<input type="text" name="page_name" id="page_name" style="width: 275px; padding: 5px;" value="<?php if($errors && $page_name){ echo $page_name; }?>"/>
        <br />
    	<div class="form_input_description">This is the name that shows up in the navigation menu.</div>
    </div>
    
    <div class="form_section">
    	<label>Page Title:<span class="red">*</span></label><br />
    	<input type="text" name="page_title" id="page_title" style="width: 275px; padding: 5px;" value="<?php if($errors && $page_title){ echo $page_title; }?>"/>
        <br />
    	<div class="form_input_description">Appears at the top of the browser and when displayed in search results.</div>
    </div>
    
    <div class="form_section">
    	<label>Meta Keywords:</label><br />
    	<textarea name="page_keywords" id="page_keywords" style="width: 275px; padding: 5px;"><?php if($errors && $page_keywords){ echo $page_keywords; }?></textarea>
        <br />
    	<div class="form_input_description">These are hidden words associated with the page that help search engines know what the page is about. Separate keywords with commas.</div>
    </div>
    
    <div class="form_section">
    	<label>Meta Description:</label><br />
    	<textarea name="page_description" id="page_description" style="width: 275px; padding: 5px;"><?php if($errors && $page_description){ echo $page_description; }?></textarea>
        <br />
    	<div class="form_input_description">This description shown when your site appears in search engines and directories.</div>
    </div>
    
     <div class="form_section">
    	<label>Parent Page:</label><br />
        <select name="page_parent" id="page_parent" style="width: 285px; padding: 5px;">
        	<option value="">- Choose -</option>
        	<option value="" disabled="disabled">--------- Utility Navigation ---------</option>
            <option value="utility|#|root">- Top Level -</option>
            <?php
			$query_utility  = "SELECT * FROM utility_level_one ORDER BY level_oneListingID ASC";
			$result_utility = mysql_query($query_utility);
			
			while($row_utility = mysql_fetch_assoc($result_utility)){
				echo'<option value="utility|#|1|#|'.$row_utility['level_oneID'].'">'.ucwords($row_utility['level_oneText']).'</option>';	
				
				$query_utility_two  = 'SELECT * FROM utility_level_two WHERE level_oneID = '.$row_utility['level_oneID'].' ORDER BY level_twoListingID ASC';
				$result_utility_two = mysql_query($query_utility_two);
					if(mysql_num_rows($result_utility_two)){
						while($row_utility_two = mysql_fetch_assoc($result_utility_two)){
							echo'<option value="utility|#|2|#|'.$row_utility_two['level_twoID'].'">-- '.ucwords($row_utility_two['level_twoText']).'</option>';	
						}
					}
			}
			?>
            <option value="" disabled="disabled">--------- Main Navigation --------</option>
        	<option value="main|#|root">- Top Level -</option>
		 	<?php
			$query  = "SELECT * FROM nav_level_one ORDER BY level_oneListingID ASC";
			$result = mysql_query($query);
			
			while($row = mysql_fetch_assoc($result)){
				echo'<option value="main|#|1|#|'.$row['level_oneID'].'">'.ucwords($row['level_oneText']).'</option>';	
				
				$query_two  = 'SELECT * FROM nav_level_two WHERE level_oneID = '.$row['level_oneID'].' ORDER BY level_twoListingID ASC';
				$result_two = mysql_query($query_two);
					if(mysql_num_rows($result_two)){
						while($row_two = mysql_fetch_assoc($result_two)){
							echo'<option value="main|#|2|#|'.$row_two['level_twoID'].'">-- '.ucwords($row_two['level_twoText']).'</option>';	
						}
					}
			}
			?>
    	</select>
        <br />
    	<div class="form_input_description">This page will show up in the menus and site structure as being underneath the parent page.</div>
    </div>
    
    <div class="form_section">
    <input type="submit" name="add_page_content" value="Save Changes"/>
    </div>
</form>


