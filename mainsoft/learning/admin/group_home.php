<?
	$msg=$request->getAttribute("message");
	$result = $request->getAttribute("result");
	if($result) $fid = $result[0]->getfid();
	else if (isset($_REQUEST['fid'])) $fid = $_REQUEST['fid'];
	else header("location:index.php");
?>

<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Group ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
		<td class=red height=22 align=right><INPUT TYPE="button" class="button" value="Add New Group" onclick="header('main.php?do=group&action=insert&fid=<?=$fid?>')"></td>
	 </tr>
</TABLE>
<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
	 
	  <tr>
		  <td height=22 width="20%"><B>Group Name</B></td>
		  <td align=center><B>Action</B></td>
	  </tr>

	  <?
	  if($result){
		  foreach($result as $form){?>
	  <tr>
		  <td height=22 width="100%" valign=top><?=$form->getname()?></td>
		  <td align=center valign=top NOWRAP><B><input type="button" class="button" value="Edit" onclick="header('main.php?do=group&action=view&id=<?=$form->getid()?>&fid=<?=$form->getfid()?>')"> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=group&action=delete&id=<?=$form->getid()?>&fid=<?=$form->getfid()?>')"></B></td>
	  </tr>
	  <?	}
	  }?>
	</TABLE>