<?php
echo'
<h2>Delete Testimonial</h2>
<form action="index.php?display=testimonial&modify=delete_testimonial&id='.$nav_id.'" method="post" name="form" onsubmit="validate(form)">
<input type="hidden" name="id" value="'.$nav_id.'" />
';
	$select_delete_query  = 'SELECT * FROM testimonials WHERE testimonialID ="'.$nav_id.'"';
	$select_delete_result = mysql_query($select_delete_query);
	$select_delete_row = mysql_fetch_assoc($select_delete_result);
			
		echo'
		<p>Are you sure you want to delete this testimonial?</p>
		<p><strong class="red">'.ucwords($select_delete_row['testimonial_title']).'</strong></p>';
	?>
    <div class="form_section">
    <input type="submit" name="delete_testimonial" value="Delete"/>
    </div>
</form>


