<?
	$result = $request->getAttribute("result");

	$id				= (isset($result[0]["id"])) ? $result[0]["id"] : "";
	$btn_text		= (isset($result[0]["id"])) ? " Update Skill " : " Add Skill ";
	$title			= (isset($result[0]["title"])) ? $result[0]["title"] : "";
	$description	= (isset($result[0]["description"])) ? $result[0]["description"] : "";

?>
<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Add Skill...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<TR><TD colspan=2></TD></TR>
</TABLE>
 <script language="javascript" type="text/javascript">
	<!--
	function CheckForm() {
		var doc = document.form;
		if (doc.title.value==""){
			alert("Enter Title");
			doc.title.focus();
			return false;
		}
	}
	//-->
	</script>

<form action="main.php?do=skill&action=insert" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
<INPUT TYPE="hidden" name="id" value="<?=$id?>">
<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
<tr>
  <td class="bgcolor"><b>Title :</b><font color=red>*</font></td>
  <td width="85%"><input class="style" type="text" name="title" style="width:350;" value="<?=$title?>"></td>
</tr>
<tr>
  <td class="bgcolor" height=22 valign=top><b>Description :</b><font color=red>*</font></td>
  
</tr>
<tr>
  <td colspan=4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;


	<?
			include ("admin/fckeditor.php");

			$sBasePath = 'admin/';

			$oFCKeditor = new FCKeditor("description1") ;
			$oFCKeditor->BasePath = $sBasePath ;

			$oFCKeditor->Value = $description;
			$oFCKeditor->Create() ;
		?>
  </td>
</tr>
<TR>
		<TD align=center></TD>
		<TD>
		<INPUT TYPE="submit" name="save" value="<?=$btn_text?>" class="button">
		<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=skill&action=home'" class="button" class="button"></TD>
	</TR>

</table>

</form>