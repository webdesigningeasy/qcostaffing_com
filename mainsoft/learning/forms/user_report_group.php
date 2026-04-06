<?
	$result = $request->getAttribute("result");
	
//var_dump($u_array);		
	$print = '';
	$email_print = '';
	$dont_print = '';

$pagetitle = "User Group Report";
$keyword = (isset($_REQUEST["keyword"])) ? $_REQUEST["keyword"] : "";
?>
<HTML>
<HEAD>
<TITLE><?=$pagetitle?></TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<?include_once 'inc/base_path.inc.php';?>
<link rel="stylesheet" type="text/css" href="../images/style.css">

<STYLE>
	
	@media print { 
		DIV.PAGEBREAK 
		{
			page-break-before: always
		}
	}

</STYLE>
<SCRIPT LANGUAGE="JavaScript">
<!--
function print_close(){
	window.print();
	self.close();
}

//-->
</SCRIPT>

</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0" <?if ($print && $dont_print==''){?>onload="print_close();"<?}?>>

<!------------------Top header Table Start here-------------------->

<?
	if (!$print)
	include_once 'inc/client_header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 <?if ($print) echo ''; else echo 'align="center"';?>>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<?
			if (!$print){
		?>
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/client_left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<?}?>
		<TD width="800" valign=top>
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="98%">					
					<!-- image tr start here -->
					<?if (!$print){?>	
					<tr>
						<td class="title"> &nbsp; <?=$pagetitle?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
							<SCRIPT LANGUAGE="JavaScript">
							<!--
								function checkSearch(){
									obj = document.search;
									if (obj.keyword.value == "")
									{
										alert("Enter First name Or Last name");
										obj.keyword.focus();
										return false;
									}
								}
							//-->
							</SCRIPT>
							<form name="search" method="post" action="main.php?do=creport&action=delete" onsubmit = "return checkSearch();">
							<table cellspacing="0" cellpadding="0" border="0" width="98%">
								<tr class="light_blue">
									<td>Search: &nbsp; <input type="text" name="keyword" value="<?=$keyword?>" class="style" style="width:150px"> &nbsp; <input type="submit" class="button" value=" Go ">  &nbsp; <input type="button" onclick="window.location='main.php?do=creport&action=delete&keyword='"  class="button" value="Clear"></td>
									<td></td>
								</tr>
							</table>
						</td>
					</tr>
					<?}?>
					
					<tr>
						<td align="center">
							<?=$result?>
			           </td>
		            </tr>
					<?//}else{?>
					<!-- <TR><TD align=center>There is no records in this condition!</TD></TR>
					<TR><TD align=center height="75"><input type="button" class="button" onclick="javascript:window.location='main.php?do=creport&action=home'" value="Go Back"></TD></TR> -->
					<?//}?>
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="../images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>



<!------------------second Table End here-------------------->

<?
	
	if (isset($_REQUEST['email']) && ($_REQUEST['email']=='excel' || $_REQUEST['email']=='pdf')){
?>
	<HTML>
	<BODY onload="document.email.submit();">
		<form name="email" action="learning/header.php" method="POST">
		<input type="hidden" name="email" value="<?=$_REQUEST['email']?>">
		<textarea name="export_title" style="display:none" readonly><?=$export_title?></textarea>
		<textarea name="export_fieldname" style="display:none"  readonly><?=serialize($export_fieldname)?></textarea>
		<textarea name="data" style="display:none" readonly><?=serialize($data)?></textarea>
	</form>
	</BODY>
	</HTML>
<?
	}
	
	if (!$print)
	include_once 'inc/client_footer.inc.php';
?>

</BODY>
</HTML>
<?
/*if ($print && $email_print == 'email'){
	$out1 = ob_get_contents();
	ob_end_clean();
	
	$from	= $_SESSION["client_facility_email"];	//'mohd@maqbool';
	$to		= $_SESSION["client_email_sessionid"].','.$_SESSION["client_facility_email"];	//$_SESSION["admin_email"];
	$subject  = "IMPORTANT – Following Competencies are Due ";
	$headers  = "MIME-Version: 1.0\r\n";
	$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
	$headers .= "From:$from";

	mail($to, $subject, $out1, $headers);
	echo '
	<SCRIPT LANGUAGE="JavaScript">
		alert("Your message has been send!");
		window.close();
	</SCRIPT>';
}*/
?>

