/*function $(id){
	return document.getElementById(id);
}*/
function getObj(id){
	return document.getElementById(id);
}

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
	
	arr = "lname,fname,social_security_number,home_phone,birth_date,hear_about,userid,password1,email,street,city,state,zipcode";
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
	setOther(getObj('disciplines_other'), 'disciplines_other_chk');
	setOther(getObj('experience_other'), 'experience_other_chk');
	setOther(getObj('assignment_other'), 'assignment_other_chk');
	return userAccounts();
	

}

function userAccounts()
    {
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
		  //alert(document.getElementById("security_code"));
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

function personal_data()
{

	arr = "lname,fname,social_security_number,home_phone,birth_date,hear_about";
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
		
		if (fieldName[i]=="number" || fieldName[i]=="zipcode"){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.focus();
				return false;
			}
		}
	}
	
}

function userid_addr(){
	arr = "userid,password1,email,street,city,state,zipcode";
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

		if (fieldName[i]=="number" || fieldName[i]=="zipcode"){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.focus();
				return false;
			}
		}
	}
	
	if (document.form.confirm_password){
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
	}else{
		alert("Invalid email address !");
		document.form.email.focus();
		return false;
	}
	
}


function checkUserId(userid, resId)
{
	if (document.getElementById(resId))
	{
		if (document.getElementById(resId+"_old") && document.getElementById(resId+"_old").value && document.getElementById(resId+"_old").value == userid)
		{
			document.getElementById(resId).innerHTML = "";
			return;
		}
		url = "main.php?do=application&action=checkLoginId&userid=" + userid;
		
		document.getElementById(resId).innerHTML = '<img src="images/ajax-loader.gif">';
		var ajax = new xmlHttpObj.AJAX();
		ajax.callPage(url, function funResponse(responseText){
			document.getElementById(resId).innerHTML = responseText;
		}, "GET");
	}
}

function addNewRows(fields, resDiv, Title, RowData){
	
	var existRowsObj = (RowData) ? getObj(RowData) : getObj("existRows");
	var newRowStr = "";	
	var fieldsArr = fields.split('|');
	
	for (i=0; i<fieldsArr.length; i++)
	{
		if (getObj(fieldsArr[i]))
		{
			newRowStr += getObj(fieldsArr[i]).value + "|";
			getObj(fieldsArr[i]).value = "";
		}
	}
	if (newRowStr)
	{
		newRowStr = newRowStr + "***";
		existRowsObj.value += newRowStr;

		LoadTable(fields, resDiv, RowData);
	}	
}

function makeRow(fields, responseDiv, RowData){
	var RowDataId = (RowData) ? RowData : "existRows";
	var existRowsObj = getObj(RowDataId);
	var splitRows = existRowsObj.value.split('***');
	
	var str = '';
	for (i=0; i<splitRows.length; i++)
	{
		if (splitRows[i])
		{
			var splitCols = splitRows[i].split('|');			
			str += '<TR bgcolor="#DFDFDF">';
			for (j=0; j<splitCols.length; j++)
			{
				str += '<TD>';
				if (splitCols[j])
				{
					str += splitCols[j];	
				}
				str += '</TD>';
			}
			str += '<td><font size=1 color=#206E98><b><span onclick="editRowItem(\'' + i + '\', this, \''+fields+'\', \''+responseDiv+'\', \''+RowDataId+'\');" id=\'rowBtnId_' + i + '\' class="button">Edit</span></font></td>';
			str += '</TR>';
		}		
	}	
	return str;
}
function editRowItem(rowid, thisObj, fields, responseDiv, RowData){
	var text = thisObj.innerHTML;
	if (text == "Edit")
	{
		thisObj.innerHTML = "Save";
		var rowData = getRowData(rowid, RowData);
		
		var rowDataArr = rowData.split('|');
		var fieldsArr = fields.split('|');
		
		for (i=0; i<fieldsArr.length; i++)
		{
			if (getObj(fieldsArr[i]))
			{
				getObj(fieldsArr[i]).value = rowDataArr[i];
			}
		}
	}else if (text == "Save")
	{
		var newRowStr = "";	
		var fieldsArr = fields.split('|');
		for (i=0; i<fieldsArr.length; i++)
		{
			if (getObj(fieldsArr[i]))
			{
				newRowStr += getObj(fieldsArr[i]).value + "|";
				getObj(fieldsArr[i]).value = "";
			}
		}
		if (newRowStr)
		{
			var rowData = getRowData(rowid, RowData);
			var existRowsObj = (RowData) ? getObj(RowData) : getObj("existRows");
			existRowsObj.value = existRowsObj.value.replace(rowData, newRowStr);
			LoadTable(fields, responseDiv, RowData);
		}
	}
}

