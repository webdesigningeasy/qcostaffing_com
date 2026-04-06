<?
	$form = $request->getAttribute("form");
	
	$month = array("", "Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
	$state_array = array("Alabama", "Alaska", "Alberta", "American Samoa", "Arizona", "Arkansas", "Armed Forces Americas", "Armed Forces Europe", "Armed Forces Pacific", "British Columbia", "California", "Colorado", "Connecticut", "Delaware", "District Of Columbia", "Florida", "Georgia", "Guam", "Hawaii", "Idaho", "Illinois", "Indiana", "Iowa", "Kansas", "Kentucky", "Louisiana", "Maine", "Manitoba", "Maryland", "Massachusetts", "Michigan", "Minnesota", "Mississippi", "Missouri", "Montana", "Nebraska", "Nevada", "New Brunswick", "New Hampshire", "New Jersey", "New Mexico", "New York", "Newfoundland", "North Carolina", "North Dakota", "Northern Mariana Is", "Northwest Territories", "Nova Scotia", "Nunavut", "Ohio", "Oklahoma", "Ontario", "Oregon", "Palau", "Pennsylvania", "Prince Edward Island", "Province du Quebec", "Puerto Rico", "Rhode Island", "Saskatchewan", "South Carolina", "South Dakota", "Tennessee", "Texas", "Utah", "Vermont", "Virgin Islands", "Virginia", "Washington", "West Virginia", "Wisconsin", "Wyoming", "Yukon Territory", "Washington DC");

	if ($form){
		foreach($form[0] as $key=>$val) $$key = $val;
	}
	$disciplines_array = $disciplines;
	$available_duty_array = $available_duty;
	$available_dutytime_array = $available_dutytime;
	//echo "<PRE>";var_dump($form);
	if ($liability_expiration_date){

		$liability_expiration_arr	= explode("-", $liability_expiration_date);
		$liability_expiration		= $liability_expiration_arr[1]."/".$liability_expiration_arr[2]."/".$liability_expiration_arr[0];
	}

	if ($birth_date){
		$birth_date_arr	= explode("-", $birth_date);
		$birth_date		= $birth_date_arr[1]."/".$birth_date_arr[2]."/".$birth_date_arr[0];
	}
		
	if (stristr($ref_body, '<table') || stristr($work_body, '<table')  || stristr($education_body, '<table')  || stristr($license_body, '<table') || stristr($ref_body, 'table>') || stristr($work_body, 'table>')  || stristr($education_body, 'table>')  || stristr($license_body, 'table>') ){
		$full_additional_array = unserialize($full_additional_array);
		$ref_body = "";$license_body = "";$education_body = "";$work_body = "";
		if ($full_additional_array){
			$license_body_array = $full_additional_array[0];
			$education_body_array = $full_additional_array[1];
			$work_body_array = $full_additional_array[2];
			$ref_body_array = $full_additional_array[3];
			
			for($i=0; $i<count($license_body_array); $i++){
				if ($license_body_array[$i] && is_array($license_body_array[$i])){
					$license_body .= implode("|", $license_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($education_body_array); $i++){
				if ($education_body_array[$i] && is_array($education_body_array[$i])){
					$education_body .= implode("|", $education_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($work_body_array); $i++){
				if ($work_body_array[$i] && is_array($work_body_array[$i])){
					$work_body .= implode("|", $work_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($ref_body_array); $i++){
				if ($ref_body_array[$i] && is_array($ref_body_array[$i])){
					$ref_body .= implode("|", $ref_body_array[$i])."***";
				}
			}
		}
	}
?>
<HTML>
<HEAD>
<TITLE>View Nurse </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
<script language = "Javascript" src="js/ajax.js"></SCRIPT>
<script language = "Javascript" src="js/registration.js"></SCRIPT>
<SCRIPT LANGUAGE="JavaScript">
<!--
	function loadbody(){
		LoadTable('license_certification|number|issuing_organization|expiration_date', 'responseDiv_license_body', 'existRows_license_body');
		LoadTable('education_type|name_school_address|course|diploma|years_completed|other_skills', 'responseDiv_education_body', 'existRows_education_body');
		LoadTable('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving', 'responseDiv_work_body', 'existRows_work_body');
		LoadTable('references_name|references_address|references_phone', 'responseDiv_ref_body', 'existRows_ref_body');
	}
//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" onload="loadbody();">

<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Edit Nurse...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					
					<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<tr>
						<td align="center">
						
						<form action="main.php?do=nurse&action=update" method="post" name="form" onsubmit="return checkform();" enctype="multipart/form-data">
						
						<input type="hidden" name="id" value="<?=$id?>">
							
							<?
								if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
									?>
									<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?	}
							?>
							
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
									<td><textarea name="emergency_address" class="style" rows="3"><?=$emergency_address?></textarea></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>How did you hear about us: <font class="red">*</font></td>
									<td><textarea name="hear_about" class="style" rows="3"><?=$hear_about?></textarea></td>
								</tr>
							
							</table><BR>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">User Name/Password:</td> 
								</tr>
							</table>
							<?
							$sread = " readonly ";
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td nowrap width="50%"></td>
									<td width="50%"></td>
								</tr>
								
								<tr class="light_blue">
									<td nowrap width="50%">User id: <font class="red">*</font></td>
									<td width="50%">
										<TABLE cellpadding="0" cellspacing="0">
											<TR>
												<TD><input type="text" name="userid"  onblur="checkUserId(this.value, 'userres')" id="userid" value="<?=$userid?>" class="mstyle"><input type="hidden" id="userres_old" value="<?=$userid?>" class="mstyle"></TD>
												<TD>&nbsp;</TD>
												<TD><div id="userres" style="color:red;font-weight:bold;display:inline;"></div></TD>
											</TR>
										</TABLE>									
								</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: <font class="red">*</font></td>
									<td><input type="password" name="password1" value="<?=$password1?>" class="mstyle"></td>
								</tr>								
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="<?=$email?>" class="mstyle"></td>
								</tr>
							</table>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">ADDRESS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Street: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="street" value="<?=$street?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Apt # / PO#:</td>
									<td><input type="text" name="app_house" value="<?=$app_house?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: <font class="red">*</font></td>
									<td><input type="text" name="city" value="<?=$city?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>State: <font class="red">*</font></td>
									<td>
									<SELECT NAME="state" class="style">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($state==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code: <font class="red">*</font></td>
									<td><input type="text" name="zipcode" value="<?=$zipcode?>" maxlength="5" class="mstyle"></td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: </td>
									<td><input type="text" name="p_street" value="<?=$p_street?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: </td>
									<td><input type="text" name="p_city" value="<?=$p_city?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: </td>
									<td>
									<SELECT NAME="p_state" class="style">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($p_state==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Zip Code: </td>
									<td><input type="text" name="p_zipcode" value="<?=$p_zipcode?>" class="style"></td>
								</tr>
							</table><BR>	
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINES IN WHICH YOU ARE PRESENTLY WORKING:</td> 
								</tr>
							</table>
							
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
										<?										
										$disciplines_txt_array = array("Nurse Practitioner", "RN", "LPN", "MSW", "BSW", "D/A Counselor", "Behavioral Specialist", "Mobile Therapist", "Therapeutic Support Staff", "Direct Care", "Mental Health Tech", "CNA", "Psychiatrist", "Psychologist", "MA");
										?>
										<TABLE width="97%">
											<TR>
												<?$j=0;
													for($i=0; $i<count($disciplines_txt_array); $i++){
												?>
													<TD width="33%"><input type="checkbox" name="disciplines[]" <?if (strstr($disciplines_array, $disciplines_txt_array[$i])){?> checked <?}?> value="<?=$disciplines_txt_array[$i]?>"> <B><?=$disciplines_txt_array[$i]?></B></TD>
												<?
													$j++;
													if($j >2){
														echo '</tr><tr>';
														$j=0;
													}
												}
												?>
											</TR>
											<tr><td colspan="3">
											<?
											$otherDisplay = "none";
											if (strstr($disciplines_array, "Other")){ 
												$otherVal = str_replace("Other - ", "", substr($disciplines_array, strrpos($disciplines_array, "Other"), strlen($disciplines_array)));
												$otherDisplay = "";
												$otherChk = "checked";
											}?>
											<input type="checkbox" name="disciplines[]" value="" <?=$otherChk?> id="disciplines_other_chk" onclick="displayInput(this, 'disciplines_other');"> <B>Other</B> <input type="text" id="disciplines_other" style="display:<?=$otherDisplay?>;width:500px;" onblur="setOther(this, 'disciplines_other_chk');" value="<?=$otherVal?>" class="style"></td></tr>
										</TABLE>


									</td>
								</tr>								
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PLEASE CHECK AREA WHERE YOU HAVE AT LEAST ONE YEAR EXPERIENCE:</td> 
								</tr>
							</table>
							<?
								$hospital = 0;
								$nursing = 0;
								$psychiatric = 0;
								$prison = 0;
								$med = 0;
								$available_duty = explode("|", $available_duty_array);
								for ($i=0; $i<count($available_duty); $i++){
									
									if ("Hospital General Duty"== $available_duty[$i]) $hospital = 1;
									
									if ($available_duty[$i] =="Nursing Home") $nursing = 1;
									
									if ($available_duty[$i] =="Psychiatric") $psychiatric = 1;
									
									if ($available_duty[$i] =="Prison") $prison = 1;
									
									if ($available_duty[$i] =="Med - Surg") $med = 1;
								}

								$am7 = 0;
								$pm3  = 0;
								$pm11 = 0;
								$hr12 = 0;
								$available_dutytime = explode("|", $available_dutytime_array);
								for ($i=0; $i<count($available_dutytime); $i++){
										
									if ($available_dutytime[$i]=="7 AM - 3 PM") $am7 = 1;
									
									if ($available_dutytime[$i] =="3 PM - 11 PM") $pm3 = 1;
									
									if ($available_dutytime[$i] =="11 PM - 7 PM") $pm11 = 1;
									
									if ($available_dutytime[$i] =="12 Hr. Shifts") $hr12 = 1;
									
								}
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
										<TABLE width="97%">
											<TR class="light_blue">
												<td width="33%"><input type="checkbox" name="available_duty[]" <?if ($hospital){?> checked <?}?> value="Hospital General Duty"> Hospital General Duty </td>
												<td width="33%"><input type="checkbox" name="available_duty[]" value="Nursing Home" <?if ($nursing){?> checked <?}?>> Nursing Home </td>
												<td width="33%"><input type="checkbox" name="available_duty[]" value="Psychiatric" <?if ($psychiatric){?> checked <?}?>> Psychiatric </td>
											</TR>
											<TR class="light_blue">
												<td><input type="checkbox" name="available_duty[]" value="Prison" <?if ($prison){?> checked <?}?>> Prison </td>
												<td><input type="checkbox" name="available_duty[]" value="Med - Surg" <?if ($med){?> checked <?}?>> Med /Surg</td>
												<td><input type="checkbox" name="available_duty[]" value="Residential" <?if (stristr($available_duty_array, 'Residential')){?> checked <?}?>> Residential</td>
											</TR>
											<TR class="light_blue">
												<td><input type="checkbox" name="available_duty[]" value="Group Home" <?if (stristr($available_duty_array, 'Group Home')){?> checked <?}?>> Group Home</td>
												<td><input type="checkbox" name="available_duty[]" value="Developmental Disabilities" <?if (stristr($available_duty_array, 'Developmental Disabilities')){?> checked <?}?>> Developmental Disabilities</td>
												<td><input type="checkbox" name="available_duty[]" value="Drug and Alcohol" <?if (stristr($available_duty_array, 'Drug and Alcohol')){?> checked <?}?>> Drug and Alcohol </td>
											</TR>
											<tr><td colspan="3">
											<?
											$experience_otherDisplay = "none";
											if (strstr($available_duty_array, "Other")){ 
												$experience_otherVal = str_replace("Other - ", "", substr($available_duty_array, strrpos($available_duty_array, "Other"), strlen($available_duty_array)));
												$experience_otherDisplay = "";
												$experience_otherChk = "checked";
											}?>
											<input type="checkbox" name="available_duty[]" value="" <?=$experience_otherChk?> id="experience_other_chk" onclick="displayInput(this, 'experience_other');"> <B>Other</B> <input type="text" id="experience_other" style="display:<?=$experience_otherDisplay?>;width:500px;" onblur="setOther(this, 'experience_other_chk');" value="<?=$experience_otherVal?>" class="style"></td>
											<td></td>
											<td></td>
											</tr>
										</TABLE>
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">ASSIGNMENT TYPES:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td class="light_blue">
										<?
$assignment_types_txt_array = array("Temporary", "Temporary to Permanent", "Direct Placement", "Per Diem", "Full Time", "Part Time", "8-12 week assignments", "6-8 week assignments");


?>										
										<TABLE width="97%">
											<TR class="light_blue">
												<?$j=0;
													for($i=0; $i<count($assignment_types_txt_array); $i++){
													?>
														<td width="33%"><input type="checkbox" name="available_dutytime[]" <?if (strstr($available_dutytime_array, $assignment_types_txt_array[$i])){?> checked <?}?> value="<?=$assignment_types_txt_array[$i]?>"><?=$assignment_types_txt_array[$i]?></td>
													<?
													
													$j++;
													if($j >2){
														echo '</tr><tr class="light_blue">';
														$j=0;
													}
												}
												?>
											</TR>
											<tr><td colspan="3">
											<?
											$assignment_otherDisplay = "none";
											if (strstr($available_dutytime_array, "Other")){ 
												$assignment_otherVal = str_replace("Other - ", "", substr($available_dutytime_array, strrpos($available_dutytime_array, "Other"), strlen($available_dutytime_array)));
												$assignment_otherDisplay = "";
												$assignment_otherChk = "checked";
											}?>
											<input type="checkbox" name="available_dutytime[]" value="" <?=$assignment_otherChk?> id="assignment_other_chk" onclick="displayInput(this, 'assignment_other');"> <B>Other</B> <input type="text" id="assignment_other" style="display:<?=$assignment_otherDisplay?>; width:500px;" onblur="setOther(this, 'assignment_other_chk');" value="<?=$assignment_otherVal?>" class="style"></td>
											<td></td>
											<td></td>
											</tr>
										</TABLE>
									</td>
								</tr>

							</table><BR>
							<textarea style="display:none;" id="existRows_license_body" name="existRows_license_body"><?=$license_body?></textarea>

							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">LICENSE AND CERTIFICATIONS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
									<table cellSpacing="1" cellPadding="1" width="100%" border="0">
										<tr bgcolor="#F8F8F8">
											<td id="section_license">
												<div id="responseDiv_license_body"></div>
											</td>
										</tr>
									</table>
								</TD>
							</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Type of License or Certification: </td>
									<td width="50%"><input type="text" id="license_certification" name="license_certification" value="" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Number: </td>
									<td><input type="text" id="number" name="number" value="" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Issuing organization or State: </td>
									<td><input type="text" id="issuing_organization" name="issuing_organization" value="" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Expiration Date: </td>
									<td><input type="text" id="expiration_id" name="expiration_date" class="style" onkeypress="keypress_date('expiration_id', this.value);" maxlength="10" onblur="ValidateForm(id);"  value=""> &nbsp; MM/DD/YYYY</td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_license_add"><span class="arrow" onclick="check_lic_cert('responseDiv_license_body', 'existRows_license_body');"><B>+Add Additional License/Certification</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<textarea style="display:none;" id="existRows_education_body" name="existRows_education_body"><?=$education_body?></textarea>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">EDUCATION:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
									<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_education">
													<div id="responseDiv_education_body"></div>
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Type:  <font class="red">*</font></td>
									<td width="50%">
										<SELECT NAME="education_type" ID="education_type" class="style">
											<OPTION value="">Select Type
											<OPTION value="High School">High School
											<OPTION value="College">College
											<OPTION value="Trade School">Trade School											
											<OPTION value="GED">GED
											<OPTION value="RN">RN
											<OPTION value="LPN">LPN
											<OPTION value="Social Work">Social Work
										</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Name of School and Address:  <font class="red">*</font></td>
									<td><input type="text" name="name_school_address" id="name_school_address" value="" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Course / Major:  <font class="red">*</font></td>
									<td><input type="text" name="course" id="course" value="" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Diploma /Degree:  <font class="red">*</font></td>
									<td>
									<SELECT NAME="diploma" id="diploma" class="style">
										<OPTION value="">Select Diploma /Degree
										<OPTION value="Diploma">Diploma
										<OPTION value="Degree">Degree
									</SELECT>
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Years Completed:  <font class="red">*</font></td>
									<td><input type="text" name="years_completed" id="years_completed" value="" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Other skills:</td>
									<td><input type="text" name="other_skills" id="other_skills" value="" class="style"></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_education_add"><span class="arrow" onclick="check_education(this, 'existRows_education_body', 'responseDiv_education_body');"><B>+Add Additional Education</B></A></td>
									<td></td>
								</tr>
							</table><BR>

							<textarea style="display:none;" id="existRows_work_body" name="existRows_work_body"><?=$work_body?></textarea>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">WORK EXPERIENCE (Minimum of 1 year related experience.):</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_work">
													<div id="responseDiv_work_body"></div>
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Name of Organization:  <font class="red">*</font></td>
									<td width="50%"><input type="text" name="present_organization" id="present_organization" value="" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Employment Dates:  <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											 
											  <td ><B>From:</B> MM/YYYY<BR><input type="text" id="work_experience_to" name="work_experience_to" class="mstyle" onkeypress="keypress_work('work_experience_to', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value=""></td>
												
											<td><B>To:</B> MM/YYYY<BR><input type="text" id="work_experience_from" name="work_experience_from" class="mstyle" onkeypress="keypress_work('work_experience_from', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value=""></td>
												 </td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr  class="light_blue">
									<td>Can we contact your present employer for work verification <font class="red">*</font></td>
									<td>
									  <SELECT NAME="present_employer" id="present_employer" class="style">
										<OPTION value="Y">Yes
										<OPTION value="N">No
									</SELECT>
									</td>
								</tr>
								
								<tr class="row_white">
									<td nowrap>Name and Title of Immediate Supervisor:  <font class="red">*</font></td>
									<td><input type="text" name="present_supervisor" id="present_supervisor" value="" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Address:  <font class="red">*</font></td>
									<td><input type="text" name="present_address" id="present_address" value="" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone number to verify employment:  <font class="red">*</font></td>
									<td><input type="text" name="verify_employment_phone" value="" class="mstyle" id="verify_employment_phone" onkeypress="keypress('verify_employment_phone', this.value);" maxlength="12"></td>
								</tr>								
								<tr class="row_white">
									<td nowrap>Salary: <font class="red">*</font></td>
									<td><input type="text" name="employment_salary" id="employment_salary" value="" class="mstyle">
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Reason for leaving:  <font class="red">*</font></td>
									<td><textarea name="reason_leaving" id="reason_leaving" class="mstyle"></textarea></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_work_add"><span class="arrow" onclick="checkform_work(this, 'existRows_work_body', 'responseDiv_work_body');"><B>+Add Additional Work Experience</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PROFESSIONAL LIABILITY  (Submit copy of current face sheet)</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap>Current Malpractice Carrier </td>
									<td width="50%"><input type="text" name="liability_carrier" id="liability_carrier" value="<?=$liability_carrier?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Contact: </td>
									<td width="50%"><input type="text" name="liability_contact" value="<?=$liability_contact?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Amount: </td>
									<td><input type="text" name="liability_amount" value="<?=$liability_amount?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Expiration Date: </td>
									<td>
									<input type="text" id="liability_expiration_id" name="liability_expiration" class="style" onkeypress="keypress_date('liability_expiration_id', this.value);" maxlength="10" onblur="ValidateForm(id);" value="<?=$liability_expiration?>"> &nbsp; MM/DD/YYYY</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone Number: </td>
									<td><input type="text" name="liability_phone" value="<?=$liability_phone?>" id="liability_phone_id" onkeypress="keypress('liability_phone_id', this.value);" maxlength="12" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td colspan=2 class="normal">Have malpractice claims, settlements, or judgments been made against you in the past 
									- explain on separate sheet<BR> <input type="radio" name="liability_malpractice" value="Y" <?if ($liability_malpractice!="N"){?> checked <?}?>> Yes  <input type="radio" name="liability_malpractice" value="N" <?if ($liability_malpractice=="N"){?> checked <?}?>> No  <BR>
									Are any suits pending?  <input type="radio" name="liability_pending" <?if ($liability_pending!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="liability_pending" value="N" <?if ($liability_pending=="N"){?> checked <?}?>> No
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINARY ACTIONS AND SANCTIONS	ALL QUESTIONS MUST BE ANSWERED, IF ANSWER IS YES, PLEASE PROVIDE EXPLANATION in COMMENT SECTION. </td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td colspan=2 class="normal">1.	Is there any reason why you may not be able to perform essential functions of the assignments with or without accommodation?  <input type="radio" name="disciplinary_accommodation"  <?if ($disciplinary_accommodation!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="disciplinary_accommodation" value="N" <?if ($disciplinary_accommodation=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">2.	Do you presently have a chemical dependency/substance abuse problem?  <input type="radio" name="disciplinary_dependency" <?if ($disciplinary_dependency!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="disciplinary_dependency" value="N"  <?if ($disciplinary_dependency=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">3.	Has your authorization to practice in any jurisdiction ever been revoked, suspended, or subject to any conditions or limitations. <input type="radio" name="disciplinary_authorization" <?if ($disciplinary_authorization!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="disciplinary_authorization" value="N" <?if ($disciplinary_authorization=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">4.	Have you ever been arrested or convicted of a felony/ misdemeanors or are you presently under indictment for a felony/ misdemeanors. <BR><input type="radio" <?if ($disciplinary_arrested!="N"){?> checked <?}?> name="disciplinary_arrested" value="Y"> Yes    <input type="radio" name="disciplinary_arrested" value="N" <?if ($disciplinary_arrested=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">5.	Have you ever been reprimanded, censured, excluded, suspended, or disqualified by Medicare, Federal Health Benefit programs, or any managed care organization?  <input type="radio" name="disciplinary_reprimanded" <?if ($disciplinary_reprimanded!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="disciplinary_reprimanded" value="N" <?if ($disciplinary_reprimanded=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">6.	Have you ever been disciplined by the state licensing or authorizing agency or any professional conduct board, or have you have been reprimanded or fined by the state agency that disciplines nurses or allied health professionals. <input type="radio" name="disciplinary_disciplined" <?if ($disciplinary_disciplined!="N"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="disciplinary_disciplined" value="N" <?if ($disciplinary_disciplined=="N"){?> checked <?}?>> No</td>
								</tr>
								<tr class="row_white">
									<td nowrap valign=top>Comment: </td>
									<td><textarea name="comment" class="style" rows="7" style="width:400;"><?=$comment?></textarea></td>
								</tr>
							</table><BR>
							<textarea style="display:none;" id="existRows_ref_body" name="existRows_ref_body"><?=$ref_body?></textarea>

							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">REFERENCES</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_ref">
													<div id="responseDiv_ref_body"></div>
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="row_white">
									<td nowrap>Name <font class="red">*</font></td>
									<td width="50%"><input type="text" name="references_name" id="references_name" value="" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Address: </td>
									<td width="50%"><textarea name="references_address" id="references_address" class="style"></textarea></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone #: <font class="red">*</font></td>
									<td><input type="text" name="references_phone" value="" id="references_phone" onkeypress="keypress('references_phone', this.value);" maxlength="12" class="mstyle"></td>
								</tr>
								<tr>
									<td nowrap height="55" align=right colspan=2 style="dispaly:show" id="section_ref_add"><span class="arrow" onclick="references_resume(this, 'existRows_ref_body', 'responseDiv_ref_body');"><B>+Add Additional References</B></A></td>
									<td></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Upload Resume:</td>
									<td><input type="file" name="myresume" id="myresume"><input type="hidden" name="old_myresume" id="old_myresume" value="<?=$myresume?>">
									<?if ($myresume){?>
									<BR><A HREF="download.php?download_file=<?=urlencode($myresume)?>" target="_blank">View Uploaded Resume</A>
									<?}?>
									</td>
								</tr>
							</table><BR>
							<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
									<TD>
									<p align=justify>
									<B>RELEASE AND AUTHORIZATION:</B><BR><BR>
									<UL>
										<LI>I hereby affirm that the information provided in this application and accompanying documents is true and complete.

										<LI>I authorize Quality Care Options to obtain information that may be relevant to an evaluation of my educational and professional credentials, including information pertaining to disciplinary actions, criminal background, child abuse clearance, professional liability and malpractice claims, employment verification. 

										<LI>I understand that if I falsify, misrepresent, or omit information on this application that it may result in failure to obtain an assignment.

										<LI>I authorize Quality Care Options to disclose information relating to my qualifications, ability, and character to any potential customer for the purpose of fulfilling an assignment.  I also release Quality Care Options from all liability for any damages from the disclosure of this information.

										<LI>I release all parties and persons from any and all liability of all damages that may result in furnishing information to Quality Care Options as well as from the use or disclosure of such information by Quality Care Options or any of its employees.

										<LI>I understand if there is any change with my professional credentials, (claims pending, disciplinary actions etc) I must inform Quality Care Options as soon as possible. 

										<LI>I understand that if I am hired as an Independent Contractor, Quality Care Options does not guarantee any specific number of hours or shifts.
									</UL>
									</p>
									</TD>
								</TR>
							</TABLE><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle"></td> 
								</tr>
							</table>
							
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								
								<tr class="row_white">
									<td nowrap>Initial <font class="red">*</font></td>
									<td width="50%"><input type="text" name="initial" id="initial" value="<?=$initial?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Current Date: </td>
									<td width="50%"><input type="text" name="created_date" value="<?=$createddate?>" readonly class="mstyle"></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align=center><input type="submit" class="button" name="updateApplication" value=" Update Application"></td>
								</tr>
							</table><BR>
							</form><BR>
							
							</TD>
								</TR>
							</TABLE>
				</TD>

				</TR>

			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

