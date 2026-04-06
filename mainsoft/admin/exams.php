<?
$form=$request->getAttribute("form");
$user_detail=$request->getAttribute("user_detail");
$schedule = $request->getAttribute("schedule");

$forms_array = $request->getAttribute("forms_array");

$skills_array = $request->getAttribute("skills_array");
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$formskills_forms = $request->getAttribute("formskills_forms");
$formskills_skills = $request->getAttribute("formskills_skills");
$start_date = $request->getAttribute("start_date");
$get_availibilty_profile = $request->getAttribute("get_availibilty_profile");

$i=0; $form_report  = array();
if ($formskills_forms)
foreach($formskills_forms as $forms_report){
	$form_report[$i] = $forms_report->getformskillsid();
	$i++;
}

$i=0; 
$skill_report  = array();
if ($formskills_skills)
foreach($formskills_skills as $skills_report){
	$skill_report[$i] = $skills_report->getformskillsid();
	$i++;
}

$username = $forms_array[0]->getfname();
$userid = $forms_array[0]->getuid();
?>
<?
$print = 'view';
if (isset($_REQUEST['mode']) && $_REQUEST['mode']=="print")
	$print = '';
?>
						
<HTML>
<HEAD>
<TITLE>View Nurse </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">

</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?if (isset($_REQUEST['mode']) && $_REQUEST['mode']=="print"){
			$align='align=left';
			$width= '75%';
		}else{
			$align='align=center';
			$width= '97%';	
		?>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
		<?}?>
			<?
			$display = "";
			$title = "Exams Home";
			if (isset($_REQUEST['display'])){
				$display = $_REQUEST['display'];
				
			}
			if (isset($_REQUEST['display']) && $_REQUEST['display']=="schedule"){
				$title = "Availability Home";
			}
			?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top <?=$align?>>
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="<?=$width?>">
						<TR>
							<TD><font size="4"><?=$title?>...</font></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						
						<TR><TD><B>User Name: <FONT COLOR="#003366"><?=$user_detail['userid'];?></FONT></B></TD>
						
						
						</TR>
						<TR><TD><B>Name: <FONT COLOR="#003366"><?=$user_detail['fname'].' '.$user_detail['lname'];?></FONT></B></TD></TR>
						<TR><TD><B>Primary Phone Number: <FONT COLOR="#003366"><?=$user_detail['phone'];?></FONT></B></TD></TR>
					</TABLE>
					<?
					if ($display && $display=="schedule"){
					?>
					<?if ($print){?><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=nurseexams&action=home&id=<?=$user_detail['id'];?>&mode=print&display=<?=$display?>" target="_blank" CLASS="tab1">Print this Application Assignment</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<tr>
							<td class="subtitle" align=center>DATE</td>
							<td class="subtitle" align=center>DAY</td>
							<td class="subtitle" align=center>SHIFT</td>
							<td class="subtitle" align=center>MAX HOUR</td>
							<td class="subtitle" align=center>SPECIAL REQUESTS</td>
							<td class="subtitle" align=center>DAY MODIFIED</td>
						</tr>
						<?
						if ($schedule){
							//$start_date = $schedule->getstart_date();
							//$modify_date = $schedule->getmodify_date();
						
						$exp_start_date = explode("/",$start_date);
						$s_m = $exp_start_date[0];
						$s_d = $exp_start_date[1];
						$s_y = $exp_start_date[2];

						for ($i=0; $i<7; $i++){
							$d = $s_d+$i;
							$m = $s_m;
							$y = $s_y;
							$mktime = date ("m/d/Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
							$mktime_dbformat = date ("m-d-Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
							$days = date ("l", mktime (0,0,0,intval($m),intval($d),intval($y)));
							
							for ($k=0; $k<count($schedule); $k++){
								//echo $schedule[$k]["start_date"].'='.$mktime_dbformat.'<BR>';
								if ($schedule[$k]["start_date"] == $mktime_dbformat){
									$shift = $schedule[$k]["shift"];
									$max_hours = $schedule[$k]["max_hours"];
									$note = $schedule[$k]["note"];
									$modify_date = $schedule[$k]["modify_date"];
									break;
								}
							}
						?>
						<tr class="forms">
							<td align=center><?=$mktime?></td>
							<td align=center><?=$days?></td>
							<td align=center><?=$shift?></td>
							<td align=center><?=$max_hours?></td>
							<td align=center><?=$note?></td>
							<td align=center><?=$modify_date?></td>
						</tr>
						<?}
						}else{?>
						<tr class="forms">
							<td align=center colspan=6><FONT COLOR="red">Availability not available !</FONT></td>
						</tr>
						<?}?>
					</table>

					<BR><BR>
					<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
						<tr>
							<td class="title"> &nbsp; Availability Profile:</td>
						</tr>
						<!-- image tr end here -->
						<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
						<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
						<!-- 2nd tr start here -->
						<tr>
						<td align="center">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
							<tr>
								<td valign="top">
									<?
									$miles = (isset($get_availibilty_profile[0]["miles"])) ? $get_availibilty_profile[0]["miles"] : "";
									$preference = (isset($get_availibilty_profile[0]["preference"])) ? $get_availibilty_profile[0]["preference"] : "";
									$preference1 = (isset($get_availibilty_profile[0]["preference1"])) ? $get_availibilty_profile[0]["preference1"] : "";
									$preference2 = (isset($get_availibilty_profile[0]["preference2"])) ? $get_availibilty_profile[0]["preference2"] : "";
									$calls = (isset($get_availibilty_profile[0]["calls"])) ? $get_availibilty_profile[0]["calls"] : "";
									?>
									
									<table cellspacing="0" cellpadding="8">
										<tr class="forms">
											<td><B>Willing to travel:</B> <?=$miles?> Miles</td>
											
										</tr>
										<tr class="forms">
											<td><B>Facility Preference:</B> <?=$preference?><BR>
												<?=$preference1?><BR>
												<?=$preference2?>
											</td>
										</tr>
										<tr class="forms">
											<td><B>Available for Last minute calls:</B> <?=$calls?></td>
											
										</tr>
										
									</table>
								</td> 
							</tr>
							</table>
						</td>
						</tr>
					</table>
					<BR><BR>
					<?
					}else{
					?>
					<?
					if ($print || $display=="tutorial"){
					?>
					<?if ($print){?><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=nurseexams&action=home&id=<?=$user_detail['id'];?>&mode=print&display=tutorial" target="_blank" CLASS="tab1">Print Tutorial</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<tr>
							<td class="subtitle" align=center >Tutorial</td>
							<td class="subtitle" align=center width="85">Score</td>
							<td class="subtitle" align=center width="85">Date</td>
						</tr>
						<? if($tutorial){
							$i=0;
							$formskillsid_f = "";
							$set_result = 0;
							foreach($tutorial as $tutorial_form ){ 						
								
								$tutorial_formid = $tutorial_form->getid();
								$tutorial_form_title = $tutorial_form->gettitle();
								
						?>
						<tr class="forms">
							<td><!-- <A HREF="main.php?do=clientforms&action=detail&id=<?=$tutorial_formid?>"> --><?=$tutorial_form_title;?></U></A></td>
							<td align=center>
							<?
								$set_date = "";
								for ($j=0; $j<count($result['tutorialid']); $j++){
									if ($result['tutorialid'][$j]==$tutorial_formid){
										$set_result = $result['mark'][$j];
										$set_date = $result['date'][$j];
									}
								}
								if ($set_result){echo $set_result; $set_result="";} else{ echo "-";}
							?>
							</td>
							<td align=center>
							<?if ($set_date){echo $set_date; $set_date="";} else{ echo "-";}?>
							</td>
						</tr>
						<?
						$i++;	
						}
						}?>
					</table>
					<?}
					if ($print || $display=="forms"){
					?>
					<?if ($print){?><BR><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=nurseexams&action=home&id=<?=$user_detail['id'];?>&mode=print&display=forms" target="_blank" CLASS="tab1">Print Forms</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<tr>
							<td class="subtitle" align=center width="100%">FORMS</td>
							<td class="subtitle" align=center width="85">FAX Received</td>
						</tr>
						<? if($forms_array){
							$i=0;
							$formskillsid_f = "";
							foreach($forms_array as $form ){ 						
								
								$formid = $form->getid();
								$formname = "download/".$form->getfilename();	
								$formtitle = $form->gettitle();
								$formtype = $form->gettypeform();
								for ($j=0; $j<count($form_report); $j++){
									if (isset($form_report[$j]) && $form_report[$j]==$formid)
										$formskillsid_f = $form_report[$j];
								}
								
								
						?>
						<tr class="forms">
							<td><?if ($form->getfilename()){?><A HREF="<?=$formname?>" target="_blank"><?}?><U><?=substr($formtitle,0,40);?></U></A></td>
							<td align=center><?if($formskillsid_f==$formid){?>
							<input type="button" value="Yes" class="button" onclick="window.location='main.php?do=nurseexams&action=delete&id=<?=$formid?>&uid=<?=$userid?>'">

							<?}else{?><input type="button" value="Received" class="button" onclick="window.location='main.php?do=nurseexams&action=insert&id=<?=$formid?>&uid=<?=$userid?>&type=F'"><?}?></td>
						</tr>
						<?
							$i++;	
							}
						}?>
					</table>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<tr>
							<td class="subtitle" align=center width="100%">SKILLS</td>
							<td class="subtitle" align=center width="85">FAX Received</td>
						</tr>
						<? if($skills_array){
							$i=0;
							$formskillsid_s = "";
							foreach($skills_array as $skillsform ){ 						
								
								$skillid = $skillsform->getid();
								$skillname = "download/".$skillsform->getfilename();	
								$skilltitle = $skillsform->gettitle();
								$skilltype = $skillsform->gettypeform();
								for ($j=0; $j<count($skill_report); $j++){
									if (isset($skill_report[$j]) && $skill_report[$j]==$skillid)
										$formskillsid_s = $skill_report[$j];
								}

						?>
						<tr class="forms">
							<td><?if ($skillsform->getfilename()){?><A HREF="<?=$skillname?>" target="_blank"><?}?><U><?=substr($skilltitle,0,40);?></U></A></td>
							<td align=center><?if($formskillsid_s==$skillid){?>
							<input type="button" value="Yes" class="button" onclick="window.location='main.php?do=nurseexams&action=delete&id=<?=$skillid?>&uid=<?=$userid?>'">
							<?}else{?>
							<input type="button" value="Received" class="button" onclick="window.location='main.php?do=nurseexams&action=insert&id=<?=$skillid?>&uid=<?=$userid?>&type=S'"><?}?></td>
						</tr>
						<?
								
								$i++;
							}
						}?>
					</table>
					<?}
					}?>
					<BR>
				</TD>

				</TR>

			</TABLE>
			<form action="main.php?do=print" name="print" method="post" target="_blank">
				<input type="hidden" name="body" value='<?=$body1.$body2?>'>
			</form>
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

