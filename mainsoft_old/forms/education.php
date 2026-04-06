<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
if(isset($_SESSION["education"]))
foreach($_SESSION["education"] as $key=>$val) $$key = $val;
?>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			<SCRIPT LANGUAGE="JavaScript">
			<!--
			function loadbody(){
				LoadTable('education_type|name_school_address|course|diploma|years_completed|other_skills');
			}
			//-->
			</SCRIPT>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$page_title;?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr>
						<td>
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
						<form action="main.php?do=<?=$action_url?>&action=education&step=education" method="post" name="form"  onsubmit="return check_education();">
							<input type="hidden" name="re_location" id="re_location">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
										<?//=$sitecontent_dto->get_description();?>
									</td> 
								</tr>
							</table>
							<BR>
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
							<textarea style="display:none;" id="existRows" name="existRows"><?=$existRows?></textarea>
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
													<div id="responseDiv"></div>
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
											<OPTION <?if ($education_type=="High School"){?> selected <?}?> value="High School">High School
											<OPTION <?if ($education_type=="College"){?> selected <?}?>value="College">College
											<OPTION <?if ($education_type=="Trade School"){?> selected <?}?>value="Trade School">Trade School
											
											<OPTION <?if ($education_type=="GED"){?> selected <?}?>value="GED">GED
											<OPTION <?if ($education_type=="RN"){?> selected <?}?>value="RN">RN
											<OPTION <?if ($education_type=="LPN"){?> selected <?}?>value="LPN">LPN
											<OPTION <?if ($education_type=="Social Work"){?> selected <?}?>value="Social Work">Social Work
										</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Name of School and Address:  <font class="red">*</font></td>
									<td><input type="text" name="name_school_address" id="name_school_address" value="<?=$name_school_address?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Course / Major:  <font class="red">*</font></td>
									<td><input type="text" name="course" id="course" value="<?=$course?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Diploma /Degree:  <font class="red">*</font></td>
									<td>
									<SELECT NAME="diploma" id="diploma" class="style">
										<OPTION value="">Select Diploma /Degree
										<OPTION <?if ($diploma=="Diploma"){?> selected <?}?> value="Diploma">Diploma
										<OPTION <?if ($diploma=="Degree"){?> selected <?}?>value="Degree">Degree
									</SELECT>
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Years Completed:  <font class="red">*</font></td>
									<td><input type="text" name="years_completed" id="years_completed" value="<?=$years_completed?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Other skills:</td>
									<td><input type="text" name="other_skills" id="other_skills" value="<?=$other_skills?>" class="style"></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_education_add"><span class="arrow" onclick="check_education(this);"><B>+Add Additional Education</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit"  name="next" class="style" value=" Next "></td>
								</tr>
							</table><BR>
							</form>
							<div id="test"></div>
							
			           </td>
		            </tr>
	           </table>
<?
if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
	$error_message = str_replace("'", "\'", $_REQUEST["message"]);
	?>
	<SCRIPT LANGUAGE="JavaScript">loadbody();showdiv('waitMessage', '<?=$error_message?>');</SCRIPT>
	<?
}else{?>
	<SCRIPT LANGUAGE="JavaScript">loadbody();</SCRIPT>
<?}?>