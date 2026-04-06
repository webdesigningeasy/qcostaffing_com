<?
	$msg=$request->getAttribute("message");
	$result = $request->getAttribute("result");
	$user_facility = $request->getAttribute("user_facility");

	$writing_permission = false;
	if (isset($_SESSION['userid']) && $_SESSION['userid'] !=''){
		$writing_permission = true;
	}
	$search_facility = '';
	if (isset($_REQUEST['search_facility']) && $_REQUEST['search_facility']!=''){
		$search_facility = $_REQUEST['search_facility'];
	}
?>

<!------------MIDDLE TABEL START HERE---------------->
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
	<TR>
		<TD><font size="4">Client User Home ...</font></TD>
		<TD align=right></TD>
	</TR>
	<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
	
	<tr>
		<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
		<td class=red height=22 align=right><INPUT TYPE="button" class="button" value="Add Client User" onclick="header('main.php?do=cuser&action=insert')"></td>
	 </tr>
</TABLE>
<SCRIPT LANGUAGE="JavaScript">
<!--
	function search_info(){
		/*if (document.form.search.value==''){
			alert('Enter search field');
			document.form.search.focus();
			return false
		}*/
	}
//-->
</SCRIPT>
<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
<TR>
	<?
		$sorting = '';
		$search= '';
		if (isset($_REQUEST['search'])) $search = $_REQUEST['search'];
		
		if (isset($_REQUEST['F']) && $_REQUEST['O']!=''){
			$F = $_REQUEST['F'];
			$O = $_REQUEST['O'];
			$sorting .= "&F=".$F."&O=".$O; 
		}
		
	?>
	<form action ="main.php?do=cuser&action=home" method="post" name="form" onsubmit="return search_info()">
	<TD width="140" ><B>Seach by fname, lname:</B></TD>
	<TD width="75"><INPUT TYPE="TEXT" class="style" NAME="search" value="<?=$search?>"></TD>
	<TD width="75">
	
	<select name="search_facility">
		<option value="">All Facility
		<?for ($i=0; $i<count($user_facility['id']); $i++){?>
			<option value="<?=$user_facility['id'][$i]?>" <?if ($search_facility==$user_facility['id'][$i]) echo 'selected';?>><?=$user_facility['name'][$i]?>
		<?}?>
	
	</select>
	</TD>
	<TD><INPUT TYPE="submit" value="Search"  class="button"></TD></form>
	<TD align=right ><B>Pages:</B>
	<?
		$search = $search."&search_facility=".$search_facility;
		$link = 0;
		$current = 0;
		$total = count($result);
		$perpage = 20;
		$getpage = ceil($total/$perpage);
		if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
			$current = $_REQUEST['page'];
		}
		for ($i=0; $i<=$getpage; $i++){
			if($i!=0){
				$link = $perpage*$i-$perpage;
				if ($current==$link){
					echo ' [<FONT COLOR="red"><B>'.$i.'</B></FONT>] ';
				}else{
					echo ' [<A HREF="main.php?do=cuser&action=home&page='.$link.'&search='.$search.$sorting.'" >'.$i.'</A>] ';
				}
			}
		}
		
	?>
	<A HREF="main.php?do=cuser&action=home&page=<?=$link?>&search=<?=$search.$sorting?>"> &nbsp; Last >></A>
	</TD>
</TR>
</TABLE>
<?
	$keyword = '';
	
	$keyword = "&search=".$search."&search_facility=".$search_facility;

	$O = 'DESC'.$keyword;
	if (isset($_REQUEST['O']) && $_REQUEST['O']=='DESC')
	$O = 'ASC'.$keyword.'&page='.$current;
	else if (isset($_REQUEST['O']) && $_REQUEST['O']=='ASC')
	$O = 'DESC'.$keyword.'&page='.$current;;

	?>
<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
	 
	  <tr>
		  <td height=22 width="20%"><A HREF="main.php?do=cuser&action=home&F=fname&O=<?=$O?>" title="<?=$O?>"><B>First Name</B></a></td>
		  <td height=22 width="20%"><A HREF="main.php?do=cuser&action=home&F=lname&O=<?=$O?>" title="<?=$O?>"><B>Last Name</B></a></td>
		 <!--  <td height=22 width="20%"><A HREF="main.php?do=cuser&action=home&F=code&O=<?=$O?>" title="<?=$O?>"><B>Facility Code</B></a></td> -->
		  <td height=22 width="20%"><A HREF="main.php?do=cuser&action=home&F=email&O=<?=$O?>" title="<?=$O?>"><B>Email</B></a></td>
		  <td align=center><B>Action</B></td>
	  </tr>

	  <?
	  $page = 0;
		if (isset($_REQUEST['page']) && $_REQUEST['page']!=''){
			$page = $_REQUEST['page'];
			
		}
		$counter = $perpage+$page;
		if ($counter > count($result)){
			$counter = count($result);
		}
	  
		 for($i=$page; $i<$counter; $i++){?>
	  <tr>
		  <td height=22 width="20%" valign=top><?=$result[$i]->getfname()?></td>
		  <td height=22 width="20%" valign=top><?=$result[$i]->getlname()?></td>
		  <!-- <td height=22 width="20%" valign=top><?=$result[$i]->getcode()?></td> -->
		  <td height=22 width="20%" valign=top><A HREF="mailto:<?=$result[$i]->getemail()?>"><?=$result[$i]->getemail()?></A></td>		  
		  <td align=center valign=top NOWRAP><B><input type="button" class="button" <?if ($result[$i]->getactive()=="N"){ $active = "Y";?>value="Activate"<?}else{ $active = "N";?>value="deactivate"<?}?> onclick="header('main.php?do=cuser&action=view&active=<?=$active?>&id=<?=$result[$i]->getid()?>')"> &nbsp; <input type="button" class="button" value="Edit" onclick="header('main.php?do=cuser&action=view&id=<?=$result[$i]->getid()?>')"><?if ($writing_permission){?> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=cuser&action=delete&id=<?=$result[$i]->getid()?>')"><?}?> &nbsp; <input type="button" class="button" value="Groups" onclick="header('main.php?do=cuser&action=detail&id=<?=$result[$i]->getid()?>')"></B></td>
		  <!--  -->
	  </tr>
	  <?	}
	  ?>
	</TABLE>