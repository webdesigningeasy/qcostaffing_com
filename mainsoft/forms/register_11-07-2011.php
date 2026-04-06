
<?if (isset($_SESSION["nurse_login_sessionid"]) && isset($_SESSION["nurse_fname_sessionid"]) && $_SESSION["nurse_login_sessionid"] !="" && isset($_REQUEST['action']) && $_REQUEST['action'] !="modify"){
	header("location:index.php");
}
	$sitecontent_dto=$request->getAttribute("sitecontent_dto");
	$form=$request->getAttribute("form");
	$month = array("", "Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec");
	
	$state_array = array("Alabama", "Alaska", "Alberta", "American Samoa", "Arizona", "Arkansas", "Armed Forces Americas", "Armed Forces Europe", "Armed Forces Pacific", "British Columbia", "California", "Colorado", "Connecticut", "Delaware", "District Of Columbia", "Florida", "Georgia", "Guam", "Hawaii", "Idaho", "Illinois", "Indiana", "Iowa", "Kansas", "Kentucky", "Louisiana", "Maine", "Manitoba", "Maryland", "Massachusetts", "Michigan", "Minnesota", "Mississippi", "Missouri", "Montana", "Nebraska", "Nevada", "New Brunswick", "New Hampshire", "New Jersey", "New Mexico", "New York", "Newfoundland", "North Carolina", "North Dakota", "Northern Mariana Is", "Northwest Territories", "Nova Scotia", "Nunavut", "Ohio", "Oklahoma", "Ontario", "Oregon", "Palau", "Pennsylvania", "Prince Edward Island", "Province du Quebec", "Puerto Rico", "Rhode Island", "Saskatchewan", "South Carolina", "South Dakota", "Tennessee", "Texas", "Utah", "Vermont", "Virgin Islands", "Virginia", "Washington", "West Virginia", "Wisconsin", "Wyoming", "Yukon Territory", "Washington DC");

?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
<script language = "Javascript">

var dtCh= "/";
var minYear=1900;
var maxYear=2100;

function isInteger(s){
	var i;
    for (i = 0; i < s.length; i++){   
        // Check that current character is number.
        var c = s.charAt(i);
        if (((c < "0") || (c > "9"))) return false;
    }
    // All characters are numbers.
    return true;
}

function stripCharsInBag(s, bag){
	var i;
    var returnString = "";

    for (i = 0; i < s.length; i++){   
        var c = s.charAt(i);
        if (bag.indexOf(c) == -1) returnString += c;
    }
    return returnString;
}

function daysInFebruary (year){

    return (((year % 4 == 0) && ( (!(year % 100 == 0)) || (year % 400 == 0))) ? 29 : 28 );
}
function DaysArray(n) {
	for (var i = 1; i <= n; i++) {
		this[i] = 31
		if (i==4 || i==6 || i==9 || i==11) {this[i] = 30}
		if (i==2) {this[i] = 29}
   } 
   return this
}

function isDate(dtStr){
	var daysInMonth = DaysArray(12)
	var pos1=dtStr.indexOf(dtCh)
	var pos2=dtStr.indexOf(dtCh,pos1+1)
	var strMonth=dtStr.substring(0,pos1)
	var strDay=dtStr.substring(pos1+1,pos2)
	var strYear=dtStr.substring(pos2+1)
	strYr=strYear
	if (strDay.charAt(0)=="0" && strDay.length>1) strDay=strDay.substring(1)
	if (strMonth.charAt(0)=="0" && strMonth.length>1) strMonth=strMonth.substring(1)
	for (var i = 1; i <= 3; i++) {
		if (strYr.charAt(0)=="0" && strYr.length>1) strYr=strYr.substring(1)
	}
	month=parseInt(strMonth)
	day=parseInt(strDay)
	year=parseInt(strYr)
	if (pos1==-1 || pos2==-1){
		alert("The date format should be : MM/DD/yyyy")
		return false
	}
	if (strMonth.length<1 || month<1 || month>12){
		alert("Please enter a valid month")
		return false
	}
	if (strDay.length<1 || day<1 || day>31 || (month==2 && day>daysInFebruary(year)) || day > daysInMonth[month]){
		alert("Please enter a valid day")
		return false
	}
	if (strYear.length != 4 || year==0 || year<minYear || year>maxYear){
		alert("Please enter a valid 4 digit year between "+minYear+" and "+maxYear)
		return false
	}
	if (dtStr.indexOf(dtCh,pos2+1)!=-1 || isInteger(stripCharsInBag(dtStr, dtCh))==false){
		alert("Please enter a valid date")
		return false
	}
return true
}

function ValidateForm(id){
	
	var dt=eval("document.form."+id);
	if (dt.value !="")
	if (isDate(dt.value)==false){
		dt.focus()
		return false;
	}
 }

 function ValidateForm_work(id){
	
	var dt=eval("document.form."+id);
	var minYear=1900;
	var maxYear=2100;

	if (dt.value !="" && dt.length<8){
		alert("invalid date format MM/YYYY");
		return false;
	}
	explode = dt.value.split("/");
	for (i=0; i<explode.length; i++){
		if (isInteger(explode[i])==false){
			alert("invalid date");
			dt.focus();
			return false;
		}
	}
	if (explode[0]>12){
		alert("invalid month");
		dt.focus();
		return false;
	}
	
	if (explode[1]<minYear || explode[1]>maxYear){
		alert("invalid year");
		dt.focus();
		return false;
	}
 }

</script>
<SCRIPT LANGUAGE="JavaScript">
<!--

function keypress(id, val){
	getid = document.getElementById(id);
	if (val.length==3){ getid.value = val+ "-"; }
	if (val.length==7){ getid.value = val+ "-"; }
}

function keypress_security(id, val){
	getid = document.getElementById(id);
	if (val.length==3){ getid.value = val+ "-"; }
	if (val.length==6){ getid.value = val+ "-"; }
}
function keypress_date(id, val){
	getid = document.getElementById(id);
	if (val.length==2){ getid.value = val+ "/"; }
	if (val.length==5){ getid.value = val+ "/"; }
}
function keypress_work(id, val){
	getid = document.getElementById(id);
	if (val.length==2){ getid.value = val+ "/"; }
}

