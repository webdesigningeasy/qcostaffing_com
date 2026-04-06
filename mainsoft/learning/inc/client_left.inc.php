<?
	$login = false;
	$link = "main.php?do=clogin&action=home";
	if (isset($_SESSION["client_login_sessionid"]) && isset($_SESSION["client_fname_sessionid"]) && $_SESSION["client_code"] !=""){
		$login = true;
		$link = "main.php?do=cforms&action=home";
	}
?>

<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="90%" ALIGN=CENTER>
		<TR>
			<TD><A HREF="<?=$link?>" 
			onclick="if(document.images)document.images.home.src='../images/home.gif'"
			onmouseover="if(document.images)document.images.home.src='../images/home_o.gif'"
			onmouseout="if(document.images)document.images.home.src='../images/home.gif'"
			><IMG SRC="../images/home.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="home"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=cindex&action=management" 
			onclick="if(document.images)document.images.management.src='../images/management.gif'"
			onmouseover="if(document.images)document.images.management.src='../images/management_o.gif'"
			onmouseout="if(document.images)document.images.management.src='../images/management.gif'"
			><IMG SRC="../images/management.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="management"></A></TD>
		</TR>
		
		<TR>
			<TD height="25"><A HREF="main.php?do=cindex&action=content&id=jcaho" 
			onclick="if(document.images)document.images.jcaho.src='../images/jcaho.gif'"
			onmouseover="if(document.images)document.images.jcaho.src='../images/jcaho_o.gif'"
			onmouseout="if(document.images)document.images.jcaho.src='../images/jcaho.gif'"
			><IMG SRC="../images/jcaho.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="jcaho"></A></TD>
		</TR>
		
		<TR>
			<TD height="25"><A HREF="main.php?do=cindex&action=content&id=contact" 
			onclick="if(document.images)document.images.contact_us.src='../images/contact_us.gif'"
			onmouseover="if(document.images)document.images.contact_us.src='../images/contact_us_o.gif'"
			onmouseout="if(document.images)document.images.contact_us.src='../images/contact_us.gif'"
			><IMG SRC="../images/contact_us.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="contact_us"></A></TD>
		</TR>

		<?if ($login){?>
		<TR>
			<TD height="25"><A HREF="main.php?do=logout&action=client" 
			onclick="if(document.images)document.images.logout.src='../images/logout.gif'"
			onmouseover="if(document.images)document.images.logout.src='../images/logout_o.gif'"
			onmouseout="if(document.images)document.images.logout.src='../images/logout.gif'"
			><IMG SRC="../images/logout.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="logout"></A></TD>
		</TR>
		<?}?>


	</TABLE><BR>
	<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR>
		<TD align=center><IMG SRC="../images/powered.gif" WIDTH="145" HEIGHT="62" BORDER="0" ALT=""></TD>
	</TR>
	<TR>
		<TD align=center height="60"><A HREF="http://www.jointcommission.org/CertificationPrograms/HealthCareStaffingServices/" target="_blank"><IMG SRC="../images/jcaho_logo.gif" WIDTH="135" HEIGHT="47" BORDER="0" ALT=""></A></TD>
	</TR>
	</TABLE>