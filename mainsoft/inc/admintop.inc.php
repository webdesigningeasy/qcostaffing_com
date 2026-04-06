<SCRIPT LANGUAGE="JavaScript">
<!--
function header(path){
	window.location = path;
}

function delete_action(path){
	var status = window.confirm("Are you sure? \n you want to delete");
	if (status){
		window.location=path;
	}
}
//-->
</SCRIPT>

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760>
	<TR>
		<TD width=230 height=4 bgcolor="#4D7088"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width=526 height=4 bgcolor="#83A3B5"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
	<TR><TD height=1 colspan=3><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	<TR><TD height=1 bgcolor="#83A3B5" colspan=3><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
</TABLE>
<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 background="../images/bg.gif" height=67>
	<TR>
		<TD rowspan=3 width=23><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD rowspan=3><FONT SIZE="5" COLOR="#3E6079"><B>Quality Care Options </B></FONT></TD>
	</TR>
	<TR>
		<TD align=right valign=top>
			<?
				if(isset($_SESSION['userid'])){
			?>
			<TABLE>
				<TR>
					<TD><INPUT TYPE="button" class="button" value="Manage Skills" onclick="header('main.php?do=skill&action=home')"></TD>
					<TD><INPUT TYPE="button" class="button" value="Client Facility" onclick="header('main.php?do=cfacility&action=home')"></TD>
					<TD><INPUT TYPE="button" class="button" value="Client User" onclick="header('main.php?do=cuser&action=home')"></TD>
				</TR>
			</TABLE>
			<?}?>
		</TD>
	</TR>
	
</TABLE>

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760>
	<TR><TD height=1 colspan=3><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	<TR><TD height=2 bgcolor="#83A3B5" colspan=3><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	<TR><TD height=1 colspan=3><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
</TABLE>
