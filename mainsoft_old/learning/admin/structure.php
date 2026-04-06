<HTML>
<HEAD>
<TITLE> Quality Care Options  </TITLE>
<META NAME="Author" CONTENT="Quality Care Options ">
<META NAME="Keywords" CONTENT="Quality Care Options ">
<META NAME="Description" CONTENT="Quality Care Options ">
<link rel="stylesheet" href="../images/style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function show_hide(id){
	if (document.getElementById(id) && document.getElementById(id).style.display=="none"){
		document.getElementById(id).style.display = "block";
	}else{
		document.getElementById(id).style.display = "none";
	}
}
function CheckAll(chk)
{
	for (var i=0;i < document.form.elements.length;i++)
	{
		var e = document.form.elements[i];
		if (e.type == "checkbox")
		{
			e.checked = chk.checked;
		}
	}
}
//-->
</SCRIPT>
<SCRIPT LANGUAGE="JavaScript" src="../js/http_main.js"></SCRIPT>
<script language="JavaScript">
<!--
createLoadingDiv();
//show_box();
//-->
</script>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%">
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH='100%' valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
				<TR>
					<TD valign=top align=center>
					<?include_once "admin/set_inc.php";?>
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

