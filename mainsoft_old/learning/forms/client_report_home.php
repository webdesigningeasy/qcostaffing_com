<?
$tutorial = $request->getAttribute("tutorial");
$result = $request->getAttribute("result");
$cfacility = $request->getAttribute("cfacility");
$manager_email = $request->getAttribute("manager_email");
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">
<script language="JavaScript" src="../js/calendar_new.js" type="text/javascript"></script>

<link rel="stylesheet" type="text/css" media="all" href="js/calendar/calendar-mos.css" title="green" />
<script type="text/javascript" src="js/calendar/calendar_mini.js"></script>
<script type="text/javascript" src="js/calendar/calendar-en.js"></script>
<script language="JavaScript" src="js/JSCookMenu_mini.js" type="text/javascript"></script>
<script language="JavaScript" src="js/theme.js" type="text/javascript"></script>
<script language="JavaScript" src="js/joomla.javascript.js" type="text/javascript"></script>

<SCRIPT LANGUAGE="JavaScript">
<!--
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

function keypress_date(id, val){
	getid = document.getElementById(id);
	if (val.length==2){ getid.value = val+ "/"; }
	if (val.length==5){ getid.value = val+ "/"; }
}
//-->
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 align="center">
	<TR>
		<!--------------Nav TD Start Here--------------------->
		
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		
		<TD width="611" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"> &nbsp; Competencies Due by Users </td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
							<SCRIPT LANGUAGE="JavaScript">
							<!--
								function check_info(){
									if (document.form.due_date.value==''){
										alert("Enter Due date!");
										document.form.due_date.focus();
										return false;
									}
									group_obj = document.form.group;
									if (document.form.group.value==''){
										alert("Select Group!");
										document.form.group.focus();
										return false;
									}
									obj = document.form.elements;
									flag = 0;
									for (i=0; i<obj.length; i++)
									{
										if (obj[i].type=="checkbox" && obj[i].checked==true){
											flag = 1;
										}
									}
									
									if (flag==0){
										alert("Select atleast one competency");
										return false;
									}
									document.form.group_name.value = group_obj.options[group_obj.selectedIndex].text
									
								}

								function CheckAll(chk)
								{
								for (var i=0;i < document.form.elements.length;i++)
									{
										var e = document.form.elements[i];
										if (e.type == "checkbox")
										{
											e.checked = chk.checked;
										}
									}
								}

								function inner(obj){
									str = '<table cellspacing="0" cellpadding="0" style="border-collapse:collapse;" border="1" width="97%"><tr><td height="35"><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id="all"> <label for="all"><B>Select All</B></label></td></tr>';

									array		= obj.value.split("@|@|@");
									if (array[1]){
										tutorial_array	= array[0].split("|");
										tutorial_id		= array[1].split("|");
									}
									for (i=0; i<tutorial_array.length; i++){
										if (tutorial_array[i]){
											str += '<tr class="forms"><td><input type="checkbox" name="id[]" value="'+tutorial_id[i]+'"> &nbsp; '+tutorial_array[i]+'</td></tr>';
										}
									}
									
									str += '</table>';
									//alert(str);
									document.getElementById("tutorial_div").innerHTML = str;
								}
							//-->
							</SCRIPT>
						<form action="main.php?do=creport&action=insert" name="form" method="post" onsubmit="return check_info();">
							<input type="hidden" name="group_name" value="">
							<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td width="180" height="35"><B>Due Date for Next Competency:</B></td>
									<td nowrap><input type="text" id="due_date" name="due_date" class="mstyle" onkeypress="keypress_date('due_date', this.value);" onblur="ValidateForm(id);" maxlength="10" value=""> &nbsp; <a href="#a" onClick="return showCalendar_business('due_date', 'mm/dd/y');" onmouseover="window.status='Date Picker';return true;" onmouseout="window.status='';return true;" ><img src="../images/cal.gif" width="14" alt="Calendar" height="14" border=0></a></td>
								</tr>
								<tr>
									<td width="180" height="35"><B>Select Group:</B><FONT COLOR="red">*</FONT></td>
									<td nowrap>
									<?//echo "<pre>";var_dump($tutorial);?>
										<select name="group" onchange="inner(this);">
											<option value="">Select Group
											<?for($i=0;$i<count($tutorial); $i++){?>
											<option value="<?=$tutorial[$i]['title']?>@|@|@<?=$tutorial[$i]['id']?>@|@|@<?=$tutorial[$i]["gid"]?>"><?=$tutorial[$i][1]?>
											<?}?>
										</select>
									</td>
								</tr>
								<tr>
									<td width="180" height="35"><B>Email:</B></td>
									<td nowrap>
									<?//echo "<pre>";var_dump($tutorial);?>
										<select name="manager_email">
											<option value="">Select Email
											<?for($i=0;$i<count($manager_email); $i++){?>
											<option value="<?=$manager_email[$i]['email']?>"><?=$manager_email[$i]['email']?>
											<?}?>
										</select>
									</td>
								</tr>
								<tr>
									<td height="35" colspan=2><B>Please select the competencies for which you would like to run the report.</B></td>
								</tr>
								
							</TABLE>
							<div id="tutorial_div"></div>
							<BR><BR>
							<?
								$all_department		= explode("|", $cfacility->getall_department());
								$all_unit			= explode("|", $cfacility->getall_unit());
								$all_type			= explode("|", $cfacility->getall_type());
								$all_job			= explode("|", $cfacility->getall_job());
							?>
							<TABLE cellspacing="0" cellpadding="5" border="0" width="97%">
								<!-- <tr>
									<td nowrap valign=top><B>Department Names:</B>
									</td>
									<td nowrap valign=top>
										<select name="all_department[]" multiple style="width:120" class="style">
										<?for ($i=0; $i<count($all_department); $i++){ if ($all_department[$i]){?>
											<option value="<?=$all_department[$i]?>"><?=$all_department[$i]?>
										<?}}?>
										</select>
									</td>

									<td nowrap valign=top><B>Location:</B>
									</td>
									<td nowrap valign=top>
										<select name="all_unit[]" multiple style="width:120" class="style">
											<?for ($i=0; $i<count($all_unit); $i++){ if ($all_unit[$i]){?>
												<option value="<?=$all_unit[$i]?>"><?=$all_unit[$i]?>
											<?}}?>
										</select>
									</td>
								</tr>

								<tr>
									<td nowrap valign=top><B>Type:</B>
									</td>
									<td nowrap valign=top>
										<select name="all_type[]" multiple style="width:120" class="style">
											<?for ($i=0; $i<count($all_type); $i++){ if ($all_type[$i]){?>
												<option value="<?=$all_type[$i]?>"><?=$all_type[$i]?>
											<?}}?>
										</select>
									</td>

									<td nowrap valign=top><B>Job Class :</B>
									</td>
									<td nowrap valign=top>
										<select name="all_job[]" multiple style="width:120" class="style">
											<?for ($i=0; $i<count($all_job); $i++){  if ($all_job[$i]){?>
												<option value="<?=$all_job[$i]?>"><?=$all_job[$i]?>
											<?}}?>
										</select>
									</td>
								</tr> -->
								<tr>
									<td align=center height="50" colspan=4 ><input type="submit" class="button" value="Run Report"> <input type="reset" class="button" value="Clear Selections"></td>
								</tr>
							</TABLE>
							</form>
							<BR>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

