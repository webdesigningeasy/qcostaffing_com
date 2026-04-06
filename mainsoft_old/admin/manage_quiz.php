<?
	$msg = (isset($_REQUEST["msg"])) ? $_REQUEST["msg"] : "";
	$skill_id = (isset($_REQUEST["skill_id"])) ? $_REQUEST["skill_id"] : "";
	$getAllquiz = $request->getAttribute("getAllquiz");
?>

<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Skill Quiz...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
		<td class=red height=22 align=right>
		<?if ($skill_id){?>
		<INPUT TYPE="button" class="button" value="Add New Question" onclick="javascript:window.location='main.php?do=skill&action=add_skill_quiz&skill_id=<?=$skill_id?>'">
		<?}?>
		</td>
	 </tr>
</TABLE>
<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
	  <tr>
		  <td height=22 ><B>Group Name</B></td>
		  <td height=22 ><B>Question</B></td>		  
		  <td align=center><B>Action</B></td>
	  </tr>

	  <?
	  if($getAllquiz){
		  foreach($getAllquiz as $form){?>
	  <tr>
		  <td height=22 valign=top><?=$form["name"]?></td>
		  <td height=22 valign=top><?=$form["q"]?></td>
		  <td align=center valign=top nowrap><B><input type="button" class="button" value="Edit" onclick="javascript:window.location='main.php?do=skill&action=update_skill_quiz&id=<?=$form["id"]?>&skill_id=<?=$skill_id?>'"> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=skill&action=skill_quiz&del_id=<?=$form["id"]?>&skill_id=<?=$skill_id?>')"></B></td>
	  </tr>
	  <?	}
	  }?>
</TABLE>
<TABLE cellPadding=0 cellSpacing=0 width="97%" BORDER=0>
	<TR>
	<TD height="15px"></TD>
	</TR>
	<TR>
	<TD align="right"><INPUT TYPE="button" name="back" value="Go To Manage Skills" onclick="javascript:window.location='main.php?do=skill&action=home'" class="button" ></TD>
	</TR>
</TABLE>
