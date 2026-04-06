<?
if (isset($_REQUEST['type']) && ($_REQUEST['type'] == "F" || $_REQUEST['type']=="S" )){
	$formtype = $_REQUEST['type'];
}else{
	header("location:index.php");
}

$msg=$request->getAttribute("message");
$forms_array=$request->getAttribute("forms_array");

if ($formtype=="F")
	$hometitle = "Forms ";
else if ($formtype=="S")
	$hometitle = "Skills ";

	
?>
<HTML>
<HEAD>
<TITLE> <?=$hometitle?> Home </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
</HEAD>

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
							<TD><font size="4"><?=$hometitle?> Home...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<tr>
						    <td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 colspan=4 align=right><INPUT TYPE="button" class="button" value="New <?=$hometitle?>" onclick="document.type.submit();"></td>
						 </tr>
					</TABLE>
					 
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
					
					  <tr>
					  <td height=22 width="75%"><b>Title</b></td>
					  <td  colspan=2 align="center"><b>Action<b></td>
					  </tr>
					
					<? if($forms_array){
						
						foreach($forms_array as $form ){ 						
							$id = $form->getid();
							$name = "download/".$form->getfilename();	
							$title = $form->gettitle();
							$type = $form->gettypeform();
							
					?>
						<tr>
					  <td>
					  <?if ($form->getfilename()){?>
						<A HREF="<?=$name?>" target="_blank">
						<?}?><U><?=substr($title,0,40);?></U></A></td>
					  <td  colspan=2 align="center">
						<input type="button" class="button" value="Edit" onclick="window.location='main.php?do=forms&action=view&id=<?=$id?>&type=<?=$type?>';">
						<input type="button" class="button" value="Delete" onclick="window.location='main.php?do=forms&action=delete&id=<?=$id?>&type=<?=$type?>';">
						
				  </td>
				  </tr>
				<?		}
					?>
						
					<?
				  }  ?>
					<form name="type" action="main.php?do=forms&action=insert" method="post">
						<input type="hidden" name="typeform" value="<?=$formtype?>">
					</form>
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

