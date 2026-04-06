<?
$sitecontent_dto	= $request->getAttribute("sitecontent_dto");
$tutorial			= $request->getAttribute("tutorial");
$tutorial			= $tutorial[0];
$result				= $request->getAttribute("result");
$n_aplicable		= $request->getAttribute("n_aplicable");
$profile			= $request->getAttribute("profile");
$client_facility_score = $_SESSION['client_facility_score'];

$group_name = (isset($tutorial[1])) ? $tutorial[1] : "" ;

$show = 'show';
if (isset($_REQUEST['mode']) && $_REQUEST['mode']=='print'){
	$show = "";
}
$display = '';
if (isset($_REQUEST['display'])){
	$display = $_REQUEST['display'];
}
$table_body = '';

$groupid = '';
if (isset($_REQUEST['groupid'])){
	$groupid = $_REQUEST['groupid'];
}
$_SESSION['group_sesssion_id'] = $groupid;
$exp_tutorial		= explode("|", $tutorial['title']);
$exp_tutorial_id	= explode("|", $tutorial['id']);
$exp_hours			= explode("|", $tutorial['hours']);
$check_hours = 0;
for ($j=0; $j<count($exp_tutorial_id)-1; $j++){
	$check_hours	+= $exp_hours[$j];
}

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
function print_close(){
	window.print();
	self.close();
}
function set_array(id){
	document.getElementById("fullarray").value = document.getElementById("div_"+id).innerHTML;
	document.show_result.submit();

}
//-->
</SCRIPT>

</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" <?if ($display){?>onload="print_close();"<?}?>>
<form name="show_result" action="main.php?do=cforms&action=view" target="_blank" method="post">
	<input type="hidden" name="fullarray" id="fullarray">
</form>
<!------------------Top header Table Start here-------------------->

