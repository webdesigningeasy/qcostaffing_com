<?
	$filename = (isset($_REQUEST["s_inc"])) ? "forms/".$_REQUEST["s_inc"].".php" : "";
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
<head>
<TITLE>Quality Care Options</TITLE>
<?include_once 'inc/meta_header.inc.php';?>
<link rel="stylesheet" type="text/css" href="images/style.css">



</HEAD>

<BODY leftmargin="0" topmargin="0" marginheight="0" marginwidth="0">
<!-- Top header Table Start here -->

<?
	include_once 'inc/header.inc.php';
	
?>

<!------------------ Top header Table End here -------------------->

<!------------------Second Table Start here-------------------->

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH=100% ALIGN=CENTER>
	<TR>
		<!--------------Nav TD Start Here--------------------->
		<!-- <TD width="167" bgcolor="#206E98" height="350" align=center valign=top><BR>
			<?
				//include_once 'inc/left.inc.php';
			?>
		</TD> -->
		<!--------------Nav TD End Here--------------------->
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
		<TD valign=top class="software_content">
			<?

				if ($filename && file_exists($filename)){
					include_once $filename;
				}
			?>
			<BR><BR>
		</TD>
		<!-- <TD width="1"><IMG SRC="images/spacer.gif" WIDTH="1" HEIGHT="1" BORDER="0" ALT=""></TD> -->
	</TR>
</TABLE>

<!------------------second Table End here-------------------->

<?
	include_once 'inc/footer.inc.php';
?>

</BODY>
</HTML>