function checkform(){
	//arr = "lname,fname,m_initial,maiden_name,social_security_number,home_phone,cell_phone,work_number,us_citizen,driver_license,birth_date_dd,birth_date_mm,birth_date_yy,emergency,relationship_applicant,phone,emergency_address,hear_about,userid,password1,email,street,app_house,city,state,zipcode,p_street,p_city,p_state,p_zipcode,license_certification,number,issuing_organization,expiration_dd,expiration_mm,expiration_yy,education_type,name_school_address,course,diploma,years_completed,present_organization,work_experience_to_mm,work_experience_to_yy,work_experience_from_mm,work_experience_from_yy,present_supervisor,present_address,verify_employment_phone,employment_dates_dd,employment_dates_mm,employment_dates_yy,employment_salary,reason_leaving,liability_carrier,liability_contact,liability_amount,liability_expiration_dd,liability_expiration_mm,liability_expiration_yy,liability_phone,references_name,references_address,references_phone";
	
	arr = "lname,fname,social_security_number,home_phone,birth_date,hear_about,userid,password1,email,street,city,state,zipcode,references_name,references_phone,initial,security_code";
	fieldName = arr.split(",");
	doc = document.form;
	for (i=0; i<fieldName.length; i++){
		field = eval("doc."+fieldName[i]);
		
		if (field.value==""){
			upperFieldName = fieldName[i].replace('_',' ');			
			alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
			field.focus();
			return false;
		}
		if (fieldName[i]=="birth_date"){
			var dt=eval("document.form."+fieldName[i]);
		
			if (isDate(dt.value)==false){
				dt.focus()
				return false;
			}
		}
		if (fieldName[i]=="home_phone" || fieldName[i]=="social_security_number" || fieldName[i]=="cell_phone" || fieldName[i]=="work_number" || fieldName[i]=="phone" ||  fieldName[i]=="references_phone" || fieldName[i]=="liability_phone" || fieldName[i]=="verify_employment_phone"){
			if ((fieldName[i]=="social_security_number" && field.value.length<11) || (fieldName[i]!="social_security_number" && field.value.length<12)){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.value="";
				field.focus();
				return false;	
			}
			val = field.value;
			explode = val.split("-");
			for (t=0; t<explode.length; t++){
				if (!isNaN(explode[t])==false){
					upperFieldName = fieldName[i].replace('_',' ');	
					alert("Invalid "+ upperFieldName.toUpperCase() +" !");
					field.focus();
					return false;
				}
			}
		}
		//if (fieldName[i]=="social_security_number" || fieldName[i]=="home_phone" || fieldName[i]=="cell_phone" || fieldName[i]=="work_number" || fieldName[i]=="phone" || fieldName[i]=="number" || fieldName[i]=="references_phone"){
		if (fieldName[i]=="number" || fieldName[i]=="zipcode"){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.focus();
				return false;
			}
		}
	}
	//alert("educounter");
	//document.getElementById("test").innerHTML = "educounter";
	if (document.form.educounter && document.form.educounter.value < 2)
	{
		var isValid = eduinfo('education_type|name_school_address|course|diploma|years_completed|other_skills','section_education', 'Education');		
		if (isValid ==  false)
		{
			return false;
		}
		//
	}

	
	if (document.form.workcounter && document.form.workcounter.value < 2)
	{
		var isValid = workinfo('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving','section_work', 'Work');
		
		if (isValid ==  false)
		{
			return false;
		}
	}
	
	return userAccounts();
	

}

function userAccounts()
    {
		if (document.form.check.value=="insert"){
			 if (document.form.confirm_password.value=="")
			 {
				alert ("Please Enter Confirm Password");
				document.form.confirm_password.focus();
				return false;
			 }
			 if (document.form.confirm_password.value!=document.form.password1.value)
			 {
				alert ("Your Confirm Password not matched");
				document.form.confirm_password.value = "";
				document.form.confirm_password.focus();
				return false;
			 }
		}
		
		if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.form.email.value)){
			return true;
		}
		alert("Invalid email address !");
		document.form.email.focus();
		return false;
		
    }
	function hideDiv(E){
		var A = document.getElementById(E);
		A.style.display = "none";
	}
	function showdiv(E, msg){
	  var A = document.getElementById(E);
	  var M = document.getElementById("MessageWindow");	 

	  //must display block first to have clientWidth and clientHeight
	  A.style.display = "block"; 
	  M.innerHTML = msg;

	  if (msg.indexOf("User") != -1)
	  {
		  document.getElementById("userid").focus();
	  }else if (msg.indexOf("security code") != -1)
	  {
		  alert(document.getElementById("security_code"));
		  document.getElementById("security_code").focus();
	  }
	/*
	  var elementWidth = M.clientWidth + M.offsetWidth;
	  var elementHeight = M.clientHeight+ M.offsetHeight;
	  alert(window.scrollbarHeight);
	  BW.style.height = D+window.scrollbarHeight;
	  M.style.top = String(Math.round((elementHeight)/2))+"px";
	  M.style.left = String(Math.round((elementWidth)/2))+"px";
	  */
	}
//-->
</SCRIPT>
<style>
#waitMessage {
    position:absolute;
	z-index:8px;
    width:100%;
	height:100%;
	top:0px;
	left:0px;
}
</style>
</HEAD>

