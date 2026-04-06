<?
$sitecontent_dto=$request->getAttribute("sitecontent_dto");
//echo "<pre>";
//var_dump($sitecontent_dto);
?>
<HTML>
<HEAD>
<TITLE>Contact Us</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function check(){
	email=document.contact.email.value;
	nm=document.contact.name.value;
	if(nm==""){
		alert("Please enter name");
		document.contact.name.focus();
		return false;
	}
	if((email=="")){
		alert("Please enter mail id");
		document.contact.email.focus();
		return false;
	}
	if((email.indexOf("@")==-1) || (email.indexOf(".")==-1)){
		alert("Please enter correct id");
		document.contact.email.focus();
		return false;
	}
	document.contact.submit();
}
//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">
	<!-- header table start here -->
	<?
		include_once 'inc/header.inc.php';
	?>

	<!-- header links start here -->
	<?
		include_once 'inc/nav.inc.php';
	?>

	<!-- Left inc included here-->
	<?
		include_once 'inc/left.inc.php';
	?>
	
	<!-- Main  included here-->
	<td width="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td>
<td width="3"></td>

<!-- second td start here -->
<TD width="575" valign="top" height="400">
	<TABLE cellspacing="0" cellpadding="0" border="0" width="100%">
		<!-- image tr start here -->
		<tr>
			<td class="menu" style="height:40;"><?=$sitecontent_dto->get_title()?></td>
		</tr>
		<!-- image tr end here -->
		<tr><td height="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<!-- 2nd tr start here -->
		<tr>
			<td align="center">
				<table cellspacing="0" cellpadding="0" border="0" width="97%">
					<tr>
						<td width="35%"><?=$sitecontent_dto->get_description()?></td>
					</tr>
					<tr><td height="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
				</table>
			</td>
		</tr>
		<!-- registration row start here -->
			<table cellspacing="0" cellpadding="0" border="0" width="100%">
				<form action="main.php?do=index&action=thanks" method="post" name="contact" onsubmit="return check()">
				<tr>
					<td class="menu" style="height:40;" colspan=2>You can also use the form below to contact us:</td>
				</tr>
				<tr>
					<td width="15%">&nbsp;&nbsp;<b>Name</b></td><td><INPUT TYPE="text" NAME="name"></td>
				</tr>
				<tr>
					<td width="15%">&nbsp;&nbsp;<b>Organisation</b></td><td><INPUT TYPE="text" NAME="organisation"></td>
				</tr>
				<tr>
					<td width="15%">&nbsp;&nbsp;<b>EMail</b></td><td><INPUT TYPE="text" NAME="email"></td>
				</tr>
				<tr>
					<td width="15%">&nbsp;&nbsp;<b>Phone</b></td><td><INPUT TYPE="text" NAME="phone"></td>
				</tr>
				<tr>
					<td width="15%" valign="top">&nbsp;&nbsp;<b>Enquiry</b></td><td><TEXTAREA NAME="enquiry" ROWS="5" COLS=""></TEXTAREA></td>
				</tr>
				<tr>
					<td width="15%" style="padding-top:4;" colspan=2>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;<INPUT TYPE="submit" value="Send" class="button"></td>
				</tr>
				</form>
			</table>

	</TABLE>
</TD>
<!-- second td end here -->
</TR>
</TABLE>
			
	
	<!-- footer table start here -->
	<?
		include_once 'inc/footer.inc.php';
	?>
	<!-- footer table end here -->
</BODY>
</HTML>

