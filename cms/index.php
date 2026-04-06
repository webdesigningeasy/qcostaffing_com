<?php 

session_start();

require("includes/inc/login.inc.php");
	
	$display = $_GET['display'];
	$modify = $_GET['modify'];
	$nav_level = $_GET['level'];
	$nav_id = $_GET['id'];
	
	if($display == 'logout'){
		setcookie("loggedIn", "", time()-3600);
		session_destroy();
		
		header("Location: index.php?display=login");
		
	} 
	if($modify == 'add_content_page'){
		include('includes/inc/add_content_page.inc.php');	
	}
	elseif($modify == 'delete_content_page'){
		include('includes/inc/delete_content_page.inc.php');	
	}
	elseif($modify == 'edit_content_page_properties'){
		include('includes/inc/edit_content_page_properties.inc.php');	
	}
	elseif($modify == 'edit_content_page'){
		include('includes/inc/edit_content_page.inc.php');	
	}
	
	elseif($modify == 'delete_utility_page'){
		include('includes/inc/delete_utility_page.inc.php');	
	}
	elseif($modify == 'edit_utility_page_properties'){
		include('includes/inc/edit_utility_page_properties.inc.php');	
	}
	elseif($modify == 'edit_utility_page'){
		include('includes/inc/edit_utility_page.inc.php');	
	}
	
	elseif($modify == 'add_testimonial'){
		include('includes/inc/add_testimonial.inc.php');	
	}
	elseif($modify == 'delete_testimonial'){
		include('includes/inc/delete_testimonial.inc.php');	
	}
	elseif($modify == 'edit_testimonial'){
		include('includes/inc/edit_testimonial.inc.php');	
	}
	
	elseif($modify == 'add_secondary_page'){
		include('includes/inc/add_secondary_page.inc.php');	
	}
	elseif($modify == 'delete_secondary_page'){
		include('includes/inc/delete_secondary_page.inc.php');	
	}
	elseif($modify == 'edit_secondary_page'){
		include('includes/inc/edit_secondary_page.inc.php');	
	}
	
	elseif($modify == 'add_job_page'){
		include('includes/inc/add_job_page.inc.php');	
	}
	elseif($modify == 'delete_job_page'){
		include('includes/inc/delete_job_page.inc.php');	
	}
	elseif($modify == 'edit_job_page'){
		include('includes/inc/edit_job_page.inc.php');	
	}

	if($display == 'images'){
		include('includes/inc/images.inc.php');
	}
	elseif($display == 'secondary'){
		include('includes/inc/secondary.inc.php');
	}
	elseif($display == 'testimonial'){
		include('includes/inc/testimonial.inc.php');
	}
?>

<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
<meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
<title>Square 2 CMS</title>

<link rel="stylesheet" href="css/cms.css" />

<script type="text/javascript" src="js/jquery-1.5.1.min.js"></script>
<script type="text/javascript">jQuery.ajaxSettings.traditional = true;</script>
<script type="text/javascript" src="js/jquery-ui-1.7.1.custom.min.js"></script>

<?php if($display == 'page' || $display == 'secondary' || $display == 'testimonial' || $display == 'jobs'){ ?>
<script type="text/javascript" src="ckeditor/ckeditor.js"></script>
<script type="text/javascript" src="ckeditor/_samples/sample.js"></script>
<link href="ckeditor/contents.css" rel="stylesheet" type="text/css" />
<?php } 
if($display == 'page'){ ?>
<link rel="stylesheet" href="css/jquery.treeview.css" />
<script type="text/javascript" src="js/jquery.treeview.js"></script>
<script type="text/javascript">
$(document).ready(function(){ 
			
	$(function() {
		$("#ContentLeft #main_nav ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_level_one = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_level_one
			); 															 
		}								  
		});

		$("#main_nav .levelTwo ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_level_two = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_level_two
			);														 
		}								  
		});
		
		$("#main_nav .levelThree ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_level_three = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_level_three
			);														 
		}								  
		});
	
		$("#ContentLeft #utility_nav ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_utility_level_one = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_utility_level_one
			); 															 
		}								  
		});

		$("#utility_nav .UtilitylevelTwo ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_utility_level_two = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_utility_level_two
			);														 
		}								  
		});
		
		$("#utility_nav .UtilitylevelThree ul").sortable({ opacity: 0.6, cursor: 'move', update: function() {
			var order_utility_level_three = $(this).sortable("serialize") + '&action=update'; 
			$.post(
			"includes/inc/updateDB.inc.php", 
			order_utility_level_three
			);														 
		}								  
		});
	});

});	
</script>

