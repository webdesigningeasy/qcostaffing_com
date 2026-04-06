<?
	$form=$request->getAttribute("form");
	
?>

<HTML>
<HEAD>
<TITLE>View Nurse </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/style.css" type="text/css">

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
						if ($form->getus_citizen()=="Y") $getus_citizen = "Yes";
						if($form->getus_citizen()=="N") $getus_citizen = "No";

						$getavailable_day_monday = $form->getavailable_day_monday();
						$getavailable_day_tuesday = $form->getavailable_day_tuesday();
						$getavailable_day_wednesday = $form->getavailable_day_wednesday();
						$getavailable_day_thursday = $form->getavailable_day_thursday();
						$getavailable_day_friday = $form->getavailable_day_friday();
						$getavailable_day_saturday = $form->getavailable_day_saturday();
						$getavailable_day_sunday = $form->getavailable_day_sunday();

						if ($getavailable_day_tuesday)$comma1 = ', '; else $comma1='';
						if ($getavailable_day_wednesday) $comma2 = ', '; else $comma2='';
						if ($getavailable_day_thursday) $comma3 = ', '; else $comma3='';
						if ($getavailable_day_friday) $comma4 = ', '; else $comma4='';
						if ($getavailable_day_saturday) $comma5 = ', '; else $comma5='';
						if ($getavailable_day_sunday) $comma6 = ', '; else $comma6='';
						$getavailable_day = "";
						$getavailable_day .= $form->getavailable_day_monday();
						$getavailable_day .= $comma1.$form->getavailable_day_tuesday();
						$getavailable_day .= $comma2.$form->getavailable_day_wednesday();
						$getavailable_day .= $comma3.$form->getavailable_day_thursday();
						$getavailable_day .= $comma4.$form->getavailable_day_friday();
						$getavailable_day .= $comma5.$form->getavailable_day_saturday();
						$getavailable_day .= $comma6.$form->getavailable_day_sunday();

						if ($form->getpresent_employer()=="Y") $getpresent_employer = "Yes";
						if ($form->getpresent_employer()=="N") $getpresent_employer = "No";
						
						if ($form->getliability_malpractice()=="Y") $getliability_malpractice = "Have malpractice claims, settlements, or judgments been made against you in the past";
									
						if ($form->getliability_malpractice()=="N") $getliability_malpractice = " - explain on separate sheet ";

						if ($form->getliability_pending()=="Y") $getliability_pending = "Are any suits pending? Yes ";
						if ($form->getliability_pending()=="N") $getliability_pending = "Are any suits pending?  No"; 
						
						if ($form->getdisciplinary_accommodation()=="Y") $getdisciplinary_accommodation = "Yes";
						if ($form->getdisciplinary_accommodation()=="N") $getdisciplinary_accommodation = "No";

						
						if ($form->getdisciplinary_dependency()=="Y") $getdisciplinary_dependency = "Yes";
						if ($form->getdisciplinary_dependency()=="N") $getdisciplinary_dependency = "No";

						if ($form->getdisciplinary_authorization()=="Y") $getdisciplinary_authorization = "Yes";
						if ($form->getdisciplinary_authorization()=="N") $getdisciplinary_authorization = "No";

						if ($form->getdisciplinary_arrested()=="Y") $getdisciplinary_arrested = "Yes";
						if ($form->getdisciplinary_arrested()=="N") $getdisciplinary_arrested = "No";

						if ($form->getdisciplinary_reprimanded()=="Y") $getdisciplinary_reprimanded = "Yes";
						if ($form->getdisciplinary_reprimanded()=="N") $getdisciplinary_reprimanded = "No";
						
						if ($form->getdisciplinary_disciplined()=="Y") $getdisciplinary_disciplined = "Yes";
						if ($form->getdisciplinary_disciplined()=="N") $getdisciplinary_disciplined = "No";
						
						$available_duty_str = "";
						$available_duty = explode("|",$form->getavailable_duty());
						for ($i=0; $i<count($available_duty); $i++){
							if ($available_duty[$i] !="")
							$available_duty_str .= $available_duty[$i].', ';
						}

						$available_dutytime_str = "";
						$available_dutytime = explode("|",$form->getavailable_dutytime());
						for ($i=0; $i<count($available_dutytime); $i++){
							if($available_dutytime[$i] !="")
							$available_dutytime_str .= $available_dutytime[$i].', ';
						}
						
						$full_additional_array = $form->getfull_additional_array();
						
						$license_value = $full_additional_array[0];
						$education_value = $full_additional_array[1];
						$work_value = $full_additional_array[2];
						$ref_value = $full_additional_array[3];
						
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
							if ($license_value[$i]["expiration_date"] != "")
							$getlicenses .= '<tr>
								<td>'.$license_value[$i]["license_certification"].'</td>
								<td>'.$license_value[$i]["number"].'</td>
								<td>'.$license_value[$i]["issuing_organization"].'</td>
								<td>'.$license_value[$i]["expiration_date"].'</td>
							</tr>';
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
							$geteducation .= '<tr>
								<td>'.$education_value[$i]["education_type"].'</td>
								<td>'.$education_value[$i]["name_school_address"].'</td>
								<td>'.$education_value[$i]["course"].'</td>
								<td>'.$education_value[$i]["diploma"].'</td>
								<td>'.$education_value[$i]["years_completed"].'</td>
								<td>'.$education_value[$i]["other_skills"].'</td>
							</tr>';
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
							if ($work_value[$i]["work_experience_to"] != "")
							$getwork .= '<tr>
								<td>'.$work_value[$i]["present_organization"].'</td>
								<td nowrap>From '.$work_value[$i]["work_experience_to"].' To '.$work_value[$i]["work_experience_from"].'</td>
								<td align=center>'.$work_value[$i]["present_employer"].'</td>
								<td>'.$work_value[$i]["present_supervisor"].'</td>
								<td>'.$work_value[$i]["present_address"].'</td>
								<td nowrap>'.$work_value[$i]["verify_employment_phone"].'</td>
								<td>'.$work_value[$i]["employment_salary"].'</td>
								<td>'.$work_value[$i]["reason_leaving"].'</td>
							</tr>';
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
							$getref .= '<tr>
								<td>'.$ref_value[$i]["references_name"].'</td>
								<td>'.$ref_value[$i]["references_address"].'</td>
								<td>'.$ref_value[$i]["references_phone"].'</td>
							</tr>';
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
							<link rel="stylesheet" type="text/css" href="http://www.qcostaffing.com/images/style.css">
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
									<td width="50%">'.$form->getlname().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: </td>
									<td>'.$form->getfname().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Middle Initial: </td>
									<td>'.$form->getm_initial().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Maiden Name: </td>
									<td>'.$form->getmaiden_name().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Social Security Number: </td>
									<td>'.$form->getsocial_security_number().'</td>
									
								</tr>
								<tr class="row_white">
									<td nowrap>Primary Phone:  </td>
									<td>'.$form->gethome_phone().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Secondary Phone: </td>
									<td>'.$form->getcell_phone().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Work Number: </td>
									<td>'.$form->getwork_number().'</td>
								</tr>
								<tr class="light_blue">
									<td>Are you a citizen of the United States: 
									</td>
									<td><B>'.$getus_citizen.'</B></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Driver"s License  #: </td>
									<td>'.$form->getdriver_license().'</td>
									
								</tr>
								<tr class="light_blue">
									<td nowrap>Date of Birth: </td>
									<td>'.$form->getbirth_date().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>In case of Emergency notify: </td>
									<td>'.$form->getemergency().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Relationship to Applicant: </td>
									<td>'.$form->getrelationship_applicant().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone: </td>
									<td>'.$form->getphone().'</td>
								</tr>

								<tr class="light_blue">
									<td nowrap>Address of Emergency Contact: </td>
									<td>'.$form->getemergency_address().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>How did you hear about us:</td>
									<td>'.$form->gethear_about().'</td>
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
									<td width="50%">'.$form->getuserid().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: </td>
									<td>'.$form->getpassword1().'</td>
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
									<td width="50%">'.$form->getstreet().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Email: </td>
									<td>'.$form->getemail().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Apt # / PO#: </td>
									<td>'.$form->getapp_house().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: </td>
									<td>'.$form->getcity().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>State: </td>
									<td>'.$form->getstate().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code: </td>
									<td>'.$form->getzipcode().'</td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: </td>
									<td>'.$form->getp_street().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: </td>
									<td>'.$form->getp_city().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: </td>
									<td>'.$form->getp_state().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Zip Code: </td>
									<td>'.$form->getp_zipcode().'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">AVAILABILITY:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>'.$available_duty_str.'</td>
								</tr>

								<tr class="row_white">
									<td>'.$available_dutytime_str.'</td>
								</tr>
								<tr class="light_blue">
									<td>'.$getavailable_day.'</td>
								</tr>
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
									<td width="50%">'.$form->getliability_carrier().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Contact: </td>
									<td width="50%">'.$form->getliability_contact().'</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Amount: </td>
									<td>'.$form->getliability_amount().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Expiration Date: </td>
									<td>'.$form->getliability_expiration().'
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone Number: </td>
									<td>'.$form->getliability_phone().'</td>
								</tr>
								<tr class="light_blue">
									<td colspan=2 class="normal">'.$getliability_malpractice.'<BR>'.$getliability_pending.'</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINARY ACTIONS AND SANCTIONS ALL QUESTIONS MUST BE ANWERED, IF ANSWER IS YES, PLEASE PROVIDE EXPLANATION in COMMENT SECTION.</td> 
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
									<td colspan=2 class="normal">4.	Have you ever been arrested or convicted of a felony or are you presently under indictment for a felony. <B>'.$getdisciplinary_arrested.'</B></td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">5.	Have you ever been reprimanded, censured, excluded, suspended, or disqualified by Medicare, Federal Health Benefit programs, or any managed care organization?      <B>'.$getdisciplinary_reprimanded.'</B></td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">6.	Have you ever been disciplined by the state licensing or authorizing agency or any professional conduct board, or have you have been reprimanded or fined by the state agency that disciplines nurses or allied health professionals.    <B>'.$getdisciplinary_disciplined.'</B></td>
								</tr>
								<tr class="row_white">
									<td width="10%" nowrap><B>Comment<B></td>
									<td>'.$form->getcomment().'</td>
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
									<td width="50%">'.$form->getinitial().'</td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Current Date: </td>
									<td width="50%">'.$form->getcreated_date().'</td>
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
				<input type="hidden" name="body" value='<?=$body1.$body2?>'>
			</form>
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

