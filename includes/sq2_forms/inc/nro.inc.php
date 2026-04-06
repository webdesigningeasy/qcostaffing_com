<?php

if(array_key_exists('nro', $_POST)){
	if($_POST['email_address'] != ''){
		$email_address = $_POST['email_address'];
		
		if(!eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email_address)) {
			$nro_errors = "Please enter a valid Email Address";
		}	
	}
	else{	
		$nro_errors = 'Please enter an Email Address';	
	}
		
		if(!$nro_errors){
			
			$subject = 'Your Marketing Machine is Working';
			$title = '6.5 Ways Temporary Healthcare Staffing Saves You Money!';
			$client = 'Quality Care Options';
			$logo = 'http://development.square2marketing.com/qco/images/design/qco-logo.jpg';
			$logo_width = '356';
			$logo_height= '78';
			$customer_or_client = 'client';
			
			$signup_post = 80171;
			$emma_account_id = 42890;
			$username = 'qcoRemote';
			$password = 'Letmein1!';
			
			$post = 'signup_post='.$signup_post;
			$post .= '&emma_account_id='.$emma_account_id;
			$post .= '&username='.$username;
			$post .= '&password='.$password;
			$post .= '&group[8115677]=1';
			$post .= '&emma_member_email='.$email_address;
			$post .= '&no_confirm=1';
		
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL,"https://app.e2ma.net/app/view:RemoteSignup");
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
			$response_code = curl_exec ($ch);
			curl_close ($ch);
			
			# Setup mime boundary
			$mime_boundary = 'Multipart_Boundary_x'.md5(time()).'x';
			
			$headers  = "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: multipart/alternative; boundary=\"$mime_boundary\"\r\n";
			$headers .= "Content-Transfer-Encoding: 7bit\r\n";
			
			$message = "This is a multi-part message in mime format.\n\n";

			# Add in plain text version
			$message.= "--$mime_boundary\n";
			$message.= "Content-Type: text/plain; charset=\"charset=us-ascii\"\n";
			$message.= "Content-Transfer-Encoding: 7bit\n\n";
			$message.= "
Your Marketing Machine is Working


Congratulations $client! This new contact just came in through your website:
$email_address downloaded your NRO - $title
			
You may be asking yourself, \"now what?\"
			
$email_address has automatically been added to your email campaign list, but they still need a little extra care and attention to get to know, like and trust your company.
			
Like seedlings, new contacts like $email_address need to be nurtured if they are to grow into loyal $customer_or_client. 
With the right approach, this new contact could turn into your biggest $customer_or_client.
			
That's where lead nurturing campaigns come in. If you haven't started using a lead nurturing campaign yet, copy this link into your browser: http://www.square2marketing.com/lead_nuturing for 
five easy and remarkable tips to help you continue the conversation and convert this new contact into a satisfied $customer_or_client.
			
Congratulations again. Your Square 2 Marketing consultant will follow up with you to review all of this week's sales successes on your next bi-weekly status call.
			";
			$message.= "\n\n";
			
			# Add in HTML version
			$message.= "--$mime_boundary\n";
			$message.= "Content-Type: text/html; charset=\"UTF-8\"\n";
			$message.= "Content-Transfer-Encoding: 7bit\n\n";
			$message .= "
<html>
<head>
  <title>Your Marketing Machine is Working</title>
</head>
<body style=\"margin:0; padding: 0; background: #fff;\">
  <table cellspacing=\"0\" cellspacing=\"0\" border=\"0\" width=\"600\" height=\"600\" align=\"center\" style=\"border: solid 1px #999; background: #eaeaf4; padding: 10px;\">
  	<tr>
		<td valign=\"top\">
			<p style=\"margin: 10px; padding: 0;\">
			<img src=\"$logo\" alt=\"$client\" width=\"$logo_width\" height=\"$logo_height\" />
			</p>
		</td>
	</tr>
	<tr>
		<td valign=\"top\">
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666; \">
				Congratulations $client! This new contact just came in through your website:
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666;\">
				<a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a> downloaded your NRO - $title
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				You may be asking yourself, \"now what?\"
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				<a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a>  has automatically been added to your email campaign list, but they still need 
				a little extra care and attention to get to know, like and trust your company.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				Like seedlings, new contacts like <a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a> need to be nurtured if they are to grow into loyal $customer_or_client. 
				With the right approach, this new contact could turn into your biggest $customer_or_client.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666;\">
				That's where lead nurturing campaigns come in. If you haven't started using a lead nurturing campaign yet, <a href=\"http://www.square2marketing.com/lead_nuturing\" style=\"text-decoration: none; font-weight: bold; color: #333;\">click here</a> for 
				five easy and remarkable tips to help you continue the conversation and convert this new contact into a satisfied $customer_or_client.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666; \">
				Congratulations again. Your Square 2 Marketing consultant will follow up with you to review all of this week's sales successes on your next bi-weekly status call.
			</p>
		</td>
	</tr>
  </table>
