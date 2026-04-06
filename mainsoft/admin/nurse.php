<?
$allresult = $request->getAttribute("form", $form);

$result		= $allresult["result"];
$total_user	= $allresult["result_total"];

$pageid			= (isset($_REQUEST['pageid']) && $_REQUEST['pageid']) ? $_REQUEST['pageid'] : 0;
$perpage		= 20;
$total_page		= ceil($total_user/$perpage);

$startDate = (isset($_REQUEST['startDate']) && $_REQUEST['startDate']) ? $_REQUEST['startDate'] : "";
$endDate = (isset($_REQUEST['endDate']) && $_REQUEST['endDate']) ? $_REQUEST['endDate'] : "";
$archive = (isset($_REQUEST["ar"]) && $_REQUEST["ar"]!="") ? $_REQUEST["ar"] : "N";

$disciplines = $RN = $LPN = $CNA = $DC= $MHT= $NP = "";
if (isset($_REQUEST["discipline"]) && $_REQUEST["discipline"]!=""){
	$disciplines = $_REQUEST["discipline"];
	$disciplines_ar = explode("|", $_REQUEST["discipline"]);
	$RN = (in_array("RN", $disciplines_ar)) ? 1 : 0;
	$LPN = (in_array("LPN", $disciplines_ar)) ? 1 : 0;
	$CNA = (in_array("CNA", $disciplines_ar)) ? 1 : 0;
	$DC = (in_array("Direct Care", $disciplines_ar)) ? 1 : 0;
	$MHT = (in_array("Mental Health Tech", $disciplines_ar)) ? 1 : 0;
	$NP = (in_array("Nurse Practitioner", $disciplines_ar)) ? 1 : 0;

	$D_ACounselor = (in_array("D_A Counselor", $disciplines_ar)) ? 1 : 0;
	$BehavioralSpecialist = (in_array("Behavioral Specialist", $disciplines_ar)) ? 1 : 0;
	$MobileTherapist = (in_array("Mobile Therapist", $disciplines_ar)) ? 1 : 0;
	$TherapeuticSupportStaff = (in_array("Therapeutic Support Staff", $disciplines_ar)) ? 1 : 0;
}
$disqu = "&discipline=$disciplines";

$available_duty = array();
if (isset($_REQUEST["avail"]) && $_REQUEST["avail"]!=""){
	$avail = $_REQUEST["avail"];
	$available_duty = explode("|", $_REQUEST["avail"]);
}
$hospital = (in_array("Hospital General Duty", $available_duty)) ? 1 : 0;
$nursing = (in_array("Nursing Home", $available_duty)) ? 1 : 0;
$Psychiatric = (in_array("Psychiatric", $available_duty)) ? 1 : 0;
$prison = (in_array("Prison", $available_duty)) ? 1 : 0;
$med = (in_array("Med - Surg", $available_duty)) ? 1 : 0;
$Residential = (in_array("Residential", $available_duty)) ? 1 : 0;
$GH = (in_array("Group Home", $available_duty)) ? 1 : 0;
$DevelopmentalDisabilities = (in_array("Developmental Disabilities", $available_duty)) ? 1 : 0;
$avail_quer = "&avail=$avail";


$shifts_arr = array();
if (isset($_REQUEST["shifts"]) && $_REQUEST["shifts"]!=""){
	$shifts = $_REQUEST["shifts"];
	$shifts_arr = explode("|", $shifts);
}
$am7 = (in_array("7 AM - 3 PM", $shifts_arr)) ? 1 : 0;
$pm3 = (in_array("3 PM - 11 PM", $shifts_arr)) ? 1 : 0;
$pm11 = (in_array("11 PM - 7 PM", $shifts_arr)) ? 1 : 0;
$hr12 = (in_array("12 Hr. Shifts", $shifts_arr)) ? 1 : 0;
$shifts_quer = "&shifts=$shifts";

