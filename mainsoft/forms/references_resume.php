<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";

if(isset($_SESSION["references_resume"]))
foreach($_SESSION["references_resume"] as $key=>$val) $$key = $val;

?>
			
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%" align="center">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$page_title;?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					
					<tr>
						<td>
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
						}
							$deleteAction	= "deleteresume();";
							$relocate		= "relocate();";
							if ($action_url == "application"){
								$deleteAction	= "deleteresumeNew();";
								$relocate		= "relocateNew();";
							}		
						?>
						
						<form action="main.php?do=<?=$action_url?>&action=references_resume&step=references_resume" method="post" name="form" onsubmit="return references_resume();" enctype="multipart/form-data" >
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
									<td class="subtitle">REFERENCES</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_ref">
													<div id="responseDiv"></div>
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="row_white">
									<td nowrap>Name <font class="red">*</font></td>
									<td width="60%"><input type="text" name="references_name" id="references_name" value="<?=$references_name?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="40%">Address: </td>
									<td width="60%"><textarea name="references_address" id="references_address" class="style"><?=$references_address?></textarea></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone #: <font class="red">*</font></td>
									<td><input type="text" name="references_phone" value="<?=$references_phone?>" id="references_phone" onkeypress="keypress('references_phone', this.value);" maxlength="12" class="mstyle"></td>
								</tr>
								<tr>
									<td nowrap height="55" align=right colspan=2 style="dispaly:show" id="section_ref_add"><span class="arrow" onclick="references_resume(this);"><B>+Add Additional References</B></A></td>
									<td></td>
								</tr>
								<tr class="light_blue">
									<td nowrap></td>
									<td>
									<?if ($myresume){?>
									<IMG SRC="images/clif.gif" align="absmiddle" WIDTH="15" HEIGHT="15" BORDER="0" ALT=""> <A HREF="resume/<?=$myresume?>" target="_blank"><U>View Uploaded Resume</U></A>&nbsp;&nbsp;&nbsp;<input type="button" name="attach" class="style" value=" Delete " onclick="<?=$deleteAction?>"><BR>
									<?}?>									
									</td>
								</tr>
								<tr>
									<td nowrap>Upload Resume:</td>
									<td>									
									<input type="file" name="myresume" id="myresume" style="font-size:11px;"><input type="button" name="attach" class="style" value=" Attach " onclick="<?=$relocate?>">
									<input type="hidden" name="attacheval" id="attacheval" >
									<input type="hidden" name="old_myresume" id="old_myresume" value="<?=$myresume?>">									
									</td>
								</tr>
							</table><BR>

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
<SCRIPT LANGUAGE="JavaScript">
	LoadTable('references_name|references_address|references_phone');
</SCRIPT>