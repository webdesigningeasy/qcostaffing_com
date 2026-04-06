<?
session_start();
include_once 'servicefactory.php';
include_once 'mainaction.php';
include_once 'registerservice.php';

class update_applicationaction extends mainaction {

	function home(&$mapping,&$form,&$request,&$response) { 
		
	   $_REQUEST["s_inc"] = "personal_data";
	   return $mapping->findForwardConfig('home');		
	}

	function personal_data(&$mapping,&$form,&$request,&$response) {
	  
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$register_service = $service_factory->get_register_service();
		
		if(isset($_REQUEST["next"])){
			$_SESSION["personal_data"] = $_REQUEST;
			$register_service->update_personal_data();	
			$this->sendNotification2Admin('Personal Data');			
			$this->re_location("main.php?do=update_application&action=userid_addr&step=userid_addr");			
		}else{
			$userid = $_SESSION['nurse_sessionid'];
			
			$getUserInfo = $register_service->getUserData($userid);
			//echo "<PRE>";var_dump($getUserInfo);
			if (stristr($getUserInfo[0]["ref_body"], '<table') || stristr($getUserInfo[0]["work_body"], '<table') || stristr($getUserInfo[0]["education_body"], '<table')  || stristr($getUserInfo[0]["license_body"], '<table') || stristr($getUserInfo[0]["ref_body"], 'table>') || stristr($getUserInfo[0]["work_body"], 'table>')  || stristr($getUserInfo[0]["education_body"], 'table>')  || stristr($getUserInfo[0]["license_body"], 'table>')){
				
				$full_additional_array = $this->makeSession($getUserInfo[0]);
				$all_session = @array_merge($full_additional_array, $_SESSION);
				$_SESSION = $all_session;	
				$register_service->update_references_resume();
				$register_service->update_work();
				$register_service->update_education();
				$register_service->update_lic_cert();
				//echo "<PRE>";var_dump($full_additional_array);
				
			}else{
				$full_additional_array = unserialize($getUserInfo[0]["full_additional_array"]);
				$all_session = @array_merge($full_additional_array, $_SESSION);
				$_SESSION = $all_session;	
			}
			
					 
		}

		$service_factory->commit_txn();		 
		$_REQUEST["s_inc"] = "personal_data";
		return $mapping->findForwardConfig('home');		
	}

