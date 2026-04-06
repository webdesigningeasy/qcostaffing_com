<?
	$msg = (isset($_REQUEST["msg"])) ? $_REQUEST["msg"] : "";
	$result = $request->getAttribute("result");
?>

<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Manage Skills...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
		<td class=red height=22 align=right><INPUT TYPE="button" class="button" value="Add New Skill" onclick="javascript:window.location='main.php?do=skill&action=insert'"></td>
	 </tr>
</TABLE>
<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
	 
	  <tr>
		  <td height=22 width="200"><B>Title</B></td>
		  <td align=center><B>Action</B></td>
	  </tr>

	  <?
	  if($result){
		  foreach($result as $form){?>
	  <tr>
		  <td height=22 width="75%" valign=top><?=$form["title"]?></td>
		  
		  <td align=center valign=top NOWRAP><B><input type="button" class="button" value="Edit" onclick="javascript:window.location='main.php?do=skill&action=update&id=<?=$form["id"]?>'"> &nbsp; 
		  <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=skill&action=home&del_id=<?=$form["id"]?>')"> &nbsp; 
		  <input type="button" class="button" value="Groups" onclick="javascript:window.location='main.php?do=skill&action=group&skill_id=<?=$form["id"]?>'">
		  <input type="button" class="button" value="Question" onclick="javascript:window.location='main.php?do=skill&action=skill_quiz&skill_id=<?=$form["id"]?>'">
		  
		  </B></td>
	  </tr>
	  <?	}
	  }?>
</TABLE>