<?
$sitecontent_dto = $request->getAttribute("sitecontent_dto");
$schedule = $request->getAttribute("schedule");
$mail = $request->getAttribute("mail");

$start_date = date("m-d-Y");
$modify_date = date("m/d/Y");
if ($schedule->getstart_date() && $schedule->getmodify_date()){
	$start_date = $schedule->getstart_date();
	$modify_date = $schedule->getmodify_date();
}

if (isset($_REQUEST['start_date'])){
	$start_date = $_REQUEST['start_date'];
}
if (isset($_REQUEST['start_date']) && isset($_REQUEST['next'])){
	$start_date = $_REQUEST['start_date'];
	$exp_start_date = explode("-",$start_date);
	$s_m = $exp_start_date[0];
	$s_d = $exp_start_date[1];
	$s_y = $exp_start_date[2];
	$d = $s_d+7;
	$m = $s_m;
	$y = $s_y;
	$mktime = date ("m-d-Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
	$start_date = $mktime;
}else if(isset($_REQUEST['start_date']) && isset($_REQUEST['previous'])){
	$start_date = $_REQUEST['start_date'];
	$exp_start_date = explode("-",$start_date);
	$s_m = $exp_start_date[0];
	$s_d = $exp_start_date[1];
	$s_y = $exp_start_date[2];
	$d = $s_d-7;
	$m = $s_m;
	$y = $s_y;
	$mktime = date ("m-d-Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
	$start_date = $mktime;
}
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
<script language="JavaScript" src="js/calendar.js" type="text/javascript"></script>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" valign=top align=center>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"> &nbsp; <?=$sitecontent_dto->get_title();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top" height="25">Welcome <?=strtoupper($_SESSION["nurse_fname_sessionid"])?></td> 
								</tr>
								<tr>
									<td valign="top"><?=$sitecontent_dto->get_description();?></td> 
								</tr>
						
							</table>
							<BR>
							<SCRIPT LANGUAGE="JavaScript">
							<!--
								function set_date(id){
									start = document.form.start_date.value
									if (id=='next_date'){
										path = 'main.php?do=clientschedule&action=home&start_date='+start+'&next=7';
									}else if(id=='previous_date'){
										path = 'main.php?do=clientschedule&action=home&start_date='+start+'&previous=7';
									}else if(id=='start_date'){
										path = 'main.php?do=clientschedule&action=home&start_date='+start;
									}
									if (path){
										window.location = path;
									}

								}
							//-->
							</SCRIPT>
							<form name="form" action="main.php?do=clientschedule&action=insert" method="post">
							<input type="hidden" name="id" value="<?=$schedule->getid();?>">
							<table cellspacing="0" cellpadding="0" width="97%">
								<tr class="forms">
									<td><INPUT TYPE="button" name="previous_date" value="Previous 7 Days" onclick="set_date('previous_date');" class="button"></td>
									<td align=center><B>Week Starting: </B><input type="text" name="start_date" readonly value="<?=$start_date?>" class="style"> <a href="javascript:show_calendar('form.start_date');" onmouseover="window.status='Date Picker';return true;" onmouseout="window.status='';return true;" ><img src="images/cal.gif" width="14" alt="Calendar" height="14" border=0></a> &nbsp;<input type="button" value="GO" onclick="set_date('start_date');" class="button"></td>
									<td align=right><INPUT TYPE="button" name="next_date" value="Next 7 Days" onclick="set_date('next_date');" class="button"></td>
								</tr>
							</table>
							<?
							
								$body = "";
							$body_name = '
								<P>
									Name: '.$_SESSION["nurse_fname_sessionid"].' '.$_SESSION["nurse_lname_sessionid"].'
								</p>
								
								';
							
							echo $body .= '
							<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" class="border" width="97%">
								<tr>
									<td class="subtitle" align=center>DATE</td>
									<td class="subtitle" align=center>DAY</td>
									<td class="subtitle" align=center>SHIFT</td>
									<td class="subtitle" align=center>MAX HOUR</td>
									<td class="subtitle" align=center>NOTE</td>
									<td class="subtitle" align=center>DAY MODIFIED</td>
								</tr>
								';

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

								<?
								$body .= '
								<tr class="forms">
									<td align=center>'.$mktime.'</td>
									<td align=center>'.$days.'</td>
									<td align=center>'.$shift.'</td>
									<td align=center>'.$max_hours.'</td>
									<td align=center>'.$note.'</td>
									<td align=center>'.$modify_date.'</td>
								</tr>
								';	
								?>
								
								<tr class="forms">
									<td align=center><?=$mktime?></td>
									<td><?=$days?></td>
									<td>
										<select name="shift<?=$i?>" class="style">
<option value="   ">
											<option value="Any Shift" <?if ($shift=="Any Shift") echo "selected";?>>Any Shift
											<option value="Day" <?if ($shift=="Day") echo "selected";?>>Day
											<option value="Day Evening" <?if ($shift=="Day Evening") echo "selected";?>>Day / Evening
											<option value="Day Night" <?if ($shift=="Day Night") echo "selected";?>>Day / Night
<option value="Not Available" <?if ($shift=="Not Available") echo "selected";?>>Not Available 
<option value="Evening / Night" <?if ($shift=="Evening / Night") echo "selected";?>>Evening / Night
										</select>
									</td>
									<td align=center>
										<select name="max_hours<?=$i?>" class="style">
											<option value="8" <?if ($max_hours=="8") echo "selected";?>>8
											<option value="12" <?if ($max_hours=="12") echo "selected";?>>12
											<option value="Any" <?if ($max_hours=="Any") echo "selected";?>>Any
										</select>
									</td>
									<td align=center><input type="text" name="note<?=$i?>" class="style" value="<?=$note?>"></td>
									
									<td align=center><?=$modify_date?></td>
								</tr>
								<?}?>
								
							</table>
							
							<BR>
							<TABLE>
								<tr>
									<td align=center colspan=6><input type="submit" value="Update"></td>
								</tr>
							</TABLE>
							</form>
			           </td>
		            </tr>
					
	           </table>
			   <?
			   $body = $body_name.$body;
				if ($mail=="yes"){
				    $nurse_email = $_SESSION['nurse_email_sessionid'];
					$admin_email = $_SESSION['admin_email'];
					
					$to = array($admin_email, $nurse_email);
					$j=1;
					for ($i=0; $i<count($to); $i++){
					
						$subject  = "Nurses Schedule";
						$headers  = "MIME-Version: 1.0\r\n";
						$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
						$headers .= "From:$to[$j]";
					
						//mail($to[$i], $subject, $body, $headers);
						$j--;
					}
				}
				?>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

