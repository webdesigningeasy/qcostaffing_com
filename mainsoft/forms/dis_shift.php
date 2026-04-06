<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
if(isset($_SESSION["dis_shift"]))
foreach($_SESSION["dis_shift"] as $key=>$val) $$key = $val;

?>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%" align="center">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$page_title;?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					
					<tr>
						<td>
							<?
							if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
								$error_message = str_replace("'", "\'", $_REQUEST["message"]);
									?>
									<SCRIPT LANGUAGE="JavaScript">
									<!--
										//showdiv("waitMessage", '<?=$error_message?>');
									//-->
									</SCRIPT>
									<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?
							}?>
							<TABLE cellspacing="0" cellpadding="0" height="50" border="0" width="100%" class="tab_bg">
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
						<td>
						<form action="main.php?do=<?=$action_url?>&action=dis_shift&step=dis_shift" onsubmit="dis_shift();" method="post" name="form">
							<input type="hidden" name="re_location" id="re_location">
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr>
									<td valign="top">
										<?//=$sitecontent_dto->get_description();?>
									</td> 
								</tr>
							</table>
							<BR>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle">DISCIPLINES IN WHICH YOU ARE PRESENTLY WORKING:</td> 
								</tr>
							</table>
							<?
								/*
								$disciplines = explode("|", $disciplines_array);
								$RN = (in_array("RN", $disciplines)) ? 1 : 0;
								$LPN = (in_array("LPN", $disciplines)) ? 1 : 0;
								$CNA = (in_array("CNA", $disciplines)) ? 1 : 0;
								$DC = (in_array("Direct Care", $disciplines)) ? 1 : 0;
								$MHT = (in_array("Mental Health Tech", $disciplines)) ? 1 : 0;
								$NP = (in_array("Nurse Practitioner", $disciplines)) ? 1 : 0;
								
								$D_ACounselor = (in_array("D_A Counselor", $disciplines)) ? 1 : 0;
								$BehavioralSpecialist = (in_array("Behavioral Specialist", $disciplines)) ? 1 : 0;
								$MobileTherapist = (in_array("Mobile Therapist", $disciplines)) ? 1 : 0;
								$TherapeuticSupportStaff = (in_array("Therapeutic Support Staff", $disciplines)) ? 1 : 0;
								*/
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr class="light_blue">
									<td>
										<?										
										$disciplines_txt_array = array("Nurse Practitioner", "RN", "LPN", "MSW", "BSW", "D/A Counselor", "Behavioral Specialist", "Mobile Therapist", "Therapeutic Support Staff", "Direct Care", "Mental Health Tech", "CNA", "Psychiatrist", "Psychologist", "MA");
										?>
										<TABLE width="97%" align="center">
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
											<input type="checkbox" name="disciplines[]" value="" <?=$otherChk?> id="disciplines_other_chk" onclick="displayInput(this, 'disciplines_other');"> <B>Other</B> <input type="text" id="disciplines_other" style="display:<?=$otherDisplay?>; width:480px" onblur="setOther(this, 'disciplines_other_chk');" value="<?=$otherVal?>" class="style"></td></tr>
										</TABLE>


									</td>
								</tr>								
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%" align="center">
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
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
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
											<input type="checkbox" name="available_duty[]" value="" <?=$experience_otherChk?> id="experience_other_chk" onclick="displayInput(this, 'experience_other');"> <B>Other</B> <input type="text" id="experience_other" style="display:<?=$experience_otherDisplay?>; width:480px;" onblur="setOther(this, 'experience_other_chk');" value="<?=$experience_otherVal?>" class="style"></td>
											<td></td>
											<td></td>
											</tr>
										</TABLE>
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle">ASSIGNMENT TYPES:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr>
									<td class="light_blue">
										<?
$assignment_types_txt_array = array("Temporary", "Temporary to Permanent", "Direct Placement", "Per Diem", "Full Time", "Part Time", "8-12 week assignments", "6-8 week assignments");


?>										
										<TABLE width="97%" align="center">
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
											<input type="checkbox" name="available_dutytime[]" value="" <?=$assignment_otherChk?> id="assignment_other_chk" onclick="displayInput(this, 'assignment_other');"> <B>Other</B> <input type="text" id="assignment_other" style="display:<?=$assignment_otherDisplay?>; width:480px;" onblur="setOther(this, 'assignment_other_chk');" value="<?=$assignment_otherVal?>" class="style"></td>
											<td></td>
											<td></td>
											</tr>
										</TABLE>
									</td>
								</tr>

							</table><BR>
							
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" name="next" class="style" value=" Next "> <input type="submit" class="style" name="skip" value=" Skip "></td>
								</tr>
							</table><BR>
							</form>
							<div id="test"></div>
							
			           </td>
		            </tr>
	           </table>
