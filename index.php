<?php


	$page = $_GET['page'];
	
	if(!$page){
	$page = 'home';	
	}
	include('includes/show_page.inc.php');
	include('includes/sq2_forms/inc/nro.inc.php');
	include('includes/videos/inc/videos.inc.php');
		
	//-------- Load form processors --//
		if(stristr($page, '-')){
			$new_page = str_replace('-','_', $page);	
		}else{
			$new_page = $page;
		}
		
		if(file_exists('includes/sq2_forms/inc/form_'.$new_page.'.inc.php')){
			include('includes/sq2_forms/inc/form_'.$new_page.'.inc.php');
		}
	//-------- Load form processors --//
	
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="en" lang="en">
	<head>
		<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />

		<?php
			echo'
                <meta name="description" content="'.$page_description.'" />
                <meta name="keywords" content="'.$page_keywords.'" />
                <title>'.$page_title.'</title>
				';
        ?>      
        
        <link rel="shortcut icon" href="images/favicon.ico" />
        
        <link rel="stylesheet" type="text/css" href="css/qco.css" />
        <link rel="stylesheet" type="text/css" href="css/dropdown.css" />
        
        <script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
		<script type="text/javascript">jQuery.ajaxSettings.traditional = true;</script>
        <script type="text/javascript" src="js/jquery-ui-1.7.2.custom.min.js"></script>
        <script type="text/javascript" src="js/jquery-cycle.js"></script>

		<script type="text/javascript" src="https://use.typekit.com/arl5ukb.js"></script>
		<script type="text/javascript">try{Typekit.load();}catch(e){}</script>
        
        <script type="text/javascript" src="js/supersubs.js"></script>
        <script type="text/javascript" src="js/superfish.js"></script>

		<?php
			include('includes/scripts.php'); 
		?>
        
