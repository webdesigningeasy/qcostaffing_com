<?
	$result = $request->getAttribute("result");

	$id = $result->getid();
	$qid = $result->getqid();
	$q = $result->getq();
	$q1 = $result->getq1();
	$q2 = $result->getq2();
	$q3 = $result->getq3();
	$q4 = $result->getq4();
	$ans = $result->getans();   
?>
<HTML>
<HEAD>
<TITLE> Add Tutorial </TITLE>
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
							<TD><font size="4">Add Client Quiz...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					 <script language="javascript" type="text/javascript">
						<!--
						function CheckForm() {
							var doc = document.form;
							if (doc.q.value==""){
								alert("Enter Question");
								doc.q.focus();
								return false;
							}

							if (doc.q1.value==""){
								alert("Enter Option 1");
								doc.q1.focus();
								return false;
							}

							if (doc.q2.value==""){
								alert("Enter Option 2");
								doc.q2.focus();
								return false;
							}

							if (doc.q3.value==""){
								alert("Enter Option 3");
								doc.q3.focus();
								return false;
							}

							if (doc.q4.value==""){
								alert("Enter Option 4");
								doc.q4.focus();
								return false;
							}

							if (doc.ans.value==""){
								alert("Enter Right Answer");
								doc.ans.focus();
								return false;
							}
						}
						//-->
						</script>
						
                    <?if ($qid){?>
					<form action="main.php?do=ctutorial&action=quizupdate" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					
					<?}else{?>
					<form action="main.php?do=ctutorial&action=quizinsert" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="qid" value="<?=md5(uniqid(rand(), true));?>">
					<input type="hidden" name="id" value="<?=$id;?>">
					<?}?>
					
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
	                <tr>
	                  <td class="bgcolor"><b>Add Question :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="q" style="width:350;" value="<?=$q?>"></td>
	                </tr><tr>
	                  <td class="bgcolor"><b>Add Option 1 :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="q1" style="width:350;" value="<?=$q1?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Add Option 2 :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="q2" style="width:350;" value="<?=$q2?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Add Option 3 :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="q3" style="width:350;" value="<?=$q3?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Add Option 4 :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="q4" style="width:350;" value="<?=$q4?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Right Answer :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="ans" style="width:350;" value="<?=$ans?>"></td>
	                </tr>
					<TR>
							<TD align=center></TD>
							<TD>
							<?if ($qid){?>
								<INPUT TYPE="hidden" name="mode" value="update">
								<INPUT TYPE="hidden" name="id" value="<?=$id?>">
								<INPUT TYPE="hidden" name="qid" value="<?=$qid?>">
								<INPUT TYPE="submit" name="submit" value="Update" class="button">
							<?}else{?>
								<INPUT TYPE="submit" name="submit" value="Submit" class="button">
							<?}?>
							<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=staff&action=cancel'" class="button" class="button"></TD>
						</TR>
					
	                </table>
	                
					</form>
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

