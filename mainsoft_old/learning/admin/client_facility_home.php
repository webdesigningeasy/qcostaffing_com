<?
	$msg=$request->getAttribute("message");
	$result = $request->getAttribute("result");
	
	$writing_permission = false;
	if (isset($_SESSION['userid']) && $_SESSION['userid'] !=''){
		$writing_permission = true;
	}
$fsearch = (isset($_REQUEST['fsearch'])) ? $_REQUEST['fsearch'] : '';
?>

<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD colspan=3><font size="4">Client Facility Home ...</font></TD>
	</TR>
	<TR><TD colspan=3 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	
	<tr>
		<td>
			<form action ="main.php?do=cfacility&action=home" method="post" name="form">
			<TABLE CELLPADDING=5 CELLSPACING=0 BORDER=0>
				<TR>
					<TD><B>Seach by Facility Name or Code:</B></TD>
					<TD><INPUT TYPE="TEXT" class="style" NAME="fsearch" value="<?=$fsearch?>"></TD>
					<TD><INPUT TYPE="submit" value="Search"  class="button"></TD>
				</TR>
			</TABLE>
			</form>
		</td>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
		<td class=red height=22 align=right>
		<?if ($writing_permission){?>
			<INPUT TYPE="button" class="button" value="Add Client Facility" onclick="header('main.php?do=cfacility&action=insert')">
		<?}?>
		</td>
	 </tr>
</TABLE>
<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
	 
	  <tr>
		  <td height=22 width="20%"><B>Facility Name</B></td>
		  <td height=22 width="20%"><B>Facility Code</B></td>
		  <td height=22 width="20%"><B>Facility Email</B></td>
		  <td align=center><B>Action</B></td>
	  </tr>

	  <?
	  if($result){
		  foreach($result as $form){?>
	  <tr>
		  <td height=22 width="20%" valign=top><?=$form->getname()?></td>
		  <td height=22 width="20%" valign=top><?=$form->getcode()?></td>
		  <td height=22 width="20%" valign=top><A HREF="mailto:<?=$form->getemail()?>"><?=$form->getemail()?></A></td>		  
		  <td align=center valign=top NOWRAP><B><input type="button" class="button" value="Edit" onclick="header('main.php?do=cfacility&action=view&id=<?=$form->getid()?>')"> 
		  <?if ($writing_permission){?> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=cfacility&action=delete&id=<?=$form->getid()?>&logo=<?=$form->getlogo()?>')"> <?}?>&nbsp; <input type="button" class="button" value="Group Name" onclick="header('main.php?do=group&action=home&fid=<?=$form->getid()?>')"></B>
		  
		  </td>
	  </tr>
	  <?	}
	  }?>
	</TABLE>