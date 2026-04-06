<?
$msg=$request->getAttribute("message");
$form=$request->getAttribute("form");
/*echo "<PRE>";
var_dump($form);
exit;*/
?>
<HTML>
<HEAD>
<TITLE> Facility Home </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Facility Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						    <td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
						 </tr>
					</TABLE>
					<table cellspacing="5" cellpadding="5" border="0" width="80%">
						<tr>
							<td nowrap width="20%"><B>Name</B>: </td>
							<td width="50%"><?=$form->getname();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Address1</B>: </td>
							<td width="50%"><?=$form->getaddress1();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Address2</B>: </td>
							<td width="50%"><?=$form->getaddress2();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>City</B>: </td>
							<td width="50%"><?=$form->getcity();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>State</B>: </td>
							<td width="50%"><?=$form->getstate();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Zipcode</B>: </td>
							<td width="50%"><?=$form->getzipcode();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Type Facility</B>: </td>
							<td width="50%"><?=$form->gettype_facility();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Contact</B>: </td>
							<td width="50%"><?=$form->getcontact();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Phone</B>: </td>
							<td width="50%"><?=$form->getphone();?></td>
						</tr>
							
						<tr>
							<td nowrap width="20%"><B>Email</B>: </td>
							<td width="50%"><?=$form->getemail();?></td>
						</tr>
						<tr>
							<td nowrap colspan=2><input type="button" value="Go To Back" onclick="javascript:history.go(-1);"></td>
						</tr>
						
					</table>
                   
					
				</TD>

				</TR>

			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

