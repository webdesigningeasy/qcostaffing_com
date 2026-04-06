<?
	$result = $request->getAttribute("result");

	$id				= (isset($result[0]["id"])) ? $result[0]["id"] : "";
	$btn_text		= (isset($result[0]["id"])) ? " Update Skill Group " : " Add Skill Group ";
	$name			= (isset($result[0]["name"])) ? $result[0]["name"] : "";

	$skill_id	= (isset($_REQUEST["skill_id"])) ? $_REQUEST["skill_id"] : "";

?>
<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Add Skill Group...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<TR><TD colspan=2></TD></TR>
</TABLE>
 <script language="javascript" type="text/javascript">
	<!--
	function CheckForm() {
		var doc = document.form;
		if (doc.name.value==""){
			alert("Enter Group Name");
			doc.name.focus();
			return false;
		}
	}
	//-->
	</script>

<form action="main.php?do=skill&action=add_skill_group&skill_id=<?=$skill_id?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
<INPUT TYPE="hidden" name="id" value="<?=$id?>">
<INPUT TYPE="hidden" name="skill_id" value="<?=$skill_id?>">
<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
<tr>
  <td class="bgcolor"><b>Group Name :</b><font color=red>*</font></td>
  <td width="85%"><input class="style" type="text" name="name" style="width:370;" value="<?=$name?>"></td>
</tr>
<TR>
		<TD align=center></TD>
		<TD>
		<INPUT TYPE="submit" name="save" value="<?=$btn_text?>" class="button">
		<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=skill&action=group&skill_id=<?=$skill_id?>'" class="button" class="button">
		<INPUT TYPE="button" name="back" value="Go To Manage Skills" onclick="javascript:window.location='main.php?do=skill&action=home'" class="button" class="button"></TD>
	</TR>

</table>

</form>