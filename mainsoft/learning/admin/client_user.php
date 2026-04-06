<?
$form = $request->getAttribute("form");
$result = $request->getAttribute("result");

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
	arr = "fname,lname, userid,password1,email,code";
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
		/*if (fieldName[i]=="phone" && field.value!=""){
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
		}*/
		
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

<SCRIPT LANGUAGE="JavaScript">
	function addOption(selectObject,optionText,optionValue) {
		var optionObject = new Option(optionText,optionValue)
		var optionRank = selectObject.options.length
		selectObject.options[optionRank]=optionObject
	}
	function set_option(){
		obj = document.getElementById("code");
		
		selectObject_all_department = document.form.all_department;
		selectObject_all_unit		= document.form.all_unit;
		selectObject_all_type		= document.form.all_type;
		selectObject_all_job		= document.form.all_job;
		selectObject_all_department.options.length	= 0 ;
		selectObject_all_unit.options.length		= 0 ;
		selectObject_all_type.options.length		= 0 ;
		selectObject_all_job.options.length			= 0 ;
		
		addOption(selectObject_all_department, "Select Department", "");
		addOption(selectObject_all_unit, "Select Location ", "");
		addOption(selectObject_all_type, "Select type", "");
		addOption(selectObject_all_job, "Select job", "");

		for (option=0; option<obj.length; option++){
			facility_value = obj[option].name;
			
			/*
			selectObject_all_department.options.length	= 0 ;
			selectObject_all_unit.options.length		= 0 ;
			selectObject_all_type.options.length		= 0 ;
			selectObject_all_job.options.length			= 0 ;
			*/
			

			<?for ($i=0; $i<count($result); $i++){
				$code			= $result[$i]->getcode();
				$all_department = $result[$i]->getall_department();
				$all_unit		= $result[$i]->getall_unit();
				$all_type		= $result[$i]->getall_type();
				$all_job		= $result[$i]->getall_job();
			?>
				if (facility_value=="<?=$code?>" && obj[option].selected){
					
					all_department	= "<?=$all_department?>".split("|");
					all_unit		= "<?=$all_unit?>".split("|");
					all_type		= "<?=$all_type?>".split("|");
					all_job			= "<?=$all_job?>".split("|");

					form_all_department	= "<?=$form->getall_department()?>";
					form_all_unit		= "<?=$form->getall_unit()?>";
					form_all_type		= "<?=$form->getall_type()?>";
					form_all_job		= "<?=$form->getall_job()?>";

					for(i=0; i<all_department.length; i++){
						if(all_department[i]==form_all_department && all_department[i]){
							addOption(selectObject_all_department,all_department[i],all_department[i]);
						}
					}

					for(i=0; i<all_department.length; i++){
						if(all_department[i]!=form_all_department && all_department[i]){
							addOption(selectObject_all_department,all_department[i],all_department[i]);
						}
					}

					for(i=0; i<all_unit.length; i++){
						if(all_unit[i]==form_all_unit && all_unit[i]){
							addOption(selectObject_all_unit,all_unit[i],all_unit[i]);
						}
					}
					for(i=0; i<all_unit.length; i++){
						if(all_unit[i]!=form_all_unit && all_unit[i]){
							addOption(selectObject_all_unit,all_unit[i],all_unit[i]);
						}
					}

					for(i=0; i<all_type.length; i++){
						if(all_type[i]==form_all_type && all_type[i]){
							addOption(selectObject_all_type,all_type[i],all_type[i]);
						}
					}
					for(i=0; i<all_type.length; i++){
						if(all_type[i]!=form_all_type && all_type[i]){
							addOption(selectObject_all_type,all_type[i],all_type[i]);
						}
					}

					for(i=0; i<all_job.length; i++){
						if(all_job[i]==form_all_job && all_job[i]){
							addOption(selectObject_all_job,all_job[i],all_job[i]);
						}
					}
					for(i=0; i<all_job.length; i++){
						if(all_job[i]!=form_all_job && all_job[i]){
							addOption(selectObject_all_job,all_job[i],all_job[i]);
						}
					}

				}
				
			<?}
			
			?>
		}
	}
	</SCRIPT>
