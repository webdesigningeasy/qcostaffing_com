<?
	$main_due_date = $request->getAttribute("due_date");
	$result = $request->getAttribute("result");
	$tutorial = $request->getAttribute("tutorial");

	$make_uniq = $u_array = $diff_array = array();
	for ($i=0;$i<count($result); $i++){
		for ($j=0; $j<count($result[$i]); $j++){
			$merge = $result[$i];
			$make_uniq[] = $merge[$j]['userid'];
		}
	}

	if ($make_uniq)
	$count_user_com = array_count_values($make_uniq);
	$uniq_array = array_unique($make_uniq);
	$k=0;
	if ($uniq_array) foreach( $uniq_array as $un_array) $u_array[$k++] = $un_array;
	$passed = 0;
	$new = '';
	$new_u_array = array();
	$passed_array = array();
	for ($k=0; $k<count($u_array); $k++){
		
		if ($count_user_com[$u_array[$k]] == count($result)){
			for ($i=0;$i<count($result); $i++){				
				for ($j=0; $j<count($result[$i]); $j++){
					$merge = $result[$i];
					if ($u_array[$k] == $merge[$j]['userid'])
					{
						$mark = str_replace("%", "", $merge[$j]['mark']);
						$date = $merge[$j]['due_date'];
						$date_array = explode("/", $date);
						$user_date = ($date_array[0] && $date_array[1] && $date_array[2]) ? mktime (0,0,0, $date_array[0],$date_array[1],$date_array[2]) : "";
						$due_date_array = explode("/", $main_due_date);
						$next_due_date = mktime (0,0,0,$due_date_array[0],$due_date_array[1],$due_date_array[2]);
//						if ($mark  > 70 && $user_date > $next_due_date)			/// if score condition is allow then remove this comment
						if ($user_date > $next_due_date)
						{
							$passed++;
						}
					}
				}
			}
			if (count($result) == $passed){
				for ($m=0; $m<count($u_array); $m++){
					if ($u_array[$m] == $u_array[$k]){
						$passed_array[] = $u_array[$m];
						$new = 'array';
					}
				}
			}
			$passed = 0;
		}
	}
//echo '<PRE>';
//var_dump($result);
//var_dump($u_array);
	$diff = array_diff($u_array, $passed_array);
	$k=0;
	if ($diff) foreach( $diff as $diff_ar) $diff_array[$k++] = $diff_ar;
//var_dump($diff_array);	
	if ($new)
		$u_array = $diff_array;

//var_dump($u_array);		
	$print = '';
	$email_print = '';
	$dont_print = '';
	if (isset($_REQUEST['mode']) && $_REQUEST['mode']=='print'){
		$print = $_REQUEST['mode'];
		if (isset($_REQUEST['tid']) && $_REQUEST['tid']!=''){
			$u_array = array();
			for ($i=0;$i<count($_REQUEST['tid']); $i++){
				$u_array[$i] = $_REQUEST['tid'][$i];
			}
		}
		if (isset($_REQUEST['email']) && $_REQUEST['email']!=''){
			$dont_print = 'Y';
		}
		if (isset($_REQUEST['email']) && $_REQUEST['email']=='email'){
			$email_print = 'email';
			ob_start();
			echo '<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">';
		}
	}
	$group_name = '';
	if (isset($_REQUEST['group_name']) && $_REQUEST['group_name'] != ''){
		$group_name = $_REQUEST['group_name'];
	}
	
?>
<HTML>
<HEAD>
<TITLE>Competencies Due by Users </TITLE>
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

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" <?if ($print && $dont_print==''){?>onload="print_close();"<?}?>>

<!------------------Top header Table Start here-------------------->

