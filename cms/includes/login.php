<?php if(!$_SESSION['loggedIn'] && !$_COOKIE['loggedIn']){ ?>
<form action="index.php?display=login" method="post" name="form" onsubmit="validate(form)">
	<h1>Login</h1>
        <?php
		 if($errors){
			foreach($errors	 as $error){
				echo "* <span class='red'>".$error."</span><br />";	
			}
		 }
		 ?>
    		<table>
        		<tr>
                	<td width="100%" colspan="2"><strong>Enter your username and password to login</strong></td>
                </tr>
                <tr>
            		<td width="33%"><label>Username:<span class="red">*</span></label></td>
    				<td width="66%"><input type="text" name="username" id="username" style="width: 175px;" value="<?php if($errors && $username){ echo $username; }?>"/></td>
            	</tr>
            	<tr>
            		<td><label>Password:<span class="red">*</span></label></td>
       				<td><input type="password" name="password" id="password" style="width: 175px;" value="<?php if($errors && $password){ echo $password; }?>"/></td>
            	</tr>
                <tr>
                	<td width="33%"></td>
            		<td width="66%" style="height: 50px;" valign="bottom"><input type="submit" name="login" value="Login" /></td>
            	</tr>
        	</table>
</form>
<?php 
}else{
 echo 'You are successfully Logged In! Please choose your destination.';	
}
?>