	function makeSession($getUserInfo){
		$allSession = array();
		$full_additional_array = unserialize($getUserInfo["full_additional_array"]);
		$ref_body = "";$license_body = "";$education_body = "";$work_body = "";
		if ($full_additional_array){
			$license_body_array = $full_additional_array[0];
			$education_body_array = $full_additional_array[1];
			$work_body_array = $full_additional_array[2];
			$ref_body_array = $full_additional_array[3];
			
			for($i=0; $i<count($license_body_array); $i++){
				if ($license_body_array[$i] && is_array($license_body_array[$i])){
					$license_body .= implode("|", $license_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($education_body_array); $i++){
				if ($education_body_array[$i] && is_array($education_body_array[$i])){
					$education_body .= implode("|", $education_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($work_body_array); $i++){
				if ($work_body_array[$i] && is_array($work_body_array[$i])){
					$work_body .= implode("|", $work_body_array[$i])."***";
				}
			}
			
			for($i=0; $i<count($ref_body_array); $i++){
				if ($ref_body_array[$i] && is_array($ref_body_array[$i])){
					$ref_body .= implode("|", $ref_body_array[$i])."***";
				}
			}
		}

		$allPagesSession = array("personal_data", "userid_addr", "prof_liability", "dis_actions_comments", "references_resume", "release_initial");
		$personal_data = array('lname', 'fname', 'm_initial', 'maiden_name', 'social_security_number', 'home_phone', 'cell_phone', 'work_number', 'us_citizen', 'gender', 'driver_license', 'birth_date', 'emergency', 'relationship_applicant', 'phone', 'emergency_address', 'hear_about');
		
		$userid_addr = array('userid', 'password1', 'email', 'street', 'app_house', 'city', 'state', 'zipcode', 'p_street', 'p_city', 'p_state', 'p_zipcode');
		
		$prof_liability = array('liability_carrier', 'liability_contact', 'liability_amount', 'liability_expiration_date', 'liability_phone', 'liability_malpractice', 'liability_pending');

		$dis_actions_comments = array('disciplinary_accommodation', 'disciplinary_dependency', 'disciplinary_authorization', 'disciplinary_arrested', 'disciplinary_reprimanded', 'disciplinary_disciplined', 'comment');
		
		$allFields = "";
		for($i=0; $i<count($allPagesSession); $i++){
			$elements = $$allPagesSession[$i];
			for($j=0; $j<count($elements); $j++){
				//$_SESSION["dis_shift"]["disciplines_array"] = 
				$allSession[$allPagesSession[$i]][$elements[$j]] = $getUserInfo[$elements[$j]];
				//$_SESSION[$allPagesSession[$i]][$elements[$j]] = $_REQUEST[$elements[$j]];
			}			
		}
		//echo "<PRE>";var_dump($allFields);
		
		$allSession["dis_shift"]["disciplines_array"]	= $getUserInfo["disciplines"];
		$allSession["dis_shift"]["available_duty_array"] = $getUserInfo["available_duty"];
		$allSession["dis_shift"]["available_dutytime_array"] = $getUserInfo["available_dutytime"];

		$allSession["lic_cert"]["existRows"]	= $license_body;
		$allSession["education"]["existRows"] = $education_body;
		$allSession["work"]["existRows"]		= $work_body;
		$allSession["references_resume"]["existRows"] = $ref_body;
		$allSession["references_resume"]["myresume"] = $getUserInfo["myresume"];
		$allSession["release_initial"]["initial"] = $getUserInfo["initial"];
		$allSession["release_initial"]["created_date"] = $getUserInfo["createddate"];
		return $allSession;
	}

	function userid_addr(&$mapping,&$form,&$request,&$response){ 
	   if(isset($_REQUEST["userid"], $_REQUEST["password1"]) && $_REQUEST["userid"]!="" && $_REQUEST["password1"]!=""){
		    $_SESSION["userid_addr"] = $_REQUEST;
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_userid_addr();
			$this->sendNotification2Admin('User Id / Address');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=dis_shift&step=dis_shift");
			//header("location:main.php?do=update_application&action=dis_shift&step=dis_shift");
	   }
	   $_REQUEST["s_inc"] = "userid_addr";
	   return $mapping->findForwardConfig('home');		
	}

	function dis_shift(&$mapping,&$form,&$request,&$response) { 

	    if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			
			$_SESSION["dis_shift"]["disciplines_array"]			= (isset($_REQUEST["disciplines"])) ? implode("|", $_REQUEST["disciplines"]) : "";
			$_SESSION["dis_shift"]["available_duty_array"]		= (isset($_REQUEST["available_duty"])) ? implode("|", $_REQUEST["available_duty"]) : "";
			$_SESSION["dis_shift"]["available_dutytime_array"]	= (isset($_REQUEST["available_dutytime"])) ? implode("|", $_REQUEST["available_dutytime"]) : "";
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_dis_shift();
			$this->sendNotification2Admin('Disciplines / Shifts');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=lic_cert&step=lic_cert");
			//header("location:main.php?do=update_application&action=lic_cert&step=lic_cert");		  
	   }
	   $_REQUEST["s_inc"] = "dis_shift";
	   return $mapping->findForwardConfig('home');		
	}

	function lic_cert(&$mapping,&$form,&$request,&$response) { 
		
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["lic_cert"]["existRows"] = $_REQUEST["existRows"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_lic_cert();
			$this->sendNotification2Admin('License Certification');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=education&step=education");
			//header("location:main.php?do=update_application&action=education&step=education");
		}
	   $_REQUEST["s_inc"] = "lic_cert";
	   return $mapping->findForwardConfig('home');		
	}

	function education(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["education"]["existRows"] = $_REQUEST["existRows"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_education();
			$this->sendNotification2Admin('Education');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=work&step=work");
			//header("location:main.php?do=update_application&action=work&step=work");
		}
	   $_REQUEST["s_inc"] = "education";
	   return $mapping->findForwardConfig('home');		
	}

	function work(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["work"]["existRows"] = $_REQUEST["existRows"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_work();
			$this->sendNotification2Admin('Work');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=prof_liability&step=prof_liability");
			//header("location:main.php?do=update_application&action=prof_liability&step=prof_liability");
		}
	   $_REQUEST["s_inc"] = "work";
	   return $mapping->findForwardConfig('home');		
	}

	function prof_liability(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["prof_liability"] = $_REQUEST;
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_prof_liability();
			$this->sendNotification2Admin('Professional Liability');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=dis_actions_comments&step=dis_actions_comments");
			//header("location:main.php?do=update_application&action=dis_actions_comments&step=dis_actions_comments");
		}
	   $_REQUEST["s_inc"] = "prof_liability";
	   return $mapping->findForwardConfig('home');		
	}

	function dis_actions_comments(&$mapping,&$form,&$request,&$response) { 
		if(isset($_REQUEST["skip"]) || isset($_REQUEST["next"])){
			$_SESSION["dis_actions_comments"] = $_REQUEST;
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_dis_actions_comments();
			$this->sendNotification2Admin('Disciplinary Actions / Comments');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=references_resume&step=references_resume");
			//header("location:main.php?do=update_application&action=references_resume&step=references_resume");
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
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_references_resume();
			$this->sendNotification2Admin('References / Upload Resume');
			$service_factory->commit_txn();
			$this->re_location("main.php?do=update_application&action=release_initial&step=release_initial");
			//header("location:main.php?do=update_application&action=release_initial&step=release_initial");
		}
	   $_REQUEST["s_inc"] = "references_resume";
	   return $mapping->findForwardConfig('home');		
	}

	function delete_references_resume(&$mapping,&$form,&$request,&$response) 
	{ 		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$register_service = $service_factory->get_register_service();
		$register_service->delete_resume();
		$myresume = $_REQUEST["old_myresume"];
		$_SESSION["references_resume"]["myresume"] = $myresume;
		unset($_SESSION["references_resume"]["myresume"]);
		$this->sendNotification2Admin('References / Upload Resume');
		$service_factory->commit_txn();
		$this->re_location("main.php?do=update_application&action=references_resume&step=references_resume");				
	    $_REQUEST["s_inc"] = "references_resume";
	    return $mapping->findForwardConfig('home');		
	}


	function release_initial(&$mapping,&$form,&$request,&$response) { 
		
		if(isset($_REQUEST["complete"]))
		{		   
			$_SESSION["release_initial"]["initial"] = $_REQUEST["initial"];
			$_SESSION["release_initial"]["created_date"] = $_REQUEST["created_date"];
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$register_service = $service_factory->get_register_service();
			$register_service->update_release_initial();
			$_REQUEST['successmsg'] = 'Application has been saved successfully.';
			$this->sendNotification2Admin('Release / Initial');
			$service_factory->commit_txn();		   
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

	function languages(&$mapping,&$form,&$request,&$response) { 
		include_once 'staffservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$staff_service = $service_factory->get_staff_service();
		$saveLanguages	= (isset($_REQUEST["saveLanguages"])) ? $_REQUEST["saveLanguages"] : "";
		if ($saveLanguages){
			$staff_service->updateNurseLanguages();
		}

		$getAllLanguages = $staff_service->getAllLanguages();
		$getNurseLanguages = $staff_service->getNurseLanguages();
		$service_factory->commit_txn();

		$request->setAttribute("getAllLanguages", $getAllLanguages);
		$request->setAttribute("getNurseLanguages", $getNurseLanguages);
	   $_REQUEST["s_inc"] = "languages";
	   return $mapping->findForwardConfig('home');		
	}

	function sendNotification2Admin($tab){
		if (isset($_SESSION["admin_email"])){
			$admin_email = $_SESSION["admin_email"];
		}else{
			include_once 'profileservice.php';
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$profile_service = $service_factory->get_profile_service();	
			$admin_email = $profile_service->get_email();		
			$service_factory->commit_txn();
		}
		$from_email = $_SESSION["nurse_email_sessionid"];
		$nurse_login_sessionid = $_SESSION["nurse_login_sessionid"];
		
		$subject  = "Updates on Application Form";
		$headers  = "MIME-Version: 1.0\r\n";
		$headers .= "Content-type: text/html; charset=iso-8859-1\r\n";
		$headers .= "From:$from_email";
		$mailbody = $nurse_login_sessionid." has updated $tab tab information.";
		//mail($admin_email, $subject, $mailbody, $headers);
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
}
?>