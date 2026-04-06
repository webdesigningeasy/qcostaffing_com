<?
	include_once 'class.Email.php';
	$sitecontent_dto=$request->getAttribute("sitecontent_dto");
	$list_document = $request->getAttribute("list_document");
	//echo '<pre>';var_dump($list_document);
	$document_email = $request->getAttribute("document_email");
	$admin_email = $request->getAttribute("admin_email");
	
	$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

	$personal_data	= (isset($_SESSION["personal_data"])) ? $_SESSION["personal_data"] : "";
	$userid_addr	= (isset($_SESSION["userid_addr"])) ? $_SESSION["userid_addr"] : "";
	$dis_shift		= (isset($_SESSION["dis_shift"])) ? $_SESSION["dis_shift"] : "";
	$lic_cert		= (isset($_SESSION["lic_cert"])) ? $_SESSION["lic_cert"] : "";
	$education		= (isset($_SESSION["education"])) ? $_SESSION["education"] : "";
	$work			= (isset($_SESSION["work"])) ? $_SESSION["work"] : "";
	$prof_liability = (isset($_SESSION["prof_liability"])) ? $_SESSION["prof_liability"] : "";
	$dis_actions_comments	= (isset($_SESSION["dis_actions_comments"])) ? $_SESSION["dis_actions_comments"] : "";
	$references_resume		= (isset($_SESSION["references_resume"])) ? $_SESSION["references_resume"] : "";
	$release_initial		= (isset($_SESSION["release_initial"])) ? $_SESSION["release_initial"] : "";
	
	if ($personal_data=="" || $userid_addr=="" || $education=="" || $work=="" || $references_resume=="" || $release_initial==""){
		echo '<SCRIPT LANGUAGE="JavaScript">window.location="main.php?do=application&action=personal_data";</SCRIPT>';
	}

	foreach($tab_array as $key=>$val){		
		unset($_SESSION[$key]);
	}

	if($personal_data) foreach($personal_data as $key=>$val) $$key = $val;
	if($userid_addr) foreach($userid_addr as $key=>$val) $$key = $val;
	if($dis_shift) foreach($dis_shift as $key=>$val) $$key = $val;
	if($lic_cert) foreach($lic_cert as $key=>$val) $$key = $val;
	if($education) foreach($education as $key=>$val) $$key = $val;
	if($work) foreach($work as $key=>$val) $$key = $val;
	if($prof_liability) foreach($prof_liability as $key=>$val) $$key = $val;
	if($dis_actions_comments) foreach($dis_actions_comments as $key=>$val) $$key = $val;
	if($references_resume) foreach($references_resume as $key=>$val) $$key = $val;
	if($release_initial) foreach($release_initial as $key=>$val) $$key = $val;
		
	function fileWrite($filename,$somecontent ){
		
		$handle = @fopen($filename, 'a');
		@fwrite($handle, $somecontent);
		@fclose($handle);

	}

