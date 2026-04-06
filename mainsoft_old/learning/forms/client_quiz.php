<?
	$tutorial = $request->getAttribute("tutorial");
	$quiz = $request->getAttribute("quiz");	
//	echo '<PRE>';
//	var_dump($tutorial->getdescription1());
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<style type="text/css">
<!--
.dragme{position:relative;}
-->
</style>

<script type="text/javascript">

var ie=document.all;
var nn6=document.getElementById&&!document.all;
var isdrag=false;
var x,y;
var dobj;

function movemouse(e)
{
  if (isdrag)
  {
    dobj.style.left = nn6 ? tx + e.clientX - x : tx + event.clientX - x;
    dobj.style.top  = nn6 ? ty + e.clientY - y : ty + event.clientY - y;
    return false;
  }
}

function selectmouse(e)
{
  var fobj       = nn6 ? e.target : event.srcElement;
  var topelement = nn6 ? "HTML" : "BODY";
  while (fobj.tagName != topelement && fobj.className != "dragme")
  {
    fobj = nn6 ? fobj.parentNode : fobj.parentElement;
  }
  //alert(fobj.style.width);
  if (fobj.className=="dragme")
  {
	  if (document.getElementById('set_val') && document.getElementById('set_val').value == 'T'){
		isdrag = true;
		dobj = fobj;
		tx = parseInt(dobj.style.left+0,10);
		ty = parseInt(dobj.style.top+0,10);
		x = nn6 ? e.clientX : event.clientX;
		y = nn6 ? e.clientY : event.clientY;
		document.onmousemove=movemouse;
		return false;
	  }
  }
}
document.onmousedown=selectmouse;
document.onmouseup=new Function("isdrag=false");
//  End -->

function view_detail(){
	document.getElementById("details").style.display = 'block';
	document.getElementById("find").style.display = 'block';
}
function close_detail(){
	document.getElementById("details").style.display = 'none';
	document.getElementById("find").style.display = 'none';
}
</script>
<script language="JavaScript">
<!--
var TRange=null

function findString (str) {
 if (parseInt(navigator.appVersion)<4) return;
 var strFound;
 if (navigator.appName=="Netscape") {

  // NAVIGATOR-SPECIFIC CODE

  strFound=self.find(str);
  if (!strFound) {
   strFound=self.find(str,0,1)
   while (self.find(str,0,1)) continue
  }
 }
 if (navigator.appName.indexOf("Microsoft")!=-1) {

  // EXPLORER-SPECIFIC CODE

  if (TRange!=null) {
   TRange.collapse(false)
   strFound=TRange.findText(str)
   if (strFound) TRange.select()
  }
  if (TRange==null || strFound==0) {
   TRange=self.document.body.createTextRange()
   strFound=TRange.findText(str)
   if (strFound) TRange.select()
  }
 }
 if (!strFound) alert ("String '"+str+"' not found!")
}
//-->
</script>
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->
<input type="hidden" id="set_val">
<div align="center" style="position:absolute;top:100; left:200;display:none;" id="details">

	<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=1 class="dragme" style="border-collapse:collapse;" bordercolor="#015DF4">
		<TR>
			<TD background="images/tab_bg.gif" height="18" align=center>
				<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 width="98%" class ="tab" onmouseover="document.getElementById('set_val').value = 'T'">
					<TR>
						<TD><FONT COLOR="white"><B><?=$tutorial->gettitle();?></B></FONT></TD>
						<TD align=right><IMG SRC="images/close_button.gif" WIDTH="15" HEIGHT="15" BORDER="0" ALT="" onclick="close_detail();"></TD>
					</TR>
				</TABLE>
			</TD>
		</TR>
		<TR>
			<TD valign=top align=center bgcolor="#FFFFFF">
				<TABLE CELLPADDING=5 CELLSPACING=0 BORDER=1 width="98%">
					<TR>
						<TD>
						<div style="width:650; height:450; overflow:auto;" class="text" onmouseover="document.getElementById('set_val').value = 'B'">
						<?=$tutorial->getdescription1()?></div></TD>
					</TR>
				</TABLE>
			</TD>
		</TR>
	</TABLE>	
</div>
<div align="center" style="position:absolute;top:10; left:45%;display:none;z-index:10;" id="find">
	<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=1 class="dragme" style="border-collapse:collapse;" bordercolor="#015DF4">
		<TR>
			<TD background="images/tab_bg.gif" height="18" align=center>
				<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 width="98%" class ="tab" onmouseover="document.getElementById('set_val').value = 'T'">
					<TR>
						<TD><FONT COLOR="white"><B> &nbsp; Find</B></FONT></TD>
						<TD align=right><IMG SRC="images/close_button.gif" WIDTH="15" HEIGHT="15" BORDER="0" ALT="" onclick="close_detail();"></TD>
					</TR>
				</TABLE>
			</TD>
		</TR>
		<TR>
			<TD valign=top align=center bgcolor="#FFFFFF">
				<TABLE CELLPADDING=5 CELLSPACING=0 BORDER=1 width="98%">
					<TR>
						<TD>
						<div style="overflow:auto;" class="text" onmouseover="document.getElementById('set_val').value = 'B'">
						<div align=center><nobr><form name="f1" action="" onSubmit="if(this.t1.value!=null && this.t1.value!='')findString(this.t1.value);return false"><input type="text" class="style" name=t1 value="" style="width:200;"> <input type="submit" name=b1 value=" Find " class="button"></form></nobr></div></div></TD>
					</TR>
				</TABLE>
			</TD>
		</TR>
	</TABLE>	
</div>
<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$tutorial->gettitle();?></td>
						<td class="title" align=right><input type="button" value="Tutorial Details" class="button" onclick="view_detail();"></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" colspan=2 class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
						<SCRIPT LANGUAGE="JavaScript">
						<!--
						function check_form()
							{
							var flag = false;
							for (var i=0;i < document.form.elements.length;i++)
								{
									var e = document.form.elements[i];
									if (e.type == "radio" && e.checked == true)
									{
										flag = true;
									}
								}
							if (!flag){
								alert("Please Select atleast one question");
								return false;
							}
						}
						//-->
						</SCRIPT>
						<form name="form" action="main.php?do=cforms&action=save" method="post" onsubmit="return check_form()">
						<input type="hidden" name="resultid" value="<?=md5(uniqid(rand(), true));?>">
						<input type="hidden" name="id" value="<?=$tutorial->getid();?>">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<?
								$j=1;
								$i=0;
								for ($i=0; $i<count($quiz); $i++){?>
								<tr>
									<td valign="top"><B><?=$j?>. <?=$quiz[$i]->getq();?></B>
									<blockquote>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq1();?>"><?=$quiz[$i]->getq1();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq2();?>"><?=$quiz[$i]->getq2();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq3();?>"><?=$quiz[$i]->getq3();?><BR>
										<input type="radio" name="selectquestion<?=$i?>" value="<?=$quiz[$i]->getq4();?>"><?=$quiz[$i]->getq4();?><BR>
									</blockquote>
									<input type="hidden" value="<?=$quiz[$i]->getqid();?>" name="qid<?=$i?>">
									</td> 
								</tr>
								<?
								$j++;	
								}?>
								<tr>
									<td align="center" height="25"><input type="hidden" name="size" value="<?=$i?>"><input type="submit" value="Submit" class="button"></td> 
								</tr>
							</table>
							</form>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>

