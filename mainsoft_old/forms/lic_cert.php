<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";

if(isset($_SESSION["lic_cert"]))
foreach($_SESSION["lic_cert"] as $key=>$val) $$key = $val;

?>
			<SCRIPT LANGUAGE="JavaScript">
			<!--
			function loadbody(){
				LoadTable('license_certification|number|issuing_organization|expiration_date');
			}
			//-->
			</SCRIPT>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			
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
						
						<form action="main.php?do=<?=$action_url?>&action=lic_cert&step=lic_cert" method="post" name="form" onsubmit="return lic_cert();">
							<input type="hidden" name="re_location" id="re_location">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
										<?//=$sitecontent_dto->get_description();?>
									</td> 
								</tr>
							</table>
							<BR>
							<textarea style="display:none;" id="existRows" name="existRows"><?=$existRows?></textarea>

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
												<div id="responseDiv"></div>
											</td>
										</tr>
									</table>
								</TD>
							</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Type of License or Certification: </td>
									<td width="50%"><input type="text" id="license_certification" name="license_certification" value="<?=$license_certification?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Number: </td>
									<td><input type="text" id="number" name="number" value="<?=$number?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Issuing organization or State: </td>
									<td><input type="text" id="issuing_organization" name="issuing_organization" value="<?=$issuing_organization?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Expiration Date: </td>
									<td><input type="text" id="expiration_id" name="expiration_date" class="style" onkeypress="keypress_date('expiration_id', this.value);" maxlength="10" onblur="ValidateForm(id);"  value="<?=$expiration_date?>"> &nbsp; MM/DD/YYYY</td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_license_add"><span class="arrow" onclick="check_lic_cert();"><B>+Add Additional License/Certification</B></A></td>
									<td></td>
								</tr>
							</table><BR>

							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" name="next" class="style" value=" Next "> <input type="submit" class="style" name="skip" value=" Skip "></td>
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