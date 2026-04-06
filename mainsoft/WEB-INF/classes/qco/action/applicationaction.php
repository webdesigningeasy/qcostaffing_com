<?
session_start();
include_once 'servicefactory.php';
include_once 'userframeaction.php';
include_once 'registerservice.php';

class applicationaction extends userframeaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
	   $_REQUEST["s_inc"] = "personal_data";
	   return $mapping->findForwardConfig('home');		
	}

	function personal_data(&$mapping,&$form,&$request,&$response) {
	  
	  if(isset($_REQUEST["next"])){
		   $_SESSION["personal_data"] = $_REQUEST;
		   $this->re_location("main.php?do=application&action=userid_addr&step=userid_addr");
		   //header("location:main.php?do=application&action=userid_addr&step=userid_addr");
	  }
	   $_REQUEST["s_inc"] = "personal_data";
	   return $mapping->findForwardConfig('home');		
	}

	function userid_addr(&$mapping,&$form,&$request,&$response){ 
	   if(isset($_REQUEST["userid"], $_REQUEST["password1"]) && $_REQUEST["userid"]!="" && $_REQUEST["password1"]!=""){
		    $service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$getUserInfo = $register_service->getUserInfo($_REQUEST["userid"]);
			$service_factory->commit_txn();
		   if ($getUserInfo){
			   $_REQUEST["message"] = "<FONT COLOR=red>User already exist, please choose another userid.</FONT>";
			   $_SESSION["userid_addr"] = $_REQUEST;				
		   }
		   else{
				$_SESSION["userid_addr"] = $_REQUEST;
				$this->re_location("main.php?do=application&action=dis_shift&step=dis_shift");
				//header("location:main.php?do=application&action=dis_shift&step=dis_shift");
		  }
	   }
	   $_REQUEST["s_inc"] = "userid_addr";
	   return $mapping->findForwardConfig('home');		
	}

	function dis_shift(&$mapping,&$form,&$request,&$response) { 

	    if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			
			$_SESSION["dis_shift"]["disciplines_array"]			= (isset($_REQUEST["disciplines"])) ? implode("|", $_REQUEST["disciplines"]) : "";
			$_SESSION["dis_shift"]["available_duty_array"]		= (isset($_REQUEST["available_duty"])) ? implode("|", $_REQUEST["available_duty"]) : "";
			$_SESSION["dis_shift"]["available_dutytime_array"]	= (isset($_REQUEST["available_dutytime"])) ? implode("|", $_REQUEST["available_dutytime"]) : "";

			
			$this->re_location("main.php?do=application&action=lic_cert&step=lic_cert");
			//header("location:main.php?do=application&action=lic_cert&step=lic_cert");		  
	   }
	   $_REQUEST["s_inc"] = "dis_shift";
	   return $mapping->findForwardConfig('home');		
	}

	function lic_cert(&$mapping,&$form,&$request,&$response) { 
		
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["lic_cert"]["existRows"] = $_REQUEST["existRows"];
			$this->re_location("main.php?do=application&action=education&step=education");
			//header("location:main.php?do=application&action=education&step=education");
		}
	   $_REQUEST["s_inc"] = "lic_cert";
	   return $mapping->findForwardConfig('home');		
	}

	function education(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["education"]["existRows"] = $_REQUEST["existRows"];
			$this->re_location("main.php?do=application&action=work&step=work");
			//header("location:main.php?do=application&action=work&step=work");
		}
	   $_REQUEST["s_inc"] = "education";
	   return $mapping->findForwardConfig('home');		
	}

	function work(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["work"]["existRows"] = $_REQUEST["existRows"];
			$this->re_location("main.php?do=application&action=prof_liability&step=prof_liability");
			//header("location:main.php?do=application&action=prof_liability&step=prof_liability");
		}
	   $_REQUEST["s_inc"] = "work";
	   return $mapping->findForwardConfig('home');		
	}

	function prof_liability(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["prof_liability"] = $_REQUEST;
			$this->re_location("main.php?do=application&action=dis_actions_comments&step=dis_actions_comments");
			//header("location:main.php?do=application&action=dis_actions_comments&step=dis_actions_comments");
		}
	   $_REQUEST["s_inc"] = "prof_liability";
	   return $mapping->findForwardConfig('home');		
	}

	function dis_actions_comments(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["dis_actions_comments"] = $_REQUEST;
			$this->re_location("main.php?do=application&action=references_resume&step=references_resume");
			//header("location:main.php?do=application&action=references_resume&step=references_resume");
		}
	   $_REQUEST["s_inc"] = "dis_actions_comments";
	   return $mapping->findForwardConfig('home');		
	}

	function references_resume(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["next"])){
			$myresume = $_REQUEST["old_myresume"];			

			if (isset($_FILES["myresume"]) && $_FILES["myresume"]["size"] > 0){
				if ($myresume && file_exists("resume/".$myresume)){
					unlink("resume/".$myresume);
				}
				$file_name		= $_FILES["myresume"]["name"];
				$myresume		= time().$file_name;
				move_uploaded_file($_FILES["myresume"]["tmp_name"], "resume/".$myresume);
			}
			//$_SESSION["references_resume"]["references_name"] = $_REQUEST["references_name"];
			//$_SESSION["references_resume"]["references_address"] = $_REQUEST["references_address"];
			//$_SESSION["references_resume"]["references_phone"] = $_REQUEST["references_phone"];
			$_SESSION["references_resume"]["existRows"] = $_REQUEST["existRows"];
			$_SESSION["references_resume"]["myresume"] = $myresume;
			$this->re_location("main.php?do=application&action=release_initial&step=release_initial");
			//header("location:main.php?do=application&action=release_initial&step=release_initial");
		}
	   $_REQUEST["s_inc"] = "references_resume";
	   return $mapping->findForwardConfig('home');		
	}

	function release_initial(&$mapping,&$form,&$request,&$response) { 
		
		if(isset($_REQUEST["security_code"], $_SESSION['security_code'], $_REQUEST["complete"])){
		   if ($_REQUEST["security_code"] == $_SESSION['security_code']){
				$_SESSION["release_initial"]["initial"] = $_REQUEST["initial"];
				$_SESSION["release_initial"]["created_date"] = $_REQUEST["created_date"];
				$service_factory = new servicefactory();
				$service_factory->begin_txn();
				$register_service = $service_factory->get_register_service();
				$userid = $_SESSION["userid_addr"]["userid"];
				$getUserInfo = $register_service->getUserInfo($userid);
				if ($getUserInfo){
					$message = "<FONT COLOR=red>User already exist, please choose another userid.</FONT>";
					header("location:main.php?do=application&action=userid_addr&step=userid_addr&message=$message");
				}else{
					$register_service->insert_info_new();
					header("location:main.php?do=application&action=success");
				}
				$service_factory->commit_txn();
		   }
		   else{
				$_REQUEST["message"] = "<FONT COLOR=red>Sorry, you have provided an invalid security code.</FONT>";
				$_SESSION["release_initial"]["initial"] = $_REQUEST["initial"];
			}
	   }
	   $_REQUEST["s_inc"] = "release_initial";
	   return $mapping->findForwardConfig('home');		
	}
	
	function success(&$mapping,&$form,&$request,&$response){
		include_once 'profileservice.php';
		include_once 'sitecontentservice.php';		

		$service_factory = new servicefactory();
		$service_factory->begin_txn();

		$sitecontent_service = $service_factory->get_sitecontent_service();	
		$sitecontent_dto = $sitecontent_service->getSiteContent("email_msg_thanks");
		$request->setAttribute("sitecontent_dto", $sitecontent_dto);
		
		$document_email = $sitecontent_service->getSiteContent("Document_Email");
		$request->setAttribute("document_email", $document_email);

		$profile_service = $service_factory->get_profile_service();	
		$admin_email = $profile_service->get_email();
		$request->setAttribute("admin_email", $admin_email);
		$disciplines_array = explode("|", $_SESSION["dis_shift"]["disciplines_array"]);
		$list_document = $profile_service->get_list_document_new($disciplines_array);
		$request->setAttribute("list_document", $list_document);	
		
		$service_factory->commit_txn();

		$_REQUEST["s_inc"] = "register_success";
		return $mapping->findForwardConfig('home');
	}

	function checkLoginId(){
		$userid = (isset($_REQUEST["userid"])) ? $_REQUEST["userid"] : "";
		if ($userid){
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$getUserInfo = $register_service->getUserInfo($userid);
			$service_factory->commit_txn();
			if ($getUserInfo){
				echo "User already exist.";
				exit;
			}
		}
	}

	function re_location($path)
	{
		$re_location = (isset($_REQUEST["re_location"])) ? $_REQUEST["re_location"] : "";
		if ($re_location == "FAILED"){
			header("location:$path");
		}
		else if ($re_location){				
			header("location:$re_location");
		}else{
			header("location:$path");
		}
	}

	function delete_references_resume(&$mapping,&$form,&$request,&$response) 
	{ 		
		
		$myresume = $_REQUEST["old_myresume"];

		$_SESSION["references_resume"]["myresume"] = $myresume;
		unset($_SESSION["references_resume"]["myresume"]);
		
		$this->re_location("main.php?do=application&action=references_resume&step=references_resume");				
	    $_REQUEST["s_inc"] = "references_resume";
	    return $mapping->findForwardConfig('home');		
	}
}
?>