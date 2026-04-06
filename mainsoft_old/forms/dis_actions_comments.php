<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";
if(isset($_SESSION["dis_actions_comments"]))
foreach($_SESSION["dis_actions_comments"] as $key=>$val) $$key = $val;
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
						<form action="main.php?do=<?=$action_url?>&action=dis_actions_comments&step=dis_actions_comments" method="post" name="form">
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