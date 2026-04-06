<?php 
if($_GET['thanks'] == 1){ 
?>
	<script type="text/javascript">
  	$(function() {
		$('#contact_form').html("<div style='color: green; margin-bottom: 30px;' id='message'></div>");
			$('#message').html("<h2>Thank you for joining!</h2>")
			.append('<p><a href="http://development.square2marketing.com/qco/pdfs/6_5_ways_temporary_healthcare_staffing_saves_you_money.pdf" target="_blank">Click Here To Download</a></p>')
			.hide()
			.fadeIn(1500, function() {
				$('#message');
			 });
	});
	</script>
<?php 
}
?>

<div id="contact_form">
	<form method="post" action="index.php?page=email-archives">
        	<?php
            	if($errors){
                        echo '
                            <tr>
                                <td colspan="2">
                                    <fieldset>
                                        <legend>Errors:</legend>';
                                            foreach($errors as $error){
                                                $fixed_error = str_replace('_',' ', $error);
                                                    echo '<strong style="color:red;">'.ucwords($fixed_error).'</strong><br />';
                                            }
                                            echo'
                                    </fieldset>
                                </td>
                            </tr>';
                    }
                    elseif($success){
                        echo '
                            <tr>
                                <td colspan="2">
                                    <strong>Success: </strong> <strong style="color:green;">'.$success.'</strong><br /><br />
                                </td>
                            </tr>';
                    }
                 ?>
            <label for="email">Enter your email address to join:<span class="red">*</span></label><br />
            <input id="email" maxlength="40" name="email" type="text" value="<?php if($errors && $email || $errors && $invalid_email){ echo $email;}?>" />
            <label class="error red" for="email" id="email_error"><br />This field is required.</label>
            <label class="error red" for="email" id="email_error2"><br />Invalid email.</label>
            <br />
            <input type="submit" class="button_email_archive" name="nro_archive" value="Submit" />
	</form>
</div><!--contact_form-->