<?
	if ($show)
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER >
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
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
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
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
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
									Group Name: <?=$tutorial[1]?>
									<?//=$sitecontent_dto->get_description();?></td> 
								</tr>
								
							</table>
							<BR>
							<div align=right>
							<? if (isset($_SESSION['client_facility_print']) && $_SESSION['client_facility_print'] == 'N'){?><FONT CLASS="sb1"><!-- <A HREF="#a" onclick="check_permission('main.php?do=cforms&action=home&groupid=<?=$groupid?>&mode=print&display=tutorial')" CLASS="tab1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT="">Print Certificate</A> --><?}?>
							</div>
							<BR>
							<?}?>
							
							<?
							$class = 'subtitle';
							if (($show && $display=='') || ($show=='' && $display=='tutorial')){
								
								if ($show=='')
								ob_start();
							?>
							<?if ($display!='tutorial'){?><div style="width:580;height:<?=count($exp_tutorial_id)*30?>"><?}?>
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" <?if ($display!='tutorial'){?>width="95%"<?}else{?>width="88%"<?$class = 'subtitle1';}?>>
								<tr>
									<td class="<?=$class?>" nowrap width="110">Tutorial</td>
									<td class="<?=$class?>" nowrap align=center>Score</td>
									<td class="<?=$class?>" nowrap align=center>Date</td>
									
								<?if ($display!='tutorial'){?>
									<td class="<?=$class?>" nowrap align=center>Next Due Date</td>
								<?}
								if ($check_hours){
								?>
									<td class="<?=$class?>" nowrap align=center>Hours</td>
								<?}?>
								</tr>
								<? 
								$set_date			= '';
								$set_due_date		= '';
								$print_permission	= 1;	
								$set_result			= 0;
								$left_tutorial		=  0;
								$total_hours		= "";
								
								for ($j=0; $j<count($exp_tutorial_id)-1; $j++){
									$tutorial		= $exp_tutorial[$j];
									$tutorial_id	= $exp_tutorial_id[$j];
									$hours			= $exp_hours[$j];
									$total_hours	+= $hours;
								?>
								<tr class="forms">
									<td height="25" ><A HREF="main.php?do=cforms&action=detail&id=<?=$tutorial_id?>"><?=$tutorial?></A></td>
									<td align=center>
									<?
										$full_array = '';
										$hit = $mark = 0;
										$s1 = $d1 = $s2 = $d2 = $s3 = $d3 = $y1s1 = $y1d1 = $y2s2 = $y2d2 = '-';
										for ($i=0; $i<count($result['tutorialid']); $i++){
											if ($result['tutorialid'][$i]==$tutorial_id){
												$set_result		= $mark = $result['mark'][$i];
												if ($set_result!='') $set_result = $set_result.'%';
												$set_date		= $result['date'][$i];
												$set_due_date	= $result['due_date'][$i];
												$hit			= $result['hit'][$i];
												$s1				= $result['s1'][$i];
												if ($s1!='') $s1 = $s1.'%';
												$d1				= $result['d1'][$i];
												$s2				= $result['s2'][$i];
												if ($s2!='') $s2 = $s2.'%';
												$d2				= $result['d2'][$i];
												$s3				= $result['s3'][$i];
												if ($s3!='') $s3 = $s3.'%';
												$d3				= $result['d3'][$i];
												$y1s1			= $result['y1s1'][$i];
												if ($y1s1!='') $y1s1 = $y1s1.'%';
												$y1d1			= $result['y1d1'][$i];
												$y2s2			= $result['y2s2'][$i];
												if ($y2s2!='') $y2s2 = $y2s2.'%';
												$y2d2			= $result['y2d2'][$i];
												$full_array		= $result['array'][$i];
											}
										}
										if ($set_result){
											echo '<A HREF="#a" onclick="set_array('.$j.');">'.$set_result.'</A>'; 
											if ($client_facility_score > $mark) {
												$print_permission=0;
												$left_tutorial++;
												$mark = 0;
											}
											$set_result="";
										} else{ echo "-";$print_permission=0; $left_tutorial++;}

										if ($full_array) echo'<div id="div_'.$j.'" style="display:none;">'.$full_array.'</div>';
										$full_array = '';
									?>
									</td>
									<td align=center>
									<?if ($set_date){
										echo $set_date; $set_date="";
										if ($client_facility_score > $mark) {
											$print_permission=0;
											$mark = 0;
										}
									} else{ echo "-";$print_permission=0;}?>
									</td>
									
								<?if ($display!='tutorial'){?>
									<td align=center>
									<?if ($set_due_date){echo $set_due_date; 
									if ($client_facility_score > $mark) {
										$print_permission=0;
										$mark = 0;
									}
									$set_due_date="";} else{ echo "-";$print_permission=0;}?>
									</td>
									
								<?}
								if ($check_hours){
								?>
									<td align=center><?=$hours?></td>
								<?}?>
								</tr>
								
								<?
								$i++;	
								}
								$_SESSION['left_tutorial'] = $left_tutorial.'|'.$groupid;
							?>
							
								<?if ($display=='tutorial' && $total_hours && $check_hours){?>
								<tr>
									<td colspan="3" height="25" align=right><B>Total Hours</B> </td>
									<td align=center><B><?=$total_hours?></B></td>
								</tr>
								<?}?>								
							</table>
							
							<?if ($display!='tutorial'){?></div><?}?>
							
								<?
								if ($show==''){
									$table_body = ob_get_contents();
									ob_end_clean();
								}	
								
								?>				
							<?}?>
							<?if ($display!='tutorial'){?>
							<input type="hidden" id="print_permission" value="<?=$print_permission?>">
								<TABLE cellspacing="0" cellpadding="0"  border="0" width="97%">
								<tr>
									<td align="center">
									<input type="button" class="button" onclick="javascript:window.location='main.php?do=cforms&action=home'" value="Back to Group">
									</td>
								</tr></TABLE>
								<BR><BR><BR>
							<?}?>	
								<BR>
			           </td>
		            </tr>
					
	           </table>
			   
		</TD>
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	if ($table_body){
?>

	<!-- Print  Certificate -->
		<TABLE cellspacing="0" cellpadding="0" border="0" width="648" height="780" style="border-style: double;" bordercolor="black">
					
			<!-- image tr start here -->
			<tr>
				<td align="center" valign=top><BR><BR><BR><BR><BR>
					<table cellspacing="0" cellpadding="5" border="0" width="100%">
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

					<table cellspacing="0" cellpadding="2" border="0">
						<tr>
							<td align=center class="big_white"><FONT  COLOR="#6E1008">&nbsp;  <B><?=strtoupper($profile['fname'])?> <?=strtoupper($profile['lname'])?></B> &nbsp; </FONT></td>
						</tr>
					</table>
					<BR><BR>
					<?=$table_body?>
					<TABLE cellspacing="0" cellpadding="5" border="0" width="85%" height="20%" >
						<TR>
							<TD valign="bottom"><B>Group Name: <?=$group_name?></B> </TD>
							<TD align=right valign="bottom" style="color:#C70000;font-size:12;padding-right:10;padding-bottom:10;"><B>Date: <?=date("m-d-Y")?></B> </TD>
						</TR>
					</TABLE>
			   </td>
			</tr>
			
	   </table>
	<!-- Print  Certificate -->
<?
	}

	if ($show)
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

