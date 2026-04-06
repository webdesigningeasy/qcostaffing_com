<?
  $link_dto=$request->getAttribute("link");  
  if(isset($link_dto)){
	 $id=$link_dto->get_id();
	 $title=$link_dto->get_title();
	 $category=$link_dto->get_category();
	 $url=$link_dto->get_url();
	 $action="update"; 

  }
  else{
	$id="";
	$title="";
	$url="http://";
	$category="Give Your Link Category here";
	$action="save";
			
  }

?>


<HTML>
<HEAD>
<TITLE> Add Link </TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
<link rel="stylesheet" href="images/admin_style.css" type="text/css">

 <script language="javascript" type="text/javascript">
		
	function CheckForm() {
		var doc = document.form;
		
		if (doc.title.value==""){								
			doc.title.focus();
			return false;
		}
		if (doc.url.value==""){								
			doc.url.focus();
			return false;
		}
		if (doc.category.value==""){								
			doc.category.focus();
			return false;
		}
		return true;
	}
			

function showfile(name){ 	
	 url="download/" + name;
	 newwindow=window.open(url,'','');
	
 }

 function callcancel(){

  window.location="main.php?do=link&action=home";
  
  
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
							<TD><font size="4">Add Link...</font></TD>
							<TD align=right></TD>
						</TR>
						<TR><TD colspan=2 bgcolor="#C2D2D8" height=1>
						
												  
						
						</TD></TR>
						
						<TR><TD colspan=2></TD></TR>
					</TABLE>
					
						
                    <?if(isset($msg) && $msg!="")  print $msg;?>
					<form action="main.php?do=link&action=<?=$action?>" name="form" method="post" onsubmit="return CheckForm();" enctype="multipart/form-data">
					<input type="hidden" name="id" value="<?=$id?>">
					<table width="97%" border="0" cellspacing="1" cellpadding="2" class="border">
	                <tr>
	                  <td class="bgcolor"><b>Title :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="title" value="<?=$title?>" style="width:350;">
					  </td>
	                </tr>
					<tr>
	                  <td class="bgcolor"><b>URL :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="url" value="<?=$url?>" style="width:350;">
					  </td>
	                </tr>

					<tr>
	                  <td class="bgcolor"><b>Category :</b><font color=red>*</font></td>
	                  <td width="85%">
					  <input class="style" type="text" name="category" value="<?=$category?>" style="width:350;">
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

