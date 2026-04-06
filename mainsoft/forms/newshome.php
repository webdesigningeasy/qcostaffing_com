<?include_once 'inc/gotohome.php';?>
<?
$sitecontent_dto = $request->getAttribute("sitecontent_dto");
$news_info=$request->getAttribute("news_info");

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
						<td class="title"><?=$sitecontent_dto->get_title();?></td>
					</tr>
					<!-- image tr end here -->
					<tr><td height="2" class="blue-line"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<tr><td height="10"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></td></tr>
					<!-- 2nd tr start here -->
					<tr>
						<td align="center">
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<tr>
									<td valign="top"><?=$sitecontent_dto->get_description();?></td> 
								</tr>
							</table>
							<BR><BR>
							<table cellspacing="0" cellpadding="0" border="0" width="97%">
								<? if($news_info){
									foreach($news_info as $news_dto ){ 
								?>
								<tr>
									<td valign="top">
									<A HREF="main.php?do=clientnews&action=view&id=<?=$news_dto->get_id();?>" class="newstitle"><B><?=$news_dto->get_subject();?></B></A><BR>
									<?if ($news_dto->get_uploadedby()){?>
									<FONT COLOR="#808080">Uploaded by: <?=$news_dto->get_uploadedby();
									}?>
									</font>
									<?if ($news_dto->get_uploaded_date()){?>
									<FONT COLOR="#808080">Date Uploaded: <?=$news_dto->get_uploaded_date();
									}?></FONT>
									<BR><BR>
									<?=substr($news_dto->get_description(),0,250);?>
									</td> 
								</tr>
								<tr><td><A HREF="main.php?do=clientnews&action=view&id=<?=$news_dto->get_id();?>" class="fullstory">[Read Full Story]</A></td></tr>
								 
								<tr><td><HR size=1></td></tr>
									<?}
								}?>
							</table>
							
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