</body>
</html>
";
	
		$message.= "\n\n";
		$message.= "--$mime_boundary--\n"; # <-- Notice trailing --, required to close email body for mime's

		# Finish off headers
		$to = "<QCOe_web@QCOstaffing.com>";
		$headers .= 'To: <mcteam@square2marketing.com>' . "\r\n";
		$headers .= 'From: <qco@square2marketing.com>' . "\r\n";
		$headers .= "X-Sender-IP: $_SERVER[SERVER_ADDR]\r\n";
		$headers .= 'Date: '.date('n/d/Y g:i A')."\r\n";

			
			if(mail($to,$subject,$message,$headers)) {
				$filename = '6_5_ways_temporary_healthcare_staffing_saves_you_money.pdf';
        		$path = $_SERVER['DOCUMENT_ROOT'].'/pdfs';
        		$filepath = $path."/".$filename;
				$mimeType = 'application/pdf';
				
					if (!file_exists($filepath) || !is_readable($filepath)) {
						$nro_errors = "Try again there was a problem with your download.";
					}
					
					header("Content-Type: " . $mimeType);
					header("Content-Disposition: attachment; filename=\"$filename\"");
					header('Expires: ' . gmdate('D, d M Y H:i:s', gmmktime() - 3600) . ' GMT');
					header("Content-Length: " . filesize($filepath));
					// If you wish you can add some code here to track or log the download
					
					// Special headers for IE 6
					header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
					header('Pragma: public');
					$fp = fopen($filepath, "r");
					fpassthru($fp);
					
			}else{
				$nro_errors = "Try again there was a problem with your download.";
			}
		}
}

