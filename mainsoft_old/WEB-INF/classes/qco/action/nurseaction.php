<?
session_start();
include_once 'servicefactory.php';
include_once 'Action.php';
include_once 'frameaction.php';
include_once 'registerservice.php';

class nurseaction extends frameaction {

	function home (&$mapping, &$form, &$request, &$response) {
		
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		//$form = $service->select_nurses($form);
		$form = $service->select_nurses_new($form);
		$service_factory->commit_txn();
		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
	}

	function detail (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();

			//$form = $service->select_by_id($form);
			$form = $service->getUserData($_REQUEST["id"]);
			
			$service_factory->commit_txn();
			$request->setAttribute("form", $form);
			return $mapping->findForwardConfig('detail_nurse');
		}
	}
	
	function view (&$mapping, &$form, &$request, &$response) {

		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();

			$form = $service->getUserData($_REQUEST["id"]);
			$request->setAttribute("form", $form);
			$service_factory->commit_txn();
			return $mapping->findForwardConfig('register');
		}
	}

	function view_old (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();

			$form = $service->select_by_id($form);
			$request->setAttribute("form",$form);
			$service_factory->commit_txn();
			return $mapping->findForwardConfig('register');
		}
	}

	function update (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"], $_REQUEST["updateApplication"]) && $_REQUEST["id"]!=""){
			
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();
			
			$id	= $_REQUEST["id"];
			$chkUserExist = $service->chkUserExist($_REQUEST["userid"], $id);
			if ($chkUserExist){
				$message = "User Already Exists.";
				header("location:main.php?do=nurse&action=view&id=$id&message=$message");
				exit;
			}
			$this->makeSession();			
			$service->update_info_new();
			$service_factory->commit_txn();
			$_REQUEST["message"] = $message = "This account has been updated !";
			header("location:main.php?do=nurse&action=home&message=$message");
			exit;
			return $mapping->findForwardConfig('home');
		}
	}

	function makeSession(){
		$allPagesSession = array("personal_data", "userid_addr", "prof_liability", "dis_actions_comments", "references_resume", "release_initial");
		$personal_data = array('lname', 'fname', 'm_initial', 'maiden_name', 'social_security_number', 'home_phone', 'cell_phone', 'work_number', 'us_citizen', 'gender', 'driver_license', 'birth_date', 'emergency', 'relationship_applicant', 'phone', 'emergency_address', 'hear_about');
		
		$userid_addr = array('userid', 'password1', 'email', 'street', 'app_house', 'city', 'state', 'zipcode', 'p_street', 'p_city', 'p_state', 'p_zipcode');
		
		$prof_liability = array('liability_carrier', 'liability_contact', 'liability_amount', 'liability_expiration', 'liability_phone', 'liability_malpractice', 'liability_pending');

		$dis_actions_comments = array('disciplinary_accommodation', 'disciplinary_dependency', 'disciplinary_authorization', 'disciplinary_arrested', 'disciplinary_reprimanded', 'disciplinary_disciplined', 'comment');
		
		$allFields = "";
		for($i=0; $i<count($allPagesSession); $i++){
			$elements = $$allPagesSession[$i];
			for($j=0; $j<count($elements); $j++){
				//$_SESSION["dis_shift"]["disciplines_array"] = 
				$_SESSION[$allPagesSession[$i]][$elements[$j]] = $_REQUEST[$elements[$j]];
			}			
		}
		//echo "<PRE>";var_dump($allFields);
		
		$_SESSION["dis_shift"]["disciplines_array"]	= (isset($_REQUEST["disciplines"])) ? implode("|", $_REQUEST["disciplines"]) : "";
		$_SESSION["dis_shift"]["available_duty_array"] = (isset($_REQUEST["available_duty"])) ? implode("|", $_REQUEST["available_duty"]) : "";
		$_SESSION["dis_shift"]["available_dutytime_array"] = (isset($_REQUEST["available_dutytime"])) ? implode("|", $_REQUEST["available_dutytime"]) : "";

		$_SESSION["lic_cert"]["existRows"]	= $_REQUEST["existRows_license_body"];
		$_SESSION["education"]["existRows"] = $_REQUEST["existRows_education_body"];
		$_SESSION["work"]["existRows"]		= $_REQUEST["existRows_work_body"];

		$myresume = $_REQUEST["old_myresume"];			

		if (isset($_FILES["myresume"]) && $_FILES["myresume"]["size"] > 0){
			if ($myresume && file_exists("resume/".$myresume)){
				unlink("resume/".$myresume);
			}
			$file_name		= $_FILES["myresume"]["name"];
			$myresume		= time().$file_name;
			move_uploaded_file($_FILES["myresume"]["tmp_name"], "resume/".$myresume);
		}
		$_SESSION["references_resume"]["existRows"] = $_REQUEST["existRows_ref_body"];
		$_SESSION["references_resume"]["myresume"] = $myresume;
		$_SESSION["release_initial"]["initial"] = $_REQUEST["initial"];
		$_SESSION["release_initial"]["created_date"] = $_REQUEST["created_date"];	
		
	}

	function update_old (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();
			$form->setlicense_body(stripslashes($form->getlicense_body().'</td></tr></table>'));
			$form->seteducation_body(stripslashes($form->geteducation_body().'</td></tr></table>'));
			$form->setwork_body(stripslashes($form->getwork_body().'</td></tr></table>'));
			$form->setref_body(stripslashes($form->getref_body().'</td></tr></table>'));
			
			
			$availabel_dutytime = "";
			$dutytime = $form->getavailable_dutytime();
			
			for ($i=0; $i<count($dutytime); $i++){
				$availabel_dutytime .= $dutytime[$i].'|';
			}
			$form->setavailable_dutytime($availabel_dutytime);
			
			$available_duty = "";
			$duty = $form->getavailable_duty();
			for ($i=0; $i<count($duty); $i++){
				$available_duty .= $duty[$i].'|';
			}
			$form->setavailable_duty($available_duty);

			$disciplines = "";
			$disciplines1 = $form->getdisciplines();
			for ($i=0; $i<count($disciplines1); $i++){
				if (isset($disciplines1[$i]))
				$disciplines .= $disciplines1[$i].'|';
			}
			$form->setdisciplines($disciplines);


			$service->update_profile($form);
			$form = $service->select_nurses($form);

			$service_factory->commit_txn();
			$request->setAttribute("form",$form);
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function save (&$mapping, &$form, &$request, &$response) {
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!="" && isset($_REQUEST["active"]) && ($_REQUEST["active"]=="Y" || $_REQUEST["active"]=="N")){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();
			$action = $_REQUEST["active"];
			$service->activate($form, $action);
			$form = $service->select_nurses_new($form);
			$request->setAttribute("form",$form);
			$service_factory->commit_txn();
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function delete (&$mapping, &$form, &$request, &$response) {
		
		if (isset($_REQUEST["id"]) && $_REQUEST["id"]!=""){
			$form->setid($_REQUEST["id"]);
			$service_factory = new servicefactory();
			$service_factory->begin_txn();
			$service = $service_factory->get_register_service();			
			$service->delete_nurse($form);
			$form = $service->select_nurses_new($form);
			$request->setAttribute("form",$form);

			$service_factory->commit_txn();
			$_REQUEST["message"] = "This account has been updated !";
			return $mapping->findForwardConfig('home');
		}
	}

	function insert (&$mapping, &$form, &$request, &$response) {
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$service = $service_factory->get_register_service();
		$form->setuserid($_SESSION['nurse_login_sessionid']);
		$result = $service->check_password($form);
		
		if ($result){
			$service->change_password($form);
			$_REQUEST["success"] = "success";
			$_REQUEST["message"] = "Your password password has been changed !";
			if (isset($_SESSION['nurse_login_sessionid']))
				unset($_SESSION['nurse_login_sessionid']);
		}
		else{
			$_REQUEST["message"] = "Your password doesn't match !";
		}

		$service_factory->commit_txn();
		$request->setAttribute("form",$form);
		return $mapping->findForwardConfig('home');
		
		$service_factory->commit_txn();
	}

	function languages(&$mapping,&$form,&$request,&$response) { 
		include_once 'staffservice.php';
		$service_factory = new servicefactory();
		$service_factory->begin_txn();
		$staff_service = $service_factory->get_staff_service();
		$saveLanguages	= (isset($_REQUEST["saveLanguages"])) ? $_REQUEST["saveLanguages"] : "";
		$id	= (isset($_REQUEST["id"])) ? $_REQUEST["id"] : "";
		if ($saveLanguages){
			$staff_service->updateNurseLanguages($id);
		}

		$getAllLanguages = $staff_service->getAllLanguages();
		$getNurseLanguages = $staff_service->getNurseLanguages($id);
		$service_factory->commit_txn();

		$request->setAttribute("getAllLanguages", $getAllLanguages);
		$request->setAttribute("getNurseLanguages", $getNurseLanguages);
	   
	   return $mapping->findForwardConfig('languages');		
	}
}
?>