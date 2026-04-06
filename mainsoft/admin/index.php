<? if(isset($_REQUEST['do']))
$path="";
else
$path="../";
?>

<HTML>
<HEAD>
<TITLE> Add Staff </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="<?=$path?>images/admin_style.css" type="text/css">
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
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once $path."inc/admintop.inc.php"; ?>

		<?
		if(isset($_SESSION['userid'])) {
			include_once $path."inc/adminnav.inc.php";	
		}
		?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center><BR><BR><BR>
					<!------------MIDDLE TABEL START HERE---------------->
					<form action="<?=$path?>main.php?do=login" method="post" name="userForm" onsubmit="return userAccounts();">
					   
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0>
						<TR>
							<TD colspan=2><FONT COLOR="red"><B><?if (isset($_REQUEST['message'])) echo $_REQUEST['message'];?></B></FONT></TD>
						</TR>
						<TR>
							<TD><B>Login:</B></TD>
							<TD><INPUT name=user_id class="style"></TD>
						</TR>
	                    <TR>
							<TD><B>Password:</B></TD>
		                    <TD><INPUT name=password type=password class="style"></TD>
						</TR>
						<TR>
							<TD></TD>
		                    <TD><INPUT type="submit" name="login" value="Submit" class="button"></TD>
						</TR>
					</TABLE>
					</form>
				</TD>

				</TR>

			</TABLE>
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