<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Add Client User ...</font></TD>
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
	$action = "update";
?>
<!-- <body onload="set_option()"> -->
<form action="main.php?do=cuser&action=update" method="post" name="form" onsubmit="return checkform();">
<input type="hidden" name="id" value="<?=$id?>">
<?}else{
	$action = "insert";
	?>
<form action="main.php?do=cuser&action=save" method="post" name="form" onsubmit="return checkform();">
<?}?>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="light_blue">
		<td nowrap width="50%">First Name:<font class="red">*</font></td>
		<td width="50%"><input type="text" name="fname" value="<?=$form->getfname()?>" class="mstyle"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Last Name:<font class="red">*</font></td>
		<td><input type="text" name="lname" value="<?=$form->getlname()?>" class="mstyle"></td>
	</tr>
	<tr class="light_blue">
		<td nowrap>User Id:<font class="red">*</font></td>
		<td><input type="text" name="userid"<?if ($action=="update") echo "readonly";?> value="<?=$form->getuserid()?>" class="mstyle"></td>
		
	</tr>
	<tr class="row_white">
		<td nowrap>Password:<font class="red">*</font></td>
		<td><input type="text" name="password1" value="<?=$form->getpassword1()?>" class="mstyle"></td>
		
	</tr>
	<tr class="light_blue">
		<td nowrap>Email: <font class="red">*</font></td>
		<td><input type="text" name="email" value="<?=$form->getemail()?>" class="mstyle"></td>
	</tr>
	<tr class="row_white">
		<td nowrap>Facility Name:<font class="red">*</font></td>
		<td>
		<!--  onchange="set_option()" -->
		<SELECT name="code[]" id="code" multiple size="5">				
				<?
				
				$code_array = explode("|",$form->getcode());
				for ($i=0; $i<count($result); $i++){
					$selected = '';
					for($j=0; $j<count($code_array); $j++){
						if ($code_array[$j]==$result[$i]->getid()) $selected = 'selected';
					}	
				?>
					<option value="<?=$result[$i]->getid()?>" name="<?=$result[$i]->getcode()?>" <?=$selected?>><?=$result[$i]->getfacility_name()?> - <?=$result[$i]->getcode()?>
				<?}?>
			</SELECT>
		</td>
	</tr>
	<!-- <tr class="light_blue">
		<td nowrap valign=top>Department:
		</td>
		<td nowrap valign=top>
			<select name="all_department"  style="width:120" class="style">
			</select>
		</td>
	</tr>

	<tr class="row_white">
		<td nowrap valign=top>Location :
		</td>
		<td nowrap valign=top>
			<select name="all_unit" style="width:120" class="style"></select>
		</td>
	</tr>

	<tr class="light_blue">
		<td nowrap valign=top>Type:
		</td>
		<td nowrap valign=top>
			<select name="all_type" style="width:120" class="style"></select>
		</td>
	</tr>

	<tr class="row_white">
		<td nowrap valign=top>Job Class :
		</td>
		<td nowrap valign=top>
			<select name="all_job" style="width:120" class="style"></select>
		</td>
	</tr> -->
	<tr class="light_blue">
		<td nowrap valign=top>FACILTY Super Admin:
		</td>
		<td nowrap valign=top><input type="checkbox" name='super_admin' <?if ($form->getsuper_admin()=='Y') echo 'checked';?> value='Y'></td>
	</tr>
	<tr class="row_white">
		<td nowrap valign=top>Facility Admin:
		</td>
		<td nowrap valign=top><input type="checkbox" name='main_admin' <?if ($form->getmain_admin()=='Y') echo 'checked';?> value='Y'></td>
	</tr>
	<tr class="light_blue">
		<td nowrap valign=top>Report Admin:
		</td>
		<td nowrap valign=top><input type="checkbox" name='admin' <?if ($form->getadmin()=='Y') echo 'checked';?> value='Y'></td>
	</tr>
</table>
<BR>
<table cellspacing="0" cellpadding="0" border="0" width="97%">
	<tr class="row_white">
		<td nowrap align=center><input type="submit" value="Submit"></td>
	</tr>
</table><BR>
</form>