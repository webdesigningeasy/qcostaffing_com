<?
	if (isset($_REQUEST['type']) && ($_REQUEST['type'] == "F" || $_REQUEST['type']=="S" )){
		$type = $_REQUEST['type'];
	}else{
		header("location:index.php");
	}
  
  $msg=$request->getAttribute("message");
  $form = $request->getAttribute("forms");  
  
	$id		= $form->getid();
	$title	= $form->gettitle();
	$filename = $form->getfilename();
	$type = $form->gettypeform();
  
  if ($filename)
	$action	= "update";
  else
  	$action	= "save";

if ($type=="F")
	$hometitle = "Forms ";
else if ($type=="S")
	$hometitle = "Skills ";
?>


<HTML>
<HEAD>
<TITLE> Add <?=$hometitle?> </TITLE>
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
  window.location="main.php?do=forms&action=home";  
 }

</SCRIPT>
<script language="JavaScript" src="js/calendar.js" type="text/javascript"></script>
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
							<TD><font size="4">Add  <?=$hometitle?>...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						<?if($filename!="") {?>
												  
						 <A href="#" onclick="showfile('<?=$filename?>');"><B>Existing Attachment</B></A>
						</TD></TR>
						<?}?>
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					 <script language="javascript" type="text/javascript">
						<!--
						function CheckForm() {
							action = "<?=$action?>";
							var doc = document.form;
							
							if (doc.title.value==""){
								alert("Title field is required");
								doc.title.focus();
								return false;
							}
							if (action!="update"){
								if (doc.filedata.value==""){
									alert("File field is required");
									doc.filedata.focus();
									return false;
								}
							}
							
						}
						//-->
						</script>
						
                    <?if(isset($msg) && $msg!="")  print $msg;?>
					<form action="main.php?do=forms&action=<?=$action?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?=$id?>">
					<input type="hidden" name="typeform" value="<?=$type?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2">
	                <tr>
	                  <td class="bgcolor"><b>Title:</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="title" value="<?=$title?>" style="width:350;">
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor">
					  <?if($filename!="") {?>
					  <b>Change File:</b>
					   <?} else {?>
					  
					  <b>Attach File:</b>
					  <?}?>
					  
					  
					  <font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="file" name="filedata" style="width:350;">
					  </td>
	                </tr>
					<TR>
							<TD></TD>
							<TD><INPUT TYPE="submit" name="submit" value="Submit" class="button">
								<INPUT TYPE="button" name="cancel" onclick="callcancel();" value="Cancel" class="button">
								
							</TD>
						</TR>
	                </table>
	                <BR><BR>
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