<?
if (isset($_REQUEST["message"]) && $_REQUEST["message"] !=""){
	$error_message = str_replace("'", "\'", $_REQUEST["message"]);
	?>
	<body leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" onload="loadbody();showdiv('waitMessage', '<?=$error_message?>');">
	<?
}else{?>
<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" onload="loadbody();">
<?}?>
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

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
		<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$sitecontent_dto->get_title();?></td>
					</tr>
							
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						<?if (isset($_REQUEST["action"])&& $_REQUEST["action"]=="modify"){
							$modify = true;
						?>
						<form action="main.php?do=register&action=modify" method="post" name="form" onsubmit="return checkform();">
						<INPUT TYPE="hidden" name="check" value="modify">
						<input type="hidden" name="id" value="<?=$form->getid()?>">
						<?}else{
							$modify = false;
						?>
						<!-- onsubmit="return checkform();" -->
						<form action="main.php?do=register&action=insert" method="post" name="form" onsubmit="return checkform();">
						<INPUT TYPE="hidden" name="check" value="insert">
						<?}?>
						
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top">
										<?=$sitecontent_dto->get_description();?>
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
									<td class="subtitle">PERSONAL DATA:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Last Name: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="lname" value="<?=$form->getlname()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: <font class="red">*</font></td>
									<td><input type="text" name="fname" value="<?=$form->getfname()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Middle Initial: </td>
									<td><input type="text" name="m_initial" style="width: 25;" maxlength="1" value="<?=$form->getm_initial()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Maiden Name: </td>
									<td><input type="text" name="maiden_name" value="<?=$form->getmaiden_name()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Social Security Number: <font class="red">*</font></td>
									<td><input type="text" name="social_security_number" value="<?=$form->getsocial_security_number()?>" id="security_number" onkeypress="keypress_security('security_number', this.value);" maxlength="11" class="mstyle"></td>
									
								</tr>
								
								<tr class="row_white">
									<td nowrap>Primary Phone: <font class="red">*</font></td>
									<td><input type="text" name="home_phone" value="<?=$form->gethome_phone()?>" id="PhoneNumber" onkeypress="keypress('PhoneNumber', this.value);" maxlength="12" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Secondary Phone: </td>
									<td><input type="text" name="cell_phone" value="<?=$form->getcell_phone()?>" class="style"  id="cell_phone_id" onkeypress="keypress('cell_phone_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Work Number: </td>
									<td><input type="text" name="work_number" value="<?=$form->getwork_number()?>" class="style" id="work_number_id" onkeypress="keypress('work_number_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="light_blue">
									<td colspan=2>Are you a citizen of the United States: <INPUT TYPE="radio" NAME="us_citizen" <?if ($form->getus_citizen()=="Y"){?> checked <?}elseif ($form->getus_citizen()=="")echo "checked";?> value="Y">Yes  <INPUT TYPE="radio" <?if ($form->getus_citizen()=="N"){?> checked <?}?> NAME="us_citizen"  value="N">No </td>
								</tr>
								<tr class="row_white">
									<td nowrap>Driver's License  #: </td>
									<td><input type="text" name="driver_license" value="<?=$form->getdriver_license()?>" class="style"></td>
									
								</tr>
								<tr class="light_blue">
									<td nowrap>Date of Birth: <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											<td width="18%"><input type="text" id="birth_date_id" name="birth_date" class="mstyle" onkeypress="keypress_date('birth_date_id', this.value);" maxlength="10" value="<?=$form->getbirth_date()?>"> &nbsp; MM/DD/YYYY</td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>In case of Emergency notify: </td>
									<td><input type="text" name="emergency" value="<?=$form->getemergency()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Relationship to Applicant: </td>
									<td><input type="text" name="relationship_applicant" value="<?=$form->getrelationship_applicant()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone: </td>
									<td><input type="text" name="phone" value="<?=$form->getphone()?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
								</tr>

								<tr class="light_blue">
									<td nowrap>Address of Emergency Contact: </td>
									<td><textarea name="emergency_address" class="style" rows="3"><?=$form->getemergency_address()?></textarea></td>
								</tr>
								<tr class="row_white">
									<td nowrap>How did you hear about us: <font class="red">*</font></td>
									<td><textarea name="hear_about" class="style" rows="3"><?=$form->gethear_about()?></textarea></td>
								</tr>
							</table><BR>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">User Name/Password:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td nowrap width="50%"></td>
									<td width="50%"></td>
								</tr>
							<?if (isset($_REQUEST["action"]) && ($_REQUEST["action"]=="account" || $_REQUEST["action"]=="insert")) {?>
								<tr class="light_blue">
									<td nowrap width="50%">User id: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="userid" id="userid" value="<?=$form->getuserid()?>" class="mstyle">
								</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: <font class="red">*</font></td>
									<td><input type="password" name="password1" value="<?=$form->getpassword1()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Confirm Password: <font class="red">*</font></td>
									<td><INPUT type="password" name="confirm_password" type="password" class="mstyle" value="<?=$form->getconfirm_password()?>"></td>
								</tr>
								<?}else{?>
								<input type="hidden" name="userid" value="<?=$form->getuserid()?>" class="style">
								<input type="hidden"name="password1" value="<?=$form->getpassword1()?>" class="style">
							<?}?>
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="<?=$form->getemail()?>" class="mstyle"></td>
								</tr>
							</table>
							
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">ADDRESS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Street: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="street" value="<?=$form->getstreet()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Apt # / PO#:</td>
									<td><input type="text" name="app_house" value="<?=$form->getapp_house()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: <font class="red">*</font></td>
									<td><input type="text" name="city" value="<?=$form->getcity()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>State: <font class="red">*</font></td>
									<td>
									<SELECT NAME="state" class="style">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($form->getstate()==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Zip Code: <font class="red">*</font></td>
									<td><input type="text" name="zipcode" value="<?=$form->getzipcode()?>" maxlength="5" class="mstyle"></td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: </td>
									<td><input type="text" name="p_street" value="<?=$form->getp_street()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: </td>
									<td><input type="text" name="p_city" value="<?=$form->getp_city()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: </td>
									<td>
									<SELECT NAME="p_state" class="style">
										<OPTION value="">Select
										<?for ($i=1; $i<count($state_array); $i++){?>
										<OPTION <?if ($form->getp_state()==$state_array[$i]){?> selected <?}?> value=<?=$state_array[$i]?>><?=$state_array[$i]?>
										<?}?>
									</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Zip Code: </td>
									<td><input type="text" name="p_zipcode" value="<?=$form->getp_zipcode()?>" class="style"></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINES IN WHICH YOU ARE PRESENTLY WORKING:</td> 
								</tr>
							</table>
							<?
								$disciplines = explode("|", $form->getdisciplines());
								$RN = (in_array("RN", $disciplines)) ? 1 : 0;
								$LPN = (in_array("LPN", $disciplines)) ? 1 : 0;
								$CNA = (in_array("CNA", $disciplines)) ? 1 : 0;
								$DC = (in_array("Direct Care", $disciplines)) ? 1 : 0;
								$MHT = (in_array("Mental Health Tech", $disciplines)) ? 1 : 0;
								$NP = (in_array("Nurse Practitioner", $disciplines)) ? 1 : 0;

								$D_ACounselor = (in_array("D_A Counselor", $disciplines)) ? 1 : 0;
								$BehavioralSpecialist = (in_array("Behavioral Specialist", $disciplines)) ? 1 : 0;
								$MobileTherapist = (in_array("Mobile Therapist", $disciplines)) ? 1 : 0;
								$TherapeuticSupportStaff = (in_array("Therapeutic Support Staff", $disciplines)) ? 1 : 0;
								
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
									<input type="checkbox" name="disciplines[]" <?if ($RN){?> checked <?}?> value="RN"> RN
									
									<input type="checkbox" name="disciplines[]" value="LPN" <?if ($LPN){?> checked <?}?>> LPN
									
									<input type="checkbox" name="disciplines[]" value="CNA" <?if ($CNA){?> checked <?}?>> CNA 
									
									<input type="checkbox" name="disciplines[]" value="Direct Care" <?if ($DC){?> checked <?}?>> Direct Care 
									
									<input type="checkbox" name="disciplines[]" value="Mental Health Tech" <?if ($MHT){?> checked <?}?>> Mental Health Tech

									<input type="checkbox" name="disciplines[]" value="Nurse Practitioner" <?if ($NP){?> checked <?}?>> Nurse Practitioner									
									</td>
								</tr>
								<tr class="light_blue">
									<td>
									<input type="checkbox" name="disciplines[]" <?if ($D_ACounselor){?> checked <?}?> value="D_A Counselor"> D/A Counselor
									
									<input type="checkbox" name="disciplines[]" value="Behavioral Specialist" <?if ($BehavioralSpecialist){?> checked <?}?>> Behavioral Specialist
									
									<input type="checkbox" name="disciplines[]" value="Mobile Therapist" <?if ($MobileTherapist){?> checked <?}?>> Mobile Therapist 
									
									<input type="checkbox" name="disciplines[]" value="Therapeutic Support Staff" <?if ($TherapeuticSupportStaff){?> checked <?}?>> Therapeutic Support Staff									
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PLEASE CHECK AREA WHERE YOU HAVE AT LEAST ONE YEAR EXPERIENCE:</td> 
								</tr>
							</table>
							<?
								$hospital = 0;
								$nursing = 0;
								$psychiatric = 0;
								$prison = 0;
								$med = 0;
								$available_duty = explode("|",$form->getavailable_duty());
								for ($i=0; $i<count($available_duty); $i++){
									
									if ("Hospital General Duty"== $available_duty[$i]) $hospital = 1;
									
									if ($available_duty[$i] =="Nursing Home") $nursing = 1;
									
									if ($available_duty[$i] =="Psychiatric") $psychiatric = 1;
									
									if ($available_duty[$i] =="Prison") $prison = 1;
									
									if ($available_duty[$i] =="Med - Surg") $med = 1;
								}

								$am7 = 0;
								$pm3  = 0;
								$pm11 = 0;
								$hr12 = 0;
								$available_dutytime = explode("|",$form->getavailable_dutytime());
								for ($i=0; $i<count($available_dutytime); $i++){
										
									if ($available_dutytime[$i]=="7 AM - 3 PM") $am7 = 1;
									
									if ($available_dutytime[$i] =="3 PM - 11 PM") $pm3 = 1;
									
									if ($available_dutytime[$i] =="11 PM - 7 PM") $pm11 = 1;
									
									if ($available_dutytime[$i] =="12 Hr. Shifts") $hr12 = 1;
									
								}
							?>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
									<input type="checkbox" name="available_duty[]" <?if ($hospital){?> checked <?}?> value="Hospital General Duty"> Hospital General Duty 
									
									<input type="checkbox" name="available_duty[]" value="Nursing Home" <?if ($nursing){?> checked <?}?>> Nursing Home 
									
									<input type="checkbox" name="available_duty[]" value="Psychiatric" <?if ($psychiatric){?> checked <?}?>> Psychiatric 
									
									<input type="checkbox" name="available_duty[]" value="Prison" <?if ($prison){?> checked <?}?>> Prison 
									
									<input type="checkbox" name="available_duty[]" value="Med - Surg" <?if ($med){?> checked <?}?>> Med /Surg

									<BR><input type="checkbox" name="available_duty[]" value="Residential" <?if ($med){?> checked <?}?>> Residential

									<input type="checkbox" name="available_duty[]" value="Group Home" <?if ($med){?> checked <?}?>> Group Home

									<input type="checkbox" name="available_duty[]" value="Developmental Disabilities" <?if ($med){?> checked <?}?>> Developmental Disabilities
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PREFERRED SHIFTS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td>
									<input type="checkbox" name="available_dutytime[]" <?if($am7){?> checked <?}?>  value="7 AM - 3 PM"> 7 AM - 3 PM 
									
									<input type="checkbox" name="available_dutytime[]" <?if ($pm3){?> checked <?}?> value="3 PM - 11 PM" > 3 PM - 11 PM 
									
									<input type="checkbox" name="available_dutytime[]" <?if ($pm11){?> checked <?}?> value="11 PM - 7 PM"> 11 PM - 7 PM 
									
									<input type="checkbox" name="available_dutytime[]" <?if ($hr12){?> checked <?}?> value="12 Hr. Shifts"> 12 Hr. Shifts </td>
								</tr>
								<tr class="light_blue">
									<td>
									
									<input type="checkbox" name="available_day_monday" <?if ($form->getavailable_day_monday()=="Monday"){?> checked <?}?> value="Monday"> Monday 
									
									<input type="checkbox" name="available_day_tuesday"<?if ($form->getavailable_day_tuesday()=="Tuesday"){?> checked <?}?> value="Tuesday"> Tuesday 
									
									<input type="checkbox" name="available_day_wednesday"<?if ($form->getavailable_day_wednesday()=="Wednesday"){?> checked <?}?> value="Wednesday"> Wednesday 
									
									<input type="checkbox" name="available_day_thursday"<?if ($form->getavailable_day_thursday()=="Thursday"){?> checked <?}?> value="Thursday"> Thursday 
									
									<input type="checkbox" name="available_day_friday"<?if ($form->getavailable_day_friday()=="Friday"){?> checked <?}?> value="Friday"> Friday 
									
									<input type="checkbox" name="available_day_saturday"<?if ($form->getavailable_day_saturday()=="Saturday"){?> checked <?}?> value="Saturday"> Saturday 
									
									<input type="checkbox" name="available_day_sunday"<?if ($form->getavailable_day_sunday()=="Sunday"){?> checked <?}?> value="Sunday"> Sunday 
									</td>
								</tr>
							</table><BR>
							<?
								$license_body = addslashes($form->getlicense_body());
								$education_body = addslashes($form->geteducation_body());
								$work_body = addslashes($form->getwork_body());
								$ref_body = addslashes($form->getref_body());
								
								//echo "<pre>";
								//var_dump($form);
							?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function loadbody(){
	obj = document.form;
	getid = document.getElementById("section_license");
	geteduid = document.getElementById("section_education");
	getworkid = document.getElementById("section_work");
	getrefid = document.getElementById("section_ref");
	body = obj.license_body.value;
	
	getid.innerHTML = "<?=$license_body?>";
	geteduid.innerHTML = "<?=$education_body?>";
	getworkid.innerHTML = "<?=$work_body?>";
	getrefid.innerHTML = "<?=$ref_body?>";
	
	obj.license_body.value = getid.innerHTML;
	obj.education_body.value = geteduid.innerHTML;
	obj.work_body.value = getworkid.innerHTML;
	obj.ref_body.value = getrefid.innerHTML;
}
	function writeinfo(field,id,title){
		explode = field.split("|");
		obj = document.form;
		getid = document.getElementById(id);

		//alert(getid.innerHTML);
		
			if (obj.counter.value==""){
				obj.counter.value = 1;
				setid = 1;
			}else if (obj.updatedid.value !=""){
				setid = obj.updatedid.value;
				obj.updatedid.value = "";
			} else{
				setid = eval(obj.counter.value);
				//setid += 1;
				//obj.counter.value = setid;
			}
			//alert(setid);
		var data = "";
		var strSummary = "<table id=\""+setid+"_Summary\" width=\"100%\" cellpadding=\"0\" cellspacing =\"2\" border=\"0\"><tr><td height=20 width=100><B><font color=#FF0000>" + title + "</font></B></td>";

		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			if (evaluate.value==""){
				upperFieldName = explode[i].replace('_',' ');			
				alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
				evaluate.focus();
				return false;
			}
			if (explode[i]=="number"){
				if (!isNaN(evaluate.value)==false){
					upperFieldName = explode[i].replace('_',' ');			
					alert("Invalid Number \n" + upperFieldName.toUpperCase() + " field");
					evaluate.value ="";
					evaluate.focus();
					return false;
				}
			}
			if (explode[i]=="expiration_date"){
				var dt=eval("document.form."+explode[i]);
		
				if (isDate(dt.value)==false){
					dt.focus()
					return false;
				}
			}
			

			if (explode[i]=="expiration_mm"){ 
				strSummary += "<td width=100><font size=1 color=#206E98><b>" + evaluate.options[evaluate.selectedIndex].text + "-";
			}else if (explode[i]=="expiration_dd"){ 
				strSummary += evaluate.value + "-";
			}else if (explode[i]=="expiration_yy"){ 
				strSummary += evaluate.value + "</font></td>";
			}else{
				strSummary += "<td width=100><font size=1 color=#206E98><b>" + evaluate.value + "</font></td>";
			}
			data += explode[i]+"|"+evaluate.value+",";
			
			
		}
		if (obj.counter.value!=""){
			newid = eval(obj.counter.value);
			newid += 1;
			obj.counter.value = newid;
		}
		getid = document.getElementById(id);
		//alert(setid);
		if (getid.innerHTML){
			//setid = eval(obj.counter.value);
			//setid += 1;
			//obj.counter.value = setid;
			 body = getid.innerHTML + strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"editvalue('"+data+"','setid_"+setid+"',this.innerHTML,id);\" id='setid_"+setid+"' class=button>Edit</span></font></td>"
;			}
		else{
			
			body = strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"editvalue('"+data+"','setid_"+setid+"',this.innerHTML,id);\" id='setid_"+setid+"' class=button>Edit</span></font></td>";
		}
		getid.innerHTML = body;
		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			evaluate.value="";
		}
		obj.license_body.value = body;
		return body;
	}
	function editvalue(data,setid,text,id){
		
		if (text=="Edit"){
			
			license_add = document.getElementById("section_license_add");
			license_add.style.display="none";


			explode = data.split(",");
			obj = document.form;
			for(i=0; i<explode.length-1; i++){
				d_array = explode[i].split("|");
				fieldname = d_array[0];
				fieldvalue = d_array[1];
				evaluation = eval("obj."+fieldname);
				evaluation.value = fieldvalue;
			}
			counter = obj.counter.value;
			for(c=1;c<counter; c++){
				evalid = "setid_"+c;
				if (eval(evalid)==eval(setid)){
					getid = document.getElementById(setid);
					getid.innerHTML = "Save";
				}else{
					get = document.getElementById(evalid);
					get.innerHTML = "Edit";
				}
			}
		}else if (text=="Save"){

			license_add = document.getElementById("section_license_add");
			license_add.style.display="";

			counter = obj.counter.value;
			setid = setid.split("setid_");
			setidval = setid[1];
			obj.updatedid.value = setidval;
			evalidval = setidval+"_Summary";
			var getupdateid = "";
			for(c=1;c<counter; c++){
				evalusetidval = c+"_Summary";
				get_Summary = document.getElementById(evalusetidval);
				if (evalusetidval==evalidval){
					resetid = c;
					getupdateid += get_Summary.innerHTML;
					//getupdateid += "</table>";
				}
			}
			getid = document.getElementById("section_license");
			body = getid.innerHTML;
			bodystr = body.replace(getupdateid, "");
			bodystr = bodystr.replace(evalidval, "");
			obj.counter.value = counter-1;
			
			
			getid.innerHTML = bodystr;
			writeinfo('license_certification|number|issuing_organization|expiration_date','section_license', 'License');
		}
	}
