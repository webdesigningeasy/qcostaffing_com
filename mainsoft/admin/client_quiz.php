<?
	$msg=$request->getAttribute("message");
	$result = $request->getAttribute("result");
	$quiz = $request->getAttribute("quiz");
?>

<HTML>
<HEAD>
<TITLE> Quiz </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
<!--
function delete_action(path){
	var status = window.confirm("Are you sure? \n you want to delete");
	if (status){
		window.location=path;
	}
}
//-->
</SCRIPT>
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
							<TD><font size="4">Client Quiz...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD></TR>
						
						<tr>
							<td><font color="red"> <?if(isset($msg) && $msg!="")  print $msg;?></font></td>
							<td class=red height=22 align=right><INPUT TYPE="button" class="button" value="Add New Question" onclick="javascript:window.location='main.php?do=ctutorial&action=quizinsert&id=<?=$result->getid()?>'"></td>
						 </tr>
					</TABLE>
					<TABLE border=1 bordercolor="#C2D2D8" cellPadding=0 cellSpacing=0 width="97%" align=center style="border-collapse:collapse;padding:2 2 2 ;">
						   <tr>
						      <td height=22 colspan=6><B><?=$result->gettitle()?></B></td>
						  </tr>
						  <tr>
						      <td height=22 ><B>Question</B></td>
						      <td height=22 ><B>Quiz1</B></td>
						      <td height=22 ><B>Quiz2</B></td>
						      <td height=22 ><B>Quiz3</B></td>
						      <td height=22 ><B>Quiz4</B></td>
						      <td height=22 ><B>Right Answer</B></td>
						      <td align=center><B>Action</B></td>
						  </tr>

						  <?
						  if($result && $quiz){
							  foreach($quiz as $form){?>
						  <tr>
						      <td height=22 valign=top><?=$form->getq()?></td>
						      <td height=22 valign=top><?=$form->getq1()?></td>
						      <td height=22 valign=top><?=$form->getq2()?></td>
						      <td height=22 valign=top><?=$form->getq3()?></td>
						      <td height=22 valign=top><?=$form->getq4()?></td>
						      <td height=22 valign=top><?=$form->getans()?></td>
						      
						      <td align=center valign=top nowrap><B><input type="button" class="button" value="Edit" onclick="javascript:window.location='main.php?do=ctutorial&action=quizupdate&qid=<?=$form->getqid()?>'"> &nbsp; <input type="button" class="button" value="Delete" onclick="delete_action('main.php?do=ctutorial&action=quizdelete&id=<?=$form->getid()?>&qid=<?=$form->getqid()?>')"></B></td>
						  </tr>
						  <?	}
						  }?>
						</TABLE>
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