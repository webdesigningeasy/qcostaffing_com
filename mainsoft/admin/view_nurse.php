<?
	$form=$request->getAttribute("form");
	
	if ($form){
		foreach($form[0] as $key=>$val) $$key = $val;
	}	
	$disciplines_array = $disciplines;
	
	$disciplines_txt_array = array("Nurse Practitioner", "RN", "LPN", "MSW", "BSW", "D/A Counselor", "Behavioral Specialist", "Mobile Therapist", "Therapeutic Support Staff", "Direct Care", "Mental Health Tech", "CNA", "Psychiatrist", "Psychologist", "MA");				//$disciplines_array = $disciplines_txt_array;	

	$assignment_types_txt_array = array("Temporary", "Temporary to Permanent", "Direct Placement", "Per Diem", "Full Time", "Part Time", "8-12 week assignments", "6-8 week assignments");

	$available_duty_array_txt_array = array("Hospital General Duty", "Nursing Home", "Psychiatric", "Prison", "Med - Surg", "Residential", "Group Home", "Developmental Disabilities", "Drug and Alcohol");
	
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
	
	//echo "<PRE>";var_dump(unserialize($full_additional_array));
	//exit;
?>

<HTML>
<HEAD>
<TITLE>View Nurse </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">

</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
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
							<TD><font size="4">View Nurse...</font></TD>
							<td align=right><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="#a" CLASS="tab1" onclick="javscript:document.print.submit()">Print this Application Assignment</A></td>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						
												  
						
						</TD></TR>
						
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					
					<?
						if ($us_citizen=="Y") $getus_citizen = "Yes";
						if($us_citizen=="N") $getus_citizen = "No";

						if ($present_employer=="Y") $getpresent_employer = "Yes";
						if ($present_employer=="N") $getpresent_employer = "No";
						
						if ($liability_malpractice=="Y") $getliability_malpractice = "Have malpractice claims, settlements, or judgments been made against you in the past";
									
						if ($liability_malpractice=="N") $getliability_malpractice = " - explain on separate sheet ";

						if ($liability_pending=="Y") $getliability_pending = "Are any suits pending? Yes ";
						if ($liability_pending=="N") $getliability_pending = "Are any suits pending?  No"; 
						
						if ($disciplinary_accommodation=="Y") $getdisciplinary_accommodation = "Yes";
						if ($disciplinary_accommodation=="N") $getdisciplinary_accommodation = "No";

						
						if ($disciplinary_dependency=="Y") $getdisciplinary_dependency = "Yes";
						if ($disciplinary_dependency=="N") $getdisciplinary_dependency = "No";

						if ($disciplinary_authorization=="Y") $getdisciplinary_authorization = "Yes";
						if ($disciplinary_authorization=="N") $getdisciplinary_authorization = "No";

						if ($disciplinary_arrested=="Y") $getdisciplinary_arrested = "Yes";
						if ($disciplinary_arrested=="N") $getdisciplinary_arrested = "No";

						if ($disciplinary_reprimanded=="Y") $getdisciplinary_reprimanded = "Yes";
						if ($disciplinary_reprimanded=="N") $getdisciplinary_reprimanded = "No";
						
						if ($disciplinary_disciplined=="Y") $getdisciplinary_disciplined = "Yes";
						if ($disciplinary_disciplined=="N") $getdisciplinary_disciplined = "No";
						
						$available_duty_str = "";
						$available_duty = explode("|",$available_duty_array);
						$available_duty_str = makeTable($available_duty_array, $available_duty_array_txt_array);

						$available_dutytime_str = "";
						$available_dutytime = explode("|",$available_dutytime_array);
						$available_dutytime_str = makeTable($available_dutytime_array, $assignment_types_txt_array);

						$disciplines_str = "";
						$disciplines = explode("|", $disciplines_array);
						$disciplines_str = makeTable($disciplines_array, $disciplines_txt_array);
						
						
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
						
						$license_value = ($license_body) ? explode("***", $license_body) : "";//$full_additional_array[0];
						$education_value =  ($education_body) ? explode("***", $education_body) : ""; //$full_additional_array[1];
						$work_value = ($work_body) ? explode("***", $work_body) : ""; //$full_additional_array[2];
						$ref_value = ($ref_body) ? explode("***", $ref_body) : ""; //$full_additional_array[3];
						
						

						$getlicenses = "";
						$license_table = '
						<table cellspacing="0" cellpadding="0" border="0" width="97%">
							<tr class="light_blue">
								<td>License Certification</td>
								<td>Number</td>
								<td>Issuing Organization</td>
								<td>Expiration Date</td>
							</tr>';
						for ($i=0; $i<count($license_value); $i++){
							if ($license_value[$i] != ""){
								$lic_cols = explode("|", $license_value[$i]);
							$getlicenses .= '<tr>
								<td height="25">'.$lic_cols[0].'</td>
								<td>'.$lic_cols[1].'</td>
								<td>'.$lic_cols[2].'</td>
								<td>'.str_replace("-","/", $lic_cols[3]).'</td>
							</tr>';
							}
						}
						$license_end_table = '</table>';
						$license_certification = $license_table.$getlicenses.$license_end_table;
						
						$geteducation = "";
						$education_table = '
						<table cellspacing="0" cellpadding="0" border="0" width="97%">
							<tr class="light_blue">
								<td>Type</td>
								<td>Name of School and Address</td>
								<td>Course / Major</td>
								<td>Diploma /Degree</td>
								<td>Years Completed</td>
								<td>Other skills</td>
							</tr>';
						for ($i=0; $i<count($education_value); $i++){
							if ($education_value[$i] != ""){
								$lic_cols = explode("|", $education_value[$i]);
							$geteducation .= '<tr>
								<td height="25">'.$lic_cols[0].'</td>
								<td>'.$lic_cols[1].'</td>
								<td>'.$lic_cols[2].'</td>
								<td>'.$lic_cols[3].'</td>
								<td>'.$lic_cols[4].'</td>
								<td>'.$lic_cols[5].'</td>
							</tr>';
							}
						}
						$education_end_table = '</table>';
						$education = $education_table.$geteducation.$education_end_table;

						$getwork = "";
						$work_table = '
						<table cellspacing="0" cellpadding="2" border="0" width="97%">
							<tr class="light_blue">
								<td>Organization</td>
								<td>Employment Dates </td>
								<td>work verification</td>
								<td>Immediate Supervisor</td>
								<td>Address</td>
								<td>Phone number </td>
								
								<td>Salary</td>
								<td>Reason for leaving</td>
							</tr>';
						for ($i=0; $i<count($work_value); $i++){
							if ($work_value[$i] != ""){								
								$lic_cols = explode("|", $work_value[$i]);
							$getwork .= '<tr>
								<td height="25">'.$lic_cols[0].'</td>
								<td nowrap>From '.$lic_cols[1].' To '.$lic_cols[2].'</td>
								<td align=center>'.$lic_cols[3].'</td>
								<td>'.$lic_cols[4].'</td>
								<td>'.$lic_cols[5].'</td>
								<td nowrap>'.$lic_cols[6].'</td>
								<td>'.$lic_cols[7].'</td>
								<td>'.$lic_cols[8].'</td>
							</tr>';
							}
						}
						$work_end_table = '</table>';
						$work = $work_table.$getwork.$work_end_table;
						
						$getref = "";
						$ref_table = '
						<table cellspacing="0" cellpadding="0" border="0" width="97%">
							<tr class="light_blue">
								<td>Name </td>
								<td>Address</td>
								<td>Phone</td>
							</tr>';
						for ($i=0; $i<count($ref_value); $i++){
							if ($ref_value[$i] != ""){								
								$lic_cols = explode("|", $ref_value[$i]);
							$getref .= '<tr>
								<td height="25">'.$lic_cols[0].'</td>
								<td>'.$lic_cols[1].'</td>
								<td>'.$lic_cols[2].'</td>
							</tr>';
							}
						}
						$ref_end_table = '</table>';
						$ref = $ref_table.$getref.$ref_end_table;
						
						$body = "";
						$head = '
							<HTML>
							<HEAD>
							<TITLE>Quality Care Options</TITLE>
							<META NAME="Generator" CONTENT="EditPlus">
							<META NAME="Author" CONTENT="Quality Care Options">
							<META NAME="Keywords" CONTENT="Quality Care Options">
							<META NAME="Description" CONTENT="Quality Care Options">
							<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/admin_style.css">
							</head>
							<body>
							';
						$body1 = '
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PERSONAL DATA:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Last Name: </td>
									<td width="50%">'.$lname.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: </td>
									<td>'.$fname.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Middle Initial: </td>
									<td>'.$m_initial.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Maiden Name: </td>
									<td>'.$maiden_name.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Social Security Number: </td>
									<td>'.$social_security_number.'</td>
									
								</tr>
								<tr class="row_white">
									<td nowrap>Primary Phone: </td>
									<td>'.$home_phone.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Secondary Phone: </td>
									<td>'.$cell_phone.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Work Number: </td>
									<td>'.$work_number.'</td>
								</tr>
								<tr class="light_blue">
									<td>Are you a citizen of the United States: 
									</td>
									<td><B>'.$getus_citizen.'</B></td>
								</tr>
								<tr class="light_blue">
									<td>Gender</td>
									<td><B>'.$gender.'</B></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Driver"s License  #: </td>
									<td>'.$driver_license.'</td>
									
								</tr>
								<tr class="light_blue">
									<td nowrap>Date of Birth: </td>
									<td>'.$birth_date.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>In case of Emergency notify: </td>
									<td>'.$emergency.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Relationship to Applicant: </td>
									<td>'.$relationship_applicant.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone: </td>
									<td>'.$phone.'</td>
								</tr>

								<tr class="light_blue">
									<td nowrap>Address of Emergency Contact: </td>
									<td>'.$emergency_address.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>How did you hear about us:</td>
									<td>'.$hear_about.'</td>
								</tr>
							</table><BR>
							';
						$user = '
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">User Name/Password:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">User id: </td>
									<td width="50%">'.$userid.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: </td>
									<td>'.$password1.'</td>
								</tr>
							</table>
							';
						$body2 = '
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">ADDRESS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Street: </td>
									<td width="50%">'.$street.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Email: </td>
									<td>'.$email.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Apt # / PO#:  : </td>
									<td>'.$app_house.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: </td>
									<td>'.$city.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>State: </td>
									<td>'.$state.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code: </td>
									<td>'.$zipcode.'</td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: </td>
									<td>'.$p_street.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: </td>
									<td>'.$p_city.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: </td>
									<td>'.$p_state.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Zip Code: </td>
									<td>'.$p_zipcode.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINES IN WHICH YOU ARE PRESENTLY WORKING:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>'.$disciplines_str.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PLEASE CHECK AREA WHERE YOU HAVE AT LEAST ONE YEAR EXPERIENCE:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>'.$available_duty_str.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">ASSIGNMENT TYPES:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>'.$available_dutytime_str.'</td>
								</tr>
								<!-- <tr class="light_blue">
									<td>'.$getavailable_day.'</td>
								</tr> -->
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">LICENSE AND CERTIFICATIONS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td>'.$license_certification.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">EDUCATION:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td>'.$education.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">WORK EXPERIENCE (Explain any gaps in work history):</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap colspan=2>'.$work.'</td>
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
									<td width="50%">'.$liability_carrier.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Contact: </td>
									<td width="50%">'.$liability_contact.'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Amount: </td>
									<td>'.$liability_amount.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Expiration Date: </td>
									<td>'.$liability_expiration.'
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone Number: </td>
									<td>'.$liability_phone.'</td>
								</tr>
								<tr class="light_blue">
									<td colspan=2 class="normal">'.$getliability_malpractice.'<BR>'.$getliability_pending.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINARY ACTIONS AND SANCTIONS ALL QUESTIONS MUST BE ANSWERED, IF ANSWER IS YES, PLEASE PROVIDE EXPLANATION in COMMENT SECTION.</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td colspan=2 class="normal">1.	Is there any reason why you may not be able to perform essential functions of the assignments with or without accommodation <B>'.$getdisciplinary_accommodation.'</B></td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">2.	Do you presently have a chemical dependency/substance abuse problem?    <B>'.$getdisciplinary_dependency.'</B></td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">3.	Has your authorization to practice in any jurisdiction ever been revoked, suspended, or subject to any conditions or limitations. <B>'.$getdisciplinary_authorization.'</B></td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">4.	4. Have you ever been arrested or convicted of a felony/ misdemeanors or are you presently under indictment for a felony/ misdemeanors. <B>'.$getdisciplinary_arrested.'</B></td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">5.	Have you ever been reprimanded, censured, excluded, suspended, or disqualified by Medicare, Federal Health Benefit programs, or any managed care organization?      <B>'.$getdisciplinary_reprimanded.'</B></td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">6.	Have you ever been disciplined by the state licensing or authorizing agency or any professional conduct board, or have you have been reprimanded or fined by the state agency that disciplines nurses or allied health professionals.    <B>'.$getdisciplinary_disciplined.'</B></td>
								</tr>
								<tr class="row_white">
									<td width="10%" nowrap><B>Comment<B></td>
									<td>'.$comment.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">REFERENCES</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap>'.$ref.'</td>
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
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_ref">
													
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="row_white">
									<td nowrap>Initial <font class="red">*</font></td>
									<td width="50%">'.$initial.'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Current Date: </td>
									<td width="50%">'.$createddate.'</td>
								</tr>
							</table><BR>
						';
						$body3 = '
							</body>
							</html>
						';
						?>
						<?
						echo $body1.$body2;
						?>
				</TD>

				</TR>

			</TABLE>
			<form action="main.php?do=print" name="print" method="post" target="_blank">
				<textarea name="body" style="display:none;"><?=$body1.$body2?></textarea>
			</form>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>
<?
function makeTable($data, $allcheckbox){	
	if (strstr($data, "Other"))
	{ 
		$other = substr($data, strrpos($data, "Other"), strlen($data));									
	}
	$str = '<TABLE width="97%" align="center" cellpadding="3"><TR>';
	$j=0;
	for ($i=0; $i<count($allcheckbox); $i++){
		$checked = "";
		if (strstr($data, $allcheckbox[$i])){ 
			$checked = " checked ";
		}
		$str .= '<TD><B><input type="checkbox" '.$checked.' >'.$allcheckbox[$i].'</B></TD>';
		
		$j++;						
		if ($j==3){
			$str .= '</tr><tr>';
			$j=0;
		}
		
	}
	if($other)
		{
			$str .= '</tr><tr><TD><input type="checkbox" checked ><B>'.$other.'</B></TD>';
		}
	$str .= '</TR></TABLE>';
	//$str = ($array_data) ? $str : "";
	return $str;
}
?>

</BODY>
</HTML>

