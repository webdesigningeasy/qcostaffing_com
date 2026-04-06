<?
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
<SCRIPT LANGUAGE="JavaScript">
<!--

function keypress(id, val){
	getid = document.getElementById(id);
	if (val.length==3){ getid.value = val+ "-"; }
	if (val.length==7){ getid.value = val+ "-"; }
}

function checkform(){
	arr = "lname,fname,m_initial,maiden_name,social_security_number,home_phone,cell_phone,work_number,us_citizen,driver_license,birth_date_dd,birth_date_mm,birth_date_yy,emergency,relationship_applicant,phone,emergency_address,userid,password1,email,street,app_house,city,state,zipcode,p_street,p_city,p_state,p_zipcode,license_certification,number,issuing_organization,expiration_dd,expiration_mm,expiration_yy,education_type,name_school_address,course,years_completed,present_organization,present_supervisor,present_address,verify_employment_phone,employment_dates_dd,employment_dates_mm,employment_dates_yy,employment_salary,reason_leaving,liability_carrier,liability_contact,liability_amount,liability_expiration_dd,liability_expiration_mm,liability_expiration_yy,liability_phone,references_name,references_company,references_title,references_phone";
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
		if (fieldName[i]=="home_phone" || fieldName[i]=="social_security_number" || fieldName[i]=="cell_phone" || fieldName[i]=="work_number" || fieldName[i]=="phone" ||  fieldName[i]=="references_phone" || fieldName[i]=="liability_phone"){
			if (field.value.length<12){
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
		/*if (fieldName[i]=="number"){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.focus();
				return false;
			}
		}
		*/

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
//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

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
						<?if (isset($_REQUEST["action"])&& $_REQUEST["action"]=="modify"){?>
						<form action="main.php?do=register&action=modify" method="post" name="form" onsubmit="return checkform();">
						<INPUT TYPE="hidden" name="check" value="modify">
						<input type="hidden" name="id" value="<?=$form->getid()?>">
						<?}else{?>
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
									?>
									<FONT COLOR="red"><B><?=$_REQUEST["message"];?></B></FONT><BR><BR>
							<?	}
							?>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PERSONAL DATA:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Last Name: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="lname" value="<?=$form->getlname()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>First Name: <font class="red">*</font></td>
									<td><input type="text" name="fname" value="<?=$form->getfname()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Middle Initial: <font class="red">*</font></td>
									<td><input type="text" name="m_initial" style="width: 25;" maxlength="1" value="<?=$form->getm_initial()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Maiden Name: <font class="red">*</font></td>
									<td><input type="text" name="maiden_name" value="<?=$form->getmaiden_name()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Social Security Number: <font class="red">*</font></td>
									<td><input type="text" name="social_security_number" value="<?=$form->getsocial_security_number()?>" id="security_number" onkeypress="keypress('security_number', this.value);" maxlength="12" class="style"></td>
									
								</tr>
								
								<tr class="row_white">
									<td nowrap>Home Phone: <font class="red">*</font></td>
									<td><input type="text" name="home_phone" value="<?=$form->gethome_phone()?>" id="PhoneNumber" onkeypress="keypress('PhoneNumber', this.value);" maxlength="12" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Cell Phone: <font class="red">*</font></td>
									<td><input type="text" name="cell_phone" value="<?=$form->getcell_phone()?>" class="style"  id="cell_phone_id" onkeypress="keypress('cell_phone_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Work Number: <font class="red">*</font></td>
									<td><input type="text" name="work_number" value="<?=$form->getwork_number()?>" class="style" id="work_number_id" onkeypress="keypress('work_number_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="light_blue">
									<td colspan=2>Are you a citizen of the United States: <INPUT TYPE="radio" NAME="us_citizen" <?if ($form->getus_citizen()=="Y"){?> checked <?}elseif ($form->getus_citizen()=="")echo "checked";?> value="Y">Yes  <INPUT TYPE="radio" <?if ($form->getus_citizen()=="N"){?> checked <?}?> NAME="us_citizen"  value="N">No </td>
								</tr>
								<tr class="row_white">
									<td nowrap>Driver's License  #: <font class="red">*</font></td>
									<td><input type="text" name="driver_license" value="<?=$form->getdriver_license()?>" class="style"></td>
									
								</tr>
								<tr class="light_blue">
									<td nowrap>Date of Birth: <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											  <td width="17%">
												  <SELECT NAME="birth_date_dd" class="style">
													<OPTION value="">Day
													<?for ($i=1; $i<=31; $i++){?>
													<OPTION <?if ($form->getbirth_date_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT>
												</td>
											  <td width="18%">
												  <SELECT NAME="birth_date_mm" class="style">
													<OPTION value="">Month
													<?for ($i=1; $i<count($month); $i++){?>
													<OPTION <?if ($form->getbirth_date_mm()==$i){?> selected <?}?> value=<?=$i?>><?=$month[$i]?>
													<?}?>
												</SELECT>
												</td>
											  <td width="65%">
												  <SELECT NAME="birth_date_yy" class="style">
													<OPTION value="">Year
													<?for ($i=1910; $i<=2005; $i++){?>
													<OPTION <?if ($form->getbirth_date_yy()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT></td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>In case of Emergency notify: <font class="red">*</font></td>
									<td><input type="text" name="emergency" value="<?=$form->getemergency()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Relationship to Applicant: <font class="red">*</font></td>
									<td><input type="text" name="relationship_applicant" value="<?=$form->getrelationship_applicant()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone: <font class="red">*</font></td>
									<td><input type="text" name="phone" value="<?=$form->getphone()?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
								</tr>

								<tr class="light_blue">
									<td nowrap>Address of Emergency Contact: <font class="red">*</font></td>
									<td><textarea name="emergency_address" class="style" rows="3"><?=$form->getemergency_address()?></textarea></td>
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
									<td width="50%"><input type="text" name="userid" value="<?=$form->getuserid()?>" class="style">
								</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Password: <font class="red">*</font></td>
									<td><input type="password" name="password1" value="<?=$form->getpassword1()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Confirm Password: <font class="red">*</font></td>
									<td><INPUT type="password" name="confirm_password" type="password" class="style" value="<?=$form->getconfirm_password()?>"></td>
								</tr>
								<?}else{?>
								<input type="hidden" name="userid" value="<?=$form->getuserid()?>" class="style">
								<input type="hidden"name="password1" value="<?=$form->getpassword1()?>" class="style">
							<?}?>
								<tr class="row_white">
									<td nowrap>Email: <font class="red">*</font></td>
									<td><input type="text" name="email" value="<?=$form->getemail()?>" class="style"></td>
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
									<td width="50%"><input type="text" name="street" value="<?=$form->getstreet()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>App / House: <font class="red">*</font></td>
									<td><input type="text" name="app_house" value="<?=$form->getapp_house()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>City: <font class="red">*</font></td>
									<td><input type="text" name="city" value="<?=$form->getcity()?>" class="style"></td>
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
									<td><input type="text" name="zipcode" value="<?=$form->getzipcode()?>" class="style"></td>
									
								</tr>

								<tr class="row_white">
									<td nowrap colspan=2>PREVIOUS ADDRESS (LAST TWO YEARS)</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Street: <font class="red">*</font></td>
									<td><input type="text" name="p_street" value="<?=$form->getp_street()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>City: <font class="red">*</font></td>
									<td><input type="text" name="p_city" value="<?=$form->getp_city()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>State: <font class="red">*</font></td>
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
									<td nowrap>Zip Code: <font class="red">*</font></td>
									<td><input type="text" name="p_zipcode" value="<?=$form->getp_zipcode()?>" class="style"></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">AVAILABILITY:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td>
									<input type="radio" name="available_duty" <?if ($form->getavailable_duty()=="Hospital General Duty"){?> checked <?}elseif ($form->getavailable_duty()=="")echo "checked";?> value="Hospital General Duty"> Hospital General Duty 
									
									<input type="radio" name="available_duty" value="Nursing Home" <?if ($form->getavailable_duty()=="Nursing Home"){?> checked <?}?>> Nursing Home 
									
									<input type="radio" name="available_duty" value="Psychiatric" <?if ($form->getavailable_duty()=="Psychiatric"){?> checked <?}?>> Psychiatric 
									
									<input type="radio" name="available_duty" value="Prison" <?if ($form->getavailable_duty()=="Prison"){?> checked <?}?>> Prison 
									
									<input type="radio" name="available_duty" value="Med - Surg" <?if ($form->getavailable_duty()=="Med - Surg"){?> checked <?}?>> Med /Surg</td>
								</tr>

								<tr class="row_white">
									<td>
									<input type="radio" name="available_dutytime" <?if ($form->getavailable_dutytime()=="7 AM - 3 PM"){?> checked <?}elseif ($form->getavailable_dutytime()=="")echo "checked";?>  value="7 AM - 3 PM"> 7 AM - 3 PM 
									
									<input type="radio" name="available_dutytime" <?if ($form->getavailable_dutytime()=="3 PM - 11 PM"){?> checked <?}?> value="3 PM - 11 PM" > 3 PM - 11 PM 
									
									<input type="radio" name="available_dutytime" <?if ($form->getavailable_dutytime()=="11 PM - 7 PM"){?> checked <?}?> value="11 PM - 7 PM"> 11 PM - 7 PM 
									
									<input type="radio" name="available_dutytime" <?if ($form->getavailable_dutytime()=="12 Hr. Shifts"){?> checked <?}?> value="12 Hr. Shifts"> 12 Hr. Shifts </td>
								</tr>
								<tr class="light_blue">
									<td>
									
									<input type="checkbox" name="available_day_monday" <?if ($form->getavailable_day_monday()=="Monday"){?> checked <?}elseif ($form->getavailable_day_monday()=="")echo "checked";?> value="Monday"> Monday 
									
									<input type="checkbox" name="available_day_tuesday"<?if ($form->getavailable_day_tuesday()=="Tuesday"){?> checked <?}?> value="Tuesday"> Tuesday 
									
									<input type="checkbox" name="available_day_wednesday"<?if ($form->getavailable_day_wednesday()=="Wednesday"){?> checked <?}?> value="Wednesday"> Wednesday 
									
									<input type="checkbox" name="available_day_thursday"<?if ($form->getavailable_day_thursday()=="Thursday"){?> checked <?}?> value="Thursday"> Thursday 
									
									<input type="checkbox" name="available_day_friday"<?if ($form->getavailable_day_friday()=="Friday"){?> checked <?}?> value="Friday"> Friday 
									
									<input type="checkbox" name="available_day_saturday"<?if ($form->getavailable_day_saturday()=="Saturday"){?> checked <?}?> value="Saturday"> Saturday 
									
									<input type="checkbox" name="available_day_sunday"<?if ($form->getavailable_day_sunday()=="Sunday"){?> checked <?}?> value="Sunday"> Sunday 
									</td>
								</tr>
							</table><BR>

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
									<td nowrap width="50%">Type of License or Certification: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="license_certification" value="<?=$form->getlicense_certification()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Number: <font class="red">*</font></td>
									<td><input type="text" name="number" value="<?=$form->getnumber()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Issuing organization or State: <font class="red">*</font></td>
									<td><input type="text" name="issuing_organization" value="<?=$form->getissuing_organization()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Expiration Date: <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											  <td width="17%">
												  <SELECT NAME="expiration_dd" class="style">
													<OPTION value="">Day
													<?for ($i=1; $i<=31; $i++){?>
													<OPTION <?if ($form->getexpiration_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT>
												</td>
											  <td width="18%">
												<SELECT NAME="expiration_mm" class="style">
													<OPTION value="">Month
													<?for ($i=1; $i<count($month); $i++){?>
													<OPTION <?if ($form->getexpiration_mm()==$i){?> selected <?}?> value=<?=$i?>><?=$month[$i]?>
													<?}?>
												</SELECT>
												</td>
											  <td width="65%">
												  <SELECT NAME="expiration_yy" class="style">
													<OPTION value="">Year
													<?for ($i=2005; $i<=2099; $i++){?>
													<OPTION <?if ($form->getexpiration_yy()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT></td>
											</tr>
										 </table>
									</td>
								</tr>
								<tr>
									<td nowrap align=right colspan=2><a href="#a" onclick="window.open('image.php?do=register&action=addlicense','','height=155,width=300,top=200,left=220');"><B>+Add Additional License/Certification</B></A></td>
									<td></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">EDUCATION:</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="light_blue">
									<td nowrap width="50%">Type: <font class="red">*</font></td>
									<td width="50%">
										<SELECT NAME="education_type" class="style">
											<OPTION value="">Select Type
											<OPTION <?if ($form->geteducation_type()=="High School"){?> selected <?}?> value="High School">High School
											<OPTION <?if ($form->geteducation_type()=="College"){?> selected <?}?>value="College">College
											<OPTION <?if ($form->geteducation_type()=="Trade School"){?> selected <?}?>value="Trade School">Trade School
										</SELECT>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Name of School and Address: <font class="red">*</font></td>
									<td><input type="text" name="name_school_address" value="<?=$form->getname_school_address()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Course / Major: <font class="red">*</font></td>
									<td><input type="text" name="course" value="<?=$form->getcourse()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Diploma /Degree: <font class="red">*</font></td>
									<td><input type="radio" name="diploma" <?if ($form->getdiploma()=="Y"){?> checked <?}elseif ($form->getdiploma()=="")echo "checked";?> value="Y"> Yes <input type="radio" name="diploma" value="N" <?if ($form->getdiploma()=="N"){?> checked <?}?>> No</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Years Completed: <font class="red">*</font></td>
									<td><input type="text" name="years_completed" value="<?=$form->getyears_completed()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Other skills:</td>
									<td><input type="text" name="other_skills" value="<?=$form->getother_skills()?>" class="style"></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">WORK EXPERIENCE (Explain any gaps in work history):</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap colspan=2>Can we contact your present employer for work verification  <input type="radio" name="present_employer" <?if ($form->getpresent_employer()=="Y"){?> checked <?}elseif ($form->getpresent_employer()=="")echo "checked";?> value="Y"> Yes <input type="radio" name="present_employer" <?if ($form->getpresent_employer()=="N"){?> checked <?}?> value="N" > No </td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Name of Organization: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="present_organization" value="<?=$form->getpresent_organization()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Name and Title of Immediate Supervisor: <font class="red">*</font></td>
									<td><input type="text" name="present_supervisor" value="<?=$form->getpresent_supervisor()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Address: <font class="red">*</font></td>
									<td><input type="text" name="present_address" value="<?=$form->getpresent_address()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone number to verify employment: <font class="red">*</font></td>
									<td><input type="text" name="verify_employment_phone" value="<?=$form->getverify_employment_phone()?>" class="style" id="verify_employment_phone_id" onkeypress="keypress('verify_employment_phone_id', this.value);" maxlength="12"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Employment Dates: <font class="red">*</font></td>
									<td>
										<table width="100%" border="0" cellspacing="0" cellpadding="2">
											<tr> 
											  <td width="17%">
												  <SELECT NAME="employment_dates_dd" class="style">
													<OPTION value="">Day
													<?for ($i=1; $i<=31; $i++){?>
													<OPTION <?if ($form->getemployment_dates_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
													<?}?>
												</SELECT>
												</td>
											  <td width="18%">
												  <SELECT NAME="employment_dates_mm" class="style">
													<OPTION value="">Month
													<?for ($i=1; $i<count($month); $i++){?>
													<OPTION <?if ($form->getemployment_dates_mm()==$i){?> selected <?}?>  value=<?=$i?>><?=$month[$i]?>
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
								</tr>
								<tr class="row_white">
									<td nowrap>Salary:</td>
									<td>
										<SELECT NAME="employment_salary" class="style">
											<OPTION value="">Select Salary
											<OPTION <?if ($form->getemployment_salary()=="Hourly"){?> selected <?}?> value="Hourly">Hourly
											<OPTION <?if ($form->getemployment_salary()=="Yearly"){?> selected <?}?> value="Yearly">Yearly
										</SELECT>
									</td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Reason for leaving: <font class="red">*</font></td>
									<td><input type="text" name="reason_leaving" value="<?=$form->getreason_leaving()?>" class="style"></td>
								</tr>
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">PROFESSIONAL LIABILITY  (Submit copy of current face sheet)</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap>Current Malpractice Carrier <font class="red">*</font></td>
									<td width="50%"><input type="text" name="liability_carrier" value="<?=$form->getliability_carrier()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Contact: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="liability_contact" value="<?=$form->getliability_contact()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Amount: <font class="red">*</font></td>
									<td><input type="text" name="liability_amount" value="<?=$form->getliability_amount()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Expiration Date: <font class="red">*</font></td>
									<td>
									<table width="100%" border="0" cellspacing="0" cellpadding="2">
										<tr> 
										  <td width="17%">
											  <SELECT NAME="liability_expiration_dd" class="style">
												<OPTION value="">Day
												<?for ($i=1; $i<=31; $i++){?>
												<OPTION <?if ($form->getliability_expiration_dd()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
												<?}?>
											</SELECT>
											</td>
										  <td width="18%">
											  <SELECT NAME="liability_expiration_mm" class="style">
												<OPTION value="">Month
												<?for ($i=1; $i<count($month); $i++){?>
												<OPTION <?if ($form->getliability_expiration_mm()==$i){?> selected <?}?> value=<?=$i?>><?=$month[$i]?>
												<?}?>
											</SELECT>
											</td>
										  <td width="65%">
											  <SELECT NAME="liability_expiration_yy" class="style">
												<OPTION value="">Year
												<?for ($i=2005; $i<=2099; $i++){?>
												<OPTION <?if ($form->getliability_expiration_yy()==$i){?> selected <?}?> value=<?=$i?>><?=$i?>
												<?}?>
											</SELECT></td>
										</tr>
									 </table>
									</td>
								</tr>
								<tr class="row_white">
									<td nowrap>Phone Number: <font class="red">*</font></td>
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
									<td class="subtitle">DISCIPLINARY ACTIONS AND SANCTIONS	ALL QUESTIONS MUST BE ANWERED, IF ANSWER IS YES, PLEASE PROVIDE EXPLANATION ON SEPARATE PAGE.</td> 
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
									<td colspan=2 class="normal">4.	Have you ever been arrested or convicted of a felony or are you presently under indictment for a felony.<input type="radio" <?if ($form->getdisciplinary_arrested()=="Y"){?> checked <?}elseif ($form->getdisciplinary_arrested()=="")echo "checked";?> name="disciplinary_arrested" value="Y"> Yes    <input type="radio" name="disciplinary_arrested" value="N" <?if ($form->getdisciplinary_arrested()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="row_white">
									<td colspan=2 class="normal">5.	Have you ever been reprimanded, censured, excluded, suspended, or disqualified by Medicare, Federal Health Benefit programs, or any managed care organization?  <input type="radio" name="disciplinary_reprimanded" <?if ($form->getdisciplinary_reprimanded()=="Y"){?> checked <?}elseif ($form->getdisciplinary_reprimanded()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_reprimanded" value="N" <?if ($form->getdisciplinary_reprimanded()=="N"){?> checked <?}?>> No</td>
								</tr>

								<tr class="light_blue">
									<td colspan=2 class="normal">6.	Have you ever been disciplined by the state licensing or authorizing agency or any professional conduct board, or have you have been reprimanded or fined by the state agency that disciplines nurses or allied health professionals. <input type="radio" name="disciplinary_disciplined" <?if ($form->getdisciplinary_disciplined()=="Y"){?> checked <?}elseif ($form->getdisciplinary_disciplined()=="")echo "checked";?> value="Y"> Yes    <input type="radio" name="disciplinary_disciplined" value="N" <?if ($form->getdisciplinary_disciplined()=="N"){?> checked <?}?>> No</td>
								</tr>
								
							</table><BR>
							<table cellspacing="0" cellpadding="0" border="0" class="border" width="97%">
								<tr>
									<td class="subtitle">REFERENCES</td> 
								</tr>
							</table>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap>Name <font class="red">*</font></td>
									<td width="50%"><input type="text" name="references_name" value="<?=$form->getreferences_name()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap width="50%">Company: <font class="red">*</font></td>
									<td width="50%"><input type="text" name="references_company" value="<?=$form->getreferences_company()?>" class="style"></td>
								</tr>
								<tr class="row_white">
									<td nowrap>Title: <font class="red">*</font></td>
									<td><input type="text" name="references_title" value="<?=$form->getreferences_title()?>" class="style"></td>
								</tr>
								<tr class="light_blue">
									<td nowrap>Phone #: <font class="red">*</font></td>
									<td><input type="text" name="references_phone" value="<?=$form->getreferences_phone()?>" id="references_phone_id" onkeypress="keypress('references_phone_id', this.value);" maxlength="12" class="style"></td>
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
							</TABLE>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr class="row_white">
									<td nowrap align=center><input type="submit" name="submit" value="Register"></td>
								</tr>
							</table><BR>
							</form>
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

