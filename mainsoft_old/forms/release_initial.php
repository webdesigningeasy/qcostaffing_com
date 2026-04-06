<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
if(isset($_SESSION["release_initial"]))
foreach($_SESSION["release_initial"] as $key=>$val) $$key = $val;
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
						<td class="title"><?=$page_title;?></td>
					</tr>							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>					
					<tr><td ><FONT SIZE="2" COLOR="red"><?=$_REQUEST['successmsg']?></FONT></td></tr>
					<tr><td height="10"></td></tr>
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
						<form action="main.php?do=<?=$action_url?>&action=release_initial&step=release_initial" method="post" name="form"onsubmit="return release_initial();">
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
							<?
							$modify = false;
							$created_date = date("m/d/Y");
							if(isset($_SESSION['nurse_sessionid']) && $_SESSION['nurse_sessionid']!=""){
								$modify = true;
								$created_date = $_SESSION["release_initial"]["created_date"];
							}
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								
								<tr class="row_white">
									<td nowrap>Initial <font class="red">*</font></td>
									<td width="50%"><input type="text" name="initial" id="initial" value="<?=$initial?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Current Date: </td>
									<td width="50%"><input type="text" name="created_date" value="<?=$created_date?>" readonly class="mstyle"></td>
								</tr>
								<?if ($modify == false){?>
								<tr class="row_white">
									<td></td>
									<td><img src="CaptchaSecurityImages.php?width=100&height=40&characters=5" />
									<!-- <iframe width="250" height="50" src="CaptchaSecurityImages.php?width=100&height=40&characters=5" frameborder="0" SCROLLING=NO></iframe> --></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Enter code as seen in image (case sensitive): <font class="red">*</font></td>
									<td><input id="security_code" name="security_code" type="text"  class="mstyle"/></td>
								</tr>
								<?}?>
							</table><BR>
							
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" name="complete" class="style" value=" Complete "></td>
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
	<SCRIPT LANGUAGE="JavaScript">showdiv('waitMessage', '<?=$error_message?>');</SCRIPT>
	<?
}?>