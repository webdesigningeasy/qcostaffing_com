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
	doc = document.form;
	if (doc.name.value==""){
		alert("Enter System Name");
		doc.name.focus();
		return false;
	}
	if (doc.sid.value==""){
		alert("Enter System id");
		doc.sid.focus();
		return false;
	}
	
	facility_lenght = doc.facility.options.length;
	all_facility_value = '';	
	for(i=0;i<facility_lenght; i++){
		all_facility_value  += doc.facility.options[i].value + '~' + doc.facility.options[i].text + '|';
	}
	doc.all_facility.value=all_facility_value;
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
		<TD><font size="4">System ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
	 </tr>
</TABLE>
<?$id = '';
if (isset($_REQUEST['id']) && $_REQUEST['id']!='' && $form){
	$id = $_REQUEST['id'];
?>
<form action="main.php?do=system&action=update" method="post" name="form" onsubmit="return checkform();"  enctype="multipart/form-data">
<input type="hidden" name="id" value="<?=$id?>">
<?}else{?>
<form action="main.php?do=system&action=save" method="post" name="form" onsubmit="return checkform();" enctype="multipart/form-data">
<?}?>
<TABLE cellspacing="0" cellpadding="0" border="0" width="97%">
<TR>
	<TD valign=top width="50%">
	<table cellspacing="0" cellpadding="0" border="0" width="97%">
		<tr class="light_blue">
			<td nowrap width="20%">System Name: <font class="red">*</font></td>
			<td width="80%"><input type="text" name="name" value="<?=$form->getname()?>" class="mstyle"></td>
		</tr>
		<tr class="row_white">
			<td nowrap>System id: <font class="red">*</font></td>
			<td><input type="text" name="sid" value="<?=$form->getsid()?>" class="mstyle" <?if ($id) echo 'readonly';?>></td>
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
			<td nowrap>Contact Name:</td>
			<td><input type="text" name="contact" value="<?=$form->getcontact()?>" class="style"></td>
		</tr>
		<tr class="row_white">
			<td nowrap>Contact Phone: </td>
			<td><input type="text" name="phone" value="<?=$form->getphone()?>" class="style" id="phone_id" onkeypress="keypress('phone_id', this.value);" maxlength="12"></td>
		</tr>
		<tr class="light_blue">
			<td nowrap valign=top>Facility:
			</td>
			<td nowrap valign=top >
				<TABLE width="100%">
					<TR>
						<TD valign=top><input type="hidden" name="all_facility" >
							<input type="button" value="Edit" onclick="show_hide('div_facility')" class="button"/> <input type="button" value="Delete" onclick="optionDelete('facility')" class="button"/><BR>
							<?
								$all_facility = $form->getall_facility();
							?>
							<select name="facility[]" id="facility" style="width:200" size="5"  multiple class="style">
								<?if (isset($all_facility["fid"]))
								for ($i=0; $i<count($all_facility["fid"]); $i++){ ?>
									<option value="<?=$all_facility["fid"][$i]?>"><?=$all_facility["fname"][$i]?>
								<?}?>
							</select>
						</TD>
					</TR>
				</TABLE>
				
			</td>
		</tr>
	</table>
	<BR><BR>
	<table cellspacing="0" cellpadding="0" border="0" width="97%">
		<tr class="row_white">
			<td nowrap align=center><input type="submit" value="Save System"></td>
		</tr>
	</table><BR>
	</TD>
	<TD valign=top width="50%">
		<div id="group_id" style="overflow:auto;height:500;">
			<?include_once 'system_facility.inc.php';?>
		</div>
	</TD>
</TR>
</TABLE>

</form>