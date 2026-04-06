<?
$tab_array = array('personal_data'=>'Personal Data', 'userid_addr'=>'User Id / Address', 'dis_shift'=>'Disciplines / Shifts', 'lic_cert'=>'License Certification', 'education'=>'Education', 'work'=>'Work', 'prof_liability'=>'Professional Liability', 'dis_actions_comments'=>'Disciplinary Actions / Comments', 'references_resume'=>'References / Upload Resume', 'release_initial'=>'Release / Initial');

$step_curr = (isset($_REQUEST["step"])) ? $_REQUEST["step"] : "personal_data";

$page_title = (isset($tab_array[$step_curr])) ? $tab_array[$step_curr] : "";

$state_array = array("Alabama", "Alaska", "Alberta", "American Samoa", "Arizona", "Arkansas", "Armed Forces Americas", "Armed Forces Europe", "Armed Forces Pacific", "British Columbia", "California", "Colorado", "Connecticut", "Delaware", "District Of Columbia", "Florida", "Georgia", "Guam", "Hawaii", "Idaho", "Illinois", "Indiana", "Iowa", "Kansas", "Kentucky", "Louisiana", "Maine", "Manitoba", "Maryland", "Massachusetts", "Michigan", "Minnesota", "Mississippi", "Missouri", "Montana", "Nebraska", "Nevada", "New Brunswick", "New Hampshire", "New Jersey", "New Mexico", "New York", "Newfoundland", "North Carolina", "North Dakota", "Northern Mariana Is", "Northwest Territories", "Nova Scotia", "Nunavut", "Ohio", "Oklahoma", "Ontario", "Oregon", "Palau", "Pennsylvania", "Prince Edward Island", "Province du Quebec", "Puerto Rico", "Rhode Island", "Saskatchewan", "South Carolina", "South Dakota", "Tennessee", "Texas", "Utah", "Vermont", "Virgin Islands", "Virginia", "Washington", "West Virginia", "Wisconsin", "Wyoming", "Yukon Territory", "Washington DC");

if(isset($_SESSION["userid_addr"]))
foreach($_SESSION["userid_addr"] as $key=>$val) $$key = $val;
?>
			<script language = "Javascript" src="js/ajax.js"></SCRIPT>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			<div style="widht:100%;display:none;" id="waitMessage" align="center" valign="middle">	
				<div style="position:absolute;z-index:10;top:40%;width:300px;background:white;border:solid 2px red;margin-left:40%;">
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
						<br>
						<form action="main.php?do=<?=$action_url?>&action=userid_addr&step=userid_addr" method="post" name="form" onsubmit="return userid_addr();">
							<input type="hidden" name="re_location" id="re_location">
							<?
							$sread = "";
							if(isset($_SESSION['nurse_sessionid']) && $_SESSION['nurse_sessionid']!=""){
								$sread = " readonly ";
							}
							?>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle">User Name/Password:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr>
									<td nowrap width="50%"></td>
									<td width="50%"></td>
								</tr>
							
								<tr class="light_blue">
									<td nowrap width="50%">User id: <font class="red">*</font></td>
									<td width="50%">
										<TABLE cellpadding="0" cellspacing="0" width="100%" border="0" class="nopadd">
											<TR>
												<TD><input type="text" name="userid" onblur="checkUserId(this.value, 'userres')" id="userid" value="<?=$userid?>" <?=$sread?> class="mstyle"></TD>
												<TD>&nbsp;</TD>
												<TD><div id="userres" style="color:red;font-weight:bold;display:inline;"></div></TD>
											</TR>
										</TABLE>									
								</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: <font class="red">*</font></td>
									<td><input type="password" name="password1" value="<?=$password1?>"  <?=$sread?> class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Confirm Password: <font class="red">*</font></td>
									<td><INPUT type="password" name="confirm_password" type="password" class="mstyle" value="<?=$password1?>" <?=$sread?>></td>
								</tr>
								
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="<?=$email?>" class="mstyle"></td>
								</tr>
							</table>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%" align="center">
								<tr>
									<td class="subtitle">ADDRESS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr class="light_blue">
									<td nowrap width="50%">Street: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="street" value="<?=$street?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Apt # / PO#:</td>
									<td><input type="text" name="app_house" value="<?=$app_house?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: <font class="red">*</font></td>
									<td><input type="text" name="city" value="<?=$city?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>State: <font class="red">*</font></td>
									<td>
									<SELECT NAME="state" class="mstyle">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($state==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code: <font class="red">*</font></td>
									<td><input type="text" name="zipcode" value="<?=$zipcode?>" maxlength="5" class="mstyle"></td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: </td>
									<td><input type="text" name="p_street" value="<?=$p_street?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: </td>
									<td><input type="text" name="p_city" value="<?=$p_city?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: </td>
									<td>
									<SELECT NAME="p_state" class="style">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($p_state==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Zip Code: </td>
									<td><input type="text" name="p_zipcode" value="<?=$p_zipcode?>" class="style"></td>
								</tr>
							</table><BR>							
							<table cellspacing="0" cellpadding="0" border="0" width="97%" align="center">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" class="style" value=" Next "  name="next"></td>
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