$available_day_arr = array();
if (isset($_REQUEST["avail_day"]) && $_REQUEST["avail_day"]!=""){
	$avail_day = $_REQUEST["avail_day"];
	$available_day_arr = explode("|", $avail_day);
}
$monday = (in_array("Monday", $available_day_arr)) ? 1 : 0;
$tuesday = (in_array("Tuesday", $available_day_arr)) ? 1 : 0;
$wednesday = (in_array("Wednesday", $available_day_arr)) ? 1 : 0;
$thursday = (in_array("Thursday", $available_day_arr)) ? 1 : 0;
$friday = (in_array("Friday", $available_day_arr)) ? 1 : 0;
$saturday = (in_array("Saturday", $available_day_arr)) ? 1 : 0;
$sunday = (in_array("Sunday", $available_day_arr)) ? 1 : 0;
$avail_day_quer = "&avail_day=$avail_day";

$avail_quer = $avail_quer . $shifts_quer.$avail_day_quer;
$search= '';
if (isset($_REQUEST['search'])){
	$search = $_REQUEST['search'];
}
$pagetitle = ($archive == "N") ? "Nurse " : "Nurse Archive "; 
?>

<HTML>
<HEAD>
<TITLE> Site Content Home </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
<script language="JavaScript" src="js/calendar.js" type="text/javascript"></script>
<SCRIPT LANGUAGE="JavaScript">
<!--
function setaction(id,searchkey,pagekey){
	var status = window.confirm('Are you sure you want to deleted !');
	
	if (status){
		window.location='main.php?do=nurse&action=delete&id='+id+'&search='+searchkey+'&page='+pagekey;
	}
}

function checkAll(obj){
	totalValue = document.getElementById("totalRows").value;
	for (i=0; i<parseInt(totalValue); i++){
		if (obj && document.getElementById("archive"+i)){
			if (obj.checked == true){
				document.getElementById("archive"+i).checked = true;
			}else{
				document.getElementById("archive"+i).checked = false;
			}
		}
	}
}

function disciplines(){
	var str="";
	for (i=0; i<15; i++){
		if (document.getElementById("disciplines"+i)){
			if (document.getElementById("disciplines"+i).checked == true){
				str += document.getElementById("disciplines"+i).value+"|";
			}
		}
	}
	
	document.form.discipline.value = str;	
	document.form.submit();
}

function f_available(){
	var str="";
	for (i=0; i<8; i++){
		if (document.getElementById("available_duty"+i)){
			if (document.getElementById("available_duty"+i).checked == true){
				str += document.getElementById("available_duty"+i).value+"|";
			}
		}
	}
	
	document.form.avail.value = str;
	document.form.submit();
}
function f_available_time(){
	var str="";
	for (i=0; i<4; i++){
		if (document.getElementById("available_time"+i)){
			if (document.getElementById("available_time"+i).checked == true){
				str += document.getElementById("available_time"+i).value+"|";
			}
		}
	}
	
	document.form.shifts.value = str;
	document.form.submit();
}

