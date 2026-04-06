<?
$form=$request->getAttribute("form");
$msg = '';
if (isset($_REQUEST['msg']))
	$msg = $_REQUEST['msg'];

?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function checkform(){
	doc = document.form;
	if (doc.name.value==''){
		alert("Enter Group Name");
		doc.name.focus();
		return false;
	}

	/*   Department, Unit, Type, Job   */
	department_obj = document.getElementById('department');
	department_lenght = department_obj.options.length;	
	all_department_value = '';
	for(i=0;i<department_lenght; i++){
		all_department_value += department_obj.options[i].value + '|';
	}
	
	unit_obj = document.getElementById('unit');
	unit_lenght = unit_obj.options.length;	
	all_unit_value = '';
	for(i=0;i<unit_lenght; i++){
		all_unit_value += unit_obj.options[i].value + '|';
	}
	
	type_obj = document.getElementById('type');
	type_lenght = type_obj.options.length;	
	all_type_value = '';
	for(i=0;i<type_lenght; i++){
		all_type_value += type_obj.options[i].value + '|';
	}
	
	job_obj = document.getElementById('job');
	job_lenght = job_obj.options.length;	
	all_job_value = '';
	for(i=0;i<job_lenght; i++){
		all_job_value += job_obj.options[i].value + '|';
	}

	tutorial_lenght = doc.tutorial.options.length;
	all_tutorial_value	= '';
	all_tutorial_name	= '';
	for(i=0;i<tutorial_lenght; i++){
		all_tutorial_value	+= doc.tutorial.options[i].value + '|';
		all_tutorial_name	+= doc.tutorial.options[i].text + '|';
	}

	doc.all_department.value	= all_department_value;
	doc.all_unit.value			= all_unit_value;
	doc.all_type.value			= all_type_value;
	doc.all_job.value			= all_job_value;
	doc.all_tutorial.value		= all_tutorial_name;
	doc.all_tutorial_id.value	= all_tutorial_value;

	/*   Department, Unit, Type, Job   */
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
		<TD><font size="4">Group ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
	 </tr>
</TABLE>
<?
if (isset($_REQUEST['id']) && $_REQUEST['id']!=''){
	$id = $_REQUEST['id'];
?>
<form action="main.php?do=group&action=update" method="post" name="form" onsubmit="return checkform();"  enctype="multipart/form-data">
<input type="hidden" name="id" value="<?=$id?>">
<?}else{?>
<form action="main.php?do=group&action=save" method="post" name="form" onsubmit="return checkform();" enctype="multipart/form-data">
<input type="hidden" name="id" value="<?=md5(uniqid(rand(),true));?>">
<?}?>
<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
<TR>
	<TD valign=top width="50%">
		<table cellspacing="0" cellpadding="0" border="0" width="100%">
			<tr class="row_white">
				<td nowrap>Group Name:</td>
				<td width="100%"><input type="text" name="name" value="<?=$form->getname()?>" class="style"></td>
			</tr>
			<tr class="light_blue">
				<td nowrap valign=top><BR>Department:</td>
				<td nowrap valign=top>
					<input type="hidden" name="fid" value="<?=$form->getfid();?>">
					<input type="hidden" name="all_department">
					<input type="hidden" name="all_unit">
					<input type="hidden" name="all_type">
					<input type="hidden" name="all_job">
					<input type="hidden" name="all_tutorial_id">
					<input type="hidden" name="all_tutorial">
					<?
						$all_department		= explode("|", $form->getall_department());
						$all_unit			= explode("|", $form->getall_unit());
						$all_type			= explode("|", $form->getall_type());
						$all_job			= explode("|", $form->getall_job());
						$all_tutorial_id	= explode("|", $form->getall_tutorial_id());
						$all_tutorial		= explode("|", $form->getall_tutorial());

						$department			= explode("|", $form->getdepartment());
						$unit				= explode("|", $form->getunit());
						$type				= explode("|", $form->gettype());
						$job				= explode("|", $form->getjob());
					?>
					<TABLE>
						<TR>
							<TD><input type="button" value="Add" onclick="show_hide_event('div_department')" class="button"/><input type="hidden" name="optionValue_department"/> <input type="button" value="Delete" onclick="optionDelete('department')" class="button"/><BR>
								<select name="department[]" id="department" style="width:250" size="5" class="style" multiple>
									<?for ($i=0; $i<count($all_department); $i++){ 
										if ($all_department[$i]){											
										?>
										<option value="<?=$all_department[$i]?>"><?=$all_department[$i]?>
									<?}}?>
								</select>
							</TD>
						</TR>
					</TABLE>
					
					
				</td>
			</tr>

			<tr class="row_white">
				<td nowrap valign=top><BR>Location:</td>
				<td nowrap valign=top>
					<TABLE>
						<TR>
							<TD><input type="button" value="Add" onclick="show_hide_event('div_unit')"class="button"><input type="hidden" name="optionValue_unit"/> <input type="button" value="Delete" onclick="optionDelete('unit')" class="button"/><BR>
								<select name="unit[]" style="width:250" id="unit" size="5" class="style" multiple>
									<?for ($i=0; $i<count($all_unit); $i++){ if ($all_unit[$i]){										
										?>
										<option value="<?=$all_unit[$i]?>" ><?=$all_unit[$i]?>
									<?}}?>
								</select>
							</TD>
						</TR>
					</TABLE>
					
					
				</td>
			</tr>

			<tr class="light_blue">
				<td nowrap valign=top><BR>Type:</td>
				<td nowrap valign=top>
					<TABLE>
						<TR>
							<TD><input type="button" value="Add" onclick="show_hide_event('div_type')"  class="button"><input type="hidden" name="optionValue_type"/> <input type="button" value="Delete" onclick="optionDelete('type')" class="button"/><BR>
								<select name="type[]" style="width:250" id="type" size="5" class="style" multiple>
									<?for ($i=0; $i<count($all_type); $i++){ if ($all_type[$i]){
										
									?>
										<option value="<?=$all_type[$i]?>"><?=$all_type[$i]?>
									<?}}?>
								</select>
							</TD>
						</TR>
					</TABLE>
					
					
				</td>
			</tr>

			<tr class="row_white">
				<td nowrap valign=top><BR>Job Class:</td>
				<td nowrap valign=top>
					<TABLE>
						<TR>
							<TD><input type="button" value="Add" onclick="show_hide_event('div_job')" class="button"/><input type="hidden" name="optionValue_job"/> <input type="button" value="Delete" onclick="optionDelete('job')" class="button"/><BR>
								<select name="job[]" style="width:250" id="job" size="5" class="style" multiple>
									<?for ($i=0; $i<count($all_job); $i++){  if ($all_job[$i]){
										
									?>
										<option value="<?=$all_job[$i]?>"><?=$all_job[$i]?>
									<?}}?>
								</select>
							</TD>
						</TR>
					</TABLE>
					
					
				</td>
			</tr>
			<tr class="light_blue">
				<td nowrap valign=top><BR>Tutorial:</td>
				<td nowrap valign=top>
					<TABLE>
						<TR>
							<TD><input type="button" value="Add" onclick="show_hide_event('div_tutorial')" class="button"/><input type="hidden" name="optionValue_job"/> <input type="button" value="Delete" onclick="optionDelete('tutorial')" class="button"/><BR>
								<select name="tutorial[]" style="width:250" id="tutorial" size="5" class="style" multiple>
									<?for ($i=0; $i<count($all_tutorial_id); $i++){ 
										if (isset($all_tutorial_id[$i]) && isset($all_tutorial[$i]) && $all_tutorial_id[$i]){
										?>
										<option value="<?=$all_tutorial_id[$i]?>"><?=$all_tutorial[$i]?>
									<?}}?>
								</select>
							</TD>
						</TR>
					</TABLE>
					
					
				</td>
			</tr>
			<tr class="row_white">
				<td></td>
				<td nowrap><input type="submit" value="Submit"></td>
			</tr>
		</table>
	</TD>
	<TD valign=top width="50%">
		<div id="group_id" style="overflow:auto;height:500;">
			<?include_once 'group.inc.php';?>
		</div>
	</TD>
</TR>
</TABLE>

<BR>
</form>