function getRowData(index, RowData){
	var existRowsObj = (RowData) ? getObj(RowData) : getObj("existRows");
	var splitRows = existRowsObj.value.split('***');
	var td = (splitRows[index]) ? splitRows[index] : "";
	return td;
}

function LoadTable(fields, responseDiv, RowData){
	var responseDivId = (responseDiv) ? responseDiv : "responseDiv";
	var allRows = makeRow(fields, responseDivId, RowData);			
	var str = '<table cellSpacing="1" cellPadding="0" width="100%" border="0" style="padding-left:3px;">';
	str += allRows;
	str += '</table>';
	getObj(responseDivId).innerHTML = str;
}


function lic_cert()
{
	if (getObj("license_certification").value != "")
	{
		return check_lic_cert();
	}
}

function check_lic_cert(responseDiv, existRows){
	var responseDivId = (responseDiv) ? responseDiv : "responseDiv";
	var existRowsId = (existRows) ? existRows : "existRows";
	if (getObj("license_certification").value == "")
	{
		alert("Enter License Certification");
		getObj("license_certification").focus();
		return false;
	}
	if (getObj("number").value == "")
	{
		alert("Enter number");
		getObj("number").focus();
		return false;
	}
	if (!isNaN(getObj("number").value)==false)
	{
		alert("Enter number");
		getObj("number").focus();
		return false;
	}
	if (getObj("issuing_organization").value == "")
	{
		alert("Enter Issuing Organization");
		getObj("issuing_organization").focus();
		return false;
	}
	if (getObj("expiration_id").value == "")
	{
		alert("Enter Expiration Date");
		getObj("expiration_id").focus();
		return false;
	}
	if (isDate(getObj("expiration_id").value)==false){
		getObj("expiration_id").focus();
		return false;
	}
	addNewRows('license_certification|number|issuing_organization|expiration_date', responseDivId, 'License', existRowsId);
}

function check_education(obj, RowData, responseDiv){
	var existRowsObj = (RowData) ? RowData : "existRows";
	var responseDivId = (responseDiv) ? responseDiv : "responseDiv";
	
	var addNew = (obj) ? true : false;
	if (addNew || (getObj(existRowsObj).value == "" && addNew == false))
	{
		if (getObj("education_type").value == "")
		{
			alert("Select Education Type");
			getObj("education_type").focus();
			return false;
		}
		
		if (getObj("name_school_address").value == "")
		{
			alert("Enter Name of School and Address");
			getObj("name_school_address").focus();
			return false;
		}
		if (getObj("course").value == "")
		{
			alert("Enter Course / Major");
			getObj("course").focus();
			return false;
		}
		if (getObj("diploma").value == "")
		{
			alert("Select Diploma /Degree");
			getObj("diploma").focus();
			return false;
		}
		if (getObj("years_completed").value == "")
		{
			alert("Enter Course / Major");
			getObj("years_completed").focus();
			return false;
		}
		if (!isNaN(getObj("years_completed").value)==false)
		{
			alert("Enter number");
			getObj("years_completed").focus();
			return false;
		}
		addNewRows('education_type|name_school_address|course|diploma|years_completed|other_skills', responseDivId, 'Education', existRowsObj);
		//eduinfo('education_type|name_school_address|course|diploma|years_completed|other_skills','section_education', 'Education');
	}
}


