<?
  $sitecontent_dto=$request->getAttribute("sitecontent");  
  if(isset($sitecontent_dto)){
	 $id=$sitecontent_dto->get_id();
	 $title=$sitecontent_dto->get_title();
	 $description=$sitecontent_dto->get_description();
	 $name_id=$sitecontent_dto->get_name_id();
	 $action="update"; 

  }
  else{
	$id="";
	$title="";
	$name_id="";
	$description="Give Your Site Content  Detail here";
	$action="save";
			
  }

?>


<HTML>
<HEAD>
<TITLE> Add Site Content </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">

 <script language="javascript" type="text/javascript">
		
	function CheckForm() {
		var doc = document.form;
		
		if (doc.title.value==""){
			alert("Title is required");
			doc.title.focus();
			return false;
		}
		if (doc.name_id.value==""){
			alert("Name is required");
			doc.name_id.focus();
			return false;
		}
		if (doc.description1.value==""){
			alert("Decsription is required");
			doc.description1.focus();
			return false;
		}
		return true;
	} 


 function callcancel(){

  window.location="main.php?do=sitecontent&action=home";
  
  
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
							<TD><font size="4">Add Site Content...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						
												  
						
						</TD></TR>
						
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					
						
                    <?if(isset($msg) && $msg!="")  print $msg;?>
					<form action="main.php?do=sitecontent&action=<?=$action?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?=$id?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class="border">
	                <tr>
	                  <td class="bgcolor"><b>Title :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="title" value="<?=$title?>" style="width:350;">
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>Name :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="name_id" value="<?=$name_id?>" style="width:350;" <?if($name_id) echo "readonly";?>>
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor" height=22 colspan=4><b>Description :</b><font color=red>*</font></td>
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
							<TD></TD>
							<TD><INPUT TYPE="submit" name="submit" value="Submit" class="button">
								<INPUT TYPE="button" name="cancel" onclick="callcancel();" value="Cancel" class="button">
								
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

