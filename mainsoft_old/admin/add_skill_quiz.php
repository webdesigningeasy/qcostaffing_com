<?
	$result = $request->getAttribute("result");
	$getAllGroups = $request->getAttribute("getAllGroups");
	
	$id			= (isset($result[0]["id"])) ? $result[0]["id"] : "";
	$btn_text	= (isset($result[0]["id"])) ? " Update Skill Quiz " : " Add Skill Quiz ";
	$skill_id	= (isset($_REQUEST["skill_id"])) ? $_REQUEST["skill_id"] : "";
	$group_id	= (isset($result[0]["group_id"])) ? $result[0]["group_id"] : "";
	$q			= (isset($result[0]["q"])) ? $result[0]["q"] : "";	
?>
<!------------MIDDLE TABEL START HERE---------------->
	<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
		<TR>
			<TD><font size="4">Add Skill Quiz...</font></TD>
			<TD align=right></TD>
		</TR>
		<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
		<TR><TD colspan=2></TD></TR>
	</TABLE>
	 <script language="javascript" type="text/javascript">
		<!--
		function CheckForm() {
			var doc = document.form;
			if (doc.group_id.value==""){
				alert("Select Any group name");
				doc.group_id.focus();
				return false;
			}
			if (doc.q.value==""){
				alert("Enter Question");
				doc.q.focus();
				return false;
			}
			
		}
		//-->
		</script>
		
	
	<form action="main.php?do=skill&action=add_skill_quiz&skill_id=<?=$skill_id?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
	<INPUT TYPE="hidden" name="id" value="<?=$id?>">
	<INPUT TYPE="hidden" name="skill_id" value="<?=$skill_id?>">
	<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
	<tr>	  
	  <td height="10px"></td>
	</tr>
	<tr>
	  <td class="bgcolor"><b>Group Name:</b><font color=red>*</font></td>
	  <td width="85%">
		<select name="group_id">
			<option value="">Select Group
			<?
				for ($i=0; $i<count($getAllGroups); $i++){
			?>
				<option value="<?=$getAllGroups[$i]["id"]?>" <?if($group_id == $getAllGroups[$i]["id"]) echo "selected";?>><?=$getAllGroups[$i]["name"]?>
			<?
				}
			?>
		</select>
	  </td>
	</tr>
	<tr>	  
	  <td height="10px"></td>
	</tr>
	<tr>
	  <td class="bgcolor"><b>Add Question :</b><font color=red>*</font></td>
	  <td width="85%"><input class="style" type="text" name="q" style="width:350;" value="<?=$q?>"></td>
	</tr>
	<tr>	  
	  <td height="10px"></td>
	</tr>
	<TR>
		<TD align=center></TD>
		<TD>
			<INPUT TYPE="submit" name="save" value="<?=$btn_text?>" class="button">
			<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=skill&action=skill_quiz&skill_id=<?=$skill_id?>'" class="button">
			<INPUT TYPE="button" name="back" value="Go To Manage Skills" onclick="javascript:window.location='main.php?do=skill&action=home'" class="button" >
		</TD>
	</TR>
	<tr>	  
	  <td height="10px"></td>
	</tr>
	</table>	
	</form>

