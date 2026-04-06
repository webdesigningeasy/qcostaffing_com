<?php 
if($_GET['thanks'] == 1){ 
?>
	<script type="text/javascript">
  	$(function() {
		$('#contact_form').html("<div style='color: green; margin-bottom: 30px;' id='message'></div>");
			$('#message').html("<h2>Contact Form Submitted!</h2>")
			.append("<p>Thanks for contacting us! We'll be back to you shortly.</p>")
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
	<form method="post" action="index.php?page=contact-us">
		<table width="350">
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
            <tr>
                <td valign="top" width="50%"><label for="name">Name:<span class="red">*</span></label></td>
                <td valign="top" width="50%"><input id="name" maxlength="40" name="name" type="text" value="<?php if($errors && $name){ echo $name; }?>" />
                <label class="error red" for="name" id="name_error">This field is required.</label>
                </td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="company">Company:</label></td>
                <td valign="top" width="50%"><input id="company" maxlength="40" name="company" type="text" value="<?php if($errors && $company){ echo $company; }?>" />
                </td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="address">Address:</label></td>
                <td valign="top" width="50%"><input id="address" maxlength="40" name="address" type="text" value="<?php if($errors && $address){ echo $address; }?>" />
                </td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="city">City:</label></td>
                <td valign="top" width="50%"><input id="city" maxlength="40" name="city" type="text" value="<?php if($errors && $city){ echo $city; }?>" /></td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="state">State:</label></td>
                <td valign="top" width="50%"><input id="state" maxlength="40" name="state" type="text" value="<?php if($errors && $state){ echo $state; }?>" /></td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="zip">Zip:<span class="red">*</span></label></td>
                <td valign="top" width="50%"><input id="zip" maxlength="40" name="zip" type="text" value="<?php if($errors && $zip){ echo $zip; }?>" />
                <label class="error red" for="zip" id="zip_error">This field is required.</label>
                </td>
             </tr>
              <tr>
                <td valign="top" width="50%"><label for="email">Email:<span class="red">*</span></label></td>
                <td valign="top" width="50%"><input id="email" maxlength="40" name="email" type="text" value="<?php if($errors && $email || $errors && $invalid_email){ echo $email;}?>" />
                <label class="error red" for="email" id="email_error">This field is required.</label>
                <label class="error red" for="email" id="email_error2">Invalid email.</label>
                </td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="phone">Phone:</label></td>
                <td valign="top" width="50%"><input id="phone" maxlength="40" name="phone" type="text" value="<?php if($errors && $phone){ echo $phone; }?>" />
                </td>
             </tr>
             <tr>
                <td valign="top" width="50%"><label for="referral">How Did You Learn About Quality Care Options?:</label></td>
                <td valign="top" width="50%">
                <select id="referral" name="referral">
                 	<option value="" <?php if(!$_POST || $errors && $referral == ""){ echo 'selected="selected"'; } ?>>you heard of us:</option>
                    <option value="workshop" <?php if($errors && $referral == "workshop"){ echo 'selected="selected"'; } ?>>at a workshop</option>
                    <option value="colleague" <?php if($errors && $referral == "colleague"){ echo 'selected="selected"'; } ?>>from a colleague</option>
                    <option value="search" <?php if($errors && $referral == "search"){ echo 'selected="selected"'; } ?>>by searching online</option>
                    <option value="email" <?php if($errors && $referral == "email"){ echo 'selected="selected"'; } ?>>from an email</option>
                    <option value="print" <?php if($errors && $referral == "print"){ echo 'selected="selected"'; } ?>>in print</option>
                </select>
                </td>
             </tr>
            <tr>
            	<td valign="top" width="50%"><label for="comments">Comments/Questions?:</label></td>
             	<td valign="top" width="50%"><textarea id="comments" name="comments" rows="10" cols="24" ><?php if($errors && $comments){ echo $comments; } ?></textarea></td>
            </tr>
              <tr>
                <td valign="top" width="50%"></td>
                <td valign="top" width="50%"><input type="submit" class="button_contact" name="contact" value="Submit" /></td>
              </tr>
         </table>
	</form>
</div><!--contact_form-->