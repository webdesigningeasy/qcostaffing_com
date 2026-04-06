<?
	$facility			= $request->getAttribute("facility");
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

	

	for (i=0; i<size; i++){
		tutorial_value = "";
		tutorial_name = "";
		if (document.getElementById("all_"+id+"_"+i) && document.getElementById("all_"+id+"_"+i).checked){
			tutorial_value = document.getElementById("all_"+id+"_"+i).value;
			tutorial_name = document.getElementById("all_"+id+"_"+i).name;			
			status = check_exist(getnameObject, tutorial_value)
			if (status){				
				alert(status+" is already exist.");
				return false;
				break;
			}
			addOption(getnameObject, tutorial_name, tutorial_value);
			//break;
			
		}
	}
}

//-->
</SCRIPT>
<TABLE>
	<TR>
		<td width="85%" style="line-height:2;" valign=top><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <B>Select All</B><BR>
			<div id = "div_facility" style="display:none;">
				<?
				$d=0;
				for ($i=0; $i<count($facility); $i++){ if ($facility[$i]){?>
					&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" NAME="<?=$facility[$i]->getname()?>" id="all_facility_<?=$d?>" value="<?=$facility[$i]->getid()?>"><?=$facility[$i]->getname()?><BR>
				<?
					$d++;
					}}
				?>
				<?				
				if ($d){
				?>
				<input type="hidden" id="all_facility_size" value="<?=$d?>">
				<BR><BR>
				<input type="button" value="Save" onclick="save('facility')">
				<?}else{?>
				 <FONT COLOR="red">No facility available</FONT>
				<?}?>

			</div>
	  </td>
	</TR>
	
</TABLE>