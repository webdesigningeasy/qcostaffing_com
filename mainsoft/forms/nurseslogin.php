<?
	$sitecontent_dto = $request->getAttribute("sitecontent_dto");
	
	$result = $request->getAttribute("staff");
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
		if (document.userForm.userid.value=="")
		 {
		    alert ("Please Enter User Name");
		    document.userForm.userid.focus();
		    return false;
		 }
		 if (document.userForm.password1.value=="")
		 {
		    alert ("Please Enter your Password");
		    document.userForm.password1.focus();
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
						<td class="title">Welcome Super Staff</td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
							<BR>
							<?if (isset($_REQUEST['message'])){
								?>
							<TABLE CELLPADDING=3 CELLSPACING=2 BORDER=0 WIDTH="75%" CLASS="BORDER">
								<TR>
									<TD> <?=$sitecontent_dto->get_description();?></TD>
								</TR>
							</table>
							<?}?>
							<BR>
							<!------------MIDDLE TABEL START HERE---------------->
							<form action="main.php?do=register&action=login" method="post" name="userForm" onsubmit="return userAccounts();">
							 
							<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="75%" CLASS="border" align="center">
								<TR class="row_white">
									<TD><B>Login:</B></TD>
									<TD><INPUT name="userid" class="style" style="width:150px;"></TD>
								</TR>
								<TR class="light_blue">
									<TD><B>Password:</B></TD>
									<TD><INPUT name="password1" type="password" style="width:150px;"></TD>
								</TR>
								<TR>
									<TD></TD>
									<TD><INPUT type="submit" name="login" value="Submit" class="button">
									<!-- <BR><BR><A HREF="main.php?do=register&action=account"><B>New Registration</B></A>-->
									</TD>
								</TR>
								<TR>
									<TD valign=top HEIGHT="25"><TABLE>
										<TR>
											<TD><IMG SRC="images/key.gif" WIDTH="16" HEIGHT="19" BORDER="0" ALT=""></TD>
											<TD><A HREF="main.php?do=register&action=forgot"><B>forgot password?</B></A></TD>
										</TR>
									</TABLE></TD>
									<TD></TD>
								</TR>
							</TABLE>
							</form>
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