<?
	if (!$print)
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 <?if ($print) echo ''; else echo 'align="center"';?>>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<?
			if (!$print){
		?>
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<?}?>
		<TD width="800" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
					<?if (!$print){?>	
					<tr>
						<td class="title"> &nbsp; Competencies Due by Users </td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<?}?>
					<?
						if ($u_array){
					?>
					<tr>
						<td align="center">
						<form action="main.php?do=creport&action=insert" name="form" method="post" onsubmit="return check_info();" target="_blank">
							<input type="hidden" name="group" value="<?=$tutorial?>">
							<input type="hidden" name="group_name" value="<?=$group_name?>">
							<div class="page">
							<?
								$export_title = "";
							?>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
								<tr>
									<td nowrap valign=top><B>Selection Criteria:</B></td>
								</tr>
								<tr>
									<td><B>Next Due Date</B> - <?=$_REQUEST['due_date']?></td>
								</tr>
								<?
								$export_title .= "<B>Selection Criteria</B> <BR><BR>";
								$export_title .= "<B>Next Due Date:</B> ".$_REQUEST['due_date']." <BR><BR>";
								
								if ($group_name){
									$export_title .= "<B>Group Name:</B> ".$group_name." <BR><BR>";
								?>
								<tr>
									<td><B>Group Name</B> - <?=$group_name?></td>
								</tr>
								<?}?>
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
									
									$export_title .= "<B>Department Names - </B>".substr($department, 0 , -2)." <BR>";
									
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

										$export_title .= "<B>Location - </B>".substr($unit, 0 , -2)." <BR>";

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

										$export_title .= "<B>Type -</B> ".substr($type, 0 , -2)." <BR>";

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

										$export_title .= "<B>Job Class -</B> ".substr($job, 0 , -2)." <BR><BR>";
									?></td>
								</tr>
								<?}?>
								
							</TABLE>
							
							<BR>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
								<tr>
									<td nowrap valign=top><B>Legend:</B></td>
								</tr>
								<?
								$tutorial_id = $_REQUEST['id'];
								$k=1;
								$all_tutorial		= explode("@|@|@", $tutorial);
								$all_tutorial_name	= explode("|", $all_tutorial[0]);
								$all_tutorial_id	= explode("|", $all_tutorial[1]);
								
								for ($i=0; $i<count($all_tutorial_id); $i++){
									
									for ($j=0; $j<count($tutorial_id); $j++){
										if ($all_tutorial_id[$i]==$tutorial_id[$j]){

											$export_title .= $k." = ".$all_tutorial_name[$i]."<BR>";
									?>
									<tr>
										<td><?=$k;?> = <?=$all_tutorial_name[$i];?></td>
									</tr>
										
								<?	$k++;
									}}}?>
								
							</TABLE>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
								<tr>
									<td width="500">
										<p align=justify>
											<FONT COLOR="red"><B>RED Date </B></FONT>- indicates that your competency was due before TODAY, or you have taken the competency and have scored less than <?=$_SESSION['client_facility_score']?>%
											<BR><BR>
											<B>Black Date </B>- indicates that your competency is due before the due date for which the report was run. You may have taken the competency but scored less than <?=$_SESSION['client_facility_score']?>%
											<BR><BR>
											<B>Blank Date </B>- indicates that your competency is either not due or you have completed it with over <?=$_SESSION['client_facility_score']?>%
											<?
											$note =	'<BR><FONT COLOR="red"><B>RED Date</B> </FONT>- indicates that your competency was due before TODAY, or you have taken the competency and have scored less than '.$_SESSION['client_facility_score'].'%'."<BR>";
											
											$note .=	'<B>Black Date</B> - indicates that your competency is due before the due date for which the report was run. You may have taken the competency but scored less than '.$_SESSION['client_facility_score'].'%'."<BR>";
											
											$note .=	'<B>Blank Date</B> - indicates that your competency is either not due or you have completed it with over '.$_SESSION['client_facility_score'].'%'."<BR>";
											
											$export_title .= $note."<BR><BR><BR>";	
											?>
										</p>
									</td>
								</tr>
							</TABLE>
							</div>
							<DIV CLASS="PAGEBREAK"> &nbsp; </DIV>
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
										alert("Select atleast one competency");
										return false;
									}
									
								}

								function formSubmit(id,action){
									document.form.mode.value = id;
									document.form.email.value = action;
									if (action=='email'){
										var flag = 0;
										for (i=0; i<document.form.row_size.value; i++){
											if (document.getElementById("tid"+i) && document.getElementById("tid"+i).checked==true){
												flag = 1;
												break;
											}
										}
										if (flag==0){
											alert("Please select at least one user.");
											return false;
										}
									}
										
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
							//-->
							</SCRIPT>
		
						
							<input type="hidden" name="mode" >
							<input type="hidden" name="email" >
							<?
							if (isset($_REQUEST)){
								for ($i=0;$i<count($_REQUEST['id']); $i++){
									echo '<input type="hidden" name="id[]" value="'.$_REQUEST['id'][$i].'">';
								}
							?>
								<input type="hidden" name="due_date" value='<?=$_REQUEST['due_date']?>'>
							<?	
							}
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="100%">	
								<tr><td>
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1">	
								<tr class="forms">
									<td class="subtitle" > <?if (!$print){?><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <?}?><label for="all"> <B>First Name</B></label></td>
									<td class="subtitle" > <B>Last Name</B></td>
									<?
									$export_fieldname[0] = "First Name";
									$export_fieldname[1] = "Last Name";
									
									$ex_f = 2;
									$tutorial_td = '';
									for ($i=0; $i<count($result); $i++){
										$m = $i+1;
										$tutorial_td .= '<td class="subtitle" ><B>'.$m.'</B></td>';
										
										$export_fieldname[$ex_f] = $m;
										$ex_f++;
									}
									echo $tutorial_td;
									?>
								</tr>
								<?
								$row = 0;
								$perpage = 25;
								$data_row = 0;

								for ($k=0; $k<count($u_array); $k++){

										$set = '';
										for ($i=0;$i<count($result); $i++){
											for ($j=0; $j<count($result[$i]); $j++){
												$merge = $result[$i];
												if ($u_array[$k] == $merge[$j]['userid'] && $set!='set')
												{
													$fname = $merge[$j]['fname'];
													$lname = $merge[$j]['lname'];
													$set = 'set';
													break;
												}
											}
										}									
								if ($row==$perpage && $print) {?>
									</table><DIV CLASS="PAGEBREAK"> &nbsp; </DIV><table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" width="97%"><tr><td class="subtitle" ><B>First Name</B></td><td class="subtitle" > <B>Last Name</B></td><?=$tutorial_td?></tr>
								<?}
								if ($row < $perpage) $row++; else $row = 0;
								?>

								<tr class="forms">
									<td nowrap width="150"><?if (!$print){?><input type="checkbox" name="tid[]" value="<?=$u_array[$k]?>" id="tid<?=$k?>"><?}?> <B><?=$fname?></B></td>
									<td><?=$lname?></td>
									<?
										$data[$data_row][0] = $fname;
										$data[$data_row][1] = $lname;

										$data_start = 2;
										$date ='';
										for ($i=0;$i<count($result); $i++){
											for ($j=0; $j<count($result[$i]); $j++){
												$merge = $result[$i];
												if ($u_array[$k] == $merge[$j]['userid'])
												{
													$date = $merge[$j]['due_date'];
													$date_array = explode("/", $date);
													$mkdate = ($date_array[0] && $date_array[1] && $date_array[2]) ? mktime (0,0,0, $date_array[0],$date_array[1],$date_array[2]) : "";
													$due_date_array = explode("/", $main_due_date);
													$due_date = mktime (0,0,0,$due_date_array[0],$due_date_array[1],$due_date_array[2]);
													$today = mktime (0,0,0,date('m'),date('d'),date('Y'));
													
													$mark = str_replace("%","",$merge[$j]['mark']);
												}	
											}
											if ($date){
												if ($mkdate < $today){
													$date = '<FONT COLOR="red">('.$date.')</FONT>';
												}else if ($mkdate <= $due_date){
													$date = $date;
												}else if ($mkdate > $due_date){
													$date = '';
												}
												echo '<td width="50" nowrap>'.$date.'</td>';
												$data[$data_row][$data_start] = $date;
											}
											else{
												echo '<td width="50">-</td>';
												$data[$data_row][$data_start] = '-';
											}

											$date ='';
											$data_start++;
										}
										$data_row++;
									?>
								</tr>
								<?}?>
							</table>
							</td></tr></table>
							<BR><BR>
							<?
								if (!$print){
							?>
							<input type="hidden" name="row_size" value="<?=$k?>">
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">								
								<tr>
									<td align=center height="50" colspan=4 ><input type="button" class="button" onclick="formSubmit('print','excel');" value="Export to Excel"> <input type="button" class="button" onclick="formSubmit('print','pdf');" value="Export to PDF"> <input type="button" class="button" onclick="formSubmit('print','');" value="Print Report"> <input type="button" onclick="formSubmit('print','email');" class="button" value="Email Report"> <input type="button" class="button" onclick="javascript:window.location='main.php?do=cforms&action=home'" value="Back To Reports"></td>
								</tr>
							</TABLE>
							<?}?>
							<!-- <textarea name="export_title" style="display:none" readonly><?=$export_title?></textarea>
							<textarea name="export_fieldname" style="display:none"  readonly><?=serialize($export_fieldname)?></textarea>
							<textarea name="data" style="display:none" readonly><?=serialize($data)?></textarea> -->
							</form>
							<BR>
			           </td>
		            </tr>
					<?}else{?>
					<TR><TD align=center>There is no records in this condition!</TD></TR>
					<TR><TD align=center height="75"><input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=home'" value="Go Back"></TD></TR>
					<?}?>
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>



