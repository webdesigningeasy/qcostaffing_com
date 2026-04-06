<?
	$skills_array = $request->getAttribute("skills_array");
?>
<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
	<!-- image tr start here -->		
	<tr>
		<td class="title" height="25"> &nbsp; Skills Assessment</td>
	</tr>
	<!-- image tr end here -->
	<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
	<!-- 2nd tr start here -->
	<tr>
		<td align="center">							
			<table cellspacing="0" cellpadding="0" border="0" width="97%">
				<tr>
					<td valign="top" height="25">Welcome <?=strtoupper($_SESSION["nurse_fname_sessionid"])?></td> 
				</tr>
				<tr>
					<td valign="top"><?//=$sitecontent_dto->get_description();?></td> 
				</tr>						
			</table>
			<table cellspacing="0" cellpadding="8" width="97%" style="border-collapse:collapse;" border="0" class="border">
				<tr>
					<td class="subtitle">Skills Assessment</td>
					<td class="subtitle">Completed Date</td>
					<!-- <td class="subtitle" align=center width="85">FAX Received</td> -->
				</tr>
				
				<?
				for($i=0; $i<count($skills_array); $i++){
				if(isset($_SESSION['nurse_sessionid']))
					{
						include_once 'servicefactory.php';
						include_once 'mainaction.php';
						include_once "skillservice.php";	
						$skillid = (isset($skills_array[$i]["id"])) ? $skills_array[$i]["id"] : "";
						$userid = $_SESSION['nurse_sessionid'];						
						if ($skillid)
						{
							$service_factory = new servicefactory();
							$service_factory->begin_txn();
							$service = $service_factory->get_skillservice();
							$skill_date = $service->select_skill_date($skillid, $userid);
							$service_factory->commit_txn();	
							$request->setAttribute("skill_rating", $skill_rating);
							//echo "<pre>"; var_dump($skill_rating);
							//echo $skill_rating[0]['rate_val'];
							$completeddate = (isset($skill_date[0]['cdate'])) ? $skill_date[0]['cdate'] : "";
						}
					}
				?>
				<tr>
					<td><A HREF="main.php?do=userskills&action=detail&id=<?=$skills_array[$i]["id"]?>"><B><?=$skills_array[$i]["title"]?></B></A></td> 
					<td><B><?=$completeddate?></B></td> 
				</tr>				
				<?}?>
			</table>
			
	   </td>
	</tr>
	
</table>
<BR><BR>