<?include_once 'inc/gotohome.php';?>
<?
	$sitecontent_dto=$request->getAttribute("sitecontent_dto");
	$form=$request->getAttribute("form");
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function keypress(id, val){
	getid = document.getElementById(id);
	if (val.length==3){ getid.value = val+ "-"; }
	if (val.length==7){ getid.value = val+ "-"; }
}

function checkform(){
	arr = "name,address1,city,state,zipcode,type_facility,contact,phone,email,security_code";
	fieldName = arr.split(",");
	doc = document.form;
	for (i=0; i<fieldName.length; i++){
		field = eval("doc."+fieldName[i]);
		
		if ((fieldName[i]=="email" || fieldName[i]=="security_code") && field.value==""){
			upperFieldName = fieldName[i].replace('_',' ');			
			alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
			field.focus();
			return false;
		}

		if (fieldName[i]=="phone" && field.value!=""){
			if (field.value.length<12){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.value="";
				field.focus();
				return false;	
			}
			val = field.value;
			explode = val.split("-");
			for (t=0; t<explode.length; t++){
				if (!isNaN(explode[t])==false){
					upperFieldName = fieldName[i].replace('_',' ');	
					alert("Invalid "+ upperFieldName.toUpperCase() +" !");
					field.value="";
					field.focus();
					return false;
				}
			}
		}
		
		if (fieldName[i]=="zipcode" && field.value!=""){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.value="";
				field.focus();
				return false;
			}
		}
		
	}
	if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.form.email.value)){
			return true;
	}
	alert("Invalid email address !");
	document.form.email.focus();
	return false;
	
}
//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
		<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$sitecontent_dto->get_title();?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						
						<form action="main.php?do=facility&action=insert" method="post" name="form" onsubmit="return checkform();">
						
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
										<?=$sitecontent_dto->get_description();?>
									</td> 
								</tr>
							</table>
							<BR>
							<?
								if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
									?>
									<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?
							}else{?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Facility Name:</td>
									<td width="50%"><input type="text" name="name" value="<?=$form->getname()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Address1:</td>
									<td><textarea type="text" name="address1" class="style"><?=$form->getaddress1()?></textarea></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Address2: </td>
									<td><textarea type="text" name="address2" class="style"><?=$form->getaddress2()?></textarea></td>
								</tr>
								<tr class="row_white">
									<td nowrap>City:</td>
									<td><input type="text" name="city" value="<?=$form->getcity()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>State:</td>
									<td><input type="text" name="state" value="<?=$form->getstate()?>" class="style"></td>
									
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code:</td>
									<td><input type="text" name="zipcode" value="<?=$form->getzipcode()?>" maxlength="5" class="style"></td>
									
								</tr>
								<tr class="row_white">
									<td nowrap>Type of Facility:</td>
									<td><input type="text" name="type_facility" value="<?=$form->gettype_facility()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Contact Person:</td>
									<td><input type="text" name="contact" value="<?=$form->getcontact()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Contact Phone: </td>
									<td><input type="text" name="phone" value="<?=$form->getphone()?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="<?=$form->getemail()?>" class="mstyle"></td>
								</tr>
								<?if (isset($_REQUEST["code_message"]) && $_REQUEST["code_message"]!=''){?>
								<tr class="row_white">
									<td nowrap colspan=2 align=center><FONT COLOR=red>Sorry, you have provided an invalid security code.</FONT></td>
								</tr>
								<?}?>
								<tr class="row_white">
									<td nowrap></td>
									<td nowrap>
									<!-- <iframe width="250" height="50" src="../form.php" frameborder="0"></iframe> -->
									<img src="/CaptchaSecurityImages.php?width=100&height=40&characters=5" /></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Enter code as seen in image (case sensitive): <font class="red">*</font></td>
									<td><input id="security_code" name="security_code" type="text"  class="mstyle"/></td>
								</tr>
								
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align=center><input type="submit" name="submit" value="Register"></td>
								</tr>
							</table><BR>
							</form>
							<?}?>
			           </td>
		            </tr>
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