<!------------------second Table End here-------------------->

<?
	
	if (isset($_REQUEST['email']) && ($_REQUEST['email']=='excel' || $_REQUEST['email']=='pdf')){
?>
	<HTML>
	<BODY onload="document.email.submit();">
		<form name="email" action="learning/header.php" method="POST">
		<input type="hidden" name="email" value="<?=$_REQUEST['email']?>">
		<textarea name="export_title" style="display:none" readonly><?=$export_title?></textarea>
		<textarea name="export_fieldname" style="display:none"  readonly><?=serialize($export_fieldname)?></textarea>
		<textarea name="data" style="display:none" readonly><?=serialize($data)?></textarea>
	</form>
	</BODY>
	</HTML>
<?
	}
	
	if (!$print)
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>
<?
if ($print && $email_print == 'email'){
	$out1 = ob_get_contents();
	ob_end_clean();
	
	$from	= $_SESSION["client_facility_email"];	//'mohd@maqbool';
	$to		= $_SESSION["client_email_sessionid"].','.$_SESSION["client_facility_email"];	//$_SESSION["admin_email"];
	$subject  = "IMPORTANT – Following Competencies are Due ";
	$headers  = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	$headers .= "From:$from";

	mail($to, $subject, $out1, $headers);
	echo '
	<SCRIPT LANGUAGE="JavaScript">
		alert("Your message has been send!");
		window.close();
	</SCRIPT>';
}
?>

