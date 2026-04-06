<?
$sitecontent_dto = $request->getAttribute("sitecontent_dto");
$forms_array = $request->getAttribute("forms_array");
$skills_array = $request->getAttribute("skills_array");
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$n_aplicable = $request->getAttribute("n_aplicable");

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
$table_body = '';
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">
<SCRIPT LANGUAGE="JavaScript">
<!--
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

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	if ($show)
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<?
		if ($show){
		?>
		<TD width="167" bgcolor="#206E98"  <?if ($show){?>height="350"<?}?> align=center valign=top><BR>
			<?
				
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<?}?>
		<TD width="611" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
					<?
						if ($show){
					?>	
					<tr>
						<td class="title"> &nbsp; <?=$sitecontent_dto->get_title();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<?}?>
					<tr>
						<td align="center">
							<?
							if ($show){
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top" height="25" class="big_font">
									
									Welcome <?=strtoupper($_SESSION["client_fname_sessionid"])?> <?=strtoupper($_SESSION["client_lname_sessionid"])?><BR><BR>
									<?//=$sitecontent_dto->get_description();?></td> 
								</tr>
								
							</table>
							<BR>
							<div align=right>
							<FONT CLASS="sb1"><IMG SRC="../images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="#a" onclick="check_permission('main.php?do=cforms&action=home&mode=print&display=tutorial')" CLASS="tab1">Print Certificate</A>
							</div>
							<BR>
							<?}?>
							
							<?
							if (($show && $display=='') || ($show=='' && $display=='tutorial')){

								if ($show=='')
								ob_start();
							?>
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="97%">
								<tr>
									<td class="subtitle" align=center >Tutorial</td>
									<td class="subtitle" align=center width="85">Score</td>
									<td class="subtitle" align=center width="85">Date</td>
									<td class="subtitle" align=center width="85">Next Due Date  </td>
								</tr>
								<? 
								$set_date = '';
								$set_due_date = '';
								$print_permission = 1;	
								if($tutorial){
									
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
									<td><A HREF="main.php?do=cforms&action=detail&id=<?=$tutorial_formid?>"><?=$tutorial_form_title;?></U></A></td>
									<td align=center>
									<?
										for ($j=0; $j<count($result['tutorialid']); $j++){
											if ($result['tutorialid'][$j]==$tutorial_formid){
												$set_result = $result['mark'][$j];
												$set_date = $result['date'][$j];
												$set_due_date = $result['due_date'][$j];
											}
										}
										if ($set_result){echo $set_result; $set_result="";} elseif ($na) {echo $na;}  else{ echo "-";$print_permission=0;}
									?>
									</td>
									<td align=center>
									<?if ($set_date){echo $set_date; $set_date="";} elseif ($na) {echo $na;}  else{ echo "-";$print_permission=0;}?>
									</td>
									<td align=center>
									<?if ($set_due_date){echo $set_due_date; $set_due_date="";} elseif ($na) {echo $na;}  else{ echo "-";$print_permission=0;}?>
									</td>
								</tr>
								
								<?
								$i++;	
								}
							?>
							<input type="hidden" id="print_permission" value="<?=$print_permission?>">
								<?
								}
								
								?>
							</table>
							
								<?
								if ($show==''){
									$table_body = ob_get_contents();
									ob_end_clean();
								}	
								if (isset($_SESSION['client_admin']) && $_SESSION['client_admin']=='Y' && $show !=''){
								?>
								<BR>
								<TABLE cellspacing="0" cellpadding="0"  border="0" width="97%">
								<tr>
									<td height="35" >
									<input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=home'" value="Competencies Due by Users"> <BR>
									<B>Help:</B> This report gives a list of users who have their competency due before a particular due date.
									<BR><BR>

									<input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=detail'" value="Print User Certificates"><BR>
									<B>Help:</B> This report is used to print certificates for users who have completed their competencies in a particular time frame.
									</td>
								</tr></TABLE>
								<BR>
								<?}?>							
							<?}?>
							<BR>
			           </td>
		            </tr>
					
	           </table>
			   
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	if ($table_body){
?>
	<!-- Print  Certificate -->
		<TABLE cellspacing="0" cellpadding="0" border="0" width="730" height="850" style="border-style: double;" bordercolor="black">
					
			<!-- image tr start here -->
			<tr>
				<td align="center" valign=top>					
					<table cellspacing="0" cellpadding="0" border="0" width="100%">
						<tr>
							<td><IMG SRC="../images/company_logo.gif" WIDTH="277" HEIGHT="101" BORDER="0" ALT=""></td>
							<td valign="top" height="25" align=right><IMG SRC="../logo/<?=$_SESSION['client_facility_logo']?>" BORDER="0" ALT=""></td> 
						</tr>
						<tr>
							<td colspan=2 align=center height="120"><IMG SRC="../images/congratulation.gif" WIDTH="533" HEIGHT="33" BORDER="0" ALT=""></td>
						</tr>
					</table>

					<table cellspacing="0" cellpadding="0" border="0" width="100%">
						<tr>
							<td align=center><IMG SRC="../images/up_name.gif" WIDTH="468" HEIGHT="28" BORDER="0" ALT=""></td>
						</tr>
						<tr>
							<td align=center height="40" style="color:#C70000;font-size:15;"><B><?=strtoupper($_SESSION["client_fname_sessionid"])?> <?=strtoupper($_SESSION["client_lname_sessionid"])?></B></td>
						</tr>
						<tr>
							<td align=center><IMG SRC="../images/down_name.gif" WIDTH="468" HEIGHT="20" BORDER="0" ALT=""></td>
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

	if ($show)
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

