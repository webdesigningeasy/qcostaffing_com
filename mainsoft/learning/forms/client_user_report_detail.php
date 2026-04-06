<?
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$profile = $request->getAttribute("profile");

?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">
<STYLE>
	@media print { 
		DIV.PAGEBREAK 
		{
			page-break-before: always
		}
	}
	div#hearder{display:none;} 
	div#footer{display:none;} 

</STYLE>
<SCRIPT LANGUAGE="JavaScript">
<!--
function print_close(){
	window.print();
	self.close();
}

//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" <?if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='print'){?>onload="print_close();"<?}?>>

<!------------------Top header Table Start here-------------------->

<?
	//if ($show)
	//include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->
<?
if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='excel'){	
	ob_start();
//	echo '<HTML><base href="http://localhost/qco/test/"><BODY>';
	echo '<HTML><base href="http://www.qcostaffing.com/learning/"><BODY>';
}

$export_title = '';
$export_title .= '<b>Start Date: </b>'.$_REQUEST['start_date'];
$export_title .= ' - <b>End Date: </b>'.$_REQUEST['end_date']."\n";
?>
<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=100% >
	<TR>
		<!--------------Nav TD Start Here--------------------->
		
		<TD width="730" valign=top align=center>
			<BR>
			<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
				<tr>
					<td valign=top><B>Start Date: </B><?if (isset($_REQUEST['start_date'])) echo $_REQUEST['start_date'];?></td>
				</tr>
				<tr>
					<td valign=top><B>End Date: </B><?if (isset($_REQUEST['end_date'])) echo $_REQUEST['end_date'];?></td>
				</tr>
			</table>
			<?
				if (isset($_REQUEST['all_department']) || isset($_REQUEST['all_unit']) || isset($_REQUEST['all_type']) || isset($_REQUEST['all_job'])){
			?>
			<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
				<tr>
					<td nowrap valign=top><B>Selection Criteria:</B></td>
				</tr>
				<?
				if (isset($_REQUEST['all_department']) && $_REQUEST['all_department']!=''){
					$all_department = $_REQUEST['all_department'];
				?>
				<tr>
					<td><B>Department Names</B> - <? 
						$department = '';
						for ($i=0; $i<count($all_department); $i++){
							echo '<input type="hidden" name="all_department[]" value="'.$all_department[$i].'">';
							$department .= $all_department[$i].", ";
						}
						echo substr($department, 0 , -2);
						$export_title .= '<b>Department Names:</b>'.substr($department, 0 , -2)."\n";
					?></td>
				</tr>
				<?}?>

				<?
				if (isset($_REQUEST['all_unit']) && $_REQUEST['all_unit']!=''){
					$all_unit = $_REQUEST['all_unit'];
				?>
				<tr>
					<td><B>Location</B> - <? 
						$unit = '';
						for ($i=0; $i<count($all_unit); $i++){
							echo '<input type="hidden" name="all_unit[]" value="'.$all_unit[$i].'">';
							$unit .= $all_unit[$i].", ";
						}
						echo substr($unit, 0 , -2);
						$export_title .= '<b>Location:</b>'.substr($unit, 0 , -2)."\n";
					?></td>
				</tr>
				<?}?>


				<?
				if (isset($_REQUEST['all_type']) && $_REQUEST['all_type']!=''){
					$all_type = $_REQUEST['all_type'];
				?>
				<tr>
					<td><B>Type</B> - <? 
						$type = '';
						for ($i=0; $i<count($all_type); $i++){
							echo '<input type="hidden" name="all_type[]" value="'.$all_type[$i].'">';
							$type .= $all_type[$i].", ";
						}
						echo substr($type, 0 , -2);
						$export_title .= '<b>Type:</b>'.substr($type, 0 , -2)."\n";
					?></td>
				</tr>
				<?}?>

				<?
				if (isset($_REQUEST['all_job']) && $_REQUEST['all_job']!=''){
					$all_job = $_REQUEST['all_job'];
				?>
				<tr>
					<td><B>Job Class </B> - <? 
						$job = '';
						for ($i=0; $i<count($all_job); $i++){
							echo '<input type="hidden" name="all_job[]" value="'.$all_job[$i].'">';
							$job .= $all_job[$i].", ";
						}
						echo substr($job, 0 , -2);
						$export_title .= '<b>Job Class:</b>'.substr($job, 0 , -2)."\n";
					?></td>
				</tr>
				<?}?>
				
			</TABLE>
			<?}?>
			
			<BR>
			<?
				for ($k=0; $k<count($profile); $k++){
			?>
			<DIV CLASS="PAGEBREAK"> &nbsp; </DIV>
			<div >
			<TABLE cellspacing="0" cellpadding="0" border="0" width="648" height="780" style="border-style: double;" bordercolor="black">
					
					<!-- image tr start here -->
					<tr>
						<td align="center" valign=top>
							<BR><BR><BR><BR><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="100%">
								<tr>
									<td valign="top" height="25" align=center><IMG SRC="logo/<?=$_SESSION['client_facility_logo']?>" BORDER="0" ALT=""></td> 
								</tr>
								<tr>
									<td align=center class="blue"><?=strtoupper($_SESSION['client_facility_name'])?></td>
								</tr>
								<tr>
									<td align=center><IMG SRC="images/new_certificate.jpg" BORDER="0" ALT=""></td>
								</tr>
							</table>
							<BR><BR>
							
							<table cellspacing="0" cellpadding="2" border="0">
								<tr>
									<td align=center class="big_white"><FONT COLOR="#6E1008">&nbsp;  <B><?=strtoupper($profile[$k]["fname"])?> <?=strtoupper($profile[$k]["lname"])?> &nbsp; </FONT></B>
									<?
										$name[$k] = $profile[$k]["fname"].' '.$profile[$k]["lname"];
									?>
									</td>
								</tr>
							</table>
							
							<BR><BR>
							
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="88%">
								
								<?
								
								
								if($tutorial){
									
									$formskillsid_f = "";
									$set_result = 0;
									$all_tutorial		= explode("@|@|@", $tutorial);
									$all_tutorial_name	= explode("|", $all_tutorial[0]);
									$all_tutorial_id	= explode("|", $all_tutorial[1]);
									$all_tutorial_hours	= explode("|", $all_tutorial[2]);
									$group_name			= (isset($all_tutorial[4])) ? $all_tutorial[4] : '';
									$check_hours		= check_hours($all_tutorial_id, $all_tutorial_hours);
									$data = array();
									$export_fieldname[0] = 'Tutorial';
									$export_fieldname[1] = 'Score';
									$export_fieldname[2] = 'Date';
									if ($check_hours)
									$export_fieldname[3] = 'Hours';
							?>
								<tr>
									<td class="subtitle1" align=center >Tutorial</td>
									<td class="subtitle1" align=center width="85">Score</td>
									<td class="subtitle1" align=center width="85">Date</td>
									<?if ($check_hours){?>
									<td class="subtitle1" align=center width="85">Hours  </td>
									<?}?>
								</tr>
							<?
									$total_hours		= "";
									for($i=0; $i<count($all_tutorial_id); $i++){ 						
										if ($all_tutorial_id[$i]){
										$tutorial_formid = $all_tutorial_id[$i];
										$tutorial_form_title = $all_tutorial_name[$i];
										$tutorial_form_hours = $all_tutorial_hours[$i];
										$data[$i][0] = $tutorial_form_title;
										$total_hours	+= $tutorial_form_hours;
								?>
								<tr class="forms">
									<td><?=$tutorial_form_title;?></U></A></td>
									<td align=center>
									<?
										for ($j=0; $j<count($result[$k]['tutorialid']); $j++){
											if ($result[$k]['tutorialid'][$j]==$tutorial_formid){
												$set_result = $result[$k]['mark'][$j];
												$set_date = $result[$k]['date'][$j];
												$set_due_date = $result[$k]['due_date'][$j];
											}
										}
										if ($set_result){
											echo $set_result."%"; 
											$data[$i][1] = $set_result."%";
											$set_result="";
										} else{ 
											echo "-";
											$data[$i][1] = '-';
										}
									?>
									</td>
									<td align=center>
										<?if (isset($set_date)){
											echo $set_date; 
											$data[$i][2] = $set_date;
											$set_date="";
										} else{ 
											echo "-";
											$data[$i][2] = '-';
										}?>
									</td>
									 
									<?if (isset($tutorial_form_hours) && $check_hours){?>
									<td align=center>
									<?
									echo $tutorial_form_hours; 
									$data[$i][3] = $tutorial_form_hours;
									$tutorial_form_hours="";
									?>
									</td> 
									<?}
									?>
								</tr>
								<?}
								
								}
								?>
								<?if ($total_hours && $check_hours){
									$data[$i][0]	= "";	
									$data[$i][1]	= "";	
									$data[$i][2]	= "Total Hours";	
									$data[$i][3]	= $total_hours;	
								?>
								<tr>
									<td colspan="3" height="25" align=right><B>Total Hours</B> </td>
									<td align=center><B><?=$total_hours?></B></td>
								</tr>
								<?}?>
							</table>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="85%" height="20%" >
								<TR>
									<TD valign="bottom"><B>Group Name: <?=$group_name?></B> </TD>
									<TD align=right valign="bottom" style="color:#C70000;font-size:12;padding-right:10;padding-bottom:10;"><B>Date: <?=date("m-d-Y")?></B> </TD>
								</TR>
							</TABLE>						
							<?}?>
							<BR>
			           </td>
		            </tr>
	           </table>
			   </div>
			   <BR>
			   <?
				$data_array[$k] = $data;
			}?>
		</TD>
	</TR>
