<?
  $events_dto=$request->getAttribute("events");  
  $filename="";
  if(isset($events_dto)){
	 $id=$events_dto->get_id();
	 $title=$events_dto->get_subject();
	 $description=$events_dto->get_description();
	 if($events_dto->get_name()){
		$filename=$events_dto->get_name();
	 }
	 $action="update";
  }
  else{
	$id="";
	$title="";
	$description="Give Your events description here";
	$action="save";
	$filename="";
  }

?>

<HTML>
<HEAD>
<TITLE> Add Events </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">
<SCRIPT LANGUAGE="JavaScript">
  function showfile(name){ 	
	 url="download/" + name;
	 newwindow=window.open(url,'','');
	
 }

 function callcancel(){

   window.location="main.php?do=events&action=home";

 }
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
							<TD><font size="4">Add Events...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						<?if($filename!="") {?>
							<A href="#" onclick="showfile('<?=$filename?>');" >Existing Attachment</A></TD></TR>
						<?}?>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					 <script language="javascript" type="text/javascript">
						<!--
						function CheckForm() {
							var doc = document.form;
														
							if (doc.subject.value==""){
								alert("Subject must not be blank");
								doc.subject.focus();
								return false;
							}
							if (doc.description1.value==""){
								alert("Please enter description");
								doc.description1.focus();
								return false;
							}
							
						}
						//-->
						</script>
						
                    <?if(isset($msg) && $msg!="")  print $msg;?>
					<form action="main.php?do=events&action=<?=$action?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?=$id?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class="border">
	                <tr>
	                  <td class="bgcolor"><b>Subject :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="subject" style="width:350;" value="<?=$title?>">
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor">
					 <? if($filename!=""){?> 
					  <b>Change File :</b>
					 <?} else {?> 
					  <b>Attach File :</b>
					 <?}?>  
					  <font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="file" name="filedata" style="width:350;">
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor" valign=top><b>Description :</b><font color=red>*</font></td>
					  <td>&nbsp;</td>
					  </tr>
					  <tr><td class="bgcolor" height=22 colspan=2>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
					  <!--<textarea name="description" cols=42 rows=15><?=$description?></textarea>-->
					  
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
						<TD></TD>
							<TD>
							<INPUT TYPE="submit" name="submit" value="Submit" class="button">
							<INPUT TYPE="button" onclicK="javascript:callcancel();" name="cancel" value="Cancel" class="button">
							</TD>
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

