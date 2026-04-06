<?
	$array = $request->getAttribute("array");
	
	$counter = 0;
	if (isset($array['count'][0])) $counter = $array['count'][0];
	
	$new_array = $mark_array = array();
if (isset($array['uid'])){
	
	$j=0;
	for ($i=0; $i<count($array['uid']); $i++){
		if ($array['mark'][$i] > 70){
			$mark_array['uid'][$j] = $array['uid'][$i];
			$j++;
		}
	}

	$mark_array_unqu = array_unique($mark_array['uid']);
	$count_user_com = array_count_values($mark_array['uid']);
	
	
	
	$j=0;
	if ($mark_array_unqu)
	foreach ($mark_array_unqu as $v){
		if (isset($count_user_com[$v]) && $count_user_com[$v] == $counter){
			$new_array[$j] = $v;
			$j++;
		}
	}
}
//	echo '<PRE>';
//	var_dump($array,$new_array);

?>
<HTML>
<HEAD>
<TITLE>Print User Certificates</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<script language="JavaScript" src="../js/calendar_new.js" type="text/javascript"></script>
<link rel="stylesheet" type="text/css" href="../images/style.css">

</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 align="center">
	<TR>
		<!--------------Nav TD Start Here--------------------->
		
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		
		<TD width="611" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"> &nbsp; Print User Certificates</td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						<form action="main.php?do=creport&action=update" name="form" method="post" target=_blank onsubmit="return check_info();">
						<input type="hidden" name="start_date" value="<?=$_REQUEST['start_date']?>">
						<input type="hidden" name="end_date" value="<?=$_REQUEST['end_date']?>">
						<input type="hidden" name="export_data" value="">
						<BR>
						<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
							<tr>
								<td valign=top><B>Start Date: </B><?if (isset($_REQUEST['start_date'])) echo $_REQUEST['start_date'];?></td>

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
								?></td>
							</tr>
							<?}?>
							
						</TABLE>
						<?}?>
						<BR>
						<SCRIPT LANGUAGE="JavaScript">
							<!--
								function check_info(){
									obj = document.form.elements;
									flag = 0;
									for (i=0; i<obj.length; i++)
									{
										if (obj[i].type=="checkbox" && obj[i].checked==true){
											flag = 1;
										}
									}
									if (flag==0){
										alert("No Name selected. Please select at least one User. Thank You.");
										return false;
									}
									
								}

								function formSubmit(id,action){
									document.form.mode.value = id;
									document.form.email.value = action;
									document.form.submit();
								}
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
								

								function set_value(id){
									document.form.export_data.value = id;
									document.form.submit();
								}
								
							//-->
							</SCRIPT>
						
							
							<?if ($new_array){?>
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" width="97%">
								
								<tr class="forms">
									<td class="subtitle" nowrap width="150"><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <label for="all"><B>First Name</B></label></td>
									<td class="subtitle" ><B>Last Name</B></td>
									<td class="subtitle" ><B>Date</B></td>
								</tr>
								<?
									for ($k=0; $k<count($new_array); $k++){
										for($i=0; $i<count($array['uid']); $i++){
											if ($array['uid'][$i]==$new_array[$k]){
												$id = $array['uid'][$i];
												$fname = $array['fname'][$i];
												$lname = $array['lname'][$i];
												$mark = $array['mark'][$i];
												$date = $array['date'][$i];
												break;
											}
										}
										?>
									<tr class="forms">
										<td><input type="checkbox" name="uid[]" value="<?=$id?>"> <?=$fname?> </td>
										<td><?=$lname?></td>
										<td><?=$date?></td>
									</tr>
									<?}
								?>
									
								
							</table><BR><BR>
							<?}else{?>
							<TABLE>
									<TR><TD align=center colspan=2>There are no records in these conditions!</TD></TR>
									<TR><TD align=center colspan=2 height="75"><input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=detail'" value="Go Back"></TD></TR>
							</TABLE>
							<?}?>
							<?if ($new_array){?>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
								<tr>
									<td align=center height="50" colspan=4 ><input type="button" onclick="set_value('print');" class="button" value="Print Certificates"> &nbsp; <input type="button" class="button" value="Export to Excel" onclick="set_value('excel');"> &nbsp; <input type="button" class="button" value="Export to PDF" onclick="set_value('pdf');"> &nbsp; <input type="button" class="button" onclick="javascript:window.location='main.php?do=cforms&action=home'" value="Back To Reports"></td>
								</tr>
							</TABLE>
							<?}?>
							</form>
							<BR>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

