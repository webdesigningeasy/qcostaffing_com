<?
	$sitecontent_dto = $request->getAttribute("sitecontent_dto");
	
	$result = $request->getAttribute("result");
	$form = $request->getAttribute("form");
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">
<SCRIPT LANGUAGE="JavaScript">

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

		 if (document.userForm_training.code.value=="")
		 {
		    alert ("Please Select Code");
		    document.userForm_training.code.focus();
		    return false;
		 }
    }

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
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
		<BR>
			<TABLE cellspacing="5" cellpadding="5" border="0" width="95%">
				<tr>
					<td align="center" valign=top width="40%">
						<BR>
						<?if (isset($_REQUEST['message'])){
							?>
						<TABLE CELLPADDING=3 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
							<TR>
								<TD> <FONT COLOR="red"><?=$_REQUEST['message']?></FONT></TD>
							</TR>
						</table>
						<?}?>
						<BR>
						<!------------MIDDLE TABEL START HERE---------------->
						<form action="main.php?do=clogin&action=home" method="post" name="userForm_training" onsubmit="return userAccounts_training();">
						 <TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
							 <tr>
								<td class="title">Facility Training</td>
							</tr>
						 </TABLE>
						 <?
						 $tempOff = "Y";
						 if ($tempOff == "Y"){
						?>
							<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER" height="120">
								<TR class="row_white">
									<TD>
										<FONT SIZE="2" COLOR="red">Please click on the button below to access QCO Learning (www.qcolearning.com)</FONT><BR><BR>
										<INPUT type="button" value="QCO Learning" class="button" onclick='window.location="http://www.qcolearning.com"'>
									</TD>
								</TR>
							</table>
						<?
						 }else{
						 ?>
						<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
							<TR class="row_white">
								<TD><B>Login:</B><font class="red">*</font></TD>
								<TD><INPUT name="userid" class="style" value="<?=$form->getuserid()?>"></TD>
							</TR>
							<TR class="light_blue">
								<TD><B>Password:</B><font class="red">*</font></TD>
								<TD><INPUT name="password1" type="password" class="style"></TD>
							</TR>
							<tr class="row_white">
							<td nowrap>Facility code:<font class="red">*</font></td>
							<td><INPUT name="code" type="text" class="style">
							
							</td>
							</tr>
							<TR>
								<TD></TD>
								<TD height="35"><INPUT type="submit" value="Submit" class="button">
								</TD>
							</TR>
							<TR>
								<TD valign=top HEIGHT="25"><TABLE>
									<TR>
										<TD><IMG SRC="../images/key.gif" WIDTH="16" HEIGHT="19" BORDER="0" ALT=""></TD>
										<TD><A HREF="main.php?do=clogin&action=forgot"><B>forgot password?</B></A></TD>
									</TR>
								</TABLE></TD>
								<TD></TD>
							</TR>
						</TABLE>
						</form>
						<?}?>
				   </td>

				   <td align="center" valign=top width="60%">
						<BR><BR>
						<form action="../main.php?do=register&action=login" method="post" name="userForm" onsubmit="return userAccounts();">
							 <TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
								 <tr>
									<td class="title">QCO Contractors</td>
								</tr>
							 </TABLE>
							<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER" height="120">
								<TR class="row_white">
									<TD><B>Login:</B></TD>
									<TD><INPUT name="userid" class="style"></TD>
								</TR>
								<TR class="light_blue">
									<TD><B>Password:</B></TD>
									<TD><INPUT name="password1" type="password" class="style"></TD>
								</TR>
								<TR>
									<TD></TD>
									<TD><INPUT type="submit" name="login" value="Submit" class="button">
									<!-- <BR><BR><A HREF="main.php?do=register&action=account"><B>New Registration</B></A>-->
									</TD>
								</TR>
								<TR>
									<TD valign=top colspan="2" HEIGHT="25"><TABLE>
										<TR>
											<TD><IMG SRC="../images/key.gif" WIDTH="16" HEIGHT="19" BORDER="0" ALT=""></TD>
											<TD><A HREF="../main.php?do=register&action=forgot"><B>forgot password?</B></A></TD>
										</TR>
									</TABLE></TD>
								</TR>
							</TABLE>
							</form>
				   </td>
				</tr>
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

