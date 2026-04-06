<? 
//if(isset($_REQUEST['do']))
//$path="";
//else
$path="../";
?>

<HTML>
<HEAD>
<TITLE> Add Staff </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="<?=$path?>images/style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">

    function userAccounts()
    {
		if (document.userForm.user_id.value=="")
		 {
		    alert ("Please Enter User Name");
		    document.userForm.user_id.focus();
		    return false;
		 }
		 if (document.userForm.password.value=="")
		 {
		    alert ("Please Enter your Password");
		    document.userForm.password.focus();
		    return false;
		 }
    }

	function userAccounts_training()
    {
		if (document.userForm_training.userid.value=="")
		 {
		    alert ("Please Enter User Name");
		    document.userForm_training.userid.focus();
		    return false;
		 }
		 if (document.userForm_training.password1.value=="")
		 {
		    alert ("Please Enter your Password");
		    document.userForm_training.password1.focus();
		    return false;
		 }
    }
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%">
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH="100%" valign=top align=center>
		<?include_once $path."inc/admintop.inc.php"; ?>

		<?
		if(isset($_SESSION['userid'])) {
			include_once $path."inc/adminnav.inc.php";	
		}
		?>
		<BR><BR><BR><BR>
	<TABLE cellspacing="5" cellpadding="5" border="0" width="95%" height="350">
	<tr>
		<td align="center" valign=top>
		<form action="main.php?do=login&action=fadmin" method="post" name="userForm_training" onsubmit="return userAccounts_training();">
			 <TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
				 <tr>
					<td class="title">Facility Administrators</td>
				</tr>
			 </TABLE>
			<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
				<TR>
					<TD colspan=2><FONT COLOR="red"><B><?if (isset($_REQUEST['facililty_message'])) echo $_REQUEST['facililty_message'];?></B></FONT></TD>
				</TR>
				<TR class="row_white">
					<TD><B>Login:</B><font class="red">*</font></TD>
					<TD><INPUT name="userid" class="style" value=""></TD>
				</TR>
				<TR class="light_blue">
					<TD><B>Password:</B><font class="red">*</font></TD>
					<TD><INPUT name="password1" type="password" class="style"></TD>
				</TR>
				<TR>
					<TD></TD>
					<TD height="61"><INPUT type="Submit" value="Submit" class="button"></TD>
				</TR>				
			</TABLE>
			</form>
	   </td>

	   <td align="center" valign=top>
			
			<form action="main.php?do=login" method="post" name="userForm" onsubmit="return userAccounts();">
				 <TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
					 <tr>
						<td class="title">QCO Administrators</td>
					</tr>
				 </TABLE>
				<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER" height="125">
					<TR>
						<TD colspan=2><FONT COLOR="red"><B><?if (isset($_REQUEST['message'])) echo $_REQUEST['message'];?></B></FONT></TD>
					</TR>
					<TR class="row_white">
						<TD><B>Login:</B></TD>
						<TD><INPUT name="user_id" class="style"></TD>
					</TR>
					<TR class="light_blue">
						<TD><B>Password:</B></TD>
						<TD><INPUT name="password" type="password" class="style"></TD>
					</TR>
					<TR>
						<TD></TD>
						<TD><INPUT type="submit" name="login" value="Submit" class="button">
						
						</TD>
					</TR>								
				</TABLE>
				</form>
			   </td>
			</tr>
		   </table>
			
            <?include $path."inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>