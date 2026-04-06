<?
$publication_array = $request->getAttribute("publication_array");

if ($publication_array->get_id()=="")
	header("location:index.php");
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
			<td class="menu" style="height:40;"><?=$publication_array->get_subject();?></td>
			<?if ($publication_array->get_name()){?>
			<td valign=bottom nowrap><IMG SRC="images/attachment_icon.gif" WIDTH="12" HEIGHT="13" BORDER="0" ALT=""> <A HREF="download/<?=$publication_array->get_name()?>" target="new"><FONT COLOR="#8B0000">Download</FONT></A></A></td><?}?>
		</tr>
		<!-- image tr end here -->
		<tr><td height="1" colspan=2 bgcolor="#DADADA"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
		<!-- 2nd tr start here -->
		<tr>
			<td align="center" colspan=2>
				<table cellspacing="0" cellpadding="0" border="0" width="97%">
					<tr>
						<td><?=$publication_array->get_description();?></td>
					</tr>
				</table><BR>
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

