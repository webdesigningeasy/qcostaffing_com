<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";

if(isset($_SESSION["work"]))
foreach($_SESSION["work"] as $key=>$val) $$key = $val;
?>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			<SCRIPT LANGUAGE="JavaScript">
			<!--
			function loadbody(){
				LoadTable('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving');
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
						<form action="main.php?do=<?=$action_url?>&action=work&step=work" method="post" name="form" onsubmit="return checkform_work();">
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
									<td class="subtitle">WORK EXPERIENCE (Minimum of 1 year related experience.):</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_work">
													<div id="responseDiv"></div>
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Name of Organization:  <font class="red">*</font></td>
									<td width="50%"><input type="text" name="present_organization" id="present_organization" value="<?=$present_organization?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Employment Dates:  <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											 
											  <td ><B>From:</B> MM/YYYY<BR><input type="text" id="work_experience_to" name="work_experience_to" class="mstyle" onkeypress="keypress_work('work_experience_to', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value="<?=$work_experience_to?>"></td>
												
											<td><B>To:</B> MM/YYYY<BR><input type="text" id="work_experience_from" name="work_experience_from" class="mstyle" onkeypress="keypress_work('work_experience_from', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value="<?=$work_experience_from?>"></td>
												 </td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr  class="light_blue">
									<td>Can we contact your present employer for work verification <font class="red">*</font></td>
									<td>
									  <SELECT NAME="present_employer" id="present_employer" class="style">
										<OPTION <?if ($present_employer=="Y"){?> selected <?}?> value="Y">Yes
										<OPTION <?if ($present_employer=="N"){?> selected <?}?>value="N">No
									</SELECT>
									</td>
								</tr>
								
								<tr class="row_white">
									<td nowrap>Name and Title of Immediate Supervisor:  <font class="red">*</font></td>
									<td><input type="text" name="present_supervisor" id="present_supervisor" value="<?=$present_supervisor?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Address:  <font class="red">*</font></td>
									<td><input type="text" name="present_address" id="present_address" value="<?=$present_address?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone number to verify employment:  <font class="red">*</font></td>
									<td><input type="text" name="verify_employment_phone" value="<?=$verify_employment_phone?>" class="mstyle" id="verify_employment_phone" onkeypress="keypress('verify_employment_phone', this.value);" maxlength="12"></td>
								</tr>								
								<tr class="row_white">
									<td nowrap>Salary: <font class="red">*</font></td>
									<td><input type="text" name="employment_salary" id="employment_salary" value="<?=$employment_salary?>" class="mstyle">
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Reason for leaving:  <font class="red">*</font></td>
									<td><textarea name="reason_leaving" id="reason_leaving" class="mstyle"><?=$reason_leaving?></textarea></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_work_add"><span class="arrow" onclick="checkform_work(this);"><B>+Add Additional Work Experience</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<BR>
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
<?
if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
	$error_message = str_replace("'", "\'", $_REQUEST["message"]);
	?>
	<SCRIPT LANGUAGE="JavaScript">loadbody();showdiv('waitMessage', '<?=$error_message?>');</SCRIPT>
	<?
}else{?>
	<SCRIPT LANGUAGE="JavaScript">loadbody();</SCRIPT>
<?}?>