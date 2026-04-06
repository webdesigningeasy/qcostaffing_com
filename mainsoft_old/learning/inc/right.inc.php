					<?if (isset($_SESSION["nurse_login_sessionid"]) && isset($_SESSION["nurse_fname_sessionid"]) && $_SESSION["nurse_login_sessionid"] !=""){
					?>
						<table cellspacing="0" height="175" cellpadding="0" width="100%" border="0" bgcolor="#74A5CD">
						<tr><td height="5"></td></tr>
						<tr><td align=center valign=top>
						<TABLE  cellspacing="0" cellpadding="0" width="95%" border="0">
						<TR>
							<TD class="white" colspan=2 height="25"><B>Welcome <FONT SIZE="2" ><I><?=strtoupper($_SESSION["nurse_fname_sessionid"])?></I></FONT></B></TD>
						</TR>
						<!-- <TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD height="20"><A HREF="main.php?do=register&action=modify" class="white"><B>Modify Your Profile</B></A></TD>
						</TR> -->
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD class="white" height="20"><A HREF="main.php?do=changepassword&action=home" class="white"><B>Change Password</B></a></TD>
						</TR>
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD class="white" height="20"><B><A HREF="main.php?do=clientforms&action=home" class="white">Test Link</A></B></TD>
						</TR>
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD class="white" height="20"><A HREF="main.php?do=clientforms&action=home" class="white"><B>Skills Checklist</B></A></TD>
						</TR>
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD class="white" height="20"><A HREF="main.php?do=clientforms&action=home" class="white"><B>Forms</B></a></TD>
						</TR>
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD class="white" height="20"><A HREF="main.php?do=clientschedule&action=home" class="white"><B>Availability</B></a></TD>
						</TR>
						<TR>
							<TD width="15"><IMG SRC="images/arrow.gif" WIDTH="6" HEIGHT="9" BORDER="0" ALT=""></TD>
							<TD height="20"><A HREF="main.php?do=logout&action=nurse"  class="white"><B>Logout</B></A></TD>
						</TR>
						</TABLE>
						</td></tr>
						</table>
					<?
					}
					else{
					?>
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
						<form name="userForm" action="main.php?do=register&action=login" method="post" onsubmit="return userAccounts();">
						<table cellspacing="0" height="125" cellpadding="0" width="100%" border="0" bgcolor="#74A5CD">
						<tr><td height="5"></td></tr>
						<tr valign="top">
							<td align="center" width="42"><IMG height="34" alt="Nurse Login" src="images/icon_login.gif" width="34" border="0" name="icon_login"></td>
							<td colspan="2"><IMG alt="" src="images/text_nurse_sign_in.gif" border="0" name="text_nurse_login"><br><A href="main.php?do=register&action=forgot" class="white">forgot password?</A></td>
						</tr>
						<tr>
							<td align="right" colspan="3"></td>
						</tr>
						<tr>
							<td colspan="3"> &nbsp; &nbsp;<IMG height="15" alt="" src="images/text_username.gif" width="60" border="0" name="text_login"> &nbsp; &nbsp;<input type="text" size="18" name="userid" class="style"></td>
						</tr>
						<tr>
							<td colspan="3"> &nbsp; &nbsp;<IMG height="15" alt="" src="images/text_password.gif" width="60" border="0" name="text_password"> &nbsp; &nbsp;<input type="password" size="18" name="password1" class="style"></td>
						</tr>
						<tr>
							<td align="right" colspan="2">&nbsp;</td>
							<td width="129" align="center"><input name="btnLogin" type="image" id="btnLogin" src="images/button_sign_in.gif" alt="Sign In" width="80" height="17" border="0"></td>
						</tr>
					</table>
					</form>
					<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
						<TR>
							<TD><A HREF="main.php?do=register&action=account"><IMG SRC="images/apply_online_nurses.gif" WIDTH="201" HEIGHT="50" BORDER="0" ALT=""></A></TD>
						</TR>
					</TABLE>
					<?}?>
						
						<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
							<TR>
								<TD><A HREF="main.php?do=facility&action=home"><IMG SRC="images/facility_signup.gif" WIDTH="201" HEIGHT="44" BORDER="0" ALT=""></A></TD>
							</TR>
						</TABLE>