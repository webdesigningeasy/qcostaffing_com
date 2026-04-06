<?
$form=$request->getAttribute("form");
$msg = '';
if (isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];

?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function keypress(id, val){
	getid = document.getElementById(id);
	if (val.length==3){ getid.value = val+ "-"; }
	if (val.length==7){ getid.value = val+ "-"; }
}

function checkform(){
	arr = "name,code, address1,city,state,zipcode,type_facility,contact,phone,email,score";
	fieldName = arr.split(",");
	doc = document.form;
	for (i=0; i<fieldName.length; i++){
		field = eval("doc."+fieldName[i]);
		
		if ((fieldName[i]=="code" || fieldName[i]=="email") && field.value==""){
			upperFieldName = fieldName[i].replace('_',' ');			
			alert("Enter information in \n" + upperFieldName.toUpperCase() + " field");
			field.focus();
			return false;
		}
		if (fieldName[i]=="phone" && field.value!=""){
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
					field.value="";
					field.focus();
					return false;
				}
			}
		}
		
		if (fieldName[i]=="zipcode" && field.value!=""){
			if (!isNaN(field.value)==false){
				upperFieldName = fieldName[i].replace('_',' ');	
				alert("Invalid "+ upperFieldName.toUpperCase() +" !");
				field.value="";
				field.focus();
				return false;
			}
		}
		
	}
	
	/*   Department, Unit, Type, Job   */
	
	department_lenght = doc.department.options.length;
	all_department_value = '';
	for(i=0;i<department_lenght; i++){
		all_department_value += doc.department.options[i].value + '|';
	}

	unit_lenght = doc.unit.options.length;
	all_unit_value = '';
	for(i=0;i<unit_lenght; i++){
		all_unit_value += doc.unit.options[i].value + '|';
	}

	type_lenght = doc.type.options.length;
	all_type_value = '';
	for(i=0;i<type_lenght; i++){
		all_type_value += doc.type.options[i].value + '|';
	}

	job_lenght = doc.job.options.length;
	all_job_value = '';
	for(i=0;i<job_lenght; i++){
		all_job_value += doc.job.options[i].value + '|';
	}

	tutorial_lenght = doc.tutorial.options.length;
	all_tutorial_value = '';
	for(i=0;i<tutorial_lenght; i++){
		all_tutorial_value += doc.tutorial.options[i].value + '~' + doc.tutorial.options[i].text + '|';
	}

	doc.all_department.value	= all_department_value;
	doc.all_unit.value			= all_unit_value;
	doc.all_type.value			= all_type_value;
	doc.all_job.value			= all_job_value;
	doc.all_tutorial.value		= all_tutorial_value;

	/*   Department, Unit, Type, Job   */
	
	if (/^\w+([\.-]?\w+)*@\w+([\.-]?\w+)*(\.\w{2,3})+$/.test(document.form.email.value)){
			return true;
	}
	alert("Invalid email address !");
	document.form.email.focus();
	return false;
	
}
//-->
</SCRIPT>

<script type="text/javascript">
function addOption(selectObject,optionText,optionValue) {
    var optionObject = new Option(optionText,optionValue)
    var optionRank = selectObject.options.length
    selectObject.options[optionRank]=optionObject
}

function deleteOption(selectObject,optionRank) {
    if (selectObject.options.length!=0) { selectObject.options[optionRank]=null }
}

function optionAdd(getname) {
    var formObject = document.form;
    var getnameObject = eval("document.form." + getname);
    var optionTextObject = eval("document.form.optionText_" + getname);
    var optionValueObject = eval("document.form.optionValue_" + getname);

    if (optionTextObject.value!="") {
		optionValueObject.value = optionTextObject.value;
        addOption(getnameObject,optionTextObject.value,optionValueObject.value);
    } else {
        alert("Fill Option Text and click Add");
		getnameObject.focus();
    }
}

function optionDelete(getname) {
    var formObject = document.form
	var getnameObject = eval("document.form." + getname);
    if (getnameObject.selectedIndex!=-1) {
        deleteOption(getnameObject,getnameObject.selectedIndex)
    } else {
        alert("Select an option and click Delete")
    }
}
</script>
<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Client Facility ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
	 </tr>