<script type="text/javascript">
$(document).ready(function(){ 
	$("#main_nav, #utility_nav").treeview({
		persist: "location",
		animated: "fast",
		collapsed: true,
		unique: true
	});
});
</script>
<?php 
}
if($display == 'images'){
?>
    <link href="ckeditor/contents.css" rel="stylesheet" type="text/css" />
	<link rel="stylesheet" type="text/css" href="css/colorbox.css" />
    <link rel="stylesheet" type="text/css" href="css/jquery.alerts.css" />
    <script type="text/javascript" src="ckeditor/ckeditor.js"></script>
	<script type="text/javascript" src="js/jquery.colorbox-min.js"></script>
    <script type="text/javascript" src="js/jquery.alerts.js"></script>
   
    <!--Colorbox-->
	<script type="text/javascript">
		$(document).ready(function() {
			$("a[rel='view']").colorbox({transition:"fade", rel:'nofollow'});
		}); 
	</script>
<?php
}
?>

</head>
<body>
	<div id="wrapper">
    	<?php
			if(!$_SESSION['IsAuthorized'] && !$_COOKIE['loggedIn']){
				echo'<div id="login">';
				include('includes/login.php');
				echo'</div>';
			}
			elseif(!$display){
				echo'<div id="login">';
				include('includes/login.php');
				echo'</div>';
			}
			else{
		?>
            <div id="header">
                <ul id="nav">
                    <?php
                    if(!$_SESSION['IsAuthorized'] && !$_COOKIE['loggedIn']){
                        echo'<li><a ';if($display == 'login' || !$display){echo 'id="selected"';} echo'href="index.php?display=login">Log In</a></li>';
                    }
                    else{
                        echo '<li><a ';if($display == 'logout' || $display == 'login'){echo 'id="selected"';} echo'href="index.php?display=logout">Log Out</a></li>';
                    }
                    ?>
                    <li><a <?php if($display == 'page'){echo 'id="selected"';}?> href="index.php?display=page">Page Content</a></li>
                     <li><a <?php if($display == 'testimonial'){echo 'id="selected"';}?> href="index.php?display=testimonial">Testimonials</a></li>
                    <li><a <?php if($display == 'secondary'){echo 'id="selected"';}?> href="index.php?display=secondary">Side Bars</a></li>
                    <li><a <?php if($display == 'images'){echo 'id="selected"';}?> href="index.php?display=images">Images</a></li>
                    <li><a <?php if($display == 'jobs'){echo 'id="selected"';}?> href="index.php?display=jobs">Job Postings</a></li>
                </ul>
            </div><!--header-->
        
            <div id="content">
                <?php
                    if($display == 'login' || $display == 'logout'){	
                    	include('includes/login.php'); 
                    }
                    elseif($display == 'page'){	
                    	include('includes/page.php'); 
                    }
					elseif($display == 'testimonial'){	
                    	include('includes/testimonial.php'); 
                    }
                    elseif($display == 'secondary'){	
                    	include('includes/secondary.php'); 
                    }
                    elseif($display == 'images'){	
                    	include('includes/images.php'); 
                    }
					 elseif($display == 'jobs'){	
                    	include('includes/jobs.php'); 
                    }
                    elseif($display != 'page' || $display != 'utility' || $display != 'secondary' || $display != 'images' || $display != 'testimonial' || $display != 'jobs'){
                   		include('includes/404.php');						
					}
                ?>
            </div><!--content-->
        	<?php
			}
			?>
        <div id="footer">
        </div><!--footer-->
	</div><!--wrapper-->
</body>
</html>
