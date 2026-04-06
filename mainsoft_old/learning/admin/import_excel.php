<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Import ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<tr>
		<td><font color="red"> <?if(isset($_REQUEST['msg']) && $_REQUEST['msg']!="")  print $_REQUEST['msg'];?></font></td>
	</tr>
</TABLE>
<SCRIPT LANGUAGE="JavaScript">
<!--
function checkform(){
	var doc = document.form;
	if (doc.table.value == ''){
		alert("Select Type");
		return false;
	}
	if (doc.file.value== ''){
		alert("Select Upload file");
		return false;
	}
}
//-->
</SCRIPT>
<!-- <body onload="set_option()"> -->
<form action="main.php?do=import&action=home" method="post" name="form" onsubmit="return checkform();"  enctype="multipart/form-data">
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">

	<tr class="light_blue">
		<td nowrap>Select Type:<font class="red">*</font></td>
		<td>
			<select name="table">
				<option value="">Select Import Type
				<option value="user">Import User
			</select>
		</td>
		
	</tr>
	<tr class="row_white">
		<td nowrap>Upload File:</td>
		<td><input type="file" name="file"></td>
	</tr>
</table>
<BR>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="row_white">
		<td nowrap align=center><input type="submit" value="Import"></td>
	</tr>
</table><BR>
</form>