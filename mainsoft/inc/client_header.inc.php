<?
	$login_array = $request->getAttribute('login_array');
	//var_dump($login_array);exit;
?>
<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER background="../images/client_header_bg.gif" height="68">
	<TR>
		<TD width="20">&nbsp;</TD>
		<TD>
		<?if (isset($_SESSION['client_facility_logo']) && $_SESSION['client_facility_logo']!=''){?>
			<IMG SRC="../logo/<?=$_SESSION['client_facility_logo']?>" HEIGHT="68" BORDER="0" ALT="">
		<?}else{?>
		<IMG SRC="../images/client_qco_logo.gif" WIDTH="281" HEIGHT="68" BORDER="0" ALT="">
		<?}?>
		</TD>
		<TD align=right><IMG SRC="../images/client_competencies.gif" WIDTH="170" HEIGHT="67" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD colspan=3 height="3" bgcolor="#206E98"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD colspan=3 height="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD colspan=3 height="3" bgcolor="#AA0000"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD colspan=3 height="1" bgcolor="#003365"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD colspan=3 height="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>