</TABLE>
<?
	if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='pdf'){
?>
	<HTML>
	<BODY onload="document.email.submit()">
		<form name="email" action="learning/certificate_pdf.php" method="POST">
		<input type="hidden" name="logo" value="<?=$_SESSION['client_facility_logo']?>">
		<input type="hidden" name="group_name" value="<?=$group_name?>">
		<textarea name="name" style="display:none;" readonly><?=serialize($name)?></textarea>
		<textarea name="export_title"  style="display:none;" readonly><?=$export_title?></textarea>
		<textarea name="export_fieldname"  style="display:none;" readonly><?=serialize($export_fieldname)?></textarea>
		<textarea name="data" style="display:none;" readonly><?=serialize($data_array)?></textarea>
	</form>
	</BODY>
	</HTML>
<?
}
if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='excel'){	
	echo '</BODY></HTML>';
	$out1 = ob_get_contents();
	ob_end_clean();	
}
?>
<!------------------second Table End here-------------------->

<?
	if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='excel'){
		
?>
	<HTML>
	<BODY onload="document.export_data.submit()">
		<form name="export_data" action="learning/user_header.php" method="POST">
		<input type="hidden" name="export_data" value="<?=$_REQUEST['export_data']?>">
		<textarea name="data" style="display:none" readonly><?=$out1?></textarea>
	</form>
	</BODY>
	</HTML>
<?
	}


function check_hours($all_tutorial_id, $all_tutorial_hours){
	$total_hours = 0;
	for($i=0; $i<count($all_tutorial_id); $i++){ 						
		if ($all_tutorial_id[$i]){
			$tutorial_form_hours = $all_tutorial_hours[$i];
			$total_hours	+= $tutorial_form_hours;
		}
	}
	return $total_hours;
}
?>

</BODY>
</HTML>