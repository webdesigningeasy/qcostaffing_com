
<?
$msg=$request->getAttribute("message");
$link_info=$request->getAttribute("link_info");

?>
<HTML>
<HEAD>
<TITLE> Link Home </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">



<SCRIPT LANGUAGE="JavaScript">
  function calledit(id){
	if(id!=""){		
	 window.location="main.php?do=link&action=view&id=" + id;
	}
 }
  function calldelete(id){
	if(id!=""){		 
	 window.location="main.php?do=link&action=delete&id=" + id;
	}
 }

 function openpage(url){
   mywindow=window.open(url,'','');

 }

</SCRIPT></HEAD>

<BODY topmargin=0 leftmargin=0 marginwidth=0 marginheight=0>
<!-----------FRIST TABEL STRAT HERE----------------->

<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780>
	<TR>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<!-------------------Main Td Start here----------------------->
		<TD WIDTH=760 valign=top align=center>
		<?include_once "inc/admintop.inc.php"; ?>
		<?include_once "inc/adminnav.inc.php";?>
			<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=760 height=300>
				<TR>
					<TD valign=top align=center>
					
					<!------------MIDDLE TABEL START HERE---------------->
					<TABLE CELLPADDING=2 CELLSPACING=3 BORDER=0 width="98%">
						<TR>
							<TD><font size="4">Link Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						     <td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 colspan=4 align=right><INPUT TYPE="button" class="button" value="New Link" onclick="javascript:window.location='main.php?do=link&action=insert'"></td>
						 </tr>
					</TABLE>
					 
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					  <tr>
					  <td height=22 ><b>Title</b></td>
					  <td width="350"><b>Category</b></td>
					  <td  colspan=2 align="center"><b>Action<b></td>
					  </tr>
					
					<? if($link_info){
						foreach($link_info as $link_dto ){ 						
							$id=$link_dto->get_id();													
							$title=$link_dto->get_title();
							$url=$link_dto->get_url();
							$category=$link_dto->get_category();
							
				 ?>
						<tr>
					  <td><A  href="#" onclick="openpage('<?=$url?>');"><?=substr($title,0,20);?></A></td>
					  <td><?=substr($category,0,50);?>.....</td>
					  <td  colspan=2 align="center">
						<input type="button" class="button" value="Edit" onclick="javascript:calledit('<?=$id?>');">
						<input type="button" class="button" value="Delete" onclick="javascript:calldelete('<?=$id?>');">						
				  </td>
				  </tr>
				<?		}}  ?>


					</table>
                   
					
				</TD>

				</TR>

			</TABLE>
            <?include "inc/adminfooter.inc.php"; ?>
		</TD>
		<!-------------------Main Td start here----------------------->
		<TD WIDTH=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD WIDTH=8 BGCOLOR="#93B0C0"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>

	</TR>
</TABLE>

<!-----------FRIST TABEL END HERE----------------->

</BODY>
</HTML>

