<? 
//if(isset($_REQUEST['do']))
//$path="";
//else
$path="../";

$msg=$request->getAttribute("message");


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
		    alert ("Please Enter  Password");
		    document.userForm.password.focus();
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
			include_once $path."inc/adminnav.inc.php";
		?>
		
			<TABLE CELLPADDING=0   CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
				<TR>
				<td width="20%"  valign=top align=center>
						<BR>
					<table  CELLPADDING=0 CELLSPACING=0 BORDER=0  height=310 >
						<tr valign="top">
						
							<td  align="right">	 
							<font color="#3E6079">
							  Welcome, <?
							  if(isset( $_SESSION['username'])) echo $_SESSION['username'];
							  else if(isset( $_SESSION['facility_admin_fname'])) echo $_SESSION['facility_admin_fname'].' '.$_SESSION['facility_admin_lname'];
							  
							  ?>		
							</font>
							</td>

						</tr>
					</table>
						
				</td>
				<td  valign=top height=300  bgcolor="#93B0C0" align=center width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td>
					
				<TD valign=top align=center WIDTH="80%">
				<font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font>
				
				<BR><BR><BR>
				<!------------MIDDLE TABEL START HERE---------------->
				
				</TD>
				 
				</TR>

			</TABLE>
            <?include $path."inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td end here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>