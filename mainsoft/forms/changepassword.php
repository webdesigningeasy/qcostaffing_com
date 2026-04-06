<?
	$form=$request->getAttribute("form");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/meta_header.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">
<SCRIPT LANGUAGE="JavaScript">

    function userAccounts()
    {
		
		 if (document.userForm.password1.value=="")
		 {
		    alert ("Please Enter your Password");
		    document.userForm.password1.focus();
		    return false;
		 }
		 if (document.userForm.new_password.value=="")
		 {
		    alert ("Please Enter User Name");
		    document.userForm.new_password.focus();
		    return false;
		 }
		 if (document.userForm.confirm_password.value=="")
		 {
		    alert ("Please Enter Confirm Password");
		    document.userForm.confirm_password.focus();
		    return false;
		 }
		 if (document.userForm.confirm_password.value!=document.userForm.new_password.value)
		 {
		    alert ("Your Confirm Password not matched");
			document.userForm.confirm_password.value = "";
		    document.userForm.confirm_password.focus();
		    return false;
		 }
    }
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				//include_once 'inc/left.inc.php';
			?>
		</TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<TD valign=top class="software_content">
		<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%" align="center">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title">Change Password</td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
							<BR><BR>
							<!------------MIDDLE TABEL START HERE---------------->
							<?if (isset($_REQUEST['success'])){
								if (isset($_REQUEST['message'])) echo $_REQUEST['message'];
							}else{?>
							<form action="main.php?do=changepassword&action=insert" method="post" name="userForm" onsubmit="return userAccounts();">
							 <FONT COLOR="red"><B><?if (isset($_REQUEST['message'])) echo $_REQUEST['message'];?></B></FONT>
							<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="75%" CLASS="BORDER" align="center">
								<TR class="row_white">
									<TD><B>Current Password:</B></TD>
									<TD><INPUT name="password1" type="password" class="style" value="<?=$form->getpassword1()?>"></TD>
								</TR>
								<TR class="row_white">
									<TD><B>New Password:</B></TD>
									<TD><INPUT name="new_password" type="password" value="<?=$form->getnew_password()?>" class="style"></TD>
								</TR>
								<TR class="light_blue">
									<TD><B>Confirm Password:</B></TD>
									<TD><INPUT name="confirm_password" type="password" class="style" value="<?=$form->getconfirm_password()?>"></TD>
								</TR>
								<TR HEIGHT="55">
									<TD></TD>
									<TD><INPUT type="submit" name="submit" value="Change Password" class="button"></TD>
								</TR>
							</TABLE>
							</form>
							<?}?>
			           </td>
		            </tr>
	           </table>
			   <BR><BR>
		</TD>
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

