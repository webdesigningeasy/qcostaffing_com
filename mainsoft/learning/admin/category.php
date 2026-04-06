<?
$form=$request->getAttribute("form");
$msg = '';
if (isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];

?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function checkform(){
	obj = document.form;
	if (obj.name.value==''){
		alert("Enter Category Name");
		obj.name.focus();
		return false;
	}
}
//-->
</SCRIPT>
<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Category ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
	 </tr>
</TABLE>
<?
if (isset($_REQUEST['id']) && $_REQUEST['id']!=''){
	$id = $_REQUEST['id'];
?>
<form action="main.php?do=category&action=update" method="post" name="form" onsubmit="return checkform();"  enctype="multipart/form-data">
<input type="hidden" name="id" value="<?=$id?>">
<?}else{?>
<form action="main.php?do=category&action=save" method="post" name="form" onsubmit="return checkform();" enctype="multipart/form-data">
<?}?>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="light_blue">
		<td nowrap>Category Name:</td>
		<td width="100%"><input type="text" name="name" value="<?=$form->getname()?>" class="style"></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>Hours:</td>
		<td width="100%"><input type="text" name="hours" value="<?=$form->gethours()?>" class="style"></td>
	</tr>
</table>
<BR>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="row_white">
		<td nowrap><input type="submit" value="Submit"></td>
	</tr>
</table><BR>
</form>