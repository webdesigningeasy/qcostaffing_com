<?
	$category			= $request->getAttribute("category");
	$tutorial			= $request->getAttribute("tutorial");
	$assign_ctutorial	= $request->getAttribute("assign_ctutorial");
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
function set_tutorial(){
	size			= parseInt(document.getElementById("size").value);
	getnameObject	= document.getElementById("tutorial");
	for (i=0; i<size; i++){
		if (document.getElementById("select_tutorial_"+i) && document.getElementById("select_tutorial_"+i).checked){
			tutorial_value = document.getElementById("select_tutorial_"+i).value;
			tutorial_name = document.getElementById("select_tutorial_"+i).name;
			status = check_exist(getnameObject, tutorial_value)
			if (status){				
				alert(status+" Tutorial has already been added.");
				return false;
				break;
			}
			addOption(getnameObject, tutorial_name, tutorial_value);
		}
	}
}
//-->
</SCRIPT>
<TABLE>
	<TR>
		<td width="85%" style="line-height:2;" valign=top><INPUT TYPE=checkbox NAME=selectall1 VALUE="Select All" OnClick=CheckAll(this) id='all'> <B>Select Tutorial</B><BR>
		 <?
			$ctutorial_id = array();
			if (isset($_REQUEST['ctutorial_id'])) $ctutorial_id = $_REQUEST['ctutorial_id'];
		?>
		
			<?
			$k=0;
			if ($tutorial)
			foreach($tutorial as $tutor){
				
				if (isset($tutor['id']))
				for($i=0; $i<count($tutor['id']); $i++){
					$selected = '';
					for($j=0; $j<count($ctutorial_id); $j++){
						if ($ctutorial_id[$j]==$tutor['id'][$i]) $selected = 'checked';
					}
			?>
				&nbsp; &nbsp; &nbsp;<INPUT TYPE="checkbox" <?=$selected?> NAME="<?=$tutor['title'][$i]?>" id="select_tutorial_<?=$k?>" value="<?=$tutor['id'][$i]?>"><?=$tutor['title'][$i]?><BR>

			<?	
				$k++;
				}
				
			}?>
			<input type="hidden" id="size" value="<?=$k?>">
	  </td>
		<td width="85%" valign="top">
		
		<?
			if (isset($_REQUEST['error'])) echo $_REQUEST['error'];
			$category_id = array();
			if (isset($_REQUEST['category'])) $category_id = $_REQUEST['category'];
		?>
			<B>Select Category</B><BR>
			<select name="category[]" multiple size="4"  style="width:200" onchange="select_tutorial_by_category_id(this);">
			<?
			for($i=0; $i<count($category); $i++){
				$selected = '';
				for($j=0; $j<count($category_id); $j++){
					if ($category_id[$j]==$category[$i]->getid()) $selected = 'selected';
				}
				?>
				<option value="<?=$category[$i]->getid()?>" <?=$selected?>><?=$category[$i]->getname()?>
			<?}?>
			</select>
			<BR><input type="button" value="Assign Tutorial" onclick="set_tutorial()">
		  </td>	  
		
	</TR>
	
</TABLE>