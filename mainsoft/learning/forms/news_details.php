<?
$newsdto = $request->getAttribute("news");
//var_dump($newsdto);
if ($newsdto->get_id()=="")
	header("location:index.php");
?>
<HTML>
<HEAD>
<TITLE>Quality Care Options</TITLE>
<META NAME="Generator" CONTENT="EditPlus">
<META NAME="Author" CONTENT="Quality Care Options">
<META NAME="Keywords" CONTENT="Quality Care Options">
<META NAME="Description" CONTENT="Quality Care Options">
<link rel="stylesheet" type="text/css" href="images/style.css">
</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">

<!------------------Top header Table Start here-------------------->

<?
	include_once 'inc/header.inc.php';
?>

<!------------------Top header Table End here-------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=780 ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				include_once 'inc/left.inc.php';
			?>
		</TD>
		<!--------------Nav TD End Here--------------------->
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
		<TD width="611" align=center valign=top>
			
			<BR>
			<TABLE cellspacing="0" cellpadding="0" border="0" width="95%">
					
					<!-- image tr start here -->
						
					<tr>
						<td class="title"><?=$newsdto->get_subject();?></td>
						<td class="title" align=right><?if ($newsdto->get_name()){?>
						<A HREF="download/<?=$newsdto->get_name()?>" target="_blank" class="attachment"><IMG SRC="images/attachment.gif" WIDTH="16" HEIGHT="16" BORDER="0" ALT=""> <B>View Attachment</B></A>
						<?}?>
						</td>
						
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" colspan=2 class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10" colspan=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center"  colspan=2>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top"><?=$newsdto->get_description();?></td> 
								</tr>
							</table>
							<BR><BR>
			           </td>
		            </tr>
					
	           </table>
			   <BR><BR>
		</TD>
		<TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

