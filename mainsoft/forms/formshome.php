<?
$sitecontent_dto = $request->getAttribute("sitecontent_dto");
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
$show = 'show';
if (isset($_REQUEST['mode']) && $_REQUEST['mode']=='print'){
	$show = "";
}
$display = '';
if (isset($_REQUEST['display'])){
	$display = $_REQUEST['display'];
}

?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/meta_header.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	if ($show)
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<?
		if ($show){
		?>
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR> -->
			<?
				
				//include_once 'inc/left.inc.php';
			?>
		<!-- </TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<?}?>
		<TD valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"> &nbsp; <?=$sitecontent_dto->get_title();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
							<?
							if ($show){
							?>
							<table cellspacing="0" cellpadding="5" border="0" width="97%" align="center">
								<tr>
									<td valign="top" height="25">Welcome <?=strtoupper($_SESSION["nurse_fname_sessionid"])?></td> 
								</tr>
								<tr>
									<td valign="top"><?=$sitecontent_dto->get_description();?></td> 
								</tr>
						
							</table>
							<BR>
							<div align=right>
							<FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=clientforms&action=home&mode=print&display=tutorial" target="_blank" CLASS="tab1">Print Tutorial</A>
							</div>
							<?}else{?>
							<table cellspacing="0" cellpadding="5" border="0" width="97%" align="center">
								<tr>
									<td valign="top" height="25">Name: <?=$_SESSION["nurse_fname_sessionid"]?> <?=$_SESSION["nurse_lname_sessionid"]?></td> 
								</tr>
								<tr>
									<td valign="top">Phone: <?=$_SESSION["nurse_phone"]?></td> 
								</tr>
						
							</table>
							<?}?>
							<BR>
							<?
							if (($show && $display=='') || ($show=='' && $display=='tutorial')){
							?>
							<table cellspacing="0" cellpadding="5" style="border-collapse:collapse;" border="1" class="border" width="97%" align="center">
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
									<td><A HREF="main.php?do=clientforms&action=detail&id=<?=$tutorial_formid?>"><?=$tutorial_form_title;?></U></A></td>
									<td align=center>
									<?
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
							<?}?>
							<BR>
							<?
							if ($show){
							?>
							<div align=right>
							<FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="main.php?do=clientforms&action=home&mode=print&display=forms" target="_blank" CLASS="tab1">Print Forms <!-- & Skills --></A>
							</div><BR>
							<?}
							if (($show && $display=='') || ($show=='' && $display=='forms')){
							?>
							<table cellspacing="0" cellpadding="5" style="border-collapse:collapse;" border="1" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle" align=center >FORMS</td>
									<td class="subtitle" align=center width="150">FAX Received</td>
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
									<td align=center><?if($formskillsid_f==$formid){echo "Yes";}else{?>-<?}?></td>
								</tr>
								<?
								$i++;	
								}
								}?>
							</table>
							<BR>
							<?
							$skills = false;		
							if ($skills){
							?>
							<table cellspacing="0" cellpadding="5" style="border-collapse:collapse;" border="1" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle" align=center >SKILLS</td>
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
									<td align=center><?if($formskillsid_s==$skillid){echo "Yes";}else{?>-<?}?></td>
								</tr>
								<?
									$i++;
									}
								}?>
							</table>
							<?}}?>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	if ($show)
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