//-->
</SCRIPT>
<input type="text" style="display:none;visibility:hide;" name="counter" value="<?=$form->getcounter();?>">
<input type="text" style="display:none;visibility:hide;" name="updatedid" >
<input type="text" style="display:none;visibility:hide;" name="license_body">

							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">LICENSE AND CERTIFICATIONS:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
									<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
										<tr bgcolor="#F8F8F8">
											<td id="section_license">
												
											</td>
										</tr>
									</table>

								</TD>
							</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Type of License or Certification: </td>
									<td width="50%"><input type="text" name="license_certification" value="<?=$form->getlicense_certification()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Number: </td>
									<td><input type="text" name="number" value="<?=$form->getnumber()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Issuing organization or State: </td>
									<td><input type="text" name="issuing_organization" value="<?=$form->getissuing_organization()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Expiration Date: </td>
									<td><input type="text" id="expiration_id" name="expiration_date" class="style" onkeypress="keypress_date('expiration_id', this.value);" maxlength="10" onblur="ValidateForm(id);"  value="<?=$form->getexpiration_date()?>"> &nbsp; MM/DD/YYYY</td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_license_add"><span class="arrow" onclick="writeinfo('license_certification|number|issuing_organization|expiration_date','section_license', 'License');"><B>+Add Additional License/Certification</B></A></td>
									<td></td>
								</tr>
							</table><BR>

