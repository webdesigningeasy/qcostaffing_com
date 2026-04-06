<?
	$skills_array = $request->getAttribute("skills_array");
	$getNurseInfo = $request->getAttribute("getNurseInfo");
	$getAllGroups = $request->getAttribute("getAllGroups");	
	$getAllquiz = $request->getAttribute("getSkillRatingByUserId");

	$skill_title = (isset($skills_array[0]["title"])) ? $skills_array[0]["title"] : "";
	$description = (isset($skills_array[0]["description"])) ? $skills_array[0]["description"] : "";

	$initial = (isset($getAllquiz[0]["initial"])) ? $getAllquiz[0]["initial"] : "";
	$cdate = (isset($getAllquiz[0]["cdate"])) ? $getAllquiz[0]["cdate"] : "";

	$lname = (isset($getNurseInfo[0]["lname"])) ? $getNurseInfo[0]["lname"] : "";
	$fname = (isset($getNurseInfo[0]["fname"])) ? $getNurseInfo[0]["fname"] : "";
	$userid = (isset($_REQUEST["userid"])) ? $_REQUEST["userid"] : "";
?>
<style type="text/css" media="print,screen" >

thead {
	display:table-header-group;
}
tbody {
	display:table-row-group;
}
</style>
<BR>
<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
	<!-- image tr start here -->		
	
	<!-- 2nd tr start here -->
	<tr>
		<td align="center">	
			<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
				<thead>
					<tr>
						<th>
							<table cellspacing="0" cellpadding="0" border="0" width="100%">
								<tr>
									<td class="h1" height="25"><?=$lname." ".$fname?></td>
								</tr>
								<!-- image tr end here -->
								<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
								<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
								<tr>
									<td valign="top" height="25" class="h2"><?=$skill_title?></td> 
								</tr>
							</table>
						</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td valign="top" class="big"><BR><p><?=$description;?></p></td> 
					</tr>	
					<tr>
						<td valign="top" class="big">
							<table cellspacing="0" cellpadding="8" width="100%" style="border-collapse:collapse;" border="0" class="border">
								<tr>
									<td class="subtitle">Questions</td>
								</tr>
								
								<?
								for($i=0; $i<count($getAllGroups); $i++){
									$class = ($i%2) ? "row" : "row1";
								?>
								<tr class="<?=$class?>">
									
									<td><INPUT TYPE="hidden" NAME="groupid" value="<?=$getAllGroups[$i]["id"]?>"><B><?=$getAllGroups[$i]["name"]?></B>					
										<div id="">
											<table cellspacing="0" cellpadding="3" border="1" style="border-collapse:collapse;" bordercolor="gray" width="100%">
											<tr>
													<td width="80%">&nbsp;</td>
													<TD align="center"><B>0</B></TD>
													<TD align="center"><B>1</B></TD>
													<TD align="center"><B>2</B></TD>
													<TD align="center"><B>3</B></TD>
													<TD align="center"><B>4</B></TD>
												</tr>
											<?
											$k=1;
											for($j=0; $j<count($getAllquiz); $j++){
												if ($getAllquiz[$j]["group_id"]==$getAllGroups[$i]["id"]){
													$skill_rating = $getAllquiz[$j]["rate_val"];
											?>
												<tr>
													<td valign="top"><B><?=$k?></B>.<?=$getAllquiz[$j]["q"]?><INPUT TYPE="hidden" NAME="quizid[]" value="<?=$getAllquiz[$j]["id"]?>"></td>
													<td><Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating == '0') {echo 'checked';}?> value= '0'></td>
													<td><Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating == '1') {echo 'checked';}?> value= '1'></td>
													<td><Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating == '2') {echo 'checked';}?> value= '2'></td>
													<td><Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating == '3') {echo 'checked';}?> value= '3'></td>
													<td><Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating == '4') {echo 'checked';}?> value= '4'></td>
												</tr>
												<?
													$k++;
												}
											}?>
											</table>
										</div>
									</td>						
								</tr>
								<?}?>
							</table>
							<TABLE cellpadding="8" width="100%" align="center">
							<TR>
								<TD><B>Initial:</B> <?=$initial?> </TD>
								<TD><B>Created Date:</B> <?=$cdate?> </TD>
							</TR>
							<TR>
								<TD colspan="2" height="30" align="center"><input type="button" class="button" value="Print" onclick="window.print();"> &nbsp; <input type="button" class="button" value="Close" onclick="window.close();"></TD>
							</TR>
							</TABLE>
						</td> 
					</tr>	
				</tbody>
			</TABLE>
	   </td>
	</tr>
	
</table>
<BR><BR>