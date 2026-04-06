<?
$result=$request->getAttribute("result");
?>
						
<HTML>
<HEAD>
<TITLE>View Nurse </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function checkForm(){
	
	if (document.form.attachment.value == ""){
		alert("Select Document.");
		document.form.attachment.focus();
		return false;
	}
}

function setaction(id,searchkey,pagekey){
	var status = window.confirm('Are you sure you want to deleted !');
	
	if (status){
		window.location='main.php?do=document&action=delete&id='+id;
	}
}
//-->
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
		
			
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align="center">
					<!------------MIDDLE TABEL START HERE---------------->
					
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=1 width="100%">
						<TR>
							<TD><font size="4">Documents...</font></TD>
						</TR>
						<TR><TD bgcolor="#C2D2D8" height=1></TD></TR>
						<TR>
					</TABLE>
					<form action ="main.php?do=document&action=home" method="post" name="form" enctype="multipart/form-data" onsubmit="return checkForm();">
					<TABLE CELLPADDING=3 CELLSPACING=3 BORDER=0>
						<TR>
							<TD><B>Type:</B></TD>
							<TD>
								<select name="documnet_type[]" id="documnet_type" class="style" multiple size="7">
									<option value="RN" selected>RN
									<option value="LPN">LPN
									<option value="CNA">CNA
									<option value="Direct Care">Direct Care
									<option value="Mental Health Tech">Mental Health Tech
									<option value="Nurse Practitioner">Nurse Practitioner
								</select>
							</TD>
							<TD><B>Attachment:</B></TD>
							<TD><input type="file" name="attachment" style="width:350;"></TD>
							<TD><input type="submit" value=" Save " class="button"></TD>
						</TR>
					</TABLE>
					</form>
					<?
					$orderby = (isset($_REQUEST["o"]) && $_REQUEST["o"]=="asc") ? "Desc" : "asc";
					$f = (isset($_REQUEST["f"]) && $_REQUEST["f"] !="") ? $_REQUEST["f"] : "cdate";
					$order = (isset($_REQUEST["o"]) && $_REQUEST["o"] != "") ? $_REQUEST["o"] : "asc";
					$common_query = "&o=$orderby";
					?>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;padding:2 2 2 ;" bordercolor="#C2D2D8" border="1" class="border" width="100%">
						<tr>
							<td class="subtitle" align=center><A HREF="main.php?do=document&action=home&f=data_type<?=$common_query?>" class="white">Document Type</A></td>
							<td class="subtitle" align=center><A HREF="main.php?do=document&action=home&f=file_name<?=$common_query?>" class="white">Attachment</A></td>
							<td class="subtitle" align=center><A HREF="main.php?do=document&action=home&f=cdate<?=$common_query?>" class="white">Date</A></td>
							<td class="subtitle" align=center>Action</td>
						</tr>
						<?
						if ($result){
						foreach ($result as $rows){
							//echo '<pre>';var_dump($rows);							
						?>
						<tr class="forms">
							<td align=center><?=$rows["data_type"]?></td>
							<td align=center><A HREF="download/<?=$rows["file_name"]?>" target="_blank"><?=$rows["file_name"]?></A></td>
							<td align=center><?=$rows["cdate"]?></td>
							<td align=center><input type="button" class="button" value="Delete" onclick="setaction('<?=$rows["id"]?>&f=<?=$f?>&o=<?=$order?>&file=<?=$rows["file_name"]?>');">	</td>
						</tr>
						<?}
						}else{?>
						<tr class="forms">
							<td align=center colspan=6><FONT COLOR="red">rows not available !</FONT></td>
						</tr>
						<?}?>
					</table>
					
					
					<BR>
				</TD>
				</TR>
			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

