<?
	$skills_detail = $request->getAttribute("skills_detail");
	$id = (isset($skills_detail[0]["id"])) ? $skills_detail[0]["id"] : "";
	$title = (isset($skills_detail[0]["title"])) ? $skills_detail[0]["title"] : "";
	$description = (isset($skills_detail[0]["description"])) ? $skills_detail[0]["description"] : "";
?>
<TABLE cellspacing="0" cellpadding="0" border="0" width="98%" align="center">
	<!-- image tr start here -->		
	<tr>
		<td class="title" height="25"> &nbsp; <?=$title?></td>
	</tr>
	<!-- image tr end here -->
	<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<!-- 2nd tr start here -->
	<tr>
		<td>							
			<table cellspacing="0" cellpadding="0" width="97%">
				<tr>
					<td><?=$description?></td>
				</tr>
				<tr>
					<td align="right" height="25"><input type="button" value="Skill Assessment" class="button" onclick="window.location='main.php?do=userskills&action=group&skillid=<?=$id;?>'"></td> 
				</tr>
			</table>
			
	   </td>
	</tr>
	
</table>
<BR><BR>