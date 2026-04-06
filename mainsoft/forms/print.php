<link rel="stylesheet" href="images/style.css" type="text/css">
<?
	$body = $request->getAttribute("body");
?>

<HTML>
<HEAD>
<TITLE>Print This Page</TITLE>
<META NAME="Author" CONTENT="">
<META NAME="Keywords" CONTENT="">
<META NAME="Description" CONTENT="">
</HEAD>

<BODY onload="window.print();">
<TABLE width="600" align=center>
	<TR>
		<TD><?=stripslashes($body)?></TD>
	</TR>
</TABLE>
</BODY>
</HTML>
