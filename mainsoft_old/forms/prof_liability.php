<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
if(isset($_SESSION["prof_liability"]))
foreach($_SESSION["prof_liability"] as $key=>$val) $$key = $val;
?>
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
						<form action="main.php?do=<?=$action_url?>&action=prof_liability&step=prof_liability" method="post" name="form">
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
									- explain on separate sheet<BR> <input type="radio" name="liability_malpractice" value="Y" <?if ($liability_malpractice=="Y"){?> checked <?}?>> Yes  <input type="radio" name="liability_malpractice" value="N" <?if ($liability_malpractice!="Y"){?> checked <?}?>> No  <BR>
									Are any suits pending?  <input type="radio" name="liability_pending" <?if ($liability_pending=="Y"){?> checked <?}?> value="Y"> Yes    <input type="radio" name="liability_pending" value="N" <?if ($liability_pending!="Y"){?> checked <?}?>> No
									</td>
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