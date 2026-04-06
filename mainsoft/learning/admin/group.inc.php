<?
	$facility			= $request->getAttribute("facility");
	
	$all_department		= explode("|", $facility->getall_department());
	$all_unit			= explode("|", $facility->getall_unit());
	$all_type			= explode("|", $facility->getall_type());
	$all_job			= explode("|", $facility->getall_job());
	$all_tutorial		= $facility->getall_tutorial();
			
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function check_exist(obj, inserted_value){
	status = '';	
	for(k=0;k<obj.options.length; k++){
		if (obj.options[k].value==inserted_value){
			status = obj.options[k].text;
			break;
		}
	}
	return status;
}
function save(id){
	
	size			= parseInt(document.getElementById("all_"+id+"_size").value);	
	getnameObject	= document.getElementById(id);

	if (id=="tutorial"){
		count = document.getElementById(id).options.length;
		
		k=count;
		for (i=0; i<size; i++){
			if (document.getElementById("all_"+id+"_"+i) && document.getElementById("all_"+id+"_"+i).checked){
				k++;
			}
		}
		if (k > 15){
			alert("You can select maximum 15 tutorials!");
			return false;
		}
	}

	for (i=0; i<size; i++){
		tutorial_value = "";
		tutorial_name = "";
		if (document.getElementById("all_"+id+"_"+i) && document.getElementById("all_"+id+"_"+i).checked){
			tutorial_value = document.getElementById("all_"+id+"_"+i).value;
			tutorial_name = document.getElementById("all_"+id+"_"+i).name;			
			status = check_exist(getnameObject, tutorial_value)
			if (status){				
				alert(status+" Tutorial has already been added.");
				return false;
				break;
			}
			addOption(getnameObject, tutorial_name, tutorial_value);
			//break;
			
		}
	}
}

function show_hide_event(id){
	current_id = document.getElementById("current_open").value;
	if (current_id){
		document.getElementById(current_id).style.display="none";		
	}
	if (document.getElementById(id) && document.getElementById(id).style.display=="none"){
		document.getElementById(id).style.display = "block";
		document.getElementById("current_open").value = id;
	}else{
		document.getElementById(id).style.display = "none";
		document.getElementById("current_open").value = "";
	}
	
}
//-->
</SCRIPT>
<input type="hidden" id="current_open">
<TABLE>
	<TR>
		<td width="85%" style="line-height:2;" valign=top><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <B>Select All</B><BR>
			<div id = "div_department" style="display:none;">
				<?
				$d=0;
				for ($i=0; $i<count($all_department); $i++){ if ($all_department[$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$all_department[$i]?>" id="all_department_<?=$d?>" value="<?=$all_department[$i]?>"><?=$all_department[$i]?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_department_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('department')">
				<?}else{?>
				 <FONT COLOR="red">No department assign in this facility</FONT>
				<?}?>

			</div>
			<div id = "div_unit" style="display:none;">
				<?
				$d=0;
				for ($i=0; $i<count($all_unit); $i++){ if ($all_unit[$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$all_unit[$i]?>" id="all_unit_<?=$d?>" value="<?=$all_unit[$i]?>"><?=$all_unit[$i]?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_unit_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('unit')">
				<?}else{?>
				 <FONT COLOR="red">No Location assign in this facility</FONT>
				<?}?>
			</div>
			<div id = "div_type" style="display:none;">
				<?
				$d=0;
				for ($i=0; $i<count($all_type); $i++){ if ($all_type[$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$all_type[$i]?>" id="all_type_<?=$d?>" value="<?=$all_type[$i]?>"><?=$all_type[$i]?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_type_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('type')">
				<?}else{?>
				 <FONT COLOR="red">No type assign in this facility</FONT>
				<?}?>
			</div>
			<div id = "div_job" style="display:none;">
				<?
				$d=0;
				for ($i=0; $i<count($all_job); $i++){ if ($all_job[$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$all_job[$i]?>" id="all_job_<?=$d?>" value="<?=$all_job[$i]?>"><?=$all_job[$i]?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_job_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('job')">
				<?}else{?>
				 <FONT COLOR="red">No job assign in this facility</FONT>
				<?}?>
			</div>
			
			<div id = "div_tutorial" style="display:none;">
				<?
				$d=0;
				if (isset($all_tutorial["ctutorial_id"]))
				for ($i=0; $i<count($all_tutorial["ctutorial_id"]); $i++){ if ($all_tutorial["ctutorial_id"][$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$all_tutorial["tutorial_name"][$i]?>" id="all_tutorial_<?=$d?>" value="<?=$all_tutorial["ctutorial_id"][$i]?>"><?=$all_tutorial["tutorial_name"][$i]?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_tutorial_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('tutorial')">
				<?}else{?>
				 <FONT COLOR="red">No tutorial assign in this facility</FONT>
				<?}?>
			</div>
	  </td>
	</TR>
	
</TABLE>