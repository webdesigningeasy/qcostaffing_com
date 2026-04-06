<?include_once 'inc/gotohome.php';?>
<?
$events_array = $request->getAttribute("events_array");
$publication_array = $request->getAttribute("publication_array");
$news_info=$request->getAttribute("news_info");
$sitecontent_dto=$request->getAttribute("sitecontent_dto");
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
sdfdsfdsfdsfsd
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
			<TABLE  CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
				<TR>
					<TD valign=top align=center>
						<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
							<TR>
								<TD><IMG SRC="images/main1.jpg" WIDTH="410" HEIGHT="115" BORDER="0" ALT=""></TD>
							</TR>
							<TR>
								<TD style="background:url('images/main2.jpg') no-repeat;width:410px;height:104px;"><div style="padding-left:250px;padding-top:35px;"><A HREF="main.php?do=index&action=content&id=about"><IMG SRC="images/learn_more.gif" WIDTH="118" HEIGHT="30" BORDER="0" ALT="Learn More"></A></div></TD>
							</TR>
						</TABLE>
					</TD>
					<TD valign=top align=center>
						<?include_once("inc/right.inc.php")?>
					</TD>
				</TR>
				<TR>
					<TD height=1 colspan=2><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
				</TR>
				<TR>
					<TD height=2 colspan=2 bgcolor="#CCCCCC"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD>
				</TR>
			</TABLE>
			<TABLE cellpadding=0 cellspacing=0 border=0 width="97%">
				<TR>
					<TD height="40"><FONT SIZE="4" COLOR="#206E98" face="Times new roman"><I><B><?=$sitecontent_dto->get_title()?></B></I></FONT></TD>
				</TR>
				<TR>
					<TD class="line_height"><?=$sitecontent_dto->get_description()?></TD>
				</TR>
			</TABLE><BR>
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