elseif(array_key_exists('nro_archive', $_POST)){
	if($_POST['email'] != ''){
		$email_address = $_POST['email'];
		
		if(!eregi("^[_a-z0-9-]+(\.[_a-z0-9-]+)*@[a-z0-9-]+(\.[a-z0-9-]+)*(\.[a-z]{2,3})$", $email_address)) {
			$nro_errors = "Please enter a valid Email Address";
		}	
	}
	else{	
		$nro_errors = 'Please enter an Email Address';	
	}
		
		if(!$nro_errors){
			
			$subject = 'Your Marketing Machine is Working';
			$title = '6.5 Ways Temporary Healthcare Staffing Saves You Money!';
			$client = 'Quality Care Options';
			$logo = 'http://development.square2marketing.com/qco/images/design/qco-logo.jpg';
			$logo_width = '356';
			$logo_height= '78';
			$customer_or_client = 'client';
			
			$signup_post = 80171;
			$emma_account_id = 42890;
			$username = 'qcoRemote';
			$password = 'Letmein1!';
			
			$post = 'signup_post='.$signup_post;
			$post .= '&emma_account_id='.$emma_account_id;
			$post .= '&username='.$username;
			$post .= '&password='.$password;
			$post .= '&group[8115677]=1';
			$post .= '&emma_member_email='.$email_address;
			$post .= '&no_confirm=1';
		
			$ch = curl_init();
			curl_setopt($ch, CURLOPT_URL,"https://app.e2ma.net/app/view:RemoteSignup");
			curl_setopt($ch, CURLOPT_POST, 1);
			curl_setopt($ch, CURLOPT_POSTFIELDS, $post);
			curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
			curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, FALSE);
			$response_code = curl_exec ($ch);
			curl_close ($ch);
			
			# Setup mime boundary
			$mime_boundary = 'Multipart_Boundary_x'.md5(time()).'x';
			
			$headers  = "MIME-Version: 1.0\r\n";
			$headers .= "Content-Type: multipart/alternative; boundary=\"$mime_boundary\"\r\n";
			$headers .= "Content-Transfer-Encoding: 7bit\r\n";
			
			$message = "This is a multi-part message in mime format.\n\n";

			# Add in plain text version
			$message.= "--$mime_boundary\n";
			$message.= "Content-Type: text/plain; charset=\"charset=us-ascii\"\n";
			$message.= "Content-Transfer-Encoding: 7bit\n\n";
			$message.= "
Your Marketing Machine is Working


Congratulations $client! This new contact just came in through your website:
$email_address downloaded your NRO - $title
			
You may be asking yourself, \"now what?\"
			
$email_address has automatically been added to your email campaign list, but they still need a little extra care and attention to get to know, like and trust your company.
			
Like seedlings, new contacts like $email_address need to be nurtured if they are to grow into loyal $customer_or_client. 
With the right approach, this new contact could turn into your biggest $customer_or_client.
			
That's where lead nurturing campaigns come in. If you haven't started using a lead nurturing campaign yet, copy this link into your browser: http://www.square2marketing.com/lead_nuturing for 
five easy and remarkable tips to help you continue the conversation and convert this new contact into a satisfied $customer_or_client.
			
Congratulations again. Your Square 2 Marketing consultant will follow up with you to review all of this week's sales successes on your next bi-weekly status call.
			";
			$message.= "\n\n";
			
			# Add in HTML version
			$message.= "--$mime_boundary\n";
			$message.= "Content-Type: text/html; charset=\"UTF-8\"\n";
			$message.= "Content-Transfer-Encoding: 7bit\n\n";
			$message .= "
<html>
<head>
  <title>Your Marketing Machine is Working</title>
</head>
<body style=\"margin:0; padding: 0; background: #fff;\">
  <table cellspacing=\"0\" cellspacing=\"0\" border=\"0\" width=\"600\" height=\"600\" align=\"center\" style=\"border: solid 1px #999; background: #eaeaf4; padding: 10px;\">
  	<tr>
		<td valign=\"top\">
			<p style=\"margin: 10px; padding: 0;\">
			<img src=\"$logo\" alt=\"$client\" width=\"$logo_width\" height=\"$logo_height\" />
			</p>
		</td>
	</tr>
	<tr>
		<td valign=\"top\">
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666; \">
				Congratulations $client! This new contact just came in through your website:
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666;\">
				<a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a> downloaded your NRO - $title
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				You may be asking yourself, \"now what?\"
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				<a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a>  has automatically been added to your email campaign list, but they still need 
				a little extra care and attention to get to know, like and trust your company.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif;color: #666; \">
				Like seedlings, new contacts like <a href=\"mailto:$email_address\" target=\"blank\" style=\"color: #333; text-decoration: none; font-weight: bold;\">$email_address</a> need to be nurtured if they are to grow into loyal $customer_or_client. 
				With the right approach, this new contact could turn into your biggest $customer_or_client.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666;\">
				That's where lead nurturing campaigns come in. If you haven't started using a lead nurturing campaign yet, <a href=\"http://www.square2marketing.com/lead_nuturing\" style=\"text-decoration: none; font-weight: bold; color: #333;\">click here</a> for 
				five easy and remarkable tips to help you continue the conversation and convert this new contact into a satisfied $customer_or_client.
			</p>
			
			<p style=\"margin: 10px 20px 10px 20px; padding: 0; font-family: Arial, Helvetica, sans-serif; color: #666; \">
				Congratulations again. Your Square 2 Marketing consultant will follow up with you to review all of this week's sales successes on your next bi-weekly status call.
			</p>
		</td>
	</tr>
  </table>
</body>
</html>
";
	
		$message.= "\n\n";
		$message.= "--$mime_boundary--\n"; # <-- Notice trailing --, required to close email body for mime's

		# Finish off headers
		$to = "<QCOe_web@QCOstaffing.com>";
		$headers .= 'To: <mcteam@square2marketing.com>' . "\r\n";
		$headers .= 'From: <qco@square2marketing.com>' . "\r\n";
		$headers .= "X-Sender-IP: $_SERVER[SERVER_ADDR]\r\n";
		$headers .= 'Date: '.date('n/d/Y g:i A')."\r\n";

			
			if(mail($to,$subject,$message,$headers)) {
					header("Location: index.php?page=email-archives&thanks=1");
			}else{
				$nro_errors = "Try again there was a problem with your download.";
			}
		}
}
?>