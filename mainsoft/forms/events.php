<?
$events_array = $request->getAttribute("events_array");
?>

<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
<SCRIPT LANGUAGE="JavaScript">
  function showfile(name){ 	
	 url="download/" + name;
	 newwindow=window.open(url,'','');
	
 }
</SCRIPT>
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">
	<!-- header table start here -->
	<?
		include_once 'inc/header.inc.php';
	?>

	<!-- header links start here -->
	<?
		include_once 'inc/nav.inc.php';
	?>

	<!-- Left inc included here-->
	<?
		include_once 'inc/left.inc.php';
	?>
	
	<!-- Main  included here-->
	<td width="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td>


<!-- second td start here -->
<TD width="575" valign="top" height=400>
	<TABLE cellspacing="0" cellpadding="0" border="0" width="100%">
		<!-- image tr start here -->
		<tr>
			<td class="menu" style="height:40;">Future Events ::</td>
		</tr>
		<!-- image tr end here -->
		<tr><td height="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<!-- 2nd tr start here -->
		<tr>
			<td align="center">
				<table cellspacing="0" cellpadding="0" border="0" width="97%">
			<?
				$i=0;
				foreach($events_array as $eventsdto){
					$r=$i%2;
					if ($r==1){
			?>
					<tr>
						<td valign="top" class="blue_bg" width="98%"><A HREF="main.php?do=index&action=events&id=<?=$eventsdto->get_id()?>"><?=$eventsdto->get_subject();?></A></td> 
						<td valign="top" class="blue_bg"><? if($eventsdto->get_name()){?><A href="#" onclick="showfile('<?=$eventsdto->get_name()?>');" ><IMG SRC="images/attachment_icon.gif" WIDTH="12" HEIGHT="13" BORDER="0" ALT="">&nbsp;<FONT COLOR="#8B0000">Download</FONT></A><?}?></td> 
					</tr>

					<?}else{?>
					<tr>
						<td valign="top" class="white_bg" width="98%"><A HREF="main.php?do=index&action=events&id=<?=$eventsdto->get_id()?>"><?=$eventsdto->get_subject();?></A></td> 
						<td valign="top" class="white_bg"><? if($eventsdto->get_name()){?><A href="#" onclick="showfile('<?=$eventsdto->get_name()?>');" ><IMG SRC="images/attachment_icon.gif" WIDTH="12" HEIGHT="13" BORDER="0" ALT="">&nbsp;<FONT COLOR="#8B0000">Download</FONT></A><?}?></td> 
					</tr>
				   
			<?}
			$i++;
			}?>
			
				</table>
			</td>
		</tr>
	</table>
	</td>
	</tr>
		<!-- 2nd tr end here -->
</TABLE>
</TD>
<!-- second td end here -->
</TR>
</TABLE>
			
	
	<!-- footer table start here -->
	<?
		include_once 'inc/footer.inc.php';
	?>
	<!-- footer table end here -->
</BODY>
</HTML>

