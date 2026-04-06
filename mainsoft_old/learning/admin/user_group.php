<?
	include_once '../config.php';

	$result			= $request->getAttribute("result");
	$groups_user	= $request->getAttribute("groups_user");
	$user_info		= $request->getAttribute("user_info");

	if ($result){
		$userid = $result[0]->getid();
	}else if (isset($_REQUEST['id'])){
		$userid = $_REQUEST['id'];
	}
?>
<SCRIPT LANGUAGE="JavaScript">
<!--
function popup(url)
{
	//window.close();
	window.open(url,'win2','toolbar=no,location=yes,directories=no,status=no,menubar=no,scrollbars=yes,resizable=no,copyhistory=yes,width=700,height=600');
}
//-->
</SCRIPT>
<SCRIPT LANGUAGE="JavaScript">
<!--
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

function check_permission(url)
{
	if (document.getElementById('print_permission').value==0){
		alert('Please complete all Competencies before Printing your Certificate.');
		return false;
	}
	window.open(url);
}
function show_tutorial(id){

	current = document.getElementById('current_group').value;
	if (current){		
		document.getElementById(current).style.display = "none";
	}
	if (document.getElementById(id)){		
		document.getElementById(id).style.display = "block";
	}
	document.getElementById('current_group').value = id;
	
}
//-->
</SCRIPT>

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" height=300>
	<TR>
		<TD valign=top align="center">
		<!------------MIDDLE TABEL START HERE---------------->
		<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 WIDTH="100%">
			<TR>
				<TD><font size="4">Groups in <?=$user_info->getfname();?>  <?=$user_info->getlname();?> </font></TD>
			</TR>
			<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
		</TABLE>

		<form action="main.php?do=cuser&action=edit" name="form" method="post">
		<input type="hidden" name="id" value="<?=$userid?>">
		<table cellspacing="0" cellpadding="5" style="border-collapse:collapse;" border="1" class="border"  width="97%">						
			<tr>
				<td class="subtitle" >Groups</td>
				<td class="subtitle" >Facility</td>
				<td class="subtitle" align=center width="50">Select</td>
			</tr>
			<?
			$group = array(); $k=0;
			
			for ($i=0; $i<count($result); $i++){
				$checked = '';
				for($j=0; $j<count($groups_user); $j++){
					if ($groups_user[$j]->getgid()==$result[$i]->getgid()) $checked = 'checked';
				}
				if ($checked == 'checked'){
					$group['name'][$k] = $result[$i]->getgname();
					$group['gid'][$k] = $result[$i]->getgid();
					$group['tutorial_id'][$k] = $result[$i]->gettutorial_id();
					$group['tutorial'][$k] = $result[$i]->gettutorial();
					$k++;
				}
			?>
			<tr>
				<td height="25" ><?=$result[$i]->getgname()?></td>
				<td><?=$result[$i]->getfname()?></td>
				<td align=center ><input type="hidden" name="fid_<?=$result[$i]->getgid()?>" value="<?=$result[$i]->getfid()?>"><input type="hidden" name="fname_<?=$result[$i]->getgid()?>" value="<?=$result[$i]->getfname()?>"><input type="checkbox" name="gid[]" value="<?=$result[$i]->getgid()?>" <?=$checked?>><input type="hidden" name="gname_<?=$result[$i]->getgid()?>" value="<?=$result[$i]->getgname()?>"><input type="hidden" name="temp[]" value="<?=$result[$i]->getgid()?>"></td>
			</tr>
			<?}?>
			<?if ($i>0){?>
			<tr>
				<td height="50" align=center colspan=3><div><input type="submit" value="Add"></div></td>
			</tr>
			<?}else{?>
			<tr>
				<td height="50" align=center colspan=3><FONT COLOR="red">No group assign in this user</FONT></td>
			</tr>
			<?}?>
			
		</table>
		
		</form>
		<BR>
		<input type="hidden" name="current_group">
		<table cellspacing="0" cellpadding="5" style="border-collapse:collapse;" border="1" class="border"  width="97%">
			<tr>
				<td class="subtitle" width="70%">Groups</td>
				<td class="subtitle" align="center">Date Completed</td>
				<td class="subtitle" align="center">Certificate</td>
			</tr>
			<?
			if (isset($groups_user)){
			for ($i=0; $i<count($groups_user); $i++){
				$userid		= $groups_user[$i]->getid();
				$groupid	= $groups_user[$i]->getgid();
				$groupname	= $groups_user[$i]->getgname();
				$fid		= $groups_user[$i]->getfid();

				if ($groups_user[$i]->getcdate())
					$group_cdate = $groups_user[$i]->getcdate();
				else
					$group_cdate = '-';

				if ($groups_user[$i]->getcompleted() == 'C')
					$group_completed = '<A HREF="'.URL.'main.php?do=cforms&action=home&groupid='.$groupid.'&mode=print&display=tutorial&direct_uid='.$userid.'&fid='.$fid.'" target="_blank">Printable</A>';
				else
					$group_completed = 'Not Complete';
			?>
			<tr>
				<td height="25" >
				<?if ($group_completed == 'Printable'){?><?}?>
				<A HREF="main.php?do=cuser&action=demote&uid=<?=$userid?>&gid=<?=$groupid?>"><?=$groupname?></A></td>
				<td height="25" align="center"><?=$group_cdate?></td>
				<td height="25" align="center"><?=$group_completed?></td>
			</tr>
			<?}}else{?>
			<tr>
				<td height="50" align=center colspan=3><FONT COLOR="red">No group assign in this user</FONT></td>
			</tr>
			<?}?>
			
		</table>
		<BR>		
	</TD>

	</TR>

</TABLE>
<BR><BR>