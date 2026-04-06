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
			<TD><A HREF="main.php?do=index&action=home" 
			onclick="if(document.images)document.images.home.src='images/home.gif'"
			onmouseover="if(document.images)document.images.home.src='images/home_o.gif'"
			onmouseout="if(document.images)document.images.home.src='images/home.gif'"
			><IMG SRC="images/home.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="home"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=index&action=content&id=about" 
			onclick="if(document.images)document.images.about.src='images/about.gif'"
			onmouseover="if(document.images)document.images.about.src='images/about_o.gif'"
			onmouseout="if(document.images)document.images.about.src='images/about.gif'"
			><IMG SRC="images/about.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="about"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=index&action=management" 
			onclick="if(document.images)document.images.management.src='images/management.gif'"
			onmouseover="if(document.images)document.images.management.src='images/management_o.gif'"
			onmouseout="if(document.images)document.images.management.src='images/management.gif'"
			><IMG SRC="images/management.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="management"></A></TD>
		</TR>
		<?if (isset($_SESSION["nurse_login_sessionid"]) && isset($_SESSION["nurse_fname_sessionid"]) && $_SESSION["nurse_login_sessionid"] !=""){
		}else{
			?>
		<TR>
			<TD height="25"><A HREF="main.php?do=register&action=account" 
			onclick="if(document.images)document.images.apply_online.src='images/apply_online.gif'"
			onmouseover="if(document.images)document.images.apply_online.src='images/apply_online_o.gif'"
			onmouseout="if(document.images)document.images.apply_online.src='images/apply_online.gif'"
			><IMG SRC="images/apply_online.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="apply_online"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=register&action=login" 
			onclick="if(document.images)document.images.nurse_sign_on.src='images/nurse_sign_on.gif'"
			onmouseover="if(document.images)document.images.nurse_sign_on.src='images/nurse_sign_on_o.gif'"
			onmouseout="if(document.images)document.images.nurse_sign_on.src='images/nurse_sign_on.gif'"
			><IMG SRC="images/nurse_sign_on.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="nurse_sign_on"></A></TD>
		</TR>
		<?} if ($login){?>
		<!-- <TR>
			<TD height="25"><A HREF="main.php?do=cforms&action=home" 
			onclick="if(document.images)document.images.client_tutorial.src='images/client_tutorial.gif'"
			onmouseover="if(document.images)document.images.client_tutorial.src='images/client_tutorial_o.gif'"
			onmouseout="if(document.images)document.images.client_tutorial.src='images/client_tutorial.gif'"
			><IMG SRC="images/client_tutorial.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="client_tutorial"></A></TD>
		</TR> -->
		<?}else{?>
		<!-- <TR>
			<TD height="25"><A HREF="main.php?do=clogin&action=home" 
			onclick="if(document.images)document.images.client_sign_on.src='images/client_sign_on.gif'"
			onmouseover="if(document.images)document.images.client_sign_on.src='images/client_sign_on_o.gif'"
			onmouseout="if(document.images)document.images.client_sign_on.src='images/client_sign_on.gif'"
			><IMG SRC="images/client_sign_on.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="client_sign_on"></A></TD>
		</TR> -->
		<?}?>
		<TR>
			<TD height="25"><A HREF="main.php?do=clientnews&action=home" 
			onclick="if(document.images)document.images.news.src='images/news.gif'"
			onmouseover="if(document.images)document.images.news.src='images/news_o.gif'"
			onmouseout="if(document.images)document.images.news.src='images/news.gif'"
			><IMG SRC="images/news.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="news"></A></TD>
		</TR>
		
		<TR>
			<TD height="25"><A HREF="main.php?do=facility&action=home" 
			onclick="if(document.images)document.images.facility_sign_on.src='images/facility_sign_on.gif'"
			onmouseover="if(document.images)document.images.facility_sign_on.src='images/facility_sign_on_o.gif'"
			onmouseout="if(document.images)document.images.facility_sign_on.src='images/facility_sign_on.gif'"
			><IMG SRC="images/facility_sign_on.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="facility_sign_on"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=index&action=content&id=jcaho" 
			onclick="if(document.images)document.images.jcaho1.src='images/jcaho1.gif'"
			onmouseover="if(document.images)document.images.jcaho1.src='images/jcaho1_o.gif'"
			onmouseout="if(document.images)document.images.jcaho1.src='images/jcaho1.gif'"
			><IMG SRC="images/jcaho1.gif" WIDTH="154" HEIGHT="33" name="jcaho1" BORDER="0" ALT=""></A></TD>
		</TR>
		
		<TR>
			<TD height="25"><A HREF="main.php?do=index&action=content&id=contact" 
			onclick="if(document.images)document.images.contact_us.src='images/contact_us.gif'"
			onmouseover="if(document.images)document.images.contact_us.src='images/contact_us_o.gif'"
			onmouseout="if(document.images)document.images.contact_us.src='images/contact_us.gif'"
			><IMG SRC="images/contact_us.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="contact_us"></A></TD>
		</TR>
		<?
		$nurse_login = false ;
		if (isset($_SESSION["nurse_login_sessionid"]) && isset($_SESSION["nurse_fname_sessionid"]) && $_SESSION["nurse_login_sessionid"] !="" && (isset($_REQUEST["do"]) && $_REQUEST["do"]!="index" || isset($_REQUEST["action"]) && $_REQUEST["action"]!="home")){
				$nurse_login = true;
			if ($_REQUEST["do"]!= "register" && $_REQUEST["action"]!="login"){

		?>
		<!-- <TR>
			<TD height="25"><A HREF="main.php?do=register&action=modify" 
			onclick="if(document.images)document.images.modify_profile.src='images/modify_profile.gif'"
			onmouseover="if(document.images)document.images.modify_profile.src='images/modify_profile_o.gif'"
			onmouseout="if(document.images)document.images.modify_profile.src='images/modify_profile.gif'"
			><IMG SRC="images/modify_profile.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="modify_profile"></A></TD>
		</TR> -->
		<TR>
			<TD height="25"><A HREF="main.php?do=changepassword&action=home" 
			onclick="if(document.images)document.images.changepassword.src='images/changepassword.gif'"
			onmouseover="if(document.images)document.images.changepassword.src='images/changepassword_o.gif'"
			onmouseout="if(document.images)document.images.changepassword.src='images/changepassword.gif'"
			><IMG SRC="images/changepassword.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="changepassword"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=clientforms&action=home#forms" 
			onclick="if(document.images)document.images.form_skills.src='images/form_skills.gif'"
			onmouseover="if(document.images)document.images.form_skills.src='images/form_skills_o.gif'"
			onmouseout="if(document.images)document.images.form_skills.src='images/form_skills.gif'"
			><IMG SRC="images/form_skills.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="form_skills"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=userskills&action=home" 
			onclick="if(document.images)document.images.skills.src='images/skills.gif'"
			onmouseover="if(document.images)document.images.skills.src='images/skills_o.gif'"
			onmouseout="if(document.images)document.images.skills.src='images/skills.gif'"
			><IMG SRC="images/skills.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="skills"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=clientschedule&action=home" 
			onclick="if(document.images)document.images.schedule.src='images/schedule.gif'"
			onmouseover="if(document.images)document.images.schedule.src='images/schedule_o.gif'"
			onmouseout="if(document.images)document.images.schedule.src='images/schedule.gif'"
			><IMG SRC="images/schedule.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="schedule"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=update_application&action=personal_data&step=personal_data" 
			onclick="if(document.images)document.images.update_application.src='images/update_application.gif'"
			onmouseover="if(document.images)document.images.update_application.src='images/update_application_o.gif'"
			onmouseout="if(document.images)document.images.update_application.src='images/update_application.gif'"
			><IMG SRC="images/update_application.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="update_application"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=update_application&action=languages" 
			onclick="if(document.images)document.images.language.src='images/language.gif'"
			onmouseover="if(document.images)document.images.language.src='images/language_o.gif'"
			onmouseout="if(document.images)document.images.language.src='images/language.gif'"
			><IMG SRC="images/language.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="language"></A></TD>
		</TR>
		<TR>
			<TD height="25"><A HREF="main.php?do=logout&action=nurse" 
			onclick="if(document.images)document.images.logout.src='images/logout.gif'"
			onmouseover="if(document.images)document.images.logout.src='images/logout_o.gif'"
			onmouseout="if(document.images)document.images.logout.src='images/logout.gif'"
			><IMG SRC="images/logout.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="logout"></A></TD>
		</TR>
		<?
			}
		}?>

		<?if ($login && !$nurse_login){?>
		<TR>
			<TD height="25"><A HREF="main.php?do=logout&action=nurse" 
			onclick="if(document.images)document.images.logout.src='images/logout.gif'"
			onmouseover="if(document.images)document.images.logout.src='images/logout_o.gif'"
			onmouseout="if(document.images)document.images.logout.src='images/logout.gif'"
			><IMG SRC="images/logout.gif" WIDTH="154" HEIGHT="19" BORDER="0" ALT="" name="logout"></A></TD>
		</TR>
		<?}?>


	</TABLE><BR>
	<TABLE CELLPADDING=0 CELLSPACING=0 BORDER=0 WIDTH="100%" ALIGN=CENTER>
	<TR><?//=$link?>
		<TD align=center><!-- <A HREF="test/"> --><A HREF="main.php?do=index&action=content&id=Online_Competency_Management_System&submenu=N"><IMG SRC="images/online_exam.gif" WIDTH="153" HEIGHT="64" BORDER="0" ALT=""></A></TD>
	</TR>
	<TR>
		<TD align=center height="60"><A HREF="http://www.jointcommission.org/CertificationPrograms/HealthCareStaffingServices/" target="_blank"><IMG SRC="images/jcaho_logo.gif" WIDTH="135" HEIGHT="47" BORDER="0" ALT=""></A></TD>
	</TR>
	</TABLE>