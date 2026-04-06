<?
$sitecontent_dto = $request->getAttribute("sitecontent_dto");
$schedule = $request->getAttribute("schedule");
$start_date = $request->getAttribute("start_date");
$get_availibilty_profile = $request->getAttribute("get_availibilty_profile");
$mail = $request->getAttribute("mail");
//echo '<pre>';var_dump($schedule);


//echo $start_date;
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
<script language="JavaScript" src="calendar/calendar_us.js"></script>
<link rel="stylesheet" href="calendar/calendar.css">
<script language = "Javascript" src="js/registration.js"></SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				//include_once 'inc/left.inc.php';
			?>
		</TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<TD valign=top>
			<BR>
				<TABLE cellspacing="0" cellpadding="0" border="0" width="97%" align=center>
					
					<tr>
						<td class="title"> &nbsp; <?=$sitecontent_dto->get_title();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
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
									var start = document.form.start_date.value;
									if (isDate(start)==false){
										document.form.start_date.focus()
										return false;
									}
									if (id=='next_date'){
										//path = 'main.php?do=clientschedule&action=home&start_date='+start+'&next=7';
										document.scheduleform.nextaction.value = "next";
										document.scheduleform.submit();
									}else if(id=='previous_date'){
										//path = 'main.php?do=clientschedule&action=home&start_date='+start+'&previous=7';
										document.scheduleform.nextaction.value = "previous";
										document.scheduleform.submit();
									}else if(id=='start_date'){
										path = 'main.php?do=clientschedule&action=home&start_date='+start;
										window.location = path;
									}
									if (path){
										//window.location = path;
									}

								}
							//-->
							</SCRIPT>
							<form name="form" action="main.php?do=clientschedule&action=home" method="post">
							<table cellspacing="0" cellpadding="0" width="97%" align="center">
								<tr class="forms">
									<td><INPUT TYPE="button" name="previous_date" value="Previous Week" onclick="set_date('previous_date');" class="button"></td>
									<td align=center><B>Week Starting: </B><input type="text" name="start_date" id="start_date" value="<?=$start_date?>" class="style" onkeypress="keypress_date('start_date', this.value);" maxlength="10" > 
										<script language="JavaScript">
											new tcal ({
												// form name
												'formname': 'form',
												// input name
												'controlname': 'start_date'
											});
										</script> &nbsp;<input type="button" value="GO" onclick="set_date('start_date');" class="button"></td>
									<td align=right><INPUT TYPE="button" name="next_date" value="Next Week" onclick="set_date('next_date');" class="button"></td>
								</tr>
							</table>
							</form>
							<form name="scheduleform" action="main.php?do=clientschedule&action=insert" method="post">
							<input type="hidden" name="id" value="<?=$schedule[0]["id"];?>">
							<input type="hidden" name="nextaction" value="">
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
									<td class="subtitle" align=center>SPECIAL REQUESTS</td>
									<td class="subtitle" align=center>DAY MODIFIED</td>
								</tr>
								';

								$exp_start_date = explode("/", $start_date);
								$s_m = $exp_start_date[0];
								$s_d = $exp_start_date[1];
								$s_y = $exp_start_date[2];

								for ($i=0; $i<7; $i++){
									$d = $s_d+$i;
									$m = $s_m;
									$y = $s_y;
									$mktime = date ("m/d/Y", mktime (0,0,0,intval($m),intval($d),intval($y)));
									$mktime_dbformat = date ("m-d-Y", mktime (0,0,0,intval($m),intval($d),intval($y)));

									$days = date ("l", mktime (0,0,0,intval($m),intval($d),intval($y)));
									for ($k=0; $k<count($schedule); $k++){
										//echo $schedule[$k]["start_date"].'='.$mktime_dbformat.'<BR>';
										if ($schedule[$k]["start_date"] == $mktime_dbformat){
											$shift = $schedule[$k]["shift"];
											$max_hours = $schedule[$k]["max_hours"];
											$note = $schedule[$k]["note"];
											$modify_date = $schedule[$k]["modify_date"];
											break;
										}
									}
									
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
									<td align=center><?=$mktime?><input type="hidden" name="start_date<?=$i?>" value="<?=$mktime?>"></td>
									<td><?=$days?></td>
									<td>
										<select name="shift<?=$i?>" class="style">
											<option value="   ">
											<option value="Any Shift" <?if ($shift=="Any Shift") echo "selected";?>>Any Shift
											<option value="Day" <?if ($shift=="Day") echo "selected";?>>Day
											<option value="Day Evening" <?if ($shift=="Day Evening") echo "selected";?>>Day / Evening
											<option value="Day Night" <?if ($shift=="Day Night") echo "selected";?>>Day / Night
											<option value="Evening" <?if ($shift=="Evening") echo "selected";?>>Evening
											<option value="Evening / Night" <?if ($shift=="Evening / Night") echo "selected";?>>Evening / Night
											<option value="Night" <?if ($shift=="Night") echo "selected";?>>Night
											<option value="Not Available" <?if ($shift=="Not Available") echo "selected";?>>Not Available 
											
										</select>
									</td>
									<td align=center>
										<select name="max_hours<?=$i?>" class="style">
											<option value="8" <?if ($max_hours=="8") echo "selected";?>>8
											<option value="12" <?if ($max_hours=="12") echo "selected";?>>12
											<option value="16" <?if ($max_hours=="16") echo "selected";?>>16
											<option value="Any" <?if ($max_hours=="Any") echo "selected";?>>Any
										</select>
									</td>
									<td align=center><input type="text" name="note<?=$i?>" class="style" value="<?=$note?>"></td>
									
									<td align=center><?=$modify_date?></td>
								</tr>
								<?}?>
								
							</table>
							
							<BR>
							<TABLE align="center">
								<tr>
									<td align=center colspan=6><input type="submit" value=" Send " name="send" class="button"></td>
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
					
						mail($to[$i], $subject, $body, $headers);
						$j--;
					}
				}
				?>
			   <BR><BR>
				<TABLE cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
					<tr>
						<td class="title"> &nbsp; Create Availability Profile:</td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
					<td>
						<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
						<tr>
							<td valign="top">
								<?
								$miles = (isset($get_availibilty_profile[0]["miles"])) ? $get_availibilty_profile[0]["miles"] : "";
								$preference = (isset($get_availibilty_profile[0]["preference"])) ? $get_availibilty_profile[0]["preference"] : "";
								$preference1 = (isset($get_availibilty_profile[0]["preference1"])) ? $get_availibilty_profile[0]["preference1"] : "";
								$preference2 = (isset($get_availibilty_profile[0]["preference2"])) ? $get_availibilty_profile[0]["preference2"] : "";
								$calls = (isset($get_availibilty_profile[0]["calls"])) ? $get_availibilty_profile[0]["calls"] : "";
								?>
								<form name="availabilityProfileForm" action="main.php?do=clientschedule&action=availability_profile" method="post">
								<table cellspacing="0" cellpadding="0" width="97%">
									<tr class="forms">
										<td><B>Willing to travel</B></td>
										<td><input type="text" name="miles" value="<?=$miles?>" class="style" style="width:250px">  Miles</td>
									</tr>
									<tr class="forms">
										<td><B>Facility Preference</B></td>
										<td><input type="text" name="preference" value="<?=$preference?>" class="style" style="width:250px"></td>
									</tr>
									<tr class="forms">
										<td></td>
										<td><input type="text" name="preference1" value="<?=$preference1?>" class="style" style="width:250px"></td>
									</tr>
									<tr class="forms">
										<td></td>
										<td><input type="text" name="preference2" value="<?=$preference2?>" class="style" style="width:250px"></td>
									</tr>
									<tr class="forms">
										<td><B>Available for Last minute calls</B></td>
										<td>
											<select name="calls">
												<option value="">Select
												<option value="Yes" <?if ($calls == "Yes")echo "selected";?>>Yes
												<option value="No" <?if ($calls == "No")echo "selected";?>>No
											</select>
										</td>
									</tr>
									<tr class="forms">
										<td></td>
										<td><BR><INPUT TYPE="submit" value="Save Availability Profile" class="button"></td>
									</tr>
								</table>
								</form>
							</td> 
						</tr>
						</table>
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
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

