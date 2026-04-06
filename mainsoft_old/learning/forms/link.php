<?
$link_info = $request->getAttribute("link_info");
//echo "<pre>";
//var_dump($link_info);
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options Publication</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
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
<td width="3"></td>

<!-- second td start here -->
<TD width="575" valign="top" height="400">
	<TABLE cellspacing="0" cellpadding="0" border="0" width="100%">
		<!-- image tr start here -->
		<tr>
			<td class="menu" style="height:40;">Links</td>
		</tr>
		<!-- image tr end here -->
		<tr><td height="1" bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<!-- 2nd tr start here -->
		<tr>
			<td align="center">
				<table cellspacing="0" cellpadding="0" border="0" width="97%">
					<tr bgcolor="#5A75A0" height="22">
						<td class="white" width="35%"> &nbsp; <B>Links</B></td>
						<td class="white" width="65%"><B>Category</B></td>
					</tr>
				<?
					$i=0;
					foreach($link_info as $linkdto){
						$status = eregi('http://', $linkdto->get_url());
						if($status) 
							$url = $linkdto->get_url();
						else 
							$url = "http://".$linkdto->get_url();

						$r=$i%2;
						if ($r==0){
				?>
					<tr>
						<td class="blue_bg"><A HREF="<?=$url?>" target="_blank"><?=$linkdto->get_title()?></A></td>
						<td class="blue_bg"><?=$linkdto->get_category()?></td>
					</tr>
					<?}else{?>
					<tr>
						<td class="white_bg"><A HREF="<?=$url?>" target="_blank"><?=$linkdto->get_title()?></A></td>
						<td class="white_bg"><?=$linkdto->get_category()?></td>
					</tr>
					
				<?}
				$i++;
				}?>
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

