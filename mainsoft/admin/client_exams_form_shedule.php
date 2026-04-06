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
						
						<TR><TD><B>User Name: <FONT COLOR="#003366"><?=$user_detail->getuserid();?></FONT></B></TD>
						
						
						</TR>
						<TR><TD><B>Name: <FONT COLOR="#003366"><?=$user_detail->getfname().' '.$user_detail->getlname();?></FONT></B></TD></TR>
						<!-- <TR><TD><B>Primary Phone Number: <FONT COLOR="#003366"><?=$user_detail['phone'];?></FONT></B></TD></TR> -->
					</TABLE>
					<?
					if ($display && $display=="schedule"){
					?>
					<?if ($print){?><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=cuser&action=home&id=<?=$user_detail['id'];?>&mode=print&display=<?=$display?>" target="_blank" CLASS="tab1">Print this Application Assignment</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<tr>
							<td class="subtitle" align=center>DATE</td>
							<td class="subtitle" align=center>DAY</td>
							<td class="subtitle" align=center>SHIFT</td>
							<td class="subtitle" align=center>MAX HOUR</td>
							<td class="subtitle" align=center>NOTE</td>
							<td class="subtitle" align=center>DAY MODIFIED</td>
						</tr>
						<?
						if ($schedule->getstart_date() && $schedule->getmodify_date()){
							$start_date = $schedule->getstart_date();
							$modify_date = $schedule->getmodify_date();
						
						$exp_start_date = explode("-",$start_date);
						$s_m = $exp_start_date[0];
						$s_d = $exp_start_date[1];
						$s_y = $exp_start_date[2];

						for ($i=0; $i<7; $i++){
							$d = $s_d+$i;
							$m = $s_m;
							$y = $s_y;
							$mktime = date ("m/d/Y", mktime (0,0,0,intval($m),intval($d),intval($y)));

							$days = date ("l", mktime (0,0,0,intval($m),intval($d),intval($y)));
							
							$setshift = 'getshift'.$i;
							eval("\$setshift = \"$setshift\";");
							$shift = $schedule->$setshift();

							$setmax_hours = 'getmax_hours'.$i;
							eval("\$setmax_hours = \"$setmax_hours\";");
							$max_hours = $schedule->$setmax_hours();

							$setnote = 'getnote'.$i;
							eval("\$setnote = \"$setnote\";");
							$note = $schedule->$setnote();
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
					<?
					}else{
					?>
					<?
					if ($print || $display=="tutorial"){
					?>
					<?if ($print){?><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=cuser&action=saveNew&id=<?=$user_detail->getid();?>&code=<?=$user_detail->getcode();?>&mode=print&display=tutorial" target="_blank" CLASS="tab1">Print Tutorial</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<? if($tutorial){
						
						?>
						<tr>
							<td class="subtitle" align=center >Tutorial</td>
							<td class="subtitle" align=center width="85">Score</td>
							<td class="subtitle" align=center width="85">Date</td>
							<td class="subtitle" align=center width="85">Next Due Date</td>
						</tr>
						<?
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
										$due_date = $result['due_date'][$j];
									}
								}
								if ($set_result){echo $set_result; $set_result="";} else{ echo "-";}								
							?>
							</td>
							<td align=center>
							<?if ($set_date){echo $set_date; $set_date="";} else{ echo "-";}?>
							</td>
							<td align=center>
							<?if ($due_date){echo $due_date; $due_date="";} else{ echo "-";}?>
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
					<?if ($print && $forms_array){?><BR><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=cuser&action=home&id=<?=$user_detail['id'];?>&mode=print&display=forms" target="_blank" CLASS="tab1">Print Forms</A></div><?}?>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<? if($forms_array){
						?>
						<tr>
							<td class="subtitle" align=center width="100%">FORMS</td>
							<td class="subtitle" align=center width="85">FAX Received</td>
						</tr>
						<?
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
							<input type="button" value="Yes" class="button" onclick="window.location='main.php?do=cuser&action=delete&id=<?=$formid?>&uid=<?=$userid?>'">

							<?}else{?><input type="button" value="Received" class="button" onclick="window.location='main.php?do=cuser&action=insert&id=<?=$formid?>&uid=<?=$userid?>&type=F'"><?}?></td>
						</tr>
						<?
							$i++;	
							}
						}?>
					</table>
					<BR>
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="<?=$width?>">
						<? if($skills_array){
						?>	
							<tr>
							<td class="subtitle" align=center width="100%">SKILLS</td>
							<td class="subtitle" align=center width="85">FAX Received</td>
						</tr>
						<?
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
							<input type="button" value="Yes" class="button" onclick="window.location='main.php?do=cuser&action=delete&id=<?=$skillid?>&uid=<?=$userid?>'">
							<?}else{?>
							<input type="button" value="Received" class="button" onclick="window.location='main.php?do=cuser&action=insert&id=<?=$skillid?>&uid=<?=$userid?>&type=S'"><?}?></td>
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

