<h1>Add/Edit Page</h1>
<?php

if(stristr($display, 'page')){
	echo '<div id="new_page_button"><a href="index.php?display=page&modify=add_content_page">Add Content Page</a></div>
	<div id="ContentLeft">';
	include('navigation_content.php');
	echo '</div><!--ContentLeft-->'; 
}
?>

<div id="ContentRight">
<?php
if(!$modify){
	echo'<p style="margin-top: 0;">
	&larr; Click on a page icon to edit
	<br />
	&larr; Drag and drop a page to re-organize
	</p>';
}
elseif($modify == 'add_content_page'){
	include('add_content_page.php');
}
elseif($modify == 'edit_content_page_properties'){
	include('edit_content_page_properties.php');
}
elseif($modify == 'edit_content_page'){
	include('edit_content_page.php');
}
elseif($modify == 'delete_content_page'){
	include('delete_content_page.php');
}

elseif($modify == 'add_utility_page'){
	include('add_utility_page.php');
}
elseif($modify == 'edit_utility_page_properties'){
	include('edit_utility_page_properties.php');
}
elseif($modify == 'edit_utility_page'){
	include('edit_utility_page.php');
}
elseif($modify == 'delete_utility_page'){
	include('delete_utility_page.php');
}
?>
</div><!--ContentRight-->