?>
<SCRIPT LANGUAGE="JavaScript" src="js/jquery.min.js"></SCRIPT>
<SCRIPT LANGUAGE="JavaScript">
<!--
function pWindow()
{
	var my_window = window.open("", "mywindow1", "status=1,width=1000,height=500,resizable=1,scrollbars=1");

	var newContent	= '<HTML><HEAD><TITLE>Quality Care Options</TITLE></HEAD>';
	var newContent	= '<style type="text/css">body{	MARGIN-TOP:0;	MARGIN-LEFT:0;	MARGIN-RIGHT:0;	MARGIN-BOTTOM:0;	FONT-FAMILY:tahoma, VERDANA, ARIAL, SANS-SERIF;	font-size:11px;	OLOR:BLACK;}TD{	FONT-FAMILY:tahoma, VERDANA, ARIAL, SANS-SERIF;	font-size:11px;	COLOR:BLACK;}A{	FONT-FAMILY:tahoma, VERDANA, ARIAL, SANS-SERIF;	font-size:11px;	COLOR:BLACK; TEXT-DECORATION:NONE; }A:hover{	FONT-FAMILY:tahoma, VERDANA, ARIAL, SANS-SERIF;	font-size:11px;	COLOR:BLACK;	TEXT-DECORATION:UNDERLINE;}.title{	font-family: pragmatica-web-condensed,sans-serif;	FONT-SIZE:13;	color: #9b333e;	font-weight: normal;	font-size: 30px;	FONT-WEIGHT:BOLD;	text-transform:uppercase;	text-decoration:none;	border-bottom:2px solid #206E98;	text-align:left;}.border, .BORDER {	border:1px solid #0C2053;}.subtitle{	color:#FFFFFF;	font-weight:bold;	background:#206E98;	height:22;	padding:0 0 0 5px;	text-align:left;}.light_blue{	background:#E6F4FF;		font-weight:bold;	text-align:left;} td{	padding:5px;	font-size:11px;}</style>';

	newContent		+= '<BODY>';
	newContent		+= $j("#printmaindiv", window.parent.document).html();
	newContent		+= "<div align='center'><input type='button' value='Print this page' onclick='window.print();'></div></BODY></HTML>";
	my_window.document.write(newContent);
	my_window.document.close();
	my_window.print();
}
//-->
</SCRIPT>
<div id="printmaindiv">
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%" align="center">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title" height="30"><?=$sitecontent_dto[0]["title"];?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td>
						<?if ($personal_data && $userid_addr && $education && $work && $references_resume && $release_initial){?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
								<?
									echo $email_msg = html_entity_decode($sitecontent_dto[0]["description"]);
								?>
									</td>									
								</tr>
								<tr>
									<td align=right height="40" nowrap ><FONT CLASS="sb1"><IMG SRC="images/print.gif" WIDTH="17" HEIGHT="14" BORDER="0" ALT=""><A HREF="#a" CLASS="tab1" onclick="pWindow();"><B>Print this Application Assignment</B></A></td>
								</tr>
							</table>
							<BR>
						<?
						if ($us_citizen=="Y") $getus_citizen = "Yes";
						if($us_citizen=="N") $getus_citizen = "No";
						/*
						$getavailable_day_monday = $available_day_monday;
						$getavailable_day_tuesday = $available_day_tuesday;
						$getavailable_day_wednesday = $available_day_wednesday;
						$getavailable_day_thursday = $available_day_thursday;
						$getavailable_day_friday = $available_day_friday;
						$getavailable_day_saturday = $available_day_saturday;
						$getavailable_day_sunday = $available_day_sunday;

						if ($getavailable_day_tuesday)$comma1 = ', '; else $comma1='';
						if ($getavailable_day_wednesday) $comma2 = ', '; else $comma2='';
						if ($getavailable_day_thursday) $comma3 = ', '; else $comma3='';
						if ($getavailable_day_friday) $comma4 = ', '; else $comma4='';
						if ($getavailable_day_saturday) $comma5 = ', '; else $comma5='';
						if ($getavailable_day_sunday) $comma6 = ', '; else $comma6='';
						

						$getavailable_day = "";
						$getavailable_day .= $available_day_monday;
						$getavailable_day .= $comma1.$available_day_tuesday;
						$getavailable_day .= $comma2.$available_day_wednesday;
						$getavailable_day .= $comma3.$available_day_thursday;
						$getavailable_day .= $comma4.$available_day_friday;
						$getavailable_day .= $comma5.$available_day_saturday;
						$getavailable_day .= $comma6.$available_day_sunday;
						*/
						if ($present_employer=="Y") $getpresent_employer = "Yes";
						if ($present_employer=="N") $getpresent_employer = "No";
						
						if ($liability_malpractice=="Y") $getliability_malpractice = "Have malpractice claims, settlements, or judgments been made against you in the past - explain on separate sheet? Yes";
									
						if ($liability_malpractice=="N") $getliability_malpractice = "Have malpractice claims, settlements, or judgments been made against you in the past - explain on separate sheet? No";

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
						for ($i=0; $i<count($available_duty); $i++){
							if ($available_duty[$i] != "")
							$available_duty_str .= $available_duty[$i].', ';
						}

						$available_dutytime_str = "";
						$available_dutytime = explode("|",$available_dutytime_array);
						for ($i=0; $i<count($available_dutytime); $i++){
							if ($available_dutytime[$i] != "")
							$available_dutytime_str .= $available_dutytime[$i].', ';
						}

						$disciplines_str = "";
						$disciplines = explode("|",$disciplines_array);
						for ($i=0; $i<count($disciplines); $i++){
							if ($disciplines[$i] != "")
							$disciplines_str .= $disciplines[$i].', ';
						}
						
						$full_additional_array = $full_additional_array;
						
						$license_value = ($lic_cert["existRows"]) ? explode("***", $lic_cert["existRows"]) : "";//$full_additional_array[0];
						$education_value =  ($education["existRows"]) ? explode("***", $education["existRows"]) : ""; //$full_additional_array[1];
						$work_value = ($work["existRows"]) ? explode("***", $work["existRows"]) : ""; //$full_additional_array[2];
						$ref_value = ($references_resume["existRows"]) ? explode("***", $references_resume["existRows"]) : ""; //$full_additional_array[3];
						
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
								<td>'.$lic_cols[0].'</td>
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
								<td>'.$lic_cols[0].'</td>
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
								<td>Employment Dates</td>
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
								<td>'.$lic_cols[0].'</td>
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
								<td>'.$lic_cols[0].'</td>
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
									<td class="subtitle">PREFERRED SHIFTS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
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
									<td width="50%">'.$created_date.'</td>
								</tr>
							</table><BR>
						';
						$body3 = '
							</body>
							</html>
						';
						?>
						<TABLE cellpadding="0" cellspacing="0" width="98%" align="center">
							<TR>
								<TD><?=$body1.$body2?></TD>
							</TR>
						</TABLE>
						<?
						
							$mailbody		= $head.$email_msg.'<BR><BR>'.$body1.$user.$body2.$body3;						
							
							if ($list_document){
								$Sender		= $to = $admin_email[0];
								$Recipiant	= $to1 = $email;// "talha@talha";
								$htmlVersion = html_entity_decode($document_email[0]["description"]);
								
								$mail_user_body = $head.$user.$email_msg.'<BR><BR>'.$htmlVersion.$body3;

								$msg = new Email($Recipiant, $Sender, "Application for Assignment"); 
								$msg->TextOnly = false;
								$msg->Content = $mail_user_body;
								for ($i=0; $i<count($list_document); $i++){
									if (file_exists(getcwd()."/download/".$list_document[$i]["file_name"])){
										$msg->Attach(getcwd()."/download/".$list_document[$i]["file_name"], "text/plain");
									}
								}
								$SendSuccess = $msg->Send();
								fileWrite("download/".$userid.".email", $mailbody);
								$length = 1;

								/*
								$to = $admin_email[0];
								$subject  = "Application for Assignment";
								$headers  = "MIME-Version: 1.0\r\n";
								$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
								$headers .= "From:$Recipiant";							
								mail($to, $subject, $mailbody, $headers);
								*/
							}else{
								$length = 2;
								$to		= $admin_email[0];
								$to1	= $email;
								$mail_user_body = $head.$user.$email_msg.'<BR><BR>'.$body3;

								$headers  = "MIME-Version: 1.0\r\n";
								$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
								$headers .= "From:$to";
								mail($to1, $subject, $mail_user_body, $headers);
							}

							
							$msg = new Email($to, $to1, "Application for Assignment"); 
							$msg->TextOnly = false;
							$msg->Content = $mailbody;
							$resume_path = getcwd()."/resume/".$references_resume["myresume"];
							if ($references_resume["myresume"] && file_exists($resume_path)){
								$msg->Attach($resume_path, "text/plain");
							}
							$SendSuccess = $msg->Send();

							/*
							$subject  = "Application for Assignment";
							$headers  = "MIME-Version: 1.0\r\n";
							$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
							$headers .= "From:$to1";
						
							mail($to, $subject, $mailbody, $headers);
							*/
							/*
							$to = array($admin_email[0], $email);
							//$to = array("talha@talha", "usertalha@talha");
							$j=1;
							for ($i=0; $i<$length; $i++){
							
								$subject  = "Application for Assignment";
								$headers  = "MIME-Version: 1.0\r\n";
								$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
								$headers .= "From:$to[$j]";
							
								mail($to[$i], $subject, $mailbody, $headers);
								$j--;
							}*/
						?>
						</form>
			           </td>
		            </tr>
	           </table>
</div>
			   <form action="main.php?do=print" name="print" method="post" target="_blank">
				<textarea style="display:none;" name="body"><TABLE cellpadding="0" cellspacing="0" width="98%" align="center"><TR><TD><?=$mailbody?></TD></TR></TABLE></textarea>
			   </form>
			   <BR><BR>
			   <?}?>
			   <BR>

