<?
	$staff_dto = $request->getAttribute("staffdto");

	if($staff_dto){
		$id = $staff_dto->get_id();
        $title = $staff_dto->get_title();
		$description = $staff_dto->get_description();
    }
	else{
		$id = "";
        $title = "";
		$description = "Give Your Site Content  Detail here";
	}
?>
<HTML>
<HEAD>
<TITLE> Add Staff </TITLE>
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
							<TD><font size="4">Add Company Members...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1></TD></TR>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					 <script language="javascript" type="text/javascript">
						<!--
						function CheckForm() {
							var doc = document.form;
							if (doc.title.value==""){
								alert("Enter Title");
								doc.title.focus();
								return false;
							}
						}
						//-->
						</script>
						
                    <?if ($id){?>
					<form action="main.php?do=staff&action=update" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<?}else{?>
					<form action="main.php?do=staff&action=insert" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<?}?>
					<input type="hidden" name="id" value="<?=md5(uniqid(rand(), true));?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class=border>
	                <tr>
	                  <td class="bgcolor"><b>Designation :</b><font color=red>*</font></td>
	                  <td width="85%"><input class="style" type="text" name="title" style="width:350;" value="<?=$title?>"></td>
	                </tr>
					<tr>
	                  <td class="bgcolor" height=22 valign=top><b>Description :</b><font color=red>*</font></td>
					  
	                </tr>
					<tr>
	                  <td colspan=4>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
						<!-- <textarea  name="description" cols="42" rows="15"><?//=$description?></textarea> -->

						<?
								include ("admin/fckeditor.php");

								$sBasePath = 'admin/';

								$oFCKeditor = new FCKeditor("description1") ;
								$oFCKeditor->BasePath = $sBasePath ;

								$oFCKeditor->Value = $description;
								$oFCKeditor->Create() ;
							?>
					  </td>
	                </tr>
					<TR>
							<TD align=center></TD>
							<TD>
							<?if ($id){?>
								<INPUT TYPE="hidden" name="mode" value="update">
								<INPUT TYPE="hidden" name="id" value="<?=$id?>">
								<INPUT TYPE="submit" name="submit" value="Update" class="button">
							<?}else{?>
								<INPUT TYPE="submit" name="submit" value="Submit" class="button">
							<?}?>
							<INPUT TYPE="button" name="cancel" value="Cancel" onclick="javascript:window.location='main.php?do=staff&action=cancel'" class="button" class="button"></TD>
						</TR>
					<?
                           /* //$sBasePath = getcwd() ;
							//$sBasePath = substr( $sBasePath, 0, strpos( $sBasePath, "_samples" ) ) ;

							$oFCKeditor = new FCKeditor('description') ;
							//$oFCKeditor->BasePath = $sBasePath ;

							$oFCKeditor->Value = "Some text" ;
							$oFCKeditor->Create() ;
							*/
						?>
					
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

