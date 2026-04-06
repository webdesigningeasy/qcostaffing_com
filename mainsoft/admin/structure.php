<?
$print = (isset($_REQUEST["print"]) && $_REQUEST["print"]=="Y") ? true : false;
?>
<HTML>
<HEAD>
<TITLE> Quality Care Options  </TITLE>
<META NAME="Author" CONTENT="Quality Care Options ">
<META NAME="Keywords" CONTENT="Quality Care Options ">
<META NAME="Description" CONTENT="Quality Care Options ">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->
<?if ($print == false){?>
<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>

<?}?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					<?include_once "admin/set_inc.php";?>
					</TD>
				</TR>
			</TABLE>
<?if ($print == false){?>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>
<?}?>
<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

