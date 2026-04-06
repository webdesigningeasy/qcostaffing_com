<?
	$sitecontent_dto = $request->getAttribute("sitecontent_dto");
	$result = $request->getAttribute("staff");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/meta_header.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">
<SCRIPT LANGUAGE="JavaScript">
	function keypress_security(id, val){
		getid = document.getElementById(id);
		if (val.length==3){ getid.value = val+ "-"; }
		if (val.length==6){ getid.value = val+ "-"; }
	}
    function userAccounts()
    {
		if (document.userForm.lname.value=="")
		 {
		    alert ("Please Enter Last Name");
		    document.userForm.lname.focus();
		    return false;
		 }
		 if (document.userForm.fname.value=="")
		 {
		    alert ("Please Enter First Name");
		    document.userForm.fname.focus();
		    return false;
		 }
		 if (document.userForm.social_security_number.value=="")
		 {
		    alert ("Please Enter Social Security Number");
		    document.userForm.social_security_number.focus();
		    return false;
		 }
		 if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.userForm.email.value)){
			return true;
		}
		alert("Invalid email address !");
		document.userForm.email.focus();
		return false;
    }
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				//include_once 'inc/left.inc.php';
			?>
		</TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<TD valign=top>
		<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%" ALIGN=CENTER>
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title">Nurses forgot password</td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>					
					<!-- 2nd tr start here -->
					<tr>
						<td class="software_content">
						
							<BR>
							<FONT SIZE="2" COLOR="red"><B><?if (isset($_REQUEST['message'])) echo $_REQUEST['message'];?></B></FONT>
							<BR><BR>
							<?if (isset($_REQUEST['success']) && $_REQUEST['success']=="success"){}else{?>
							<!------------MIDDLE TABEL START HERE---------------->
							<form action="main.php?do=register&action=forgot" method="post" name="userForm" onsubmit="return userAccounts();">
							 
							<TABLE CELLPADDING=0 CELLSPACING=2 BORDER=0 WIDTH="100%" CLASS="BORDER">
								<tr class="light_blue">
									<td nowrap width="50%">Last Name: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="lname" value="" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: <font class="red">*</font></td>
									<td><input type="text" name="fname" value="" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Last 4 Social Security Number: <font class="red">*</font></td>
									<td><input type="text" name="social_security_number" value="" id="security_number" maxlength="4" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="" class="mstyle"></td>
								</tr>
								<TR HEIGHT="55">
									<TD></TD>
									<TD><INPUT type="submit" name="login" value="Submit" class="button"></TD>
								</TR>
							</TABLE>
							</form>
							<?}?>
			           </td>
		            </tr>
	           </table>
			   <BR><BR>
		</TD>
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

