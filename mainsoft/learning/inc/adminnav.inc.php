
<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%">
	<TR>
		<TD bgcolor="#3E6079" height=22>
		<?
		if(isset($_SESSION['userid'])) {
		?>
		<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 width="100%">
			<TR>

				<TD align=center><a href="main.php?do=system&action=home" class="white">System</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				<TD align=center><a href="main.php?do=cfacility&action=home" class="white">Facility</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				<TD nowrap align=center><a href="main.php?do=category&action=home" class="white">Tutorial</A></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				<TD nowrap align=center><a href="main.php?do=cuser&action=home" class="white">Users</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				 <TD nowrap align=center><a href="main.php?do=sitecontent&action=home" class="white">Site Content</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>
				<TD width=2 background="images/bg_line.gif"></TD>

				<TD nowrap align=center><a href="main.php?do=profile&action=view" class="white">Change Profile</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				<TD nowrap align=center><a href="main.php?do=import&action=home" class="white">Import Excel</a></TD>
				<td><IMG SRC="images/td_line.gif" WIDTH="1" HEIGHT="18" BORDER="0" ALT=""></td>

				<TD align=center><A HREF="main.php?do=logout&action=admin" class=white>Logout</A></TD>
			</TR>
			
		</TABLE>
		<?}else if(isset($_SESSION['facility_admin_id'])) {?>
		<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 width="100%">
			<TR>
				<td width="80%"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td>

				<TD align=center><a href="main.php?do=cfacility&action=home" class="white">Facility</a></TD>
				<td><FONT COLOR="white">|</FONT></td>

				<TD nowrap align=center><a href="main.php?do=cuser&action=home" class="white">Users</a></TD>
				<td><FONT COLOR="white">|</FONT></td>
				
				<TD align=center><A HREF="main.php?do=logout&action=admin" class=white>Logout</A></TD>
			</TR>
			
		</TABLE>
		<?}?>
	</TD>
	</TR>
</TABLE>
