<?
	
	$login_array = $request->getAttribute('login_array');
	//var_dump($login_array);exit;
	//echo '<pre>';var_dump($_SESSION);
?>

<div id="wrap">
        	<div id="header">
            	<div id="header_top">
                	<div id="left">
                    	<div id="logo">
                			<a href="index.php" style="background: none; border: none;" ><img src="../images/design/qco-logo.jpg" alt="Quality Care Options logo" /></a>
                		</div><!--logo-->
                    </div><!--left-->
                    
                    <div id="right">
                    	<div id="nro">
                        	<div class="headline">6.5 Ways Temporary Healthcare Staffing Saves You Money! <br /><a href="#" onclick="signup();">Download Now</a></div>

						</div><!--nro-->
                        
                        <div id="phone">
                        	215-491-5900
                        </div><!--phone-->    
                        
                        <div id="signupbox">
                        	<a href="#" onclick="closesignup();"><img src="../images/design/close.gif" alt="close" width="23" height="20" /></a>Enter your email address:
                            <form class="contact" action="../index.php?page=home" method="post" name="nro">
                            <input name="email_address" id="email_address" type="text" class="signupemail" />
                            <label class="error red" for="email_address" id="email_address_error">This field is required.<br /></label>
                            <label class="error red" for="email_address" id="email_address_error2">Invalid email.<br /></label>

                            <input name="nro" class="button_nro" type="submit" value="Go"  style="width: 40px;"/>
                            </form>
                    	</div><!--signupbox-->
                	</div><!--right-->
                </div><!--header_top-->
				
				<div id="header_bottom">
            		<div id="navigation">
                		<ul class="sf-menu">
						<li><a class="active " href="../index.php?page=home">Home</a></li><li class=""><a class="sf-with-ul " href="../index.php?page=why-qco">Why QCO?</a><ul><li class=" no_border_top"><a class=" no_border_top" href="../index.php?page=about-us">About Us</a></li><li class=""><a class="" href="../index.php?page=complete-credential-guarantee">Complete Credential Guarantee</a></li><li class=""><a class="" href="../index.php?page=joint-commission-certification">Joint Commission Certification</a></li><li class=""><a class="" href="../index.php?page=management-team">Management Team</a></li></ul></li><li class=""><a class="sf-with-ul " href="../index.php?page=how-we-work">How We Work</a><ul><li class=" no_border_top"><a class=" no_border_top" href="../index.php?page=statcare-priority-placement-service">StatCare Priority Placement Service</a></li><li class=""><a class="" href="../index.php?page=staff-ahead-proactive-staffing-program">Staff Ahead Proactive Staffing Program</a></li><li class=""><a class="" href="../index.php?page=carematch-healthcare-professional-matching-system">CareMatch Healthcare Professional Matching System</a></li><li class=""><a class="" href="../index.php?page=performance-improvement-planning">Performance Improvement Planning</a></li><li class=""><a class="" href="../index.php?page=carecheck-follow-up-call">CareCheck Follow-Up Call</a></li></ul></li><li class=""><a class="sf-with-ul " href="../index.php?page=our-super-staff">Our Super Staff&trade;</a><ul><li class=" no_border_top"><a class=" no_border_top" href="../index.php?page=we-love-our-staff-loyalty-incentive-program">We Love Our Staff! Loyalty Incentive Program</a></li><li class=""><a class="" href="../index.php?page=qco-job-opportunity-alerts">QCO Job Opportunity Alerts</a></li><li class=""><a class="" href="../index.php?page=current-openings">Current Openings</a></li></ul></li><li><a class="" href="../index.php?page=testimonials">Testimonials</a></li><li class=""><a class="sf-with-ul " href="../index.php?page=resources">Resources</a><ul><li class=" no_border_top"><a class=" no_border_top" href="../index.php?page=competency-management-system">Competency Management System</a></li><li class=""><a class="" href="../index.php?page=email-archives">Email Archives</a></li><li class=""><a class="" href="../index.php?page=industry-links">Industry Links</a></li><li class=""><a class="" href="../index.php?page=webinars">Webinars</a></li></ul></li><li class=""><a class="sf-with-ul " href="../index.php?page=news-and-events">News & Events</a><ul><li class=" no_border_top"><a class=" no_border_top" href="../index.php?page=press-releases">Press Releases</a></li><li class=""><a class="" href="../index.php?page=upcoming-events">Upcoming Events</a></li></ul></li><li><a class=" no_border" href="../index.php?page=contact-us">Contact Us</a></li>	</ul>                	</div><!--navigation-->
                <div id="utility">
                		<ul class="sf-menu2">
						<?
							if (isset($_SESSION["nurse_login_sessionid"], $_SESSION["nurse_sessionid"]) && $_SESSION["nurse_sessionid"] && $_SESSION["nurse_login_sessionid"]){
						?>
							<!-- <li class="current"><a class="" href="#">My Account</a>
								<ul>
									<li class=""><a class=" no_border_top" href="main.php?do=clientforms&action=home">Take Test</a></li>
									<li class=""><a class="" href="main.php?do=userskills&action=home">Skills Assessment</a></li>
									<li class=""><a class="" href="main.php?do=clientforms&action=home">Print Forms</a></li>
									<li class=""><a class="" href="main.php?do=clientschedule&action=home">Enter Availability</a></li>
									<li class=""><a class="" href="main.php?do=update_application&action=personal_data&step=personal_data">Update Application</a></li>
									<li class=""><a class="" href="main.php?do=update_application&action=languages">Languages</a></li>
									<li class=""><a class="" href="main.php?do=changepassword&action=home">Change Password</a></li>
								</ul>
							</li> -->
							<li class="current"><a class="" href="main.php?do=logout&action=nurse">Logout</a></li>
						<?
							}else{
						?>
							<li class="current"><a class="" href="main.php?do=register&action=login">Super Staff Login</a></li>
							<li class="current"><a class=" no_border" href="../index.php?page=apply-online">Apply Online</a></li>
						<?}?>
							</ul>                	</div><!--utility-->
                </div><!--header_bottom-->
            </div><!--header-->
            	
			<?
				if (isset($_SESSION["nurse_login_sessionid"], $_SESSION["nurse_sessionid"]) && $_SESSION["nurse_sessionid"] && $_SESSION["nurse_login_sessionid"]){
			?>
			<div class="subnavigation">
				<ul>
					<li class=""><a class=" no_border_top" href="main.php?do=clientforms&action=home">Take Test</a></li>
					<li class=""><a class="" href="main.php?do=userskills&action=home">Skills Assessment</a></li>
					<li class=""><a class="" href="main.php?do=clientforms&action=home">Print Forms</a></li>
					<li class=""><a class="" href="main.php?do=clientschedule&action=home">Enter Availability</a></li>
					<li class=""><a class="" href="main.php?do=update_application&action=personal_data&step=personal_data">Update Application</a></li>
					<li class=""><a class="" href="main.php?do=update_application&action=languages">Languages</a></li>
					<li class=""><a class="" href="main.php?do=changepassword&action=home">Change Password</a></li>
				</ul>
			</div>
			<?}?>
<div id="content">
			