<SCRIPT LANGUAGE="JavaScript">
<!--

	function eduinfo(field,id,title){
		explode = field.split("|");
		obj = document.form;
		getid = document.getElementById(id);

		//alert(getid.innerHTML);
		
			if (obj.educounter.value==""){
				obj.educounter.value = 1;
				setid = 1;
			}else if (obj.updatedid.value !=""){
				setid = obj.updatedid.value;
				obj.updatedid.value = "";
			} else{
				setid = eval(obj.educounter.value);
				//setid += 1;
				//obj.educounter.value = setid;
			}
			//alert(setid);
		var data = "";
		var strSummary = "<table id=\""+setid+"_edu_Summary\" width=\"100%\" cellpadding=\"0\" cellspacing =\"2\" border=\"0\"><tr><td height=20 width=100><B><font color=#FF0000>" + title + "</font></B></td>";

		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			if (explode[i]!="other_skills")
			if (evaluate.value==""){
				upperFieldName = explode[i].replace('_',' ');			
				alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
				evaluate.focus();				
				return false;
			}
			
			strSummary += "<td  width=100><font size=1 color=#206E98><b>" + evaluate.value + "</font></td>";
			data += explode[i]+"|"+evaluate.value+",";
		}
		if (obj.educounter.value!=""){
			newid = eval(obj.educounter.value);
			newid += 1;
			obj.educounter.value = newid;
		}
		getid = document.getElementById(id);
		//alert(setid);
		if (getid.innerHTML){
			//setid = eval(obj.educounter.value);
			//setid += 1;
			//obj.educounter.value = setid;
			 body = getid.innerHTML + strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"edueditvalue('"+data+"','edusetid_"+setid+"',this.innerHTML,id);\" id='edusetid_"+setid+"' class=button>Edit</span></font></td>"
;			}
		else{
			
			body = strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"edueditvalue('"+data+"','edusetid_"+setid+"',this.innerHTML,id);\" id='edusetid_"+setid+"' class=button>Edit</span></font></td>";
		}
		getid.innerHTML = body;
		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			evaluate.value="";
		}
		obj.education_body.value = body;
		return body;
	}
	function edueditvalue(data,setid,text,id){
		
		if (text=="Edit"){
			
			license_add = document.getElementById("section_education_add");
			license_add.style.display="none";


			explode = data.split(",");
			obj = document.form;
			for(i=0; i<explode.length-1; i++){
				d_array = explode[i].split("|");
				fieldname = d_array[0];
				fieldvalue = d_array[1];
				evaluation = eval("obj."+fieldname);
				evaluation.value = fieldvalue;
			}
			educounter = obj.educounter.value;
			for(c=1;c<educounter; c++){
				evalid = "edusetid_"+c;
				if (eval(evalid)==eval(setid)){
					getid = document.getElementById(setid);
					getid.innerHTML = "Save";
				}else{
					get = document.getElementById(evalid);
					get.innerHTML = "Edit";
				}
			}
		}else if (text=="Save"){

			license_add = document.getElementById("section_education_add");
			license_add.style.display="";

			educounter = obj.educounter.value;
			setid = setid.split("edusetid_");
			setidval = setid[1];
			obj.updatedid.value = setidval;
			evalidval = setidval+"_edu_Summary";
			var getupdateid = "";
			for(c=1;c<educounter; c++){
				evalusetidval = c+"_edu_Summary";
				get_Summary = document.getElementById(evalusetidval);
				if (evalusetidval==evalidval){
					resetid = c;
					getupdateid += get_Summary.innerHTML;
					//getupdateid += "</table>";
				}
			}
			getid = document.getElementById("section_education");
			body = getid.innerHTML;
			bodystr = body.replace(getupdateid, "");
			bodystr = bodystr.replace(evalidval, "");
			obj.educounter.value = educounter-1;
			
			
			getid.innerHTML = bodystr;
			eduinfo('education_type|name_school_address|course|diploma|years_completed|other_skills','section_education', 'Education');
		}
	}
//-->
</SCRIPT>
<input type="text" style="display:none;visibility:hide;" name="educounter" value="<?=$form->geteducounter();?>">
<input type="text" style="display:none;visibility:hide;" name="education_body">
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
													
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Type:  <font class="red">*</font></td>
									<td width="50%">
										<SELECT NAME="education_type" class="style">
											<OPTION value="">Select Type
											<OPTION <?if ($form->geteducation_type()=="High School"){?> selected <?}?> value="High School">High School
											<OPTION <?if ($form->geteducation_type()=="College"){?> selected <?}?>value="College">College
											<OPTION <?if ($form->geteducation_type()=="Trade School"){?> selected <?}?>value="Trade School">Trade School
											
											<OPTION <?if ($form->geteducation_type()=="GED"){?> selected <?}?>value="GED">GED
											<OPTION <?if ($form->geteducation_type()=="RN"){?> selected <?}?>value="RN">RN
											<OPTION <?if ($form->geteducation_type()=="LPN"){?> selected <?}?>value="LPN">LPN
											<OPTION <?if ($form->geteducation_type()=="Social Work"){?> selected <?}?>value="Social Work">Social Work
										</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Name of School and Address:  <font class="red">*</font></td>
									<td><input type="text" name="name_school_address" value="<?=$form->getname_school_address()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Course / Major:  <font class="red">*</font></td>
									<td><input type="text" name="course" value="<?=$form->getcourse()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Diploma /Degree:  <font class="red">*</font></td>
									<td>
									<SELECT NAME="diploma" class="style">
										<OPTION value="">Select Diploma /Degree
										<OPTION <?if ($form->getdiploma()=="Diploma"){?> selected <?}?> value="Diploma">Diploma
										<OPTION <?if ($form->getdiploma()=="Degree"){?> selected <?}?>value="Degree">Degree
									</SELECT>
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Years Completed:  <font class="red">*</font></td>
									<td><input type="text" name="years_completed" value="<?=$form->getyears_completed()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Other skills:</td>
									<td><input type="text" name="other_skills" value="<?=$form->getother_skills()?>" class="style"></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_education_add"><span class="arrow" onclick="eduinfo('education_type|name_school_address|course|diploma|years_completed|other_skills','section_education', 'Education');"><B>+Add Additional Education</B></A></td>
									<td></td>
								</tr>
							</table><BR>
