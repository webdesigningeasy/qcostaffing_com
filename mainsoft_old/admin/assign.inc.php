<?
$category			= $request->getAttribute("category");
$groups				= $request->getAttribute("groups");
$tutorial			= $request->getAttribute("tutorial");
$assign_ctutorial	= $request->getAttribute("assign_ctutorial");
//echo '<PRE>';
//var_dump($assign_ctutorial['group_name']);
?>
<TABLE width="100%" cellpadding=0 cellspacing=0> 
	<tr class="row_white">
	  <td colspan=2>Assigned Tutorial to Group</td>	  
	</tr>
	<?
		if (isset($assign_ctutorial['group_name']))
		for ($i=0; $i<count($assign_ctutorial['group_name']); $i++){
	?>
	<TR bgcolor="white">
		<TD height="25"><?=$assign_ctutorial['group_name'][$i]?> (<?=$assign_ctutorial['count'][$i]?>)</TD>
		<TD align=right><A HREF="#a" onclick="edit_groups('<?=$assign_ctutorial['group_id'][$i]?>')"><U>Edit</U></A> / <A HREF="#a" onclick="delete_groups('<?=$assign_ctutorial['group_id'][$i]?>')"><U>Delete</U></A></TD>
	</TR>
	<?
		}
	?>	
</TABLE>
<BR>
<TABLE>
	<tr class="row_white">
	  <td colspan=4>Assign Tutorial to Group</td>	  
	</tr>
	<TR>
		<td width="85%">
		
		<?
			if (isset($_REQUEST['error'])) echo $_REQUEST['error'];
			$category_id = array();
			if (isset($_REQUEST['category'])) $category_id = $_REQUEST['category'];
		?>
			Select Category<BR>
			<select name="category[]" multiple size="5" style="width:250" onchange="select_tutorial_by_category_id(this);">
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
		  </td>

		  <td width="85%">Select Tutorial<BR>
			 <?
				$ctutorial_id = array();
				if (isset($_REQUEST['ctutorial_id'])) $ctutorial_id = $_REQUEST['ctutorial_id'];
			?>
			<select name="tutorial" multiple size="5" style="width:250" id="tutorial">				
				<?
				if ($tutorial)
				foreach($tutorial as $tutor){
					if (isset($tutor['id']))
					for($i=0; $i<count($tutor['id']); $i++){
						$selected = '';
						for($j=0; $j<count($ctutorial_id); $j++){
							if ($ctutorial_id[$j]==$tutor['id'][$i]) $selected = 'selected';
						}
				?>
					<option value="<?=$tutor['id'][$i]?>" <?=$selected?>><?=$tutor['title'][$i]?>
				<?}}?>
			</select>
		  </td>

		  <td valign=top>
			<?
			$groups_id = '';
			if (isset($_REQUEST['group_id'])) $groups_id = $_REQUEST['group_id'];
			?>
			Select Group<BR>
			<select name="groups" id="groups">
			<?			
			for($i=0; $i<count($groups); $i++){
				if (isset($_REQUEST['group_id']) && $_REQUEST['group_id'] == $groups[$i]->getid()){
					$groups_id = $_REQUEST['group_id'];	
				?>
				<option value="<?=$groups[$i]->getid()?>" selected><?=$groups[$i]->getname()?>
				<?
				}else if ($groups_id==''){
				?>
				<option value="<?=$groups[$i]->getid()?>" <?if ($groups_id==$groups[$i]->getid()){ echo 'selected'; }?>><?=$groups[$i]->getname()?>
			<?}}?>
			</select>
		  </td>
		<td valign=top><BR><input type="button" value="Assign Tutorial" onclick="assign_tutorial()"></td>
	</TR>
</TABLE>