</TABLE>
<?
if (isset($_REQUEST['id']) && $_REQUEST['id']!='' && $form){
	$id = $_REQUEST['id'];
?>
<form action="main.php?do=cfacility&action=update" method="post" name="form" onsubmit="return checkform();"  enctype="multipart/form-data">
<input type="hidden" name="id" value="<?=$id?>">
<?}else{?>
<form action="main.php?do=cfacility&action=save" method="post" name="form" onsubmit="return checkform();" enctype="multipart/form-data">
<?}?>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="light_blue">
		<td nowrap width="20%">Facility Name:</td>
		<td width="80%"><input type="text" name="name" value="<?=$form->getname()?>" class="style"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Facility Code: <font class="red">*</font></td>
		<td><input type="text" name="code" value="<?=$form->getcode()?>" class="mstyle"></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>Address1:</td>
		<td><textarea type="text" name="address1" class="style"><?=$form->getaddress1()?></textarea></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Address2: </td>
		<td><textarea type="text" name="address2" class="style"><?=$form->getaddress2()?></textarea></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>City:</td>
		<td><input type="text" name="city" value="<?=$form->getcity()?>" class="style"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>State:</td>
		<td><input type="text" name="state" value="<?=$form->getstate()?>" class="style"></td>
		
	</tr>
	<tr class="light_blue">
		<td nowrap>Zip Code:</td>
		<td><input type="text" name="zipcode" value="<?=$form->getzipcode()?>" maxlength="5" class="style"></td>
		
	</tr>
	<tr class="row_white">
		<td nowrap>Type of Facility:</td>
		<td><input type="text" name="type_facility" value="<?=$form->gettype_facility()?>" class="style"></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>Contact Person:</td>
		<td><input type="text" name="contact" value="<?=$form->getcontact()?>" class="style"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Contact Phone: </td>
		<td><input type="text" name="phone" value="<?=$form->getphone()?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>Email: <font class="red">*</font></td>
		<td><input type="text" name="email" value="<?=$form->getemail()?>" class="mstyle"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Upload Logo:</td>
		<td><?
		if ($form->getlogo()){
		?>
			<A HREF="../logo/<?=$form->getlogo()?>" target="_blank"><IMG SRC="../logo/<?=$form->getlogo()?>" WIDTH="25" HEIGHT="25" BORDER="0" ALT=""></A><BR>
		<?	
		}
		?><input type="file" name="file">
		<input type="hidden" name="logo" value="<?=$form->getlogo()?>">
		</td>
	</tr>
	<tr class="light_blue">
		<td nowrap valign=top>Department:
		</td>
		<td nowrap valign=top>
			<input type="hidden" name="all_department">
			<input type="hidden" name="all_unit">
			<input type="hidden" name="all_type">
			<input type="hidden" name="all_job">
			<input type="hidden" name="all_tutorial">
			<?
				$all_department		= explode("|", $form->getall_department());
				$all_unit			= explode("|", $form->getall_unit());
				$all_type			= explode("|", $form->getall_type());
				$all_job			= explode("|", $form->getall_job());
				$all_tutorial			= $form->getall_tutorial();
				
			?>
			<TABLE width="100%">
				<TR>
					<TD>
						<select name="department"  style="width:120" class="style">
							<?for ($i=0; $i<count($all_department); $i++){ if ($all_department[$i]){?>
								<option value="<?=$all_department[$i]?>"><?=$all_department[$i]?>
							<?}}?>
						</select>
					</TD>
					<TD>Option Text : <BR>
					<input type="text" name="optionText_department" class="style"/> &nbsp; <input type="button" value="Add" onclick="optionAdd('department')" class="button"/><input type="hidden" name="optionValue_department"/> <input type="button" value="Delete" onclick="optionDelete('department')" class="button"/></TD>
				</TR>
			</TABLE>
			
			
		</td>
	</tr>

	<tr class="row_white">
		<td nowrap valign=top>Location :
		</td>
		<td nowrap valign=top>
			<TABLE width="100%">
				<TR>
					<TD>
						<select name="unit" style="width:120" class="style">
							<?for ($i=0; $i<count($all_unit); $i++){ if ($all_unit[$i]){?>
								<option value="<?=$all_unit[$i]?>"><?=$all_unit[$i]?>
							<?}}?>
						</select>
					</TD>
					<TD>Option Text : <BR>
					<input type="text" name="optionText_unit" class="style"/> &nbsp; <input type="button" value="Add" onclick="optionAdd('unit')"class="button"><input type="hidden" name="optionValue_unit"/> <input type="button" value="Delete" onclick="optionDelete('unit')" class="button"/></TD>
				</TR>
			</TABLE>
			
			
		</td>
	</tr>

	<tr class="light_blue">
		<td nowrap valign=top>Type:
		</td>
		<td nowrap valign=top>
			<TABLE width="100%">
				<TR>
					<TD>
						<select name="type" style="width:120" class="style">
							<?for ($i=0; $i<count($all_type); $i++){ if ($all_type[$i]){?>
								<option value="<?=$all_type[$i]?>"><?=$all_type[$i]?>
							<?}}?>
						</select>
					</TD>
					<TD>Option Text : <BR>
					<input type="text" name="optionText_type" class="style"/> &nbsp; <input type="button" value="Add" onclick="optionAdd('type')"  class="button"><input type="hidden" name="optionValue_type"/> <input type="button" value="Delete" onclick="optionDelete('type')" class="button"/></TD>
				</TR>
			</TABLE>
			
			
		</td>
	</tr>

	<tr class="row_white">
		<td nowrap valign=top>Job Class :
		</td>
		<td nowrap valign=top>
			<TABLE width="100%">
				<TR>
					<TD>
						<select name="job" style="width:120" class="style">
							<?for ($i=0; $i<count($all_job); $i++){  if ($all_job[$i]){?>
								<option value="<?=$all_job[$i]?>"><?=$all_job[$i]?>
							<?}}?>
						</select>
					</TD>
					<TD>Option Text : <BR>
					<input type="text" name="optionText_job" class="style"/> &nbsp; <input type="button" value="Add" onclick="optionAdd('job')" class="button"/><input type="hidden" name="optionValue_job"/> <input type="button" value="Delete" onclick="optionDelete('job')" class="button"/></TD>
				</TR>
			</TABLE>
			
			
		</td>
	</tr>

	<tr class="light_blue">
		<td nowrap valign=top>Tutorial :
		</td>
		<td nowrap valign=top >
			<TABLE width="100%">
				<TR>
					<TD valign=top>
						<?if ((isset($_SESSION['userid']) && $_SESSION['userid'] !='') || (isset($_SESSION['facility_admin_super_admin']) && $_SESSION['facility_admin_super_admin'] =='Y')){?>
						<input type="button" value="Edit" onclick="show_hide('view_all_tutorial_id')" class="button"/> <input type="button" value="Delete" onclick="optionDelete('tutorial')" class="button"/><BR>
						<?}?>
						<select name="tutorial" id="tutorial" style="width:200" size="5"  multiple class="style">
							<?if (isset($all_tutorial["ctutorial_id"]))
							for ($i=0; $i<count($all_tutorial["ctutorial_id"]); $i++){ ?>
								<option value="<?=$all_tutorial["ctutorial_id"][$i]?>"><?=$all_tutorial["tutorial_name"][$i]?>
							<?}?>
						</select>
					</TD>
					<TD valign=top>
					<div id="view_all_tutorial_id" style="display:none;overflow:auto;width:500;height:200;">
						<?include_once 'view_all_tutorial.php';?>
					</div>
					</TD>
				</TR>
			</TABLE>
			
		</td>
	</tr>
	<tr class="row_white">
		<td nowrap valign=top>Message to Activate:</td>
		<td><textarea name="msg1" style="width:350px;height:100px;" ><?=$form->getmsg1()?></textarea></td>
	</tr>
	<tr class="light_blue">
		<td nowrap valign=top>Message to Deactivate:</td>
		<td><textarea type="text" name="msg2" style="width:350px;height:100px;" ><?=$form->getmsg2()?></textarea></td>
	</tr>
	<tr class="row_white">
		<td nowrap valign=top>Message to Forgot:</td>
		<td><textarea type="text" name="msg3" style="width:350px;height:100px;" ><?=$form->getmsg3()?></textarea></td>
	</tr>
	<tr class="light_blue">
		<td nowrap valign=top>Message to Login Error:</td>
		<td><textarea type="text" name="msg4" style="width:350px;height:100px;" ><?=$form->getmsg4()?></textarea></td>
	</tr>

	<tr class="light_blue">
		<td nowrap valign=top>Message on User Group Page:</td>
		<td><textarea type="text" name="msg5" style="width:350px;height:100px;" ><?=$form->getmsg5()?></textarea></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Passing Score: <font class="red">*</font></td>
		<td><input type="text" name="score" value="<?=$form->getscore()?>" class="style">%</td>
	</tr>
	<tr class="light_blue">
		<td nowrap>Users Cannot Print Certificate: <font class="red">*</font></td>
		<td><input type="checkbox" name="print" value="Y" <?if ($form->getprint() == 'Y') echo 'checked'?>></td>
	</tr>
</table>

<BR><BR>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="row_white">
		<td nowrap align=center><input type="submit" value="Save Facility"></td>
	</tr>
</table><BR>
</form>