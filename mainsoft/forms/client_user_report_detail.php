<?
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$profile = $request->getAttribute("profile");
//echo '<PRE>';
//var_dump($profile);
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
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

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
	echo '<HTML><base href="http://www.qcostaffing.com/test/"><BODY>';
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
			<TABLE cellspacing="0" cellpadding="0" border="0" width="100%" height="850" style="border-style: double;" bordercolor="black">
					
					<!-- image tr start here -->
					<tr>
						<td align="center" valign=top>
							<BR>	
							<table cellspacing="0" cellpadding="0" border="0" width="100%">
								<tr>
									<td><IMG SRC="../images/company_logo.gif" WIDTH="277" HEIGHT="101" BORDER="0" ALT=""></td>
									<td valign="top" height="25" align=right>
									<?if (isset($_SESSION['client_facility_logo']) && $_SESSION['client_facility_logo']!=''){?>
										<IMG SRC="../logo/<?=$_SESSION['client_facility_logo']?>" BORDER="0" ALT="">
									<?}?></td> 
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
									<td align=center height="40" style="color:#C70000;font-size:15;"><B><?=$profile[$k]["fname"]?> <?=$profile[$k]["lname"]?></B>
									<?
										$name = $profile[$k]["fname"].' '.$profile[$k]["lname"];
									?>
									</td>
								</tr>
								<tr>
									<td align=center><IMG SRC="../images/down_name.gif" WIDTH="468" HEIGHT="20" BORDER="0" ALT=""></td>
								</tr>
							</table>
							
							<BR><BR>
							
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="97%">
								<tr>
									<td class="subtitle" align=center >Tutorial</td>
									<td class="subtitle" align=center width="85">Score</td>
									<td class="subtitle" align=center width="85">Date</td>
									<td class="subtitle" align=center width="85">Next Due Date  </td>
								</tr>
								<?
								$data = array();
								$export_fieldname[0] = 'Tutorial';
								$export_fieldname[1] = 'Score';
								$export_fieldname[2] = 'Date';
								$export_fieldname[3] = 'Next Due Date';
								
								if($tutorial){
									$i=0;
									$formskillsid_f = "";
									$set_result = 0;
									foreach($tutorial as $tutorial_form ){ 						
										
										$tutorial_formid = $tutorial_form->getid();
										$tutorial_form_title = $tutorial_form->gettitle();
										$data[$i][0] = $tutorial_form_title;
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
											echo $set_result; 
											$data[$i][1] = $set_result;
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
									<td align=center>
										<?if (isset($set_due_date)){
											echo $set_due_date; 
											$data[$i][3] = $set_due_date;
											$set_due_date="";
											} else{ 
											echo "-";
											$data[$i][3] = "-";
											}
										?>
									</td>
								</tr>
								<?
								$i++;	
								}
								?>
							</table>
													
							<?}?>
							<BR>
			           </td>
		            </tr>
					<TR>
						<TD valign=bottom align=right style="color:#C70000;font-size:12;padding-right:10;padding-bottom:10;"><B>Date: <?=date("m-d-Y")?></B> </TD>
					</TR>
	           </table>
			   </div>
			   <BR>
			   <?}?>
		</TD>
	</TR>
</TABLE>
<?
	if (isset($_REQUEST['export_data']) && $_REQUEST['export_data']=='pdf'){
?>
	<HTML>
	<BODY onload="document.email.submit()">
		<form name="email" action="certificate_pdf.php" method="POST">
		<input type="hidden" name="logo" value="<?=$_SESSION['client_facility_logo']?>">
		<input type="hidden" name="name" value="<?=$name?>">
		<textarea name="export_title" style="display:none" readonly><?=$export_title?></textarea>
		<textarea name="export_fieldname" style="display:none"  readonly><?=serialize($export_fieldname)?></textarea>
		<textarea name="data" style="display:none" readonly><?=serialize($data)?></textarea>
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
		<form name="export_data" action="user_header.php" method="POST">
		<input type="hidden" name="export_data" value="<?=$_REQUEST['export_data']?>">
		<textarea name="data" style="display:none" readonly><?=$out1?></textarea>
	</form>
	</BODY>
	</HTML>
<?
	}
?>

</BODY>
</HTML>