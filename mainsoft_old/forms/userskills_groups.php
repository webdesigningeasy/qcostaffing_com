<?
	$getAllGroups = $request->getAttribute("getAllGroups");	
	$getAllquiz = $request->getAttribute("getAllquiz");
	//echo "<pre>"; var_dump($getAllquiz);
	//echo '<pre>';var_dump($getAllGroups);
	$skill_id	= (isset($_REQUEST['skillid']) && $_REQUEST['skillid'] != "") ? $_REQUEST['skillid'] : $getAllGroups[0]["title"];
	$skill_name = (isset($getAllGroups[0]["title"])) ? $getAllGroups[0]["title"] : "";
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function validateRadioButton(){
	var all_obj = document.getElementsByTagName("input");
	
	var uncheck = check = 0;
	for (i=0; i<all_obj.length; i++)
	{
		if (all_obj[i].type == "radio")
		{
			//alert(all_obj[i].name)
			//alert(document.skillform.radio_112b83dd23f5cd5ef10eb3a94f7709fd);
			var radioObj = eval("document.skillform." + all_obj[i].name);
			if (radioObj[0].checked == true || radioObj[1].checked == true || radioObj[2].checked == true || radioObj[3].checked == true || radioObj[4].checked == true)
			{
				check++;
			}else{
				uncheck++;
			}
		}
	}
	if (uncheck > 0 || check == 0)
	{
		alert("Please respond to all the questions to save the form");
		return false;
	}

	if (document.skillform.initial.value=="")
	{
		alert("Please Enter initial");
		return false;
	}
	
}
//-->
</SCRIPT>
<FORM name="skillform" METHOD="POST" ACTION="main.php?do=userskills&action=group&skillid=<?=$skill_id;?>" onsubmit="return validateRadioButton();">
<INPUT TYPE="hidden" NAME="submitrate" value="Y">
<INPUT TYPE="hidden" NAME="skill_name" value="<?=$skill_name?>">
<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
	<!-- image tr start here -->	
	
	<tr>
		<td class="title" height="25"> &nbsp; <?=$skill_name?></td>
	</tr>
	<!-- image tr end here -->
	<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<!-- 2nd tr start here -->
	<tr>
		<td align="center">							
			<table cellspacing="0" cellpadding="8" border="0" width="97%" style="border-collapse:collapse;" border="1" class="border">
				<tr>
					<td WIDTH="6" class="subtitle"></td>			
					<td class="subtitle">Skill Assessment</td>
					<td WIDTH="6" class="subtitle">
					
					</td>	
				</tr>
				<?
				for($i=0; $i<count($getAllGroups); $i++){
					$class = ($i%2) ? "row" : "row1";
				?>
				<tr class="<?=$class?>">
					<td WIDTH="6" valign="top"><IMG SRC="images/collapse_arrow.gif" WIDTH="6" HEIGHT="13" BORDER="0" ALT=""></td>
					<td><INPUT TYPE="hidden" NAME="groupid" value="<?=$getAllGroups[$i]["id"]?>"><B><?=$getAllGroups[$i]["name"]?></B>					
						<div id="">
							<table cellspacing="0" cellpadding="3" border="0" width="100%">
							<tr>
									<td></td>
									<td width="30%">
									<TABLE cellspacing="0" cellpadding="3" border="0" width="80%">
									<TR>
										<TD><B>0</B></TD>
										<TD><B>1</B></TD>
										<TD><B>2</B></TD>
										<TD><B>3</B></TD>
										<TD><B>4</B></TD>										
									</TR>
									</TABLE>
									</td>
								</tr>
							<?
							$k=1;
							for($j=0; $j<count($getAllquiz); $j++){
								if ($getAllquiz[$j]["group_id"]==$getAllGroups[$i]["id"]){
							?>
							<?
								if(isset($_SESSION['nurse_sessionid']))
								{
									include_once 'servicefactory.php';
									include_once 'mainaction.php';
									include_once "skillservice.php";	
									$skillid = (isset($_REQUEST["skillid"])) ? $_REQUEST["skillid"] : "";
									$userid = $_SESSION['nurse_sessionid'];
									$q_id = $getAllquiz[$j]["id"];
									if ($skillid)
									{
										$service_factory = new servicefactory();
										$service_factory->begin_txn();
										$service = $service_factory->get_skillservice();
										$skill_rating = $service->select_skill_rating($skillid, $userid, $q_id);
										$service_factory->commit_txn();	
										$request->setAttribute("skill_rating", $skill_rating);
										//echo "<pre>"; var_dump($skill_rating);
										//echo $skill_rating[0]['rate_val'];
									}
								}
							?>
								<tr>
									<td valign="top"><B><?=$k?></B>.<?=$getAllquiz[$j]["q"]?><INPUT TYPE="hidden" NAME="quizid[]" value="<?=$getAllquiz[$j]["id"]?>"></td>
									<td width="30%">
									<Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating[0]['rate_val'] == '0') {echo 'checked';}?> value= '0'>
									<Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating[0]['rate_val'] == '1') {echo 'checked';}?> value= '1'>
									<Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating[0]['rate_val'] == '2') {echo 'checked';}?> value= '2'>
									<Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating[0]['rate_val'] == '3') {echo 'checked';}?> value= '3'>
									<Input type = 'Radio' Name ='radio_<?=$getAllquiz[$j]["id"]?>' <?if ($skill_rating[0]['rate_val'] == '4') {echo 'checked';}?> value= '4'>
									</td>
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
	   </td>
	</tr>
	<tr><td height="10"></td></tr>
	<tr>
		<td align="left"><I>The Information I have given is true and accurate to the best of my knowledge, and I hereby authorize Quality Care Options to release this skills checklist to all clients of Quality Care Options.  I agree to update annually.</I></td>
	</tr>	
	<tr><td height="10"></td></tr>
	<tr><td>
	<?	
	$initial = (isset($skill_rating[0]['initial']) && $skill_rating[0]['initial'] !="") ? $skill_rating[0]['initial'] : "";							
	$created_date =  date("Y-m-d"); //(isset($skill_rating[0]['cdate']) && $skill_rating[0]['cdate'] !="") ? $skill_rating[0]['cdate'] : date("Y-m-d");							
	?>
	<table cellspacing="0" cellpadding="0" border="0" width="95%" align="center">								
		<tr class="row_white">
			<td nowrap>Initial <font class="red">*</font></td>
			<td width="50%"><input type="text" name="initial" id="initial" value="<?=$initial?>" class="mstyle" style="width:170px"></td>
		</tr>
		<tr class="light_blue">
			<td nowrap width="50%">Current Date: </td>
			<td width="50%"><input type="text" name="created_date" value="<?=$created_date?>" readonly class="mstyle" style="width:170px"></td>
		</tr>		
	</table><BR>
	</td></tr>
	<tr><td height="10"></td></tr>
	<tr>
		<td class="title" height="25" align="center"><INPUT TYPE="submit" class="style" VALUE=" Save Skill "></td>
	</tr>	
</table>
</FORM>