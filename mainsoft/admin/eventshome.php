<?
$msg=$request->getAttribute("message");
$events_info=$request->getAttribute("events_info");

?>
<HTML>
<HEAD>
<TITLE> Add Events </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">



<SCRIPT LANGUAGE="JavaScript">

	function addnew(){
		 window.location="main.php?do=events&action=insert";
	}
	function edit(id){
		if(id!=""){
			alert(id);
		 window.location="main.php?do=events&action=view&id=" + id;
	}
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
							<TD><font size="4">Events Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						   <td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 colspan=4 align=right><input type="button" value="New Events" class=button onclick="addnew()"></td>
						 </tr>
						
					</TABLE>
					 
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					  <tr>
					  <td  width="20%"><b>Title</b></td>
					  <td  width="50%"><b>Description</b></td>
					  <td><b>Edit<b></td>
					  <td><b>Delete<b></td>
					  <td><b>View Attachment<b></td>
					  </tr>
					
					<? if($events_info){
						foreach($events_info as $events_dto ){ 						
							$id=$events_dto->get_id();
							$name="download/".$events_dto->get_name();
							$events_dto->get_size();
							$events_dto->get_type();		
							$title=$events_dto->get_subject();
							$description=$events_dto->get_description();
							
				 ?>
		<tr>
	  <td align="left" width="20%"><?=substr($title,0,20);?></td>
	  <td align="left" width="50%"><?=substr($description,0,40);?>.....</td>
	 
  <td><input type="button" value="Edit" class=button onclick="javascript:window.location='main.php?do=events&action=view&id=<?=$id?>'"></td><td><input type="button" value="Delete" class=button onclick="javascript:window.location='main.php?do=events&action=delete&id=<?=$id?>'"></td>
  
  <td><input type="button" value="View Attachment"  onclick="javascript:window.open('<?=$name?>','','');" class=button></td>
  </tr>
				<?		
						}
					}
				?>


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

