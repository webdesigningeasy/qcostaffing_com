<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
$modify = false;

if(isset($_SESSION["personal_data"]))
foreach($_SESSION["personal_data"] as $key=>$val) $$key = $val;

if(stristr($birth_date, "-")){
	$birth_date_arr	= explode("-", $birth_date);
	$birth_date		= $birth_date_arr[1]."/".$birth_date_arr[2]."/".$birth_date_arr[0];
}
?>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			<div style="widht:100%;display:none;" id="waitMessage" align="center" valign="middle">	
				<div style="position:absolute;z-index:10;top:50%;width:300px;background:white;border:solid 2px red;">
					<TABLE cellpadding="10" width="100%" cellspacing="0">
						<TR>
							<TD bgcolor="red" style="color:white;">Error Message</TD>
							<TD bgcolor="red" align="right"><A HREF="javascript:hideDiv('waitMessage');void(0);" style="color:white;"><B>X</B></A></TD>
						</TR>
						<TR>
							<TD><div id="MessageWindow"></div></TD>
						</TR>
					</TABLE>
				</div>
			</div>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title">Application for Assignment</td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr>
						<td>
							<?
							if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
								$error_message = str_replace("'", "\'", $_REQUEST["message"]);
									?>
									<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?
							}?>
							<TABLE cellspacing="0" cellpadding="0" height="50" border="0" width="100%" style="background:url('images/tab_bg.gif');">
								<TR>
									<TD><IMG SRC="images/tab_arrow_left.gif" WIDTH="1" HEIGHT="50" BORDER="0" ALT=""></TD>
									<TD valign="top">
										<?include_once 'steps_navigation.inc.php';?>
									</TD>
									<TD align="right"><IMG SRC="images/tab_arrow_last.gif" WIDTH="16" HEIGHT="50" BORDER="0" ALT=""></TD>
								</TR>
							</TABLE>
						</td>
					</tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						
						<form action="main.php?do=<?=$action_url?>&action=personal_data&step=personal_data" method="post" name="form" onsubmit="return personal_data();">
							<input type="hidden" name="re_location" id="re_location">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
										<?//=$sitecontent_dto->get_description();?>
									</td> 
								</tr>
							</table>
							<BR>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PERSONAL DATA:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Last Name: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="lname" value="<?=$lname?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: <font class="red">*</font></td>
									<td><input type="text" name="fname" value="<?=$fname?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Middle Initial: </td>
									<td><input type="text" name="m_initial" style="width: 25;" maxlength="1" value="<?=$m_initial?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Maiden Name: </td>
									<td><input type="text" name="maiden_name" value="<?=$maiden_name?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Social Security Number: <font class="red">*</font></td>
									<td>
									<?
									$stype = "text";
									$sread = "";
									if(isset($_SESSION['nurse_sessionid']) && $_SESSION['nurse_sessionid']!=""){
										$stype = "password";
										$sread = " readonly ";
									}
									?>
									<input type="<?=$stype?>" <?=$sread?> name="social_security_number" value="<?=$social_security_number?>" id="security_number" onkeypress="keypress_security('security_number', this.value);" maxlength="11" class="mstyle"></td>
									
								</tr>
								
								<tr class="row_white">
									<td nowrap>Primary Phone: <font class="red">*</font></td>
									<td><input type="text" name="home_phone" value="<?=$home_phone?>" id="PhoneNumber" onkeypress="keypress('PhoneNumber', this.value);" maxlength="12" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Secondary Phone: </td>
									<td><input type="text" name="cell_phone" value="<?=$cell_phone?>" class="style"  id="cell_phone_id" onkeypress="keypress('cell_phone_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Work Number: </td>
									<td><input type="text" name="work_number" value="<?=$work_number?>" class="style" id="work_number_id" onkeypress="keypress('work_number_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="light_blue">
									<td>Are you a citizen of the United States: </td>
									<td>
									<INPUT TYPE="radio" NAME="us_citizen" <?if ($us_citizen=="Y"){?> checked <?}elseif ($us_citizen=="")echo "checked";?> value="Y">Yes  <INPUT TYPE="radio" <?if ($us_citizen=="N"){?> checked <?}?> NAME="us_citizen"  value="N">No </td>
								</tr>
								<tr class="row_white">
									<td nowrap>Gender: </td>
									<td><INPUT TYPE="radio" NAME="gender" <?if ($gender!="Female"){?> checked <?}?> value="Male">Male  <INPUT TYPE="radio" <?if ($gender=="Female"){?> checked <?}?> NAME="gender"  value="Female">Female </td>

								</tr>
								<tr class="light_blue">
									<td nowrap>Driver's License  #: </td>
									<td><input type="text" name="driver_license" value="<?=$driver_license?>" class="style"></td>
									
								</tr>
								<tr class="row_white">
									<td nowrap>Date of Birth: <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											<td width="18%"><input type="text" id="birth_date_id" name="birth_date" class="mstyle" onkeypress="keypress_date('birth_date_id', this.value);" maxlength="10" value="<?=$birth_date?>"> &nbsp; MM/DD/YYYY</td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>In case of Emergency notify: </td>
									<td><input type="text" name="emergency" value="<?=$emergency?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Relationship to Applicant: </td>
									<td><input type="text" name="relationship_applicant" value="<?=$relationship_applicant?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Phone: </td>
									<td><input type="text" name="phone" value="<?=$phone?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
								</tr>

								<tr class="row_white">
									<td nowrap>Address of Emergency Contact: </td>
									<td><textarea name="emergency_address" class="style" cols="35" rows="5"><?=$emergency_address?></textarea></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>How did you hear about us: <font class="red">*</font></td>
									<td><textarea name="hear_about" class="mstyle" cols="35" rows="5"><?=$hear_about?></textarea></td>
								</tr>
							
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" name="next" class="style" value=" Next "></td>
								</tr>
							</table><BR>
							</form>
							<div id="test"></div>
							
			           </td>
		            </tr>
	           </table>
