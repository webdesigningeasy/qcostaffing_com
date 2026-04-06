<?
	$getAllLanguages = $request->getAttribute("getAllLanguages");
	$getNurseLanguages = $request->getAttribute("getNurseLanguages");
	$languages_array = ($getNurseLanguages) ? $getNurseLanguages[0]["languages"] : "";
?>
			<script language = "Javascript" src="js/registration.js"></SCRIPT>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title" height="35">Languages</td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr>
						<td>
							<?if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){?>
								<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?}?>
						</td>
					</tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						<form action="main.php?do=update_application&action=languages" method="post" name="form">
						
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">Check Languages Spoken other than English</td> 
								</tr>
							</table>							
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
										<TABLE width="100%">
											<TR>
												<?$j=0;
													for($i=0; $i<count($getAllLanguages); $i++){
												?>
													<TD><input type="checkbox" name="languages[]" <?if (strstr($languages_array, $getAllLanguages[$i]["name"])){?> checked <?}?> value="<?=$getAllLanguages[$i]["name"]?>"> <B><?=$getAllLanguages[$i]["name"]?></B></TD>
												<?
													$j++;
													if($j >4){
														echo '</tr><tr>';
														$j=0;
													}
												}
												?>
											<td>
											<?
											$otherDisplay = "none";
											if (strstr($languages_array, "Other")){ 
												$otherVal = str_replace("Other - ", "", substr($languages_array, strrpos($languages_array, "Other"), strlen($languages_array)));
												$otherDisplay = "";
												$otherChk = "checked";
											}?>
											<input type="checkbox" name="languages[]" value="" <?=$otherChk?> id="disciplines_other_chk" onclick="displayInput(this, 'disciplines_other');"> <B>Other</B> <input type="text" id="disciplines_other" style="display:<?=$otherDisplay?>;" onblur="setOther(this, 'disciplines_other_chk');" value="<?=$otherVal?>" class="mstyle"></td></tr>
										</TABLE>
									</td>
								</tr>								
							</table><BR>
														
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" name="saveLanguages" class="style" value="Update Languages" style="width:150px;" onclick="setOther(document.getElementById('disciplines_other'), 'disciplines_other_chk');"></td>
								</tr>
							</table><BR>
							</form>
							
			           </td>
		            </tr>
	           </table>
