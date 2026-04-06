<?

$user_detail=$request->getAttribute("user_detail");
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$facility_info = $request->getAttribute("facility_info");
$n_aplicable = $request->getAttribute("n_aplicable");

$form=$request->getAttribute("form");
$schedule = $request->getAttribute("schedule");
$forms_array = $request->getAttribute("forms_array");
$skills_array = $request->getAttribute("skills_array");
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
<link rel="stylesheet" href="images/style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function CheckAll(chk)
{
	for (var i=0;i < document.form.elements.length;i++)
	{
		var e = document.form.elements[i];
		if (e.type == "checkbox")
		{
			e.checked = chk.checked;
		}
	}
}

function check_permission(url)
{
	if (document.getElementById('print_permission').value==0){
		alert('Please complete all Competencies before Printing your Certificate.');
		return false;
	}
	window.open(url);
}
//-->
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->
<?if ($print){?>
<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
<?}?>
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
			<?if ($print){?>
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
					if ($print || $display=="tutorial"){
					?>
					<?if ($print){?><div align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="#a" CLASS="tab1" onclick="check_permission('main.php?do=cuser&action=saveNew&id=<?=$user_detail->getid();?>&code=<?=$user_detail->getcode();?>&mode=print&display=tutorial');">Print Tutorial</A></div><?}?>
					<BR>

			<?}
		}
					if ($print=='')
						ob_start();

		?>			<form action="main.php?do=cuser&action=saveNew" name="form" method="post">
					<input type="hidden" name="id" value="<?=$user_detail->getid();?>">
					<input type="hidden" name="code" value="<?=$user_detail->getcode();?>">
					<input type="hidden" name="update_n_aplicable" value="true">
					<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border"  width="97%">
						<? if($tutorial){
						
						?>
						<tr>
							<td class="subtitle" align=center >Tutorial</td>
							<td class="subtitle" align=center width="85">Score</td>
							<td class="subtitle" align=center width="85">Date</td>
							<td class="subtitle" align=center width="85">Next Due Date</td>
							<?if ($print){ ?><td class="subtitle" align=center width="85"><nobr><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <label for="all"> <B>Not Applicable</B></label></nobr></td><?}?>
						</tr>
						<?	
							$print_permission = 1;
							$i=0;
							$formskillsid_f = "";
							$set_result = 0;
							foreach($tutorial as $tutorial_form ){ 						
								
								$tutorial_formid = $tutorial_form->getid();
								$tutorial_form_title = $tutorial_form->gettitle();
								
								$na = $checked = ''; 
								if (isset($n_aplicable['ctutorial_id']))
								for ($i=0; $i<count($n_aplicable['ctutorial_id']); $i++){
									$n_aplicable_id = $n_aplicable['ctutorial_id'][$i];
									if ($tutorial_formid==$n_aplicable_id){
										$na = 'N/A';
										$checked = 'checked';
									}
								}
								
						?>
						<tr class="forms">
							<td><?=$tutorial_form_title;?></td>
							<td align=center>
							<?	$due_date = '';
								$set_date = "";
								for ($j=0; $j<count($result['tutorialid']); $j++){
									if ($result['tutorialid'][$j]==$tutorial_formid){
										$set_result = $result['mark'][$j];
										$set_date = $result['date'][$j];
										$due_date = $result['due_date'][$j];
									}
								}
								if ($set_result){echo $set_result; $set_result="";} elseif ($na) {echo $na;} else{ echo "-"; $print_permission=0;}								
							?>
							</td>
							<td align=center>
							<?if ($set_date){echo $set_date; $set_date="";} elseif ($na){ echo $na;} else{ echo "-";$print_permission=0;}?>
							</td>
							<td align=center>
							<?if ($due_date){echo $due_date; $due_date="";} elseif ($na) {echo $na;} else{ echo "-"; $print_permission=0;}?>
							</td>
							<?if ($print){ ?>
								<td align=center>
								<input type="checkbox" name="n_aplicable[]" value="<?=$tutorial_formid?>" <?if ($checked) echo $checked;?>>
								</td>
							<?}?>
						</tr>
						<?
						$i++;	
						}
						}?>
					</table>
					<?
					$table_body = '';
					if ($print==''){
						$table_body = ob_get_contents();
						ob_end_clean();
					}
if ($print){
					?>
					<BR>
					<input type="hidden" id="print_permission" value="<?=$print_permission?>">
					<div><input type="submit" value="Submit"></div>
					</form>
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
<?}?>
<!-----------FRIST TABEL END HERE----------------->
<?

if ($print=='' && $table_body){
?>
	<!-- Print  Certificate -->
		<TABLE cellspacing="0" cellpadding="0" border="0" width="730" height="850" style="border-style: double;" bordercolor="black">
					
			<!-- image tr start here -->
			<tr>
				<td align="center" valign=top>
					<BR>
					<table cellspacing="0" cellpadding="0" border="0" width="100%">
						<tr>
							<td><IMG SRC="images/company_logo.gif" WIDTH="277" HEIGHT="101" BORDER="0" ALT=""></td>
							<td valign="top" height="25" align=right><IMG SRC="logo/<?=$facility_info['logo']?>" BORDER="0" ALT=""></td> 
						</tr>
						<tr>
							<td colspan=2 align=center height="120"><IMG SRC="images/congratulation.gif" WIDTH="533" HEIGHT="33" BORDER="0" ALT=""></td>
						</tr>
					</table>
					
					<table cellspacing="0" cellpadding="0" border="0" width="100%">
						<tr>
							<td align=center><IMG SRC="images/up_name.gif" WIDTH="468" HEIGHT="28" BORDER="0" ALT=""></td>
						</tr>
						<tr>
							<td align=center height="40" style="color:#C70000;font-size:15;"><B><?=strtoupper($user_detail->getfname()).' '.strtoupper($user_detail->getlname());?></B></td>
						</tr>
						<tr>
							<td align=center><IMG SRC="images/down_name.gif" WIDTH="468" HEIGHT="20" BORDER="0" ALT=""></td>
						</tr>
					</table>
					<BR><BR>
					<?=$table_body?>
			   </td>
			</tr>
			<TR>
				<TD valign=bottom align=right style="color:#C70000;font-size:12;padding-right:10;padding-bottom:10;"><B>Date: <?=date("m-d-Y")?></B> </TD>
			</TR>
	   </table>
	<!-- Print  Certificate -->
<?
}

?>
</BODY>
</HTML>