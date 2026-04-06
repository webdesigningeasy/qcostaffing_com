<?
	$skills_array = $request->getAttribute("skills_array");
	$getNurseInfo = $request->getAttribute("getNurseInfo");
	$getSkillsByUserId = $request->getAttribute("getSkillsByUserId");

	$lname = (isset($getNurseInfo[0]["lname"])) ? $getNurseInfo[0]["lname"] : "";
	$fname = (isset($getNurseInfo[0]["fname"])) ? $getNurseInfo[0]["fname"] : "";
	$userid = (isset($_REQUEST["userid"])) ? $_REQUEST["userid"] : "";
?>
<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
	<!-- image tr start here -->		
	<tr>
		<td class="title" height="25"> &nbsp; Skills</td>
	</tr>
	<!-- image tr end here -->
	<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<!-- 2nd tr start here -->
	<tr>
		<td align="center">							
			<table cellspacing="0" cellpadding="0" border="0" width="97%">
				<tr>
					<td valign="top" height="25" class="title"><?=$lname." ".$fname?></td> 
				</tr>
				<tr>
					<td valign="top"><?//=$sitecontent_dto->get_description();?></td> 
				</tr>						
			</table>
			<table cellspacing="0" cellpadding="8" width="97%" style="border-collapse:collapse;" border="0" class="border">
				<tr>
					<td class="subtitle">Skills</td>
					<td class="subtitle">Completed Date</td>
					<td class="subtitle" align=center width="85"></td>
				</tr>
				
				<?
				for($i=0; $i<count($skills_array); $i++){
					$class = ($i%2) ? "row" : "row1";
					$completeddate = "-";
					$button = false;
					for($j=0; $j<count($getSkillsByUserId); $j++){
						if ($getSkillsByUserId[$j]["skill_id"]==$skills_array[$i]["id"]){
							$completeddate = $getSkillsByUserId[$j]["cdate"];
							$button = true;
							break;
						}
					}
				?>
				<tr class="<?=$class?>">
					<td><B><?=$skills_array[$i]["title"]?></B></td> 
					<td><B><?=$completeddate?></B></td> 
					<td><B><?if ($button){?><input type="button" class="button" value="Print" onclick='javascript:window.open ("main.php?do=skill&action=printUserSkill&userid=<?=$userid?>&skillid=<?=$skills_array[$i]["id"]?>", "mywindow","menubar=1,resizable=1,scrollbars=1,width=780,height=450");'><?}?></B></td> 
				</tr>				
				<?}?>
			</table>
			
	   </td>
	</tr>
	
</table>
<BR><BR>