function checkform_work(obj, RowData, responseDiv){
	var existRowsObj = (RowData) ? RowData : "existRows";
	var responseDivId = (responseDiv) ? responseDiv : "responseDiv";

	var addNew = (obj) ? true : false;
	if (addNew || (getObj(existRowsObj).value == "" && addNew == false))
	{
		if (getObj("present_organization").value == "")
		{
			alert("Select Name of Organization");
			getObj("present_organization").focus();
			return false;
		}
		
		if (getObj("work_experience_to").value == "")
		{
			alert("Enter Employment Dates");
			getObj("work_experience_to").focus();
			return false;
		}
		if (getObj("work_experience_from").value == "")
		{
			alert("Enter Employment Dates");
			getObj("work_experience_from").focus();
			return false;
		}
		if (getObj("present_supervisor").value == "")
		{
			alert("Select Name and Title of Immediate Supervisor");
			getObj("present_supervisor").focus();
			return false;
		}
		if (getObj("present_address").value == "") { alert("Enter Address"); getObj("present_address").focus(); return false; }
		if (getObj("verify_employment_phone").value == "") { alert("Enter Phone number to verify employment"); getObj("verify_employment_phone").focus(); return false; }
		if (getObj("employment_salary").value == "") { alert("Enter Salary"); getObj("employment_salary").focus(); return false; }
		if (getObj("reason_leaving").value == "") { alert("Enter Reason for leaving"); getObj("reason_leaving").focus(); return false; }
		
		addNewRows('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving', responseDivId, 'Work', existRowsObj);
	//	workinfo('present_organization|work_experience_to|work_experience_from|present_employer|present_supervisor|present_address|verify_employment_phone|employment_salary|reason_leaving','section_work', 'Work');
	}
}

function references_resume(obj, RowData, responseDiv){
	var existRowsObj = (RowData) ? RowData : "existRows";
	var responseDivId = (responseDiv) ? responseDiv : "responseDiv";

	var addNew = (obj) ? true : false;
	if (addNew || (getObj(existRowsObj).value == "" && addNew == false))
	{
		if (getObj("references_name").value == "")
		{
			alert("Enter References Name");
			getObj("references_name").focus();
			return false;
		}
		if (getObj("references_phone").value == "")
		{
			alert("Enter References Phone");
			getObj("references_phone").focus();
			return false;
		}		
		addNewRows('references_name|references_address|references_phone', responseDivId, 'References', existRowsObj);
	}
	
	//	refinfo('references_name|references_address|references_phone','section_ref', 'References');
/*
	if (addNew == false && (getObj("myresume").value=="" && getObj("old_myresume").value==""))
	{
		alert("Upload your resume");
		getObj("myresume").focus();
		return false;
	}
*/
}


function release_initial(){
	if (getObj("initial").value == "")
	{
		alert("Enter Initial");
		getObj("initial").focus();
		return false;
	}
	if (getObj("security_code") && getObj("security_code").value == "")
	{
		alert("Enter Security Code");
		getObj("security_code").focus();
		return false;
	}
}

function displayInput(obj, id){
	if (obj.checked == true)
	{
		getObj(id).style.display = "";
	}else{
		getObj(id).style.display = "none";
	}
}

function setOther(obj, id){
	if (getObj(id) && getObj(id).checked == true)
	{
		getObj(id).value = "Other - " + obj.value;
		/*if (obj.value == "")
		{
			alert("Enter other disciplines");
			obj.focus();
			return false;
		}
		if (obj.value != "")
		{
			getObj(id).value = "Other - " + obj.value;
		}*/
	}
}

function dis_shift(){
	setOther(getObj('disciplines_other'), 'disciplines_other_chk');
	setOther(getObj('experience_other'), 'experience_other_chk');
	setOther(getObj('assignment_other'), 'assignment_other_chk');
}
 
function goSteps(url){
	if (getObj("re_location"))
	{
		getObj("re_location").value = url;
	}
	
	if (document.form.next)
	{
		document.form.next.click();
	}else if (document.form.complete)
	{
		alert("Please click on the Complete Button at the bottom of the page to save your changes.");
		window.location = url;
		//document.form.next.click();
	}else{		
		getObj("re_location").value = "FAILED";
		document.form.submit();
	}
	
}

function relocate()
{
	if (document.form.next)
	{
		getObj("re_location").value = "main.php?do=update_application&action=references_resume&step=references_resume";
		document.form.next.click();
	}	
}

function deleteresume()
{
	if (document.form.next)
	{		
		if (window.confirm("Warning: Are you sure? you want to delete this Resume."))
		{
			getObj("re_location").value = "main.php?do=update_application&action=delete_references_resume&step=references_resume";
			document.form.next.click();
		}
	}	
}

function relocateNew()
{
	if (document.form.next)
	{
		getObj("re_location").value = "main.php?do=application&action=references_resume&step=references_resume";
		document.form.next.click();
	}	
}

function deleteresumeNew()
{
	if (document.form.next)
	{		
		if (window.confirm("Warning: Are you sure? you want to delete this Resume."))
		{
			getObj("re_location").value = "main.php?do=application&action=delete_references_resume&step=references_resume";
			document.form.next.click();
		}
	}	
}