function f_avail_day(){
	var str="";
	for (i=0; i<7; i++){
		if (document.getElementById("avail_days"+i)){
			if (document.getElementById("avail_days"+i).checked == true){
				str += document.getElementById("avail_days"+i).value+"|";
			}
		}
	}
	
	document.form.avail_day.value = str;
	document.form.submit();
}
//-->
</SCRIPT>
</HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4"><?=$pagetitle?> Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						     <td><font color="red"> <?if(isset($_REQUEST["message"]) && $_REQUEST["message"]!="")  print $_REQUEST["message"];?></font></td>
						 </tr>
					</TABLE>
					<SCRIPT LANGUAGE="JavaScript">
					<!--
						function search_info(){
							if (document.form.search.value==''){
								alert('Enter search field');
								document.form.search.focus();
								return false
							}
							
						}
					//-->
					</SCRIPT>
					<form action ="main.php?do=nurse&action=home&ar=<?=$archive?>" method="post" name="form">
						<input type="hidden" name="discipline" value="<?=$disciplines?>">
						<input type="hidden" name="avail" value="<?=$avail?>">
						<input type="hidden" name="shifts" value="<?=$shifts?>">
						<input type="hidden" name="avail_day" value="<?=$avail_day?>">
						<div align="left">
						<TABLE>
							<TR>
								<TD valign="top"><B>Search Nurse:</B></TD>
								<TD><INPUT TYPE="TEXT" class="style" NAME="search" style="width:150px;" value="<?=$search?>"><BR>
									<span style="font-size:10px;">First Name, Last Name, Zipcode</span>
								</TD>
								<TD valign="top"><INPUT TYPE="submit" value="Search"  class="button"></TD>								
							</TR>
						</table>
						<TABLE>
							<TR>
								<TD><B>Search By Date - </B></TD>
								<TD>Start Date:<INPUT TYPE="TEXT" class="style" NAME="startDate" readonly value="<?=$startDate?>"> &nbsp; <a href="javascript:show_calendar('form.startDate');void(0);"><img src="images/cal.gif" width="14" alt="Calendar" height="14" border=0></a></TD>
								<TD> &nbsp; End Date:<INPUT TYPE="TEXT" class="style" NAME="endDate" value="<?=$endDate?>"> &nbsp; <a href="javascript:show_calendar('form.endDate');void(0);"><img src="images/cal.gif" width="14" alt="Calendar" height="14" border=0></a></TD>
								<TD><INPUT TYPE="submit" value="Search"  class="button"></TD>
							</TR>
						</TABLE>
						<BR>
						<TABLE>
							<TR>
								<TD><B>DISCIPLINES IN WHICH YOU ARE PRESENTLY WORKING</B></TD>
							</TR>
							<TR>
								<TD>
									<?										
									$disciplines_txt_array = array("Nurse Practitioner", "RN", "LPN", "MSW", "BSW", "D/A Counselor", "Behavioral Specialist", "Mobile Therapist", "Therapeutic Support Staff", "Direct Care", "Mental Health Tech", "CNA", "Psychiatrist", "Psychologist", "MA");
									
									for($i=0; $i<count($disciplines_txt_array); $i++){
									?>
										<input type="checkbox" name="disciplines[]" id="disciplines<?=$i?>" onclick="disciplines();"  <?if (strstr($disciplines, $disciplines_txt_array[$i])){?> checked <?}?> value="<?=$disciplines_txt_array[$i]?>">&nbsp;<?=$disciplines_txt_array[$i]?> 
									<?
									}
									?>
									<!-- <input type="checkbox" name="disciplines[]" id="disciplines0" onclick="disciplines();" <?if ($RN){?> checked <?}?> value="RN"> RN	
									<input type="checkbox" name="disciplines[]" id="disciplines1" onclick="disciplines();" value="LPN" <?if ($LPN){?> checked <?}?>> LPN
									<input type="checkbox" name="disciplines[]" id="disciplines2" onclick="disciplines();" value="CNA" <?if ($CNA){?> checked <?}?>> CNA 
									<input type="checkbox" name="disciplines[]" id="disciplines3" onclick="disciplines();" value="Direct Care" <?if ($DC){?> checked <?}?>> Direct Care
									<input type="checkbox" name="disciplines[]" id="disciplines4" onclick="disciplines();" value="Mental Health Tech" <?if ($MHT){?> checked <?}?>> Mental Health Tech
									<input type="checkbox" name="disciplines[]" id="disciplines5" onclick="disciplines();" value="Nurse Practitioner" <?if ($NP){?> checked <?}?>> Nurse Practitioner
									<input type="checkbox" name="disciplines[]" id="disciplines6"  onclick="disciplines();"  <?if ($D_ACounselor){?> checked <?}?> value="D_A Counselor"> D/A Counselor
									<input type="checkbox" name="disciplines[]"  id="disciplines7" onclick="disciplines();" value="Behavioral Specialist" <?if ($BehavioralSpecialist){?> checked <?}?>> Behavioral Specialist
									<input type="checkbox" name="disciplines[]"  id="disciplines8" onclick="disciplines();" value="Mobile Therapist" <?if ($MobileTherapist){?> checked <?}?>> Mobile Therapist 
									<input type="checkbox" name="disciplines[]" id="disciplines9" onclick="disciplines();" value="Therapeutic Support Staff" <?if ($TherapeuticSupportStaff){?> checked <?}?>> Therapeutic Support Staff -->	

									<BR><BR></TD>
							</TR>
							<TR>
								<TD><B>PLEASE CHECK AREA WHERE YOU HAVE AT LEAST ONE YEAR EXPERIENCE</B></TD>
							</TR>
							<TR>
								<TD>
									<input type="checkbox" name="available_duty[]" id="available_duty0" onclick="f_available()" <?if ($hospital){?> checked <?}?> value="Hospital General Duty"> Hospital General Duty 
									
									<input type="checkbox" name="available_duty[]" id="available_duty1" onclick="f_available()" value="Nursing Home" <?if ($nursing){?> checked <?}?>> Nursing Home 
									
									<input type="checkbox" name="available_duty[]" id="available_duty2" onclick="f_available()" value="Psychiatric" <?if ($Psychiatric){?> checked <?}?>> Psychiatric 
									
									<input type="checkbox" name="available_duty[]" id="available_duty3" onclick="f_available()" value="Prison" <?if ($prison){?> checked <?}?>> Prison 
									
									<input type="checkbox" name="available_duty[]" id="available_duty4" onclick="f_available()" value="Med - Surg" <?if ($med){?> checked <?}?>> Med /Surg

									<input type="checkbox" name="available_duty[]" id="available_duty5" onclick="f_available()" value="Residential" <?if ($Residential){?> checked <?}?>> Residential

									<input type="checkbox" name="available_duty[]" id="available_duty6" onclick="f_available()" value="Group Home" <?if ($GH){?> checked <?}?>> Group Home

									<input type="checkbox" name="available_duty[]" id="available_duty7" onclick="f_available()" value="Developmental Disabilities" <?if ($DevelopmentalDisabilities){?> checked <?}?>> Developmental Disabilities
								</TD>
							</TR>
							<TR>
								<TD><B>PREFERRED SHIFTS</B></TD>
							</TR>
							<TR>
								<TD>
									<input type="checkbox" name="available_dutytime[]" <?if($am7){?> checked <?}?> id="available_time0" onclick="f_available_time()" value="7 AM - 3 PM"> 7 AM - 3 PM 
									
									<input type="checkbox" name="available_dutytime[]" id="available_time1" onclick="f_available_time()" <?if ($pm3){?> checked <?}?> value="3 PM - 11 PM" > 3 PM - 11 PM 
									
									<input type="checkbox" name="available_dutytime[]" id="available_time2" onclick="f_available_time()" <?if ($pm11){?> checked <?}?> value="11 PM - 7 PM"> 11 PM - 7 PM 
									
									<input type="checkbox" name="available_dutytime[]" id="available_time3" onclick="f_available_time()" <?if ($hr12){?> checked <?}?> value="12 Hr. Shifts"> 12 Hr. Shifts 
									
									<input type="checkbox" name="available_day_monday" id="avail_days0" onclick="f_avail_day()" <?if ($monday){?> checked <?}?> value="Monday"> Monday 
									
									<input type="checkbox"  id="avail_days1" onclick="f_avail_day()" name="available_day_tuesday"<?if ($tuesday){?> checked <?}?> value="Tuesday"> Tuesday 
									
									<input type="checkbox" id="avail_days2" onclick="f_avail_day()"  name="available_day_wednesday" <?if ($wednesday){?> checked <?}?> value="Wednesday"> Wednesday 
									
									<input type="checkbox" id="avail_days3" onclick="f_avail_day()" name="available_day_thursday"<?if ($thursday){?> checked <?}?> value="Thursday"> Thursday 
									
									<input type="checkbox" id="avail_days4" onclick="f_avail_day()" name="available_day_friday"<?if ($friday){?> checked <?}?> value="Friday"> Friday 
									
									<input type="checkbox" id="avail_days5" onclick="f_avail_day()" name="available_day_saturday"<?if ($saturday){?> checked <?}?> value="Saturday"> Saturday 
									
									<input type="checkbox" id="avail_days6" onclick="f_avail_day()" name="available_day_sunday"<?if ($sunday){?> checked <?}?> value="Sunday"> Sunday
								</TD>
							</TR>
						</TABLE>
						</div>
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						
							<?
								$sorting = '';
								
								if ($startDate && $endDate){
									$search .= "&startDate=".$startDate."&endDate=".$endDate;
								}

								if (isset($_REQUEST['F']) && $_REQUEST['O']!=''){
									$F = $_REQUEST['F'];
									$O = $_REQUEST['O'];
									$sorting = "&F=".$F."&O=".$O; 
								}
								$search .= "&ar=".$archive.$disqu.$avail_quer;

							?>
							
							<TR>
							<TD width="75"></TD>
							<TD width="75"></TD>
							<TD></TD>
							<TD align=right >
							
							<?if ($total_page > 1){
								$tono = (($pageid+$perpage) > $total_user) ? $total_user : ($pageid+$perpage);
								?>
							<div class='tablenav-pages'>
								<span class="displaying-num">Displaying <?=($pageid+1)?>&#8211;<?=$tono?> of <?=$total_user?></span><BR>
								<B>Pages:</B><?
								$j=1;
								for ($i=0; $i<$total_page; $i++){
									$pageids = $i*$perpage;
									
									if ($pageids == $pageid || ($pageid == 0 && $pageids == 0)){
										echo ' [<FONT COLOR="red"><B>'.$j.'</B></FONT>';
									}
									else
									{
										echo ' [<a class="page-numbers" href="main.php?do=nurse&action=home&pageid='.$pageids.'&search='.$search.$sorting.'">'.$j.'</a>] ';
									}							
									$j++;		
								 }
								 ?>
							</div>
							<?}?>							
							</TD>
						</TR>
					</TABLE>
					
					 <?
					 $keyword = '';
					 if ($search)
						$keyword = "&search=".$search;

					 $O = 'DESC'.$keyword;
					 if (isset($_REQUEST['O']) && $_REQUEST['O']=='DESC')
						$O = 'ASC'.$keyword.'&page='.$current;
					else if (isset($_REQUEST['O']) && $_REQUEST['O']=='ASC')
						$O = 'DESC'.$keyword.'&page='.$current;;

					 ?>
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=3 cellSpacing=3 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					  <tr>
					  <td height=22 width="5"><b>S.No</b></td>					  
					  <td height=22 width="25" align="left"><B><?=($archive == 'N')? "Archive" : "Nurse"?></B>
					  <BR><input type="checkbox" onclick="checkAll(this);" ></td>
					 
					  <td height=22 nowrap><A HREF="main.php?do=nurse&action=home&F=fname&O=<?=$O?>" title="<?=$O?>"><U><B>First Name</B></U></A></td>
					  <td height=22 nowrap><A HREF="main.php?do=nurse&action=home&F=lname&O=<?=$O?>"  title="<?=$O?>"><U><b>Last Name</b></U></A></td>
					  <td nowrap><A HREF="main.php?do=nurse&action=home&F=last_login&O=<?=$O?>"  title="<?=$O?>"><U><b>Last Login</b></U></A></td>

					  <td nowrap><A HREF="main.php?do=nurse&action=home&F=createddate&O=<?=$O?>"  title="<?=$O?>"><U><b>Application Date</b></U></A></td>

					  <td width="80" nowrap><A HREF="main.php?do=nurse&action=home&F=email&O=<?=$O?>"  title="<?=$O?>"><U><b>Email</b></U></A></td>
					  
					  <!-- <td width="100"><b>Education</b></td> -->
					  <!-- <td width="100"><b>Work Number</b></td> -->
					  <td  colspan=2 align="center"><b>Action<b></td>
					  </tr>
					
					<?	
						$page = 0;
						if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
							$page = $_REQUEST['page'];
							
						}
						$counter = $perpage+$page;
						if ($counter > count($result)){
							$counter = count($result);
						}
						//echo $counter;
						for($i=$page; $i<$counter; $i++){
							$id = $result[$i]["id"];
							$j = $i+1;
							
							$last_login = '<FONT COLOR="red">Never login</FONT>';
							if ($result[$i]["last_login"]){
								$last_login = $result[$i]["last_login"];
								$last_exp = explode("/", $last_login);
								$CMM= date("m");
								$CDD= date("d");
								$CYY= date("Y");

								$MM = $CMM - $last_exp[0];
								$DD = $CDD - $last_exp[1];
								$YY = $CYY - $last_exp[2];
								$last = date ("m/d/Y", mktime (0,0,0,$MM,$DD,$YY));
							}
				 ?>
				<tr>
					  <td><B><?=$j?></B></td>
					  
					  <td><input type="checkbox" name="archive[]" id="archive<?=$i?>" value="<?=$id?>"></td>
					 
					  <td><nobr>
					  <?
						if($result[$i]["myresume"] && file_exists('resume/'.$result[$i]["myresume"])){
					  ?>
						<A HREF="resume/<?=$result[$i]["myresume"]?>" target="_blank"><IMG SRC="images/clif.gif" align="absmiddle" WIDTH="15" HEIGHT="15" BORDER="0" ALT="<?=$result[$i]["myresume"]?>"></A>
					  <?
						}	  
					  ?>
					  <?=$result[$i]["fname"]?></B></nobr></td>
					  <td><?=$result[$i]["lname"];?></B></td>
					  <td><?=$last_login;?></B></td>
					  <td align="center"><?=$result[$i]["created_date"];?></B></td>
					  <td><A HREF="mailto:<?=$result[$i]["email"]?>"><?=$result[$i]["email"]?></A></td>
					  <!-- <td><?=$result[$i]["education_type"]?></td> -->
					  <!-- <td><?=$result[$i]["work_number"]?></td> -->
					  <td  colspan=2 align="center" nowrap>
					  <input type="button" class="button" <?if ($result[$i]["active"]=="N"){ $active = "Y";?>value="Activate"<?}else{ $active = "N";?>value="deactivate"<?}?> onclick="javascript:window.location='main.php?do=nurse&action=save&active=<?=$active?>&id=<?=$id?>&search=<?=$search?>&page=<?=$page?>';">
					  <input type="button" class="button" value="Application" onclick="javascript:window.location='main.php?do=nurse&action=detail&id=<?=$id?>';">
					<input type="button" class="button" value="Edit" onclick="javascript:window.location='main.php?do=nurse&action=view&id=<?=$id?>';">
					<input type="button" class="button" value="Exams" onclick="javascript:window.location='main.php?do=nurseexams&action=home&id=<?=$id?>';">
					<input type="button" class="button" value="Availability" onclick="javascript:window.location='main.php?do=nurseexams&action=home&id=<?=$id?>&display=schedule';">
					<input type="button" class="button" value="Languages" onclick="javascript:window.location='main.php?do=nurse&action=languages&id=<?=$id?>&display=schedule';">
					<input type="button" class="button" value="Skills" onclick="javascript:window.location='main.php?do=skill&action=userskill&userid=<?=$id?>';">
						<input type="button" class="button" value="Delete" onclick="setaction('<?=$id?>','<?=$search?>','<?=$page?>');">						
				      </td>
				  </tr>
				<?		}
				  ?>


					</table>
					<BR><BR><BR>
                   <input type="hidden" id="totalRows" value="<?=$i?>">
					<input type="submit" class="button" value="Move to <?=($archive == 'N')? "Archive" : "Nurse";?>">
					</form>
				</TD>

				</TR>

			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