<SCRIPT LANGUAGE="JavaScript">
<!--
	function workinfo(field,id,title){
		explode = field.split("|");
		obj = document.form;
		getid = document.getElementById(id);

		//alert(getid.innerHTML);
		
			if (obj.workcounter.value==""){
				obj.workcounter.value = 1;
				setid = 1;
			}else if (obj.updatedid.value !=""){
				setid = obj.updatedid.value;
				obj.updatedid.value = "";
			} else{
				setid = eval(obj.workcounter.value);
				//setid += 1;
				//obj.workcounter.value = setid;
			}
			//alert(setid);
		var data = "";
		var strSummary = "<table id=\""+setid+"_Summary_work\" width=\"100%\" cellpadding=\"0\" cellspacing =\"2\" border=\"0\"><tr><td height=20 width=100><B><font color=#FF0000>" + title + "</font></B></td>";

		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			if (evaluate.value==""){
				upperFieldName = explode[i].replace('_',' ');			
				alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
				evaluate.focus();
				return false;
			}
			if (explode[i]=="verify_employment_phone"){
				flag = 0
				if (evaluate.value.length<12){
					upperFieldName = explode[i].replace('_',' ');	
					alert("Invalid "+ upperFieldName.toUpperCase() +" !");
					evaluate.value="";
					evaluate.focus();
					flag = 1;
					//return false;
				}
				phoneval = evaluate.value;
				phonevalrep = phoneval.replace("-","");
				phonevalreplace = phonevalrep.replace("-","");
				if (!isNaN(phonevalreplace)==false){
					upperFieldName = explode[i].replace('_',' ');			
					alert("Invalid Number \n" + upperFieldName.toUpperCase() + " field");
					evaluate.value ="";
					evaluate.focus();
					flag = 1;
					//return false;
				}
				if (flag){
					return false;
				}
			}
			
			if (explode[i]=="work_experience_to_mm"){ 
				strSummary += "<td  width=100 nowrap><font size=1 color=#206E98><b> From:" + evaluate.options[evaluate.selectedIndex].text + "-";
			}else if (explode[i]=="work_experience_to_yy"){ 
				strSummary += evaluate.value + "</font></td>";
			}else if (explode[i]=="work_experience_from_mm"){ 
				strSummary += "<td  width=100 nowrap><font size=1 color=#206E98><b> To:" + evaluate.options[evaluate.selectedIndex].text + "-";
			}else if (explode[i]=="work_experience_from_yy"){ 
				strSummary += evaluate.value + "</font></td>";
			}else if (explode[i]=="employment_dates_mm"){ 
				strSummary += "<td  width=100 nowrap><font size=1 color=#206E98><b>" + evaluate.options[evaluate.selectedIndex].text + "-";
			}else if (explode[i]=="employment_dates_dd"){ 
				strSummary += evaluate.value + "-";
			}else if (explode[i]=="employment_dates_yy"){ 
				strSummary += evaluate.value + "</font></td>";
			}else if (explode[i]=="verify_employment_phone") {
				strSummary += "<td  width=100 nowrap><font size=1 color=#206E98><b>" + evaluate.value + "</font></td>";
			}else{
				strSummary += "<td  width=100><font size=1 color=#206E98><b>" + evaluate.value + "</font></td>";
			}
			data += explode[i]+"|"+evaluate.value+",";
			
			
		}
		if (obj.workcounter.value!=""){
			newid = eval(obj.workcounter.value);
			newid += 1;
			obj.workcounter.value = newid;
		}
		getid = document.getElementById(id);
		//alert(setid);
		if (getid.innerHTML){
			//setid = eval(obj.workcounter.value);
			//setid += 1;
			//obj.workcounter.value = setid;
			 body = getid.innerHTML + strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"workvalue('"+data+"','worksetid_"+setid+"',this.innerHTML,id);\" id='worksetid_"+setid+"' class=button>Edit</span></font></td>"
;			}
		else{
			
			body = strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"workvalue('"+data+"','worksetid_"+setid+"',this.innerHTML,id);\" id='worksetid_"+setid+"' class=button>Edit</span></font></td>";
		}
		getid.innerHTML = body;
		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			evaluate.value="";
		}
		obj.work_body.value = body;
		return body;
	}

	function checkphone(){
		val = document.form.verify_employment_phone.value;
		if (val==12){
			explode = val.split("-");
			for (t=0; t<explode.length; t++){
				if (!isNaN(explode[t])==false){
					alert("Invalid VERIFY EMPLOYMENT PHONE !");
					document.form.verify_employment_phone.value="";
					document.form.verify_employment_phone.focus();
					return false;
				}
			}
		}
	}
	function workvalue(data,setid,text,id){
		
		if (text=="Edit"){
			
			license_add = document.getElementById("section_work_add");
			license_add.style.display="none";


			explode = data.split(",");
			obj = document.form;
			for(i=0; i<explode.length-1; i++){
				d_array = explode[i].split("|");
				fieldname = d_array[0];
				fieldvalue = d_array[1];
				evaluation = eval("obj."+fieldname);
				evaluation.value = fieldvalue;
			}
			workcounter = obj.workcounter.value;
			for(c=1;c<workcounter; c++){
				evalid = "worksetid_"+c;
				if (eval(evalid)==eval(setid)){
					getid = document.getElementById(setid);
					getid.innerHTML = "Save";
				}else{
					get = document.getElementById(evalid);
					get.innerHTML = "Edit";
				}
			}
		}else if (text=="Save"){

			license_add = document.getElementById("section_work_add");
			license_add.style.display="";

			workcounter = obj.workcounter.value;
			setid = setid.split("worksetid_");
			setidval = setid[1];
			obj.updatedid.value = setidval;
			evalidval = setidval+"_Summary_work";
			var getupdateid = "";
			for(c=1;c<workcounter; c++){
				evalusetidval = c+"_Summary_work";
				get_Summary = document.getElementById(evalusetidval);
				if (evalusetidval==evalidval){
					resetid = c;
					getupdateid += get_Summary.innerHTML;
					//getupdateid += "</table>";
				}
			}
			getid = document.getElementById("section_work");
			body = getid.innerHTML;
			bodystr = body.replace(getupdateid, "");
			bodystr = bodystr.replace(evalidval, "");
			obj.workcounter.value = workcounter-1;
			
			
			getid.innerHTML = bodystr;
			workinfo('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving','section_work', 'Work');
		}
	}