</head>
    <body> 
		<div id="wrap">
        	<div id="header">
            	<div id="header_top">
                	<div id="left">
                    	<div id="logo">
                			<a href="index.php" style="background: none; border: none;" ><img src="images/design/qco-logo.jpg" alt="Quality Care Options logo" /></a>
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
                        	<a href="#" onclick="closesignup();"><img src="images/design/close.gif" alt="close" width="23" height="20" /></a>Enter your email address:
                            <form class="contact" action="<?php echo "index.php?page=$page"; ?>" method="post">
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
                		<?php include("includes/navigation.php"); ?>
                	</div><!--navigation-->
                    <div id="utility">
                		<?php include("includes/utility.php"); ?>
                	</div><!--utility-->
                </div><!--header_bottom-->
            </div><!--header-->
            
            <?php
			if(!$page || $page == 'home'){
			?>
            <div id="home">
            	<div id="frame1">
                    <div id="content_home">
                        <h1>Three Key Staff Members Just Called In With The Flu.</h1>
                        <h2>So we called in QCO.</h2>
                        
                        <p class="content">59 minutes later, our critical second-shift vacancies were filled with qualified professionals.</p>
                        <ul class="button">
                        	<li><a href="index.php?page=contact-us">Click here to schedule a staffing consultation</a></li>
                        	<li><a href="index.php?page=current-openings">Click here for current opportunities</a></li>
                        </ul>
                       
                    </div><!--content_home-->
                    
                    <div id="remarkables">
                	<div class="remarkable">
                    	<div class="remarkable_header">Complete Credential Guarantee</div>
                        <div class="remarkable_content">
                        Quality Care Options utilizes the industry's most rigorous and extensive credentialing 
                        process to provide our clients with superior healthcare professionals.</div>
                        <div class="remarkable_button"><a href="index.php?page=complete-credential-guarantee">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">StatCare&trade;</div>
                        <div class="remarkable_content">
                        When it comes to providing the  quality care, you can't afford to wait and, more importantly, neither can your patients. QCO can help.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=statcare-priority-placement-service">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">CareMatch&trade;</div>
                        <div class="remarkable_content">
                        We identify the preferences and requirements of our clients and candidates in advance in order to foster strong working relationships that are a perfect fit for everyone involved.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=carematch-healthcare-professional-matching-system">Learn More</a></div>
                    </div><!--remarkable-->
                </div><!--remarkables-->
                
                <div id="certificate">
                	<img src="images/design/national-quality-approval-logo.png" width="112" height="104" alt="National Quality Approval" />
                </div><!--certificate-->
               	</div><!--frame1-->
                
                <div id="frame2">
                    <div id="content_home">
                        <h1>Three Key Staff Members Just Called In With The Flu.</h1>
                        <h2>So we called in QCO.</h2>
                        
                        <p class="content">59 minutes later, our critical second-shift vacancies were filled with qualified professionals.</p>
                        <ul class="button">
                        	<li><a href="index.php?page=contact-us">Click here to schedule a staffing consultation</a></li>
                        	<li><a href="index.php?page=current-openings">Click here for current opportunities</a></li>
                        </ul>
                    </div><!--content_home-->
                    
                    <div id="remarkables">
                	<div class="remarkable">
                    	<div class="remarkable_header">Complete Credential Guarantee</div>
                        <div class="remarkable_content">
                        Quality Care Options utilizes the industry's most rigorous and extensive credentialing 
                        process to provide our clients with superior healthcare professionals.</div>
                        <div class="remarkable_button"><a href="index.php?page=complete-credential-guarantee">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">StatCare&trade;</div>
                        <div class="remarkable_content">
                        When it comes to providing the  quality care, you can't afford to wait and, more importantly, neither can your patients. QCO can help.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=statcare-priority-placement-service">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">CareMatch&trade;</div>
                        <div class="remarkable_content">
                        We identify the preferences and requirements of our clients and candidates in advance in order to foster strong working relationships that are a perfect fit for everyone involved.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=carematch-healthcare-professional-matching-system">Learn More</a></div>
                    </div><!--remarkable-->
                </div><!--remarkables-->
                
                <div id="certificate">
                	<img src="images/design/national-quality-approval-logo.png" width="112" height="104" alt="National Quality Approval" />
                </div><!--certificate-->
               	</div><!--frame2-->
                
                <div id="frame3">
                    <div id="content_home">
                        <h1>Three Key Staff Members Just Called In With The Flu.</h1>
                        <h2>So we called in QCO.</h2>
                        
                        <p class="content">59 minutes later, our critical second-shift vacancies were filled with qualified professionals.</p>
                        <ul class="button">
                        	<li><a href="index.php?page=contact-us">Click here to schedule a staffing consultation</a></li>
                        	<li><a href="index.php?page=current-openings">Click here for current opportunities</a></li>
                        </ul>
                    </div><!--content_home-->
                    
                    <div id="remarkables">
                	<div class="remarkable">
                    	<div class="remarkable_header">Complete Credential Guarantee</div>
                        <div class="remarkable_content">
                        Quality Care Options utilizes the industry's most rigorous and extensive credentialing 
                        process to provide our clients with superior healthcare professionals.</div>
                        <div class="remarkable_button"><a href="index.php?page=complete-credential-guarantee">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">StatCare&trade;</div>
                        <div class="remarkable_content">
                        When it comes to providing the  quality care, you can't afford to wait and, more importantly, neither can your patients. QCO can help.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=statcare-priority-placement-service">Learn More</a></div>
                    </div><!--remarkable-->
                    
                    <div class="remarkable">
                    	<div class="remarkable_header">CareMatch&trade;</div>
                        <div class="remarkable_content">
                        We identify the preferences and requirements of our clients and candidates in advance in order to foster strong working relationships that are a perfect fit for everyone involved.
                        </div>
                        <div class="remarkable_button"><a href="index.php?page=carematch-healthcare-professional-matching-system">Learn More</a></div>
                    </div><!--remarkable-->
                </div><!--remarkables-->
                
                <div id="certificate">
                	<img src="images/design/national-quality-approval-logo.png" width="112" height="104" alt="National Quality Approval" />
                </div><!--certificate-->
               	</div><!--frame3-->
            </div><!--home-->
            <?php }else{?>
            <div id="content">
            	<div id="content_left">
                	<?php if($page != 'directions' && $page != 'current-openings'){ ?>
                    <div id="content_inner_left">
                     	<?php 
							if($page != 'management-team'){
                        		echo'
								<div id="picture">
                        			<img class="random_image" border="0" src="images/images/'.$selected_page['page_image'].'" alt="" /> 
								</div>
								
								<div id="testimonial">';
								if($page != 'testimonials'){
									echo'
									<p><i>&quot;'.trim($full_testimonial).'&quot;</i></p>
									<p class="signature">'.$full_testimonial_author.'</p>
									';
								}
								echo'
								</div>
								
								<div id="video">';
									include($video);
								echo'	
								</div>
								'; 
							}
							else{
								echo'
								<div id="testimonial2">
									<p><i>&quot;'.trim($full_testimonial).'&quot;</i></p>
									<p class="signature">'.$full_testimonial_author.'</p>
								</div>
								
								<div id="video">';
									include($video);
								echo'	
								</div>
								';  
							}
							?>
                    </div><!--content_inner_left-->
                    
                    <div id="content_inner_right">    
					<?php
                	if($selected_page['page_content']){
						echo $selected_page['page_content'];
									
							//----- check to see if this page has a form-----// 
							$my_root = $_SERVER['DOCUMENT_ROOT'];
							$s_dirs = "/includes/sq2_forms/";
								if(is_dir($my_root.$s_dirs)) {
									if($dh = opendir($my_root.$s_dirs)) {
										while (($file = readdir($dh)) !== false) {
											if(filetype($my_root.$s_dirs.$file) != 'dir'){
												$filename = $file;
												$split_file = explode('form_', $filename);
												$split_extension = explode('.', $split_file[1]);
													if($page == $split_extension[0]){
														include('includes/sq2_forms/'.$filename.'');
													}
											}
										}
									}
								}
					}else{
						include('includes/404.php');
					}
                ?>
                	</div><!--content_inner_right-->
                <?php }
				else{ ?>
                	<div id="content_inner_center">
                	<?php
					if($selected_page['page_content']){
						echo $selected_page['page_content'];
						
							//----- check to see if this page has a form-----// 
							$my_root = $_SERVER['DOCUMENT_ROOT'];
							$s_dirs = "/includes/sq2_forms/";
								if(is_dir($my_root.$s_dirs)) {
									if($dh = opendir($my_root.$s_dirs)) {
										while (($file = readdir($dh)) !== false) {
											if(filetype($my_root.$s_dirs.$file) != 'dir'){
												$filename = $file;
												$split_file = explode('form_', $filename);
												$split_extension = explode('.', $split_file[1]);
													if($page == $split_extension[0]){
														include('includes/sq2_forms/'.$filename.'');
													}
											}
										}
									}
								}
					}else{
						include('includes/404.php');
					}
					?>
                	</div><!--content_inner_center-->
                <?php } ?>
                </div><!--content_left-->
                        
                <div id="content_right"> 
					<div id="remarkables">
							<?php echo $selected_secondary['page_secondary_content'];?>
                	</div><!--remarkables-->				
                </div><!--content_right--> 
            </div><!--content-->
        	
			<?php } ?>
            
        	<div id="footer">
            	<div id="footer_nav">
                	<?php include("includes/footer.php"); ?>
               	</div><!--footer_nav-->
  
               	<div id="copyright_info">
                	&copy; <?php echo date('Y'); ?> Quality Care Options - Website by <a href="http://www.square2marketing.com" target="_blank">Square 2 Marketing</a>
            	</div><!--copyright_info-->
                
                <div id="social_media">
                	<ul>
                    	<li><a href="https://www.facebook.com/pages/Quality-Care-Options-Inc/187098598036895" target="_blank"><img src="images/design/facebook-logo.png" alt="Facebook" /></a></li>
                        <li><a href="http://www.youtube.com/user/QualityCareOptions" target="_blank"><img src="images/design/youtube-logo.png" alt="youTube" /></a></li>
                    </ul>
                </div><!--social-media-->
            </div><!--footer-->
    	</div><!--wrap-->
    </body>
</html>