//-->
</SCRIPT>
<input type="text" style="display:none;visibility:hide;"  name="workcounter" value="<?=$form->getworkcounter();?>">
<input type="text" style="display:none;visibility:hide;" name="work_body">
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
													
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="light_blue">
									<td nowrap width="50%">Name of Organization:  <font class="red">*</font></td>
									<td width="50%"><input type="text" name="present_organization" value="<?=$form->getpresent_organization()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Employment Dates:  <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											 
											  <td ><B>From:</B> MM/YYYY<BR><input type="text" id="work_experience_to_id" name="work_experience_to" class="mstyle" onkeypress="keypress_work('work_experience_to_id', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value="<?=$form->getwork_experience_to()?>"></td>
												
											<td><B>To:</B> MM/YYYY<BR><input type="text" id="work_experience_from_id" name="work_experience_from" class="mstyle" onkeypress="keypress_work('work_experience_from_id', this.value);" maxlength="7" onblur="ValidateForm_work(this.name)" value="<?=$form->getwork_experience_from()?>"></td>
												 </td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr  class="light_blue">
									<td>Can we contact your present employer for work verification <font class="red">*</font></td>
									<td>
									  <SELECT NAME="present_employer" class="style">
										<OPTION <?if ($form->getpresent_employer()=="Y"){?> selected <?}?> value="Y">Yes
										<OPTION <?if ($form->getpresent_employer()=="N"){?> selected <?}?>value="N">No
									</SELECT>
									</td>
								</tr>
								
								<tr class="row_white">
									<td nowrap>Name and Title of Immediate Supervisor:  <font class="red">*</font></td>
									<td><input type="text" name="present_supervisor" value="<?=$form->getpresent_supervisor()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Address:  <font class="red">*</font></td>
									<td><input type="text" name="present_address" value="<?=$form->getpresent_address()?>" class="mstyle"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone number to verify employment:  <font class="red">*</font></td>
									<td><input type="text" name="verify_employment_phone" value="<?=$form->getverify_employment_phone()?>" class="mstyle" id="verify_employment_phone_id" onkeypress="keypress('verify_employment_phone_id', this.value);" maxlength="12"></td>
								</tr>
								<!-- <tr class="light_blue">
									<td nowrap>Employment Dates: </td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											 
											  <td width="18%">
												  <SELECT NAME="employment_dates_mm" class="style">
													<OPTION value="">Month
													<?for ($i=1; $i<count($month); $i++){?>
													<OPTION <?if ($form->getemployment_dates_mm()==$i){?> selected <?}?>  value=<?=$i?>><?=$month[$i]?>
													<?}?>
												</SELECT>
												</td>
												 <td width="17%">
												  <SELECT NAME="employment_dates_dd" class="style">
													<OPTION value="">Day
													<?for ($i=1; $i<=31; $i++){?>
													<OPTION <?if ($form->getemployment_dates_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT>
												</td>
											  <td width="65%">
												  <SELECT NAME="employment_dates_yy" class="style">
													<OPTION value="">Year
													<?for ($i=1910; $i<=2099; $i++){?>
													<OPTION <?if ($form->getemployment_dates_yy()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT></td>
											</tr>
										 </table>
									</td>
								</tr> -->
								<tr class="row_white">
									<td nowrap>Salary: <font class="red">*</font></td>
									<td><input type="text" name="employment_salary" value="<?=$form->getemployment_salary()?>" class="mstyle">
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Reason for leaving:  <font class="red">*</font></td>
									<td><textarea name="reason_leaving" class="mstyle"><?=$form->getreason_leaving()?></textarea></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_work_add"><span class="arrow" onclick="workinfo('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving','section_work', 'Work');"><B>+Add Additional Work Experience</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PROFESSIONAL LIABILITY  (Submit copy of current face sheet)</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap>Current Malpractice Carrier </td>
									<td width="50%"><input type="text" name="liability_carrier" value="<?=$form->getliability_carrier()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Contact: </td>
									<td width="50%"><input type="text" name="liability_contact" value="<?=$form->getliability_contact()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Amount: </td>
									<td><input type="text" name="liability_amount" value="<?=$form->getliability_amount()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Expiration Date: </td>
									<td>
									<input type="text" id="liability_expiration_id" name="liability_expiration" class="style" onkeypress="keypress_date('liability_expiration_id', this.value);" maxlength="10" onblur="ValidateForm(id);" value="<?=$form->getliability_expiration()?>"> &nbsp; MM/DD/YYYY</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone Number: </td>
									<td><input type="text" name="liability_phone" value="<?=$form->getliability_phone()?>" id="liability_phone_id" onkeypress="keypress('liability_phone_id', this.value);" maxlength="12" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td colspan=2 class="normal">Have malpractice claims, settlements, or judgments been made against you in the past <input type="radio" name="liability_malpractice" value="Y" <?if ($form->getliability_malpractice()=="Y"){?> checked <?}elseif ($form->getliability_malpractice()=="")echo "checked";?>> Yes <BR>
									- explain on separate sheet  <input type="radio" name="liability_malpractice" value="N" <?if ($form->getliability_malpractice()=="N"){?> checked <?}?>> No  <BR>
									Are any suits pending?  <input type="radio" name="liability_pending" <?if ($form->getliability_pending()=="Y"){?> checked <?}elseif ($form->getliability_pending()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="liability_pending" value="N" <?if ($form->getliability_pending()=="N"){?> checked <?}?>> No
									</td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">DISCIPLINARY ACTIONS AND SANCTIONS	ALL QUESTIONS MUST BE ANSWERED, IF ANSWER IS YES, PLEASE PROVIDE EXPLANATION in COMMENT SECTION. </td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td colspan=2 class="normal">1.	Is there any reason why you may not be able to perform essential functions of the assignments with or without accommodation?  <input type="radio" name="disciplinary_accommodation"  <?if ($form->getdisciplinary_accommodation()=="Y"){?> checked <?}elseif ($form->getdisciplinary_accommodation()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_accommodation" value="N" <?if ($form->getdisciplinary_accommodation()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">2.	Do you presently have a chemical dependency/substance abuse problem?  <input type="radio" name="disciplinary_dependency" <?if ($form->getdisciplinary_dependency()=="Y"){?> checked <?}elseif ($form->getdisciplinary_dependency()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_dependency" value="N"  <?if ($form->getdisciplinary_dependency()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">3.	Has your authorization to practice in any jurisdiction ever been revoked, suspended, or subject to any conditions or limitations. <input type="radio" name="disciplinary_authorization" <?if ($form->getdisciplinary_authorization()=="Y"){?> checked <?}elseif ($form->getdisciplinary_authorization()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_authorization" value="N" <?if ($form->getdisciplinary_authorization()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">4.	Have you ever been arrested or convicted of a felony/ misdemeanors or are you presently under indictment for a felony/ misdemeanors. <BR><input type="radio" <?if ($form->getdisciplinary_arrested()=="Y"){?> checked <?}elseif ($form->getdisciplinary_arrested()=="")echo "checked";?> name="disciplinary_arrested" value="Y"> Yes    <input type="radio" name="disciplinary_arrested" value="N" <?if ($form->getdisciplinary_arrested()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">5.	Have you ever been reprimanded, censured, excluded, suspended, or disqualified by Medicare, Federal Health Benefit programs, or any managed care organization?  <input type="radio" name="disciplinary_reprimanded" <?if ($form->getdisciplinary_reprimanded()=="Y"){?> checked <?}elseif ($form->getdisciplinary_reprimanded()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_reprimanded" value="N" <?if ($form->getdisciplinary_reprimanded()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">6.	Have you ever been disciplined by the state licensing or authorizing agency or any professional conduct board, or have you have been reprimanded or fined by the state agency that disciplines nurses or allied health professionals. <input type="radio" name="disciplinary_disciplined" <?if ($form->getdisciplinary_disciplined()=="Y"){?> checked <?}elseif ($form->getdisciplinary_disciplined()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_disciplined" value="N" <?if ($form->getdisciplinary_disciplined()=="N"){?> checked <?}?>> No</td>
								</tr>
								<tr class="row_white">
									<td nowrap valign=top>Comment: </td>
									<td><textarea name="comment" class="style" rows="7" style="width:400;"><?=$form->getcomment()?></textarea></td>
								</tr>
							</table><BR>
<SCRIPT LANGUAGE="JavaScript">
<!--
	function refinfo(field,id,title){
		explode = field.split("|");
		obj = document.form;
		getid = document.getElementById(id);

		//alert(getid.innerHTML);
		
			if (obj.refcounter.value==""){
				obj.refcounter.value = 1;
				setid = 1;
			}else if (obj.updatedid.value !=""){
				setid = obj.updatedid.value;
				obj.updatedid.value = "";
			} else{
				setid = eval(obj.refcounter.value);
				//setid += 1;
				//obj.refcounter.value = setid;
			}
			//alert(setid);
		var data = "";
		var strSummary = "<table id=\""+setid+"_Summary_ref\" width=\"100%\" cellpadding=\"0\" cellspacing =\"2\" border=\"0\"><tr><td height=20 width=100><B><font color=#FF0000>" + title + "</font></B></td>";

		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			if (evaluate.value==""){
				upperFieldName = explode[i].replace('_',' ');			
				alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
				evaluate.focus();
				return false;
			}
			if (explode[i]=="references_phone"){
				flag = 0
				if (evaluate.value.length<12){
					upperFieldName = explode[i].replace('_',' ');	
					alert("Invalid "+ upperFieldName.toUpperCase() +" !");
					evaluate.value="";
					evaluate.focus();
					flag = 1;
					//return false;
				}
				phoneval = evaluate.value;
				phonevalrep = phoneval.replace("-","");
				phonevalreplace = phonevalrep.replace("-","");
				if (!isNaN(phonevalreplace)==false){
					upperFieldName = explode[i].replace('_',' ');			
					alert("Invalid Number \n" + upperFieldName.toUpperCase() + " field");
					evaluate.value ="";
					evaluate.focus();
					flag = 1;
					//return false;
				}
				if (flag){
					return false;
				}
			}
			
			strSummary += "<td  width=100><font size=1 color=#206E98><b>" + evaluate.value + "</font></td>";
			
			data += explode[i]+"|"+evaluate.value+",";
			
			
		}
		if (obj.refcounter.value!=""){
			newid = eval(obj.refcounter.value);
			newid += 1;
			obj.refcounter.value = newid;
		}
		getid = document.getElementById(id);
		//alert(setid);
		if (getid.innerHTML){
			//setid = eval(obj.refcounter.value);
			//setid += 1;
			//obj.refcounter.value = setid;
			 body = getid.innerHTML + strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"refvalue('"+data+"','refsetid_"+setid+"',this.innerHTML,id);\" id='refsetid_"+setid+"' class=button>Edit</span></font></td>"
;			}
		else{
			
			body = strSummary+"<td><font size=1 color=#206E98><b><span onclick=\"refvalue('"+data+"','refsetid_"+setid+"',this.innerHTML,id);\" id='refsetid_"+setid+"' class=button>Edit</span></font></td>";
		}
		getid.innerHTML = body;
		for(i=0; i<explode.length; i++){
			evaluate = eval("obj."+explode[i]);
			evaluate.value="";
		}
		obj.ref_body.value = body;
		return body;
	}

	function checkphone(){
		val = document.form.verify_employment_phone.value;
		if (val==12){
			explode = val.split("-");
			for (t=0; t<explode.length; t++){
				if (!isNaN(explode[t])==false){
					alert("Invalid VERIFY EMPLOYMENT PHONE !");
					document.form.verify_employment_phone.value="";
					document.form.verify_employment_phone.focus();
					return false;
				}
			}
		}
	}
	function refvalue(data,setid,text,id){
		
		if (text=="Edit"){
			
			license_add = document.getElementById("section_ref_add");
			license_add.style.display="none";


			explode = data.split(",");
			obj = document.form;
			for(i=0; i<explode.length-1; i++){
				d_array = explode[i].split("|");
				fieldname = d_array[0];
				fieldvalue = d_array[1];
				evaluation = eval("obj."+fieldname);
				evaluation.value = fieldvalue;
			}
			refcounter = obj.refcounter.value;
			for(c=1;c<refcounter; c++){
				evalid = "refsetid_"+c;
				if (eval(evalid)==eval(setid)){
					getid = document.getElementById(setid);
					getid.innerHTML = "Save";
				}else{
					get = document.getElementById(evalid);
					get.innerHTML = "Edit";
				}
			}
		}else if (text=="Save"){

			license_add = document.getElementById("section_ref_add");
			license_add.style.display="";

			refcounter = obj.refcounter.value;
			setid = setid.split("refsetid_");
			setidval = setid[1];
			obj.updatedid.value = setidval;
			evalidval = setidval+"_Summary_ref";
			var getupdateid = "";
			for(c=1;c<refcounter; c++){
				evalusetidval = c+"_Summary_ref";
				get_Summary = document.getElementById(evalusetidval);
				if (evalusetidval==evalidval){
					resetid = c;
					getupdateid += get_Summary.innerHTML;
					//getupdateid += "</table>";
				}
			}
			getid = document.getElementById("section_ref");
			body = getid.innerHTML;
			bodystr = body.replace(getupdateid, "");
			bodystr = bodystr.replace(evalidval, "");
			obj.refcounter.value = refcounter-1;
			
			
			getid.innerHTML = bodystr;
			refinfo('references_name|references_address|references_phone','section_ref', 'References');
		}
	}
//-->
</SCRIPT>
<input type="text" style="display:none;visibility:hide;" name="refcounter" value="<?=$form->getrefcounter();?>">
<input type="text" style="display:none;visibility:hide;" name="ref_body">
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
													
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="row_white">
									<td nowrap>Name <font class="red">*</font></td>
									<td width="50%"><input type="text" name="references_name" value="<?=$form->getreferences_name()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Address: </td>
									<td width="50%"><textarea name="references_address" class="style"><?=$form->getreferences_address()?></textarea></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Phone #: <font class="red">*</font></td>
									<td><input type="text" name="references_phone" value="<?=$form->getreferences_phone()?>" id="references_phone_id" onkeypress="keypress('references_phone_id', this.value);" maxlength="12" class="mstyle"></td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2 style="dispaly:show" id="section_ref_add"><span class="arrow" onclick="refinfo('references_name|references_address|references_phone','section_ref', 'References');"><B>+Add Additional References</B></A></td>
									<td></td>
								</tr>
							</table><BR>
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
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<TR>
								<TD colSpan="2">
										<table border=0 cellSpacing="1" cellPadding="1" width="100%" border="0">
											<tr bgcolor="#F8F8F8">
												<td id="section_ref">
													
												</td>
											</tr>
										</table>

									</TD>
								</TR>
								<tr class="row_white">
									<td nowrap>Initial <font class="red">*</font></td>
									<td width="50%"><input type="text" name="initial" value="<?=$form->getinitial()?>" class="mstyle"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Current Date: </td>
									<td width="50%"><input type="text" name="created_date" value="<?=date("m/d/Y")?>" readonly class="mstyle"></td>
								</tr>
								<?if ($modify == false){?>
								<tr class="row_white">
									<td nowrap></td>
									<td nowrap>
									<iframe width="250" height="50" src="CaptchaSecurityImages.php?width=100&height=40&characters=5" frameborder="0" SCROLLING=NO></iframe>
									<!-- <img src="CaptchaSecurityImages.php?width=100&height=40&characters=5" /> --></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Enter code as seen in image (case sensitive): <font class="red">*</font></td>
									<td><input id="security_code" name="security_code" type="text"  class="mstyle"/></td>
								</tr>
								<?}?>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align="center"><input type="submit" value="Register"></td>
								</tr>
							</table><BR>
							</form>
							<div id="test"></div>
							
			           </td>